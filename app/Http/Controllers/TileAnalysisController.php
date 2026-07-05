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

            // Build the annotated image URL via the proxy route
            $annotatedImageUrl = null;
            if (!empty($result['annotated_image'])) {
                $filename = basename($result['annotated_image']);
                $annotatedImageUrl = route('analisis-tile.image', ['filename' => $filename]);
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

    /**
     * Serve annotated tile image from local filesystem or proxy from AI service.
     */
    public function serveAnnotatedImage(string $filename)
    {
        $filename = basename($filename); // Protect against directory traversal

        // 1. Try local file first (fast & memory-efficient)
        $localPath = rtrim(config('services.ai.local_path'), '/') . '/results/' . $filename;
        if (file_exists($localPath)) {
            Log::info("[TileAnalysis] Serving annotated image directly from local filesystem: {$localPath}");
            return response()->file($localPath);
        }

        // 2. Fallback to proxying from AI Service
        $imageUrl = $this->aiBaseUrl . '/results/' . $filename;
        Log::info("[TileAnalysis] Local file not found. Proxying annotated image from: {$imageUrl}");

        try {
            $response = Http::timeout(15)->withOptions(['stream' => true])->get($imageUrl);
            if ($response->successful()) {
                return response()->stream(function () use ($response) {
                    $body = $response->getBody();
                    while (!$body->eof()) {
                        echo $body->read(1024 * 8);
                    }
                }, 200, [
                    'Content-Type' => $response->header('Content-Type') ?: 'image/jpeg',
                    'Content-Length' => $response->header('Content-Length'),
                ]);
            }
        } catch (\Exception $e) {
            Log::error("[TileAnalysis] Proxy annotated image failed: " . $e->getMessage());
        }

        abort(404, 'Gambar anotasi tidak ditemukan.');
    }
}
