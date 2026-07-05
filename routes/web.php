<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TileAnalysisController;
use App\Models\Analysis;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', function () {
        try {
            $totalAnalyses = Analysis::count();
            $totalTrees = (int)Analysis::sum('total');
            $healthyTrees = (int)Analysis::sum('healthy');
            $infestedTrees = (int)Analysis::sum('infested');
            $unhealthyTrees = (int)Analysis::sum('unhealthy');

            $totalBlocks = Analysis::distinct('block_name')->count('block_name');

            $recentAnalyses = Analysis::latest()->take(5)->get();

            // Calculate percentages
            $healthyPercentage = $totalTrees > 0 ? round(($healthyTrees / $totalTrees) * 100, 2) : 0;
            $infestedPercentage = $totalTrees > 0 ? round(($infestedTrees / $totalTrees) * 100, 2) : 0;
            $unhealthyPercentage = $totalTrees > 0 ? round(($unhealthyTrees / $totalTrees) * 100, 2) : 0;

            // Calculate percentage change of analyses this month vs last month
            $currentMonthCount = Analysis::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();
            $lastMonthCount = Analysis::whereYear('created_at', now()->subMonth()->year)
                ->whereMonth('created_at', now()->subMonth()->month)
                ->count();

            if ($lastMonthCount > 0) {
                $analysisChange = round((($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 1);
            } else {
                $analysisChange = $currentMonthCount > 0 ? 100.0 : 0.0;
            }

            // Monthly trend for the last 6 months
            $trendData = [];
            $points = [];
            $xCoords = [0, 140, 280, 420, 560, 700];

            $indonesianMonths = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ];

            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $monthName = $indonesianMonths[$date->month] ?? $date->format('F');

                $avgHealth = Analysis::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->avg('health_percentage') ?? 0;

                $trendData[] = [
                    'month' => $monthName,
                    'health' => round($avgHealth, 2)
                ];

                $x = $xCoords[5 - $i];
                $y = 180 - ($avgHealth * 1.6);
                $points[] = ['x' => $x, 'y' => $y];
            }
        } catch (\Exception $e) {
            Log::error("Dashboard computation failed: " . $e->getMessage());
            $totalAnalyses = 0;
            $totalTrees = 0;
            $healthyTrees = 0;
            $infestedTrees = 0;
            $unhealthyTrees = 0;
            $totalBlocks = 0;
            $recentAnalyses = collect([]);
            $healthyPercentage = 0;
            $infestedPercentage = 0;
            $unhealthyPercentage = 0;
            $analysisChange = 0;
            $trendData = [];
            $points = [];
        }

        return view('dashboard', compact(
            'totalAnalyses',
            'totalTrees',
            'healthyTrees',
            'infestedTrees',
            'unhealthyTrees',
            'totalBlocks',
            'recentAnalyses',
            'healthyPercentage',
            'infestedPercentage',
            'unhealthyPercentage',
            'analysisChange',
            'trendData',
            'points'
        ));
    })->name('dashboard');

    Route::get('/riwayat', function () {
        $analyses = [];
        try {
            $analyses = Analysis::latest()->get();
        } catch (\Exception $e) {
        }
        return view('riwayat', compact('analyses'));
    })->name('riwayat');

    Route::get('/hasil-analisis/{id}', function ($id) {
        $analysis = null;
        try {
            $analysis = Analysis::findOrFail($id);
        } catch (\Exception $e) {
            abort(404, 'Analisis tidak ditemukan.');
        }

        $tileImages = [];
        Log::info("Loading analysis ID {$id}. Tiles column: " . ($analysis->tiles ?? 'NULL'));

        if ($analysis->tiles && is_string($analysis->tiles)) {
            $localTilesDir = rtrim(config('services.ai.local_path'), '/') . '/' . rtrim($analysis->tiles, '/');
            $dirExists = is_dir($localTilesDir);
            Log::info("Resolved localTilesDir: {$localTilesDir}. Is directory: " . ($dirExists ? 'YES' : 'NO'));

            if ($dirExists) {
                $files = glob($localTilesDir . '/*_tile_*.png');
                Log::info("Glob search in {$localTilesDir} found " . ($files ? count($files) : 0) . " files.");
                if ($files) {
                    natsort($files);
                    foreach ($files as $file) {
                        $tileImages[] = basename($file);
                    }
                }
            }
        }

        return view('hasil-analisis', compact('analysis', 'tileImages'));
    })->name('hasil-analisis');

    Route::get('/hasil-analisis', function () {
        $latest = null;
        try {
            $latest = Analysis::latest()->first();
        } catch (\Exception $e) {
        }

        if ($latest) {
            return redirect()->route('hasil-analisis', ['id' => $latest->id]);
        }

        return redirect()->route('dashboard')->with('error', 'Belum ada data analisis. Silakan buat analisis baru.');
    })->name('hasil-analisis.latest');

    Route::get('/hasil-analisis/{id}/geojson', function ($id) {
        try {
            $analysis = Analysis::findOrFail($id);
            if (!$analysis->geojson) {
                abort(404, 'GeoJSON tidak ditemukan.');
            }

            // Try local file first (fast & memory-efficient)
            $localPath = rtrim(config('services.ai.local_path'), '/') . '/' . ltrim($analysis->geojson, '/');
            if (file_exists($localPath)) {
                Log::info("Serving GeoJSON directly from local filesystem: {$localPath}");
                return response()->file($localPath, [
                    'Content-Type' => 'application/json'
                ]);
            }

            $aiServiceUrl = rtrim(config('services.ai.url', 'http://localhost:5000'), '/');
            $geojsonUrl = str_starts_with($analysis->geojson, 'http')
                ? $analysis->geojson
                : $aiServiceUrl . '/' . ltrim($analysis->geojson, '/');

            Log::info("Proxying GeoJSON request from {$geojsonUrl}");
            $response = Http::timeout(30)->get($geojsonUrl);
            if ($response->successful()) {
                return response($response->body(), 200)
                    ->header('Content-Type', 'application/json');
            }
        } catch (\Exception $e) {
            Log::error("Proxy GeoJSON failed: " . $e->getMessage());
        }

        return response()->json(['error' => 'Gagal mengambil GeoJSON'], 500);
    })->name('hasil-analisis.geojson');

    Route::get('/hasil-analisis/{id}/print', function ($id) {
        try {
            $analysis = Analysis::findOrFail($id);
            return view('laporan-cetak', compact('analysis'));
        } catch (\Exception $e) {
            abort(404, 'Analisis tidak ditemukan.');
        }
    })->name('hasil-analisis.print');

    Route::get('/hasil-analisis/{id}/image', function ($id) {
        try {
            $analysis = Analysis::findOrFail($id);
            Log::info("Image request for analysis ID {$id}. DB result_image: " . ($analysis->result_image ?? 'NULL'));
            
            if (!$analysis->result_image) {
                Log::warning("No result_image path in DB for analysis ID {$id}.");
                abort(404, 'Gambar tidak ditemukan.');
            }

            // Try local file first (fast & memory-efficient)
            $localPath = rtrim(config('services.ai.local_path'), '/') . '/' . ltrim($analysis->result_image, '/');
            Log::info("Resolved localPath: {$localPath}. Config local_path: " . config('services.ai.local_path') . ". File exists: " . (file_exists($localPath) ? 'YES' : 'NO'));

            if (file_exists($localPath)) {
                Log::info("Serving image directly from local filesystem: {$localPath}");
                return response()->file($localPath);
            }

            // Fallback to proxying via stream to avoid out-of-memory
            $aiServiceUrl = rtrim(config('services.ai.url', 'http://localhost:5000'), '/');
            $imageUrl = str_starts_with($analysis->result_image, 'http')
                ? $analysis->result_image
                : $aiServiceUrl . '/' . ltrim($analysis->result_image, '/');

            Log::info("Local file not found. Proxying image from: {$imageUrl}");
            $response = Http::timeout(15)->withOptions(['stream' => true])->get($imageUrl);
            Log::info("Proxy response status: " . $response->status());

            if ($response->successful()) {
                return response()->stream(function () use ($response) {
                    $body = $response->getBody();
                    while (!$body->eof()) {
                        echo $body->read(1024 * 8);
                    }
                }, 200, [
                    'Content-Type' => $response->header('Content-Type') ?: 'image/png',
                    'Content-Length' => $response->header('Content-Length'),
                ]);
            } else {
                Log::error("Proxy request failed with status: " . $response->status() . " Body: " . substr($response->body(), 0, 500));
            }
        } catch (\Exception $e) {
            Log::error("Proxy Image failed: " . $e->getMessage());
        }

        abort(404);
    })->name('hasil-analisis.image');

    Route::get('/hasil-analisis/{id}/tiles/{z}/{x}/{y}', function ($id, $z, $x, $y) {
        try {
            $analysis = Analysis::findOrFail($id);
            if (!$analysis->tiles || !is_string($analysis->tiles)) {
                abort(404, 'Tiles tidak ditemukan.');
            }

            // Try local file first
            $tilesDir = rtrim($analysis->tiles, '/');
            $localPath = rtrim(config('services.ai.local_path'), '/') . '/' . $tilesDir . "/{$z}/{$x}/{$y}.png";

            if (file_exists($localPath)) {
                return response()->file($localPath);
            }

            // Fallback to proxying from AI Service
            $aiServiceUrl = rtrim(config('services.ai.url', 'http://localhost:5000'), '/');
            $tileUrl = $aiServiceUrl . '/' . $tilesDir . "/{$z}/{$x}/{$y}.png";

            Log::info("Proxying tile request from {$tileUrl}");
            $response = Http::timeout(10)->get($tileUrl);
            if ($response->successful()) {
                return response($response->body(), 200)
                    ->header('Content-Type', 'image/png');
            }
        } catch (\Exception $e) {
            Log::error("Proxy Tile failed: " . $e->getMessage());
        }

        abort(404);
    })->name('hasil-analisis.tiles');

    Route::get('/hasil-analisis/{id}/tile-image/{filename}', function ($id, $filename) {
        try {
            $analysis = Analysis::findOrFail($id);
            if (!$analysis->tiles || !is_string($analysis->tiles)) {
                abort(404, 'Tiles tidak ditemukan.');
            }

            $filename = basename($filename);
            if (!str_contains($filename, '_tile_') || !str_ends_with($filename, '.png')) {
                abort(403, 'Akses ditolak.');
            }

            $localPath = rtrim(config('services.ai.local_path'), '/') . '/' . rtrim($analysis->tiles, '/') . '/' . $filename;
            if (file_exists($localPath)) {
                return response()->file($localPath);
            }

            // Fallback to proxying from AI Service
            $aiServiceUrl = rtrim(config('services.ai.url', 'http://localhost:5000'), '/');
            $tileImageUrl = $aiServiceUrl . '/' . rtrim($analysis->tiles, '/') . '/' . $filename;

            Log::info("Proxying individual tile image request from {$tileImageUrl}");
            $response = Http::timeout(15)->get($tileImageUrl);
            if ($response->successful()) {
                return response($response->body(), 200)
                    ->header('Content-Type', 'image/png');
            }
        } catch (\Exception $e) {
            Log::error("Proxy individual tile image failed: " . $e->getMessage());
        }

        abort(404);
    })->name('hasil-analisis.tile-image');

    // Role-Based: Staff only
    Route::middleware('role:staff')->group(function () {
        Route::get('/analisis-baru', [AnalysisController::class, 'create'])->name('analisis-baru');
        Route::post('/analisis-baru/begin', [AnalysisController::class, 'begin'])->name('analisis-baru.begin');
        Route::post('/analisis-baru', [AnalysisController::class, 'store'])->name('analisis-baru.store');
        Route::get('/analisis-baru/check-upload', [AnalysisController::class, 'checkUpload'])->name('analisis-baru.check-upload');
        Route::post('/analisis-baru/upload-chunk', [AnalysisController::class, 'uploadChunk'])->name('analisis-baru.upload-chunk');
        Route::post('/analisis-baru/process', [AnalysisController::class, 'process'])->name('analisis-baru.process');
    });

    // Tile Analysis — accessible to all authenticated users
    Route::get('/analisis-tile', [TileAnalysisController::class, 'index'])->name('analisis-tile');
    Route::post('/analisis-tile/analyze', [TileAnalysisController::class, 'analyze'])->name('analisis-tile.analyze');
    Route::get('/analisis-tile/image/{filename}', [TileAnalysisController::class, 'serveAnnotatedImage'])->name('analisis-tile.image');

    // Role-Based: Kepala Divisi only
    Route::middleware('role:kepala_divisi')->group(function () {
        // Staff CRUD
        Route::get('/kelola-staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('/kelola-staff/tambah', [StaffController::class, 'create'])->name('staff.create');
        Route::post('/kelola-staff', [StaffController::class, 'store'])->name('staff.store');
        Route::get('/kelola-staff/{id}/edit', [StaffController::class, 'edit'])->name('staff.edit');
        Route::put('/kelola-staff/{id}', [StaffController::class, 'update'])->name('staff.update');
        Route::delete('/kelola-staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');
    });
});

// Wireframe Routes
Route::get('/wireframe', function () {
    return redirect()->route('wireframe.dashboard');
});
Route::get('/wirefrime', function () {
    return redirect()->route('wireframe.dashboard');
});
Route::get('/wireframe/dashboard', function () {
    return view('wireframe.dashboard');
})->name('wireframe.dashboard');
Route::get('/wireframe/hasil-analisis', function () {
    return view('wireframe.hasil-analisis');
})->name('wireframe.hasil-analisis');
Route::get('/wireframe/riwayat', function () {
    return view('wireframe.riwayat');
})->name('wireframe.riwayat');
Route::get('/wireframe/login', function () {
    return view('wireframe.login');
})->name('wireframe.login');
Route::get('/wireframe/kelola-staff', function () {
    return view('wireframe.kelola-staff');
})->name('wireframe.kelola-staff');

// Support typo "/wirefrime" for sub-pages
Route::get('/wirefrime/{any}', function ($any) {
    return redirect('/wireframe/' . $any);
})->where('any', '.*');
