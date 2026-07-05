<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;

class AiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.ai.url', 'http://localhost:5000'), '/');
    }

    /**
     * Send image to AI Service /predict endpoint
     *
     * @param string|UploadedFile $file Can be a local file path string or an UploadedFile instance
     * @return array|null
     */
    public function predict($file): ?array
    {
        try {
            $filePath = is_string($file) ? $file : $file->getRealPath();
            $fileName = is_string($file) ? basename($file) : $file->getClientOriginalName();

            Log::info("Sending file {$fileName} (Path: {$filePath}) to AI Service at {$this->baseUrl}/detect");

            if (!file_exists($filePath)) {
                Log::error("File path {$filePath} does not exist.");
                return null;
            }

            // Attach the file stream and execute POST request
            // Timeout 1200s (20 min) — large image detection can take several minutes
            $response = Http::timeout(1200)
                ->attach(
                    'file',
                    fopen($filePath, 'r'),
                    $fileName
                )->post("{$this->baseUrl}/detect");

            if ($response->successful()) {
                Log::info("AI Service Predict success: " . json_encode($response->json()));
                return $response->json();
            }

            throw new \Exception("AI Service returned error status {$response->status()}: " . $response->body());

        } catch (\Exception $e) {
            Log::error("AI Service connection or processing failed: {$e->getMessage()}");
            throw $e;
        }
    }
}
