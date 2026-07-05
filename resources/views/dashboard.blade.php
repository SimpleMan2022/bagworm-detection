<x-layouts.app>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="space-y-8" x-data="{ selectedRange: '30' }">
        
        <!-- Header Title Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Dashboard PalmVision AI</h2>
                <p class="text-sm font-medium text-gray-500 mt-1">Sistem analisis kesehatan kelapa sawit berbasis kecerdasan buatan.</p>
            </div>
            @if(auth()->user()->role === 'staff')
            <div class="flex shrink-0 gap-3">
                <x-button variant="primary" icon="scan-eye" href="/analisis-baru">
                    Analisis Baru
                </x-button>
            </div>
            @endif
        </div>

        <!-- 5 Stats Cards Grid -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-5">
            
            <!-- Stat 1: Total Analisis -->
            <x-card class="hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Analisis</p>
                        <h4 class="mt-2 text-2xl font-extrabold text-gray-900">{{ number_format($totalAnalyses) }}</h4>
                    </div>
                    <div class="p-2.5 bg-green-50 text-green-600 rounded-xl">
                        <i data-lucide="scan-eye" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-1 text-[11px] text-gray-400 font-semibold">
                    @if($analysisChange > 0)
                        <span class="text-green-600 font-bold flex items-center gap-0.5">
                            <i data-lucide="trending-up" class="h-3 w-3"></i> +{{ $analysisChange }}%
                        </span>
                    @elseif($analysisChange < 0)
                        <span class="text-rose-600 font-bold flex items-center gap-0.5">
                            <i data-lucide="trending-down" class="h-3 w-3"></i> {{ $analysisChange }}%
                        </span>
                    @else
                        <span class="text-gray-500 font-bold flex items-center gap-0.5">
                            0%
                        </span>
                    @endif
                    <span>vs bulan lalu</span>
                </div>
            </x-card>

            <!-- Stat 2: Total Pohon -->
            <x-card class="hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Pohon</p>
                        <h4 class="mt-2 text-2xl font-extrabold text-gray-900">{{ number_format($totalTrees) }}</h4>
                    </div>
                    <div class="p-2.5 bg-slate-50 text-gray-600 rounded-xl">
                        <i data-lucide="trees" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-1 text-[11px] text-gray-400 font-semibold">
                    <span class="text-gray-900 font-bold">{{ $totalBlocks }} Blok</span>
                    <span>populasi terdata</span>
                </div>
            </x-card>

            <!-- Stat 3: Pohon Sehat -->
            <x-card class="hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pohon Sehat</p>
                        <h4 class="mt-2 text-2xl font-extrabold text-green-600">{{ number_format($healthyTrees) }}</h4>
                    </div>
                    <div class="p-2.5 bg-green-50 text-green-600 rounded-xl">
                        <i data-lucide="leaf" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-1 text-[11px] text-gray-400 font-semibold">
                    <span class="text-green-600 font-bold">{{ number_format($healthyPercentage, 2) }}%</span>
                    <span>dari total pohon</span>
                </div>
            </x-card>

            <!-- Stat 4: Pohon Terdampak (Hama) -->
            <x-card class="hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pohon Terdampak</p>
                        <h4 class="mt-2 text-2xl font-extrabold text-rose-600">{{ number_format($infestedTrees) }}</h4>
                    </div>
                    <div class="p-2.5 bg-rose-50 text-rose-600 rounded-xl">
                        <i data-lucide="bug" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-1 text-[11px] text-gray-400 font-semibold">
                    <x-badge variant="danger" class="!py-0 !px-1.5 text-[9px]">Ulat Kantong</x-badge>
                    <span>{{ number_format($infestedPercentage, 2) }}% populasi</span>
                </div>
            </x-card>

            <!-- Stat 5: Pohon Tidak Sehat (Penyakit/Ganoderma) -->
            <x-card class="hover:shadow-md transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pohon Tidak Sehat</p>
                        <h4 class="mt-2 text-2xl font-extrabold text-amber-600">{{ number_format($unhealthyTrees) }}</h4>
                    </div>
                    <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl">
                        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-1 text-[11px] text-gray-400 font-semibold">
                    <x-badge variant="warning" class="!py-0 !px-1.5 text-[9px]">Ganoderma / Non-Hama</x-badge>
                    <span>{{ number_format($unhealthyPercentage, 2) }}% populasi</span>
                </div>
            </x-card>

        </div>

        <!-- Middle Section: Class Distribution & Trend Chart -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Side: Health Index Trend (2/3 width) -->
            <div class="lg:col-span-2">
                <x-card title="Kecenderungan Kesehatan Tanaman" subtitle="Perkembangan persentase pohon sehat 6 bulan terakhir">
                    <x-slot:action>
                        <span class="text-xs font-semibold text-gray-400">Model AI: v2.4-Deep</span>
                    </x-slot:action>

                    <div class="mt-6 relative h-64 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center p-4">
                        @if($totalAnalyses > 0)
                            <!-- Chart Grid Lines -->
                            <div class="absolute inset-0 flex flex-col justify-between p-6 opacity-40">
                                <div class="border-b border-gray-200 w-full h-0"></div>
                                <div class="border-b border-gray-200 w-full h-0"></div>
                                <div class="border-b border-gray-200 w-full h-0"></div>
                                <div class="border-b border-gray-200 w-full h-0"></div>
                            </div>

                            <!-- Smooth Line Graph -->
                            <svg class="w-full h-full z-10 overflow-visible" viewBox="0 0 700 200" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="chart-grad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#16A34A" stop-opacity="0.2"/>
                                        <stop offset="100%" stop-color="#16A34A" stop-opacity="0.0"/>
                                    </linearGradient>
                                </defs>
                                <path d="M 0 200 L {{ $points[0]['x'] }} {{ $points[0]['y'] }} L {{ $points[1]['x'] }} {{ $points[1]['y'] }} L {{ $points[2]['x'] }} {{ $points[2]['y'] }} L {{ $points[3]['x'] }} {{ $points[3]['y'] }} L {{ $points[4]['x'] }} {{ $points[4]['y'] }} L {{ $points[5]['x'] }} {{ $points[5]['y'] }} L 700 200 Z" fill="url(#chart-grad)" />
                                <path d="M {{ $points[0]['x'] }} {{ $points[0]['y'] }} L {{ $points[1]['x'] }} {{ $points[1]['y'] }} L {{ $points[2]['x'] }} {{ $points[2]['y'] }} L {{ $points[3]['x'] }} {{ $points[3]['y'] }} L {{ $points[4]['x'] }} {{ $points[4]['y'] }} L {{ $points[5]['x'] }} {{ $points[5]['y'] }}" fill="none" stroke="#16A34A" stroke-width="3" stroke-linecap="round" />
                                
                                @foreach($points as $p)
                                    <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="5" fill="#16A34A" stroke="#FFFFFF" stroke-width="2" />
                                @endforeach
                            </svg>

                            <div class="absolute bottom-3 inset-x-6 flex justify-between text-[10px] font-bold text-gray-400 z-20">
                                @foreach($trendData as $data)
                                    <span>{{ $data['month'] }}</span>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center p-8 text-gray-400">
                                <i data-lucide="bar-chart-2" class="h-12 w-12 mx-auto mb-2 text-gray-300"></i>
                                <p class="text-xs font-semibold">Belum ada data analisis untuk menampilkan tren.</p>
                            </div>
                        @endif
                    </div>
                </x-card>
            </div>

            <!-- Right Side: Class Distribution Chart (1/3 width) -->
            <div class="lg:col-span-1">
                <x-card title="Distribusi Kelas Kesehatan" subtitle="Berdasarkan total pohon teridentifikasi">
                    
                    <div class="mt-6 flex flex-col items-center justify-center">
                        <!-- Donut Graphic via SVG -->
                        <div class="relative h-36 w-36">
                            <svg class="h-full w-full -rotate-90" viewBox="0 0 36 36">
                                <!-- Background Circle -->
                                <circle cx="18" cy="18" r="15.915" fill="none" stroke="#F1F5F9" stroke-width="3.5"></circle>
                                
                                @if($totalTrees > 0)
                                    <!-- Healthy -->
                                    <circle cx="18" cy="18" r="15.915" fill="none" stroke="#16A34A" stroke-width="3.5" 
                                        stroke-dasharray="{{ $healthyPercentage }} {{ 100 - $healthyPercentage }}" stroke-dashoffset="0"></circle>
                                    
                                    <!-- Infested (Terdampak) -->
                                    <circle cx="18" cy="18" r="15.915" fill="none" stroke="#EF4444" stroke-width="3.5" 
                                        stroke-dasharray="{{ $infestedPercentage }} {{ 100 - $infestedPercentage }}" stroke-dashoffset="-{{ $healthyPercentage }}"></circle>
                                    
                                    <!-- Unhealthy (Tidak Sehat) -->
                                    <circle cx="18" cy="18" r="15.915" fill="none" stroke="#F59E0B" stroke-width="3.5" 
                                        stroke-dasharray="{{ $unhealthyPercentage }} {{ 100 - $unhealthyPercentage }}" stroke-dashoffset="-{{ $healthyPercentage + $infestedPercentage }}"></circle>
                                @else
                                    <circle cx="18" cy="18" r="15.915" fill="none" stroke="#E2E8F0" stroke-width="3.5"></circle>
                                @endif
                            </svg>
                            <!-- Donut center count -->
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Sehat</span>
                                <span class="text-base font-extrabold text-gray-900 leading-none mt-0.5">{{ number_format($healthyPercentage, 1) }}%</span>
                            </div>
                        </div>

                        <!-- Class Distribution Indicators -->
                        <div class="w-full mt-6 space-y-3 text-xs font-semibold">
                            <!-- Sehat -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded bg-green-600"></span>
                                    <span class="text-gray-600">Sehat</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-gray-900 font-bold">{{ number_format($healthyTrees) }}</span>
                                    <span class="text-gray-400 text-[10px] ml-1">({{ number_format($healthyPercentage, 2) }}%)</span>
                                </div>
                            </div>
                            <!-- Terdampak (Hama) -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded bg-rose-500"></span>
                                    <span class="text-gray-600">Terdampak <span class="text-[10px] text-rose-600 font-normal">(Ulat Kantong)</span></span>
                                </div>
                                <div class="text-right">
                                    <span class="text-gray-900 font-bold">{{ number_format($infestedTrees) }}</span>
                                    <span class="text-gray-400 text-[10px] ml-1">({{ number_format($infestedPercentage, 2) }}%)</span>
                                </div>
                            </div>
                            <!-- Tidak Sehat (Penyakit) -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded bg-amber-500"></span>
                                    <span class="text-gray-600">Tidak Sehat <span class="text-[10px] text-amber-600 font-normal">(Non-Hama)</span></span>
                                </div>
                                <div class="text-right">
                                    <span class="text-gray-900 font-bold">{{ number_format($unhealthyTrees) }}</span>
                                    <span class="text-gray-400 text-[10px] ml-1">({{ number_format($unhealthyPercentage, 2) }}%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-card>
            </div>

        </div>

        <!-- Section: Analisis Terbaru -->
        <x-card title="Analisis Terbaru" subtitle="Daftar blok kelapa sawit yang baru dianalisis beserta ringkasan status kesehatan dominan">
            <x-slot:action>
                <x-button variant="text" class="text-green-600 hover:text-green-700 font-bold" icon="arrow-right" iconPosition="right" href="/riwayat">
                    Lihat Semua Riwayat
                </x-button>
            </x-slot:action>

            <!-- Table component representing current crop health data -->
            <x-table :headers="['Nama Blok', 'Tanggal', 'Status Dominan', 'Persentase Kesehatan']">
                @if(isset($recentAnalyses) && $recentAnalyses->count() > 0)
                    @foreach($recentAnalyses as $item)
                        <tr class="hover:bg-slate-50/40 transition-colors cursor-pointer" onclick="window.location.href='{{ route('hasil-analisis', ['id' => $item->id]) }}'">
                            <td class="px-6 py-4.5 font-bold text-gray-900">{{ $item->block_name }}</td>
                            <td class="px-6 py-4.5 font-semibold text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</td>
                             <td class="px-6 py-4.5">
                                @if($item->health_percentage >= 90)
                                    <x-badge variant="success">Sehat</x-badge>
                                @elseif($item->infested > 0)
                                    <x-badge variant="danger">Terdampak (Ulat Kantong)</x-badge>
                                @else
                                    <x-badge variant="warning">Tidak Sehat</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4.5 font-bold text-sm {{ $item->health_percentage >= 90 ? 'text-green-600' : ($item->infested > 0 ? 'text-rose-600' : 'text-amber-600') }}">
                                {{ number_format($item->health_percentage, 2) }}% Sehat
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                            <div class="max-w-sm mx-auto space-y-2">
                                <i data-lucide="scan-eye" class="h-8 w-8 mx-auto text-gray-300"></i>
                                <p class="text-xs font-semibold">Tidak ada data analisis terbaru. Silakan lakukan analisis drone terlebih dahulu.</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </x-table>
        </x-card>

    </div>
</x-layouts.app>
