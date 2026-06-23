<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AnalysisController extends Controller
{
    protected AiService $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Handle incoming file chunks and merge when complete.
     */
    public function uploadChunk(Request $request)
    {
        // 1. Diagnostic Logging
        Log::info("Incoming uploadChunk request. Input keys: " . implode(', ', array_keys($request->all())));

        $hasFile = $request->hasFile('chunk');
        Log::info("Is 'chunk' file present: " . ($hasFile ? 'Yes' : 'No'));

        if ($hasFile) {
            $file = $request->file('chunk');
            Log::info("File properties - Name: " . $file->getClientOriginalName() .
                ", Size: " . $file->getSize() .
                ", Error Code: " . $file->getError() .
                ", Error Msg: " . $file->getErrorMessage());
        } else {
            // Check if there was an upload error that caused the file to be empty
            if (isset($_FILES['chunk'])) {
                Log::warning("Raw \$_FILES['chunk'] present but Laravel file not found. Raw error: " . $_FILES['chunk']['error']);
            }
        }

        // 2. Manual Validation (to avoid automatic 302 redirects on failure)
        $validator = Validator::make($request->all(), [
            'chunk' => 'required|file',
            'chunk_index' => 'required|integer',
            'total_chunks' => 'required|integer',
            'file_uuid' => 'required|string',
            'filename' => 'required|string',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            Log::error("Validation failed for uploadChunk: " . implode(', ', $errors));

            return response()->json([
                'completed' => false,
                'message' => 'Validasi gagal: ' . implode('; ', $errors),
                'errors' => $errors
            ], 422);
        }

        $chunk = $request->file('chunk');
        $index = (int)$request->input('chunk_index');
        $total = (int)$request->input('total_chunks');
        $uuid = $request->input('file_uuid');
        $filename = preg_replace('/[^a-zA-Z0-9\._-]/', '', $request->input('filename'));

        Log::info("Processing chunk {$index}/{$total} for file: {$filename} (UUID: {$uuid})");

        $chunkDir = storage_path('app/chunks/' . $uuid);
        if (!file_exists($chunkDir)) {
            if (!mkdir($chunkDir, 0777, true)) {
                Log::error("Failed to create chunk directory: {$chunkDir}");
                return response()->json([
                    'completed' => false,
                    'message' => 'Gagal membuat direktori penyimpanan sementara di server.'
                ], 500);
            }
        }

        // Save the current chunk
        try {
            $chunk->move($chunkDir, "chunk_{$index}");
        } catch (\Exception $e) {
            Log::error("Failed to move chunk {$index} to {$chunkDir}. Error: {$e->getMessage()}");
            return response()->json([
                'completed' => false,
                'message' => 'Gagal menyimpan potongan berkas di server: ' . $e->getMessage()
            ], 500);
        }

        // Scan how many chunks are uploaded
        $uploadedChunks = glob($chunkDir . '/chunk_*');
        $uploadedCount = count($uploadedChunks);

        Log::info("Stored chunk {$index} on disk. Total uploaded chunks: {$uploadedCount}/{$total}");

        // If all chunks are received, execute the merge
        if ($uploadedCount === $total) {
            Log::info("All {$total} chunks received for {$filename}. Starting merge...");
            $tempDir = storage_path('app/temp-uploads');
            if (!file_exists($tempDir)) {
                if (!mkdir($tempDir, 0777, true)) {
                    Log::error("Failed to create temp-uploads directory: {$tempDir}");
                    return response()->json([
                        'completed' => false,
                        'message' => 'Gagal membuat direktori penggabungan berkas.'
                    ], 500);
                }
            }

            $finalPath = $tempDir . '/' . $uuid . '_' . $filename;
            $out = fopen($finalPath, 'wb');
            if (!$out) {
                Log::error("Failed to open final path for writing: {$finalPath}");
                return response()->json([
                    'completed' => false,
                    'message' => 'Gagal membuka berkas gabungan untuk penulisan.'
                ], 500);
            }

            // Merge sequentially in binary format
            for ($i = 0; $i < $total; $i++) {
                $chunkFile = $chunkDir . "/chunk_{$i}";
                if (file_exists($chunkFile)) {
                    $in = fopen($chunkFile, 'rb');
                    if ($in) {
                        while ($buff = fread($in, 4096)) {
                            fwrite($out, $buff);
                        }
                        fclose($in);
                    }
                    @unlink($chunkFile); // Remove merged chunk immediately
                }
            }

            fclose($out);
            @rmdir($chunkDir); // Remove temporary chunk folder

            Log::info("Successfully merged all chunks into: {$finalPath}");

            return response()->json([
                'completed' => true,
                'temp_path' => $finalPath
            ]);
        }

        return response()->json([
            'completed' => false,
            'message' => "Chunk {$index} uploaded successfully."
        ]);
    }

    /**
     * Store a new analysis request and consume the merged temp file.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'block_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'temp_path' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi data gagal: ' . implode(', ', $validator->errors()->all())
            ], 422);
        }

        $blockName = $request->input('block_name');
        $description = $request->input('description');
        $tempPath = $request->input('temp_path');

        if (!file_exists($tempPath)) {
            return response()->json([
                'message' => 'Berkas hasil unggahan tidak ditemukan di server.'
            ], 422);
        }

        try {
            // Execute AI Service call on the merged local file
            $result = $this->aiService->predict($tempPath);
        } catch (\Exception $e) {
            // Delete the temporary merged file after the prediction process fails to free storage
            @unlink($tempPath);
            return response()->json([
                'message' => 'Gagal memproses analisis citra: ' . $e->getMessage()
            ], 422);
        }

        // Delete the temporary merged file after the prediction process completes to free storage
        @unlink($tempPath);

        // Map predicted values (Support default keys & fallbacks)
        $healthy = $result['healthy'] ?? 0;
        $unhealthy = $result['unhealthy'] ?? 0;
        $infested = $result['infested'] ?? 0;
        $healthPercent = $result['health_percentage'] ?? 0.0;
        $resultImage = $result['overlay'] ?? $result['result_image'] ?? null;
        $geojson = $result['geojson'] ?? null;

        $tiles = $result['tiles'] ?? null;
        if (is_array($tiles) && !empty($tiles)) {
            $tiles = dirname($tiles[0]);
        }

        $total = $result['total'] ?? ($healthy + $infested + $unhealthy);

        $affectedPercent = 0.00;
        if ($total > 0) {
            $affectedPercent = round((($infested + $unhealthy) / $total) * 100, 2);
        }

        $analysisData = [
            'block_name' => $blockName,
            'description' => $description,
            'healthy' => $healthy,
            'infested' => $infested,
            'unhealthy' => $unhealthy,
            'total' => $total,
            'health_percentage' => $healthPercent ?: round(100 - $affectedPercent, 2),
            'result_image' => $resultImage,
            'geojson' => $geojson,
            'tiles' => $tiles
        ];

        $analysisId = null;
        try {
            $analysis = Analysis::create($analysisData);
            $analysisId = $analysis->id;
            session(['last_analysis_id' => $analysisId]);
            session()->forget('last_analysis_data');
            Log::info("Saved analysis with ID {$analysisId} to database.");
        } catch (\Exception $e) {
            Log::warning("Database save failed. Falling back to session storage. Error: {$e->getMessage()}");
            session(['last_analysis_data' => $analysisData]);
            session()->forget('last_analysis_id');
        }

        $redirectUrl = $analysisId
            ? route('hasil-analisis', ['id' => $analysisId])
            : route('hasil-analisis.latest');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => $redirectUrl
            ]);
        }

        return redirect($redirectUrl);
    }

    /**
     * Delete an analysis from database.
     */
    public function destroy($id)
    {
        try {
            $analysis = Analysis::findOrFail($id);
            $analysis->delete();
            return redirect('/riwayat')->with('success', 'Analisis berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error("Failed to delete analysis ID {$id}: " . $e->getMessage());
            return redirect('/riwayat')->with('error', 'Gagal menghapus analisis.');
        }
    }
}
