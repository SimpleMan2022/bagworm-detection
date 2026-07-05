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
     * Begin a new analysis: validate block name, create a DB record with status='uploading',
     * and return the analysis ID so the frontend can persist it across refreshes.
     */
    public function begin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'block_name' => 'required|string|max:255|unique:analyses,block_name',
        ], [
            'block_name.unique' => 'Blok / Lokasi ini sudah dianalisis sebelumnya dan tidak dapat dianalisis kembali.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi data gagal: ' . implode(', ', $validator->errors()->all())
            ], 422);
        }

        try {
            $analysis = Analysis::create([
                'block_name' => $request->input('block_name'),
                'status'     => 'uploading',
            ]);

            Log::info("Analysis record created with ID {$analysis->id}, status=uploading.");

            return response()->json([
                'success'     => true,
                'analysis_id' => $analysis->id,
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to create analysis record: " . $e->getMessage());
            return response()->json([
                'message' => 'Gagal membuat entri analisis: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check status of an in-progress analysis and which chunks are already on disk.
     */
    public function checkUpload(Request $request)
    {
        $signature  = preg_replace('/[^a-zA-Z0-9\._-]/', '', $request->query('signature'));
        $filename   = preg_replace('/[^a-zA-Z0-9\._-]/', '', $request->query('filename'));
        $analysisId = (int) $request->query('analysis_id');

        // If an analysis_id is given, check its current status in DB
        if ($analysisId) {
            $analysis = Analysis::find($analysisId);
            if ($analysis) {
                if ($analysis->status === 'done') {
                    return response()->json([
                        'analysis_status' => 'done',
                        'completed'       => false,
                        'uploaded_chunks' => [],
                    ]);
                }
                if ($analysis->status === 'processing' && $analysis->temp_path && file_exists($analysis->temp_path)) {
                    return response()->json([
                        'analysis_status' => 'processing',
                        'completed'       => true,
                        'temp_path'       => $analysis->temp_path,
                    ]);
                }
            }
        }

        if (!$signature || !$filename) {
            return response()->json([
                'analysis_status' => 'none',
                'completed'       => false,
                'uploaded_chunks' => [],
            ]);
        }

        // Check if final merged file already exists
        $tempDir   = storage_path('app/temp-uploads');
        $finalPath = $tempDir . '/' . $signature . '_' . $filename;
        if (file_exists($finalPath)) {
            return response()->json([
                'analysis_status' => 'uploading',
                'completed'       => true,
                'temp_path'       => $finalPath,
            ]);
        }

        // Check which chunks exist on disk
        $chunkDir      = storage_path('app/chunks/' . $signature);
        $uploadedChunks = [];
        if (file_exists($chunkDir)) {
            $files = glob($chunkDir . '/chunk_*');
            foreach ($files as $file) {
                $parts = explode('_', basename($file));
                if (isset($parts[1])) {
                    $uploadedChunks[] = (int)$parts[1];
                }
            }
            sort($uploadedChunks);
        }

        return response()->json([
            'analysis_status' => 'uploading',
            'completed'       => false,
            'uploaded_chunks' => $uploadedChunks,
        ]);
    }

    /**
     * Handle incoming file chunks and merge when complete.
     */
    public function uploadChunk(Request $request)
    {
        $hasFile = $request->hasFile('chunk');

        if ($hasFile) {
            $file = $request->file('chunk');
            Log::info("uploadChunk - Name: " . $file->getClientOriginalName() .
                ", Size: " . $file->getSize() .
                ", Error: " . $file->getError());
        } else {
            if (isset($_FILES['chunk'])) {
                Log::warning("Raw \$_FILES['chunk'] present but Laravel file not found. Raw error: " . $_FILES['chunk']['error']);
            }
        }

        $validator = Validator::make($request->all(), [
            'chunk'       => 'required|file',
            'chunk_index' => 'required|integer',
            'total_chunks'=> 'required|integer',
            'file_uuid'   => 'required|string',
            'filename'    => 'required|string',
            'analysis_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            Log::error("uploadChunk validation failed: " . implode(', ', $errors));
            return response()->json([
                'completed' => false,
                'message'   => 'Validasi gagal: ' . implode('; ', $errors),
                'errors'    => $errors
            ], 422);
        }

        $chunk      = $request->file('chunk');
        $index      = (int)$request->input('chunk_index');
        $total      = (int)$request->input('total_chunks');
        $uuid       = $request->input('file_uuid');
        $filename   = preg_replace('/[^a-zA-Z0-9\._-]/', '', $request->input('filename'));
        $analysisId = (int)$request->input('analysis_id');

        Log::info("Processing chunk {$index}/{$total} for file: {$filename} (UUID: {$uuid}, analysis: {$analysisId})");

        $chunkDir = storage_path('app/chunks/' . $uuid);
        if (!file_exists($chunkDir)) {
            if (!mkdir($chunkDir, 0777, true)) {
                return response()->json(['completed' => false, 'message' => 'Gagal membuat direktori penyimpanan sementara.'], 500);
            }
        }

        try {
            $chunk->move($chunkDir, "chunk_{$index}");
        } catch (\Exception $e) {
            Log::error("Failed to move chunk {$index}: " . $e->getMessage());
            return response()->json(['completed' => false, 'message' => 'Gagal menyimpan potongan berkas: ' . $e->getMessage()], 500);
        }

        $uploadedChunks = glob($chunkDir . '/chunk_*');
        $uploadedCount  = count($uploadedChunks);

        Log::info("Stored chunk {$index}. Total on disk: {$uploadedCount}/{$total}");

        if ($uploadedCount === $total) {
            Log::info("All {$total} chunks received. Merging...");
            $tempDir = storage_path('app/temp-uploads');
            if (!file_exists($tempDir) && !mkdir($tempDir, 0777, true)) {
                return response()->json(['completed' => false, 'message' => 'Gagal membuat direktori penggabungan berkas.'], 500);
            }

            $finalPath = $tempDir . '/' . $uuid . '_' . $filename;
            $out = fopen($finalPath, 'wb');
            if (!$out) {
                return response()->json(['completed' => false, 'message' => 'Gagal membuka berkas gabungan untuk penulisan.'], 500);
            }

            for ($i = 0; $i < $total; $i++) {
                $chunkFile = $chunkDir . "/chunk_{$i}";
                if (file_exists($chunkFile)) {
                    $in = fopen($chunkFile, 'rb');
                    if ($in) {
                        while ($buff = fread($in, 65536)) {
                            fwrite($out, $buff);
                        }
                        fclose($in);
                    }
                    @unlink($chunkFile);
                }
            }

            fclose($out);
            @rmdir($chunkDir);

            Log::info("Merged all chunks into: {$finalPath}");

            // Update the analysis record to mark upload as done, store temp path
            Analysis::where('id', $analysisId)->update([
                'status'    => 'processing',
                'temp_path' => $finalPath,
            ]);

            return response()->json([
                'completed'   => true,
                'temp_path'   => $finalPath,
                'analysis_id' => $analysisId,
            ]);
        }

        return response()->json([
            'completed'      => false,
            'uploaded_count' => $uploadedCount,
            'total_chunks'   => $total,
            'message'        => "Chunk {$index} uploaded successfully.",
        ]);
    }

    /**
     * Process AI detection on already-merged file. Updates analysis record with results.
     */
    public function process(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'analysis_id' => 'required|integer|exists:analyses,id',
            'temp_path'   => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi data gagal: ' . implode(', ', $validator->errors()->all())
            ], 422);
        }

        $analysisId = (int)$request->input('analysis_id');
        $tempPath   = $request->input('temp_path');

        $analysis = Analysis::findOrFail($analysisId);

        if (!file_exists($tempPath)) {
            // Try from the stored temp_path in DB
            $tempPath = $analysis->temp_path ?? '';
            if (!$tempPath || !file_exists($tempPath)) {
                return response()->json(['message' => 'Berkas hasil unggahan tidak ditemukan di server.'], 422);
            }
        }

        try {
            $result = $this->aiService->predict($tempPath);
        } catch (\Exception $e) {
            @unlink($tempPath);
            // Mark as failed in DB
            $analysis->update(['status' => 'failed']);
            return response()->json(['message' => 'Gagal memproses analisis citra: ' . $e->getMessage()], 422);
        }

        @unlink($tempPath);

        $healthy       = $result['healthy'] ?? 0;
        $unhealthy     = $result['unhealthy'] ?? 0;
        $infested      = $result['infested'] ?? 0;
        $healthPercent = $result['health_percentage'] ?? 0.0;
        $resultImage   = $result['overlay'] ?? $result['result_image'] ?? null;
        $geojson       = $result['geojson'] ?? null;

        $tiles = $result['tiles'] ?? null;
        if (is_array($tiles) && !empty($tiles)) {
            $tiles = dirname($tiles[0]);
        }

        $total = $result['total'] ?? ($healthy + $infested + $unhealthy);

        $affectedPercent = 0.00;
        if ($total > 0) {
            $affectedPercent = round((($infested + $unhealthy) / $total) * 100, 2);
        }

        $analysis->update([
            'status'           => 'done',
            'temp_path'        => null,
            'healthy'          => $healthy,
            'infested'         => $infested,
            'unhealthy'        => $unhealthy,
            'total'            => $total,
            'health_percentage'=> $healthPercent ?: round(100 - $affectedPercent, 2),
            'result_image'     => $resultImage,
            'geojson'          => $geojson,
            'tiles'            => $tiles,
        ]);

        Log::info("Analysis ID {$analysisId} processed and saved.");

        return response()->json([
            'success'  => true,
            'redirect' => route('hasil-analisis', ['id' => $analysisId]),
        ]);
    }

    /**
     * Show the form for creating a new analysis.
     */
    public function create()
    {
        try {
            $existingBlocks = Analysis::pluck('block_name')->toArray();
        } catch (\Exception $e) {
            $existingBlocks = [];
            Log::error("Failed to fetch existing blocks: " . $e->getMessage());
        }

        return view('analisis-baru', compact('existingBlocks'));
    }

    /**
     * Legacy store method — kept for backward compatibility, calls begin+process internally.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'block_name' => 'required|string|max:255|unique:analyses,block_name',
            'description'=> 'nullable|string',
            'temp_path'  => 'required|string',
        ], [
            'block_name.unique' => 'Blok / Lokasi ini sudah dianalisis sebelumnya dan tidak dapat dianalisis kembali.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi data gagal: ' . implode(', ', $validator->errors()->all())
            ], 422);
        }

        $blockName   = $request->input('block_name');
        $description = $request->input('description');
        $tempPath    = $request->input('temp_path');

        if (!file_exists($tempPath)) {
            return response()->json(['message' => 'Berkas hasil unggahan tidak ditemukan di server.'], 422);
        }

        try {
            $result = $this->aiService->predict($tempPath);
        } catch (\Exception $e) {
            @unlink($tempPath);
            return response()->json(['message' => 'Gagal memproses analisis citra: ' . $e->getMessage()], 422);
        }

        @unlink($tempPath);

        $healthy       = $result['healthy'] ?? 0;
        $unhealthy     = $result['unhealthy'] ?? 0;
        $infested      = $result['infested'] ?? 0;
        $healthPercent = $result['health_percentage'] ?? 0.0;
        $resultImage   = $result['overlay'] ?? $result['result_image'] ?? null;
        $geojson       = $result['geojson'] ?? null;

        $tiles = $result['tiles'] ?? null;
        if (is_array($tiles) && !empty($tiles)) {
            $tiles = dirname($tiles[0]);
        }

        $total = $result['total'] ?? ($healthy + $infested + $unhealthy);
        $affectedPercent = $total > 0 ? round((($infested + $unhealthy) / $total) * 100, 2) : 0.00;

        $analysisId = null;
        try {
            $analysis = Analysis::create([
                'block_name'       => $blockName,
                'description'      => $description,
                'status'           => 'done',
                'healthy'          => $healthy,
                'infested'         => $infested,
                'unhealthy'        => $unhealthy,
                'total'            => $total,
                'health_percentage'=> $healthPercent ?: round(100 - $affectedPercent, 2),
                'result_image'     => $resultImage,
                'geojson'          => $geojson,
                'tiles'            => $tiles,
            ]);
            $analysisId = $analysis->id;
            session(['last_analysis_id' => $analysisId]);
            session()->forget('last_analysis_data');
        } catch (\Exception $e) {
            Log::warning("DB save failed, falling back to session: " . $e->getMessage());
            session(['last_analysis_data' => compact('blockName','description','healthy','infested','unhealthy','total','healthPercent','resultImage','geojson','tiles')]);
            session()->forget('last_analysis_id');
        }

        $redirectUrl = $analysisId
            ? route('hasil-analisis', ['id' => $analysisId])
            : route('hasil-analisis.latest');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'redirect' => $redirectUrl]);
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
