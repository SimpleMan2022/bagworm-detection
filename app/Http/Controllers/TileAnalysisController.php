<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TileAnalysisController extends Controller
{
    protected string $aiBaseUrl;

    public function __construct()
    {
        $this->aiBaseUrl = rtrim(config('services.ai.url', 'http://localhost:5000'), '/');
    }

    /**
     * Show the tile analysis form.
     */
    public function index()
    {
        return redirect()->route('analisis-baru', ['tab' => 'tile']);
    }

    /**
     * Analyze a single tile image (upload or sample).
     * Returns JSON with detection results + annotated image URL.
     */
    public function analyze(Request $request)
    {
        // ── Handle sample image (by key name) ───────────────────────────
        if ($request->has('sample')) {
            $sampleMap = [
                'healthy'   => public_path('images/health.jpg'),
                'unhealthy' => public_path('images/unhealthy.png'),
                'infested'  => public_path('images/infested.png'),
            ];

            $sample = $request->input('sample');

            if (!array_key_exists($sample, $sampleMap)) {
                return response()->json(['message' => 'Contoh gambar tidak ditemukan.'], 422);
            }

            $filePath = $sampleMap[$sample];

            if (!file_exists($filePath)) {
                return response()->json(['message' => "File contoh '{$sample}' tidak ada di server."], 422);
            }

            return $this->sendToAiService($filePath, basename($filePath));
        }

        // ── Handle uploaded file ─────────────────────────────────────────
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png|max:51200', // max 50MB
        ], [
            'image.mimes' => 'Format file harus JPEG atau PNG.',
            'image.max'   => 'Ukuran file maksimum 50MB.',
        ]);

        $file = $request->file('image');
        return $this->sendToAiService($file->getRealPath(), $file->getClientOriginalName());
    }

    /**
     * Send image file to AI service /detect-tile endpoint.
     */
    private function sendToAiService(string $filePath, string $fileName): \Illuminate\Http\JsonResponse
    {
        try {
            Log::info("[TileAnalysis] Sending '{$fileName}' to {$this->aiBaseUrl}/detect-tile");

            $response = Http::timeout(120)
                ->attach('file', fopen($filePath, 'r'), $fileName)
                ->post("{$this->aiBaseUrl}/detect-tile");

            if (!$response->successful()) {
                throw new \Exception("AI Service error {$response->status()}: " . $response->body());
            }

            $result = $response->json();

            Log::info("[TileAnalysis] Result: " . json_encode($result));

            // Build the annotated image URL via the existing proxy route
            $annotatedImageUrl = null;
            if (!empty($result['annotated_image'])) {
                $annotatedImageUrl = $this->aiBaseUrl . '/' . ltrim($result['annotated_image'], '/');
            }

            return response()->json([
                'success'          => true,
                'detections'       => $result['detections']       ?? [],
                'healthy'          => $result['healthy']          ?? 0,
                'infested'         => $result['infested']         ?? 0,
                'unhealthy'        => $result['unhealthy']        ?? 0,
                'total'            => $result['total']            ?? 0,
                'health_percentage'=> $result['health_percentage']?? 0,
                'annotated_image'  => $annotatedImageUrl,
            ]);

        } catch (\Exception $e) {
            Log::error("[TileAnalysis] Error: " . $e->getMessage());
            return response()->json([
                'message' => 'Gagal menjalankan deteksi: ' . $e->getMessage()
            ], 500);
        }
    }
}
