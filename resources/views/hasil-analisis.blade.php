<x-layouts.app>
    <x-slot:title>Hasil Analisis</x-slot:title>

    <div class="space-y-8" x-data="{ 
        showOverlay: true, 
        activeTab: 'all',
        selectedTree: null,
        // Dynamically populated from Laravel Controller $analysis object
        analysisResults: {
            healthy: {{ $analysis->healthy }},
            infested: {{ $analysis->infested }},
            unhealthy: {{ $analysis->unhealthy }},
            total: {{ $analysis->total }},
            healthy_percent: {{ $analysis->health_percentage }},
            infested_percent: {{ $analysis->total > 0 ? round(($analysis->infested / $analysis->total) * 100, 2) : 0.00 }},
            unhealthy_percent: {{ $analysis->total > 0 ? round(($analysis->unhealthy / $analysis->total) * 100, 2) : 0.00 }},
            affected_percentage: {{ round(100 - $analysis->health_percentage, 2) }},
            overlay: '{{ $analysis->result_image }}',
            geojson: '{{ $analysis->geojson }}'
        }
    }">
        
        <!-- Header & Action Buttons -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <x-button variant="outline" href="/dashboard" icon="arrow-left" class="!p-2.5 !rounded-xl"></x-button>
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">Hasil Analisis PalmVision AI</h2>
                    <p class="text-sm font-medium text-gray-500 mt-0.5">Laporan detail deteksi kesehatan pohon sawit di <span class="text-gray-900 font-bold">{{ $analysis->block_name }}</span>.</p>
                </div>
            </div>
            <div class="flex gap-2">
                @if($analysis->geojson)
                    <x-button variant="outline" icon="download" class="text-xs" href="{{ route('hasil-analisis.geojson', ['id' => $analysis->id]) }}" download="detection.geojson">
                        GeoJSON
                    </x-button>
                @endif
                <x-button variant="primary" icon="file-text" class="text-xs" href="{{ route('hasil-analisis.print', ['id' => $analysis->id]) }}" target="_blank">
                    Unduh PDF
                </x-button>
            </div>
        </div>

        <!-- 2 Column Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Column: AI Summary & Block Metadata (7/12 width) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- AI Summary Card -->
                <x-card class="bg-slate-50 border border-slate-100" title="Ringkasan AI Agronomis">
                    <x-slot:header>
                        <div class="flex items-center gap-2 px-6 py-4.5 border-b border-gray-100 bg-green-50/50">
                            <div class="p-1.5 bg-green-600 text-white rounded-lg">
                                <i data-lucide="sparkles" class="h-4 w-4"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-green-900 leading-none">ANALISIS KONDISI KEBUN</h4>
                                <span class="text-[10px] text-green-700 font-semibold mt-0.5 inline-block">Ringkasan Hasil Sensor Geospasial</span>
                            </div>
                        </div>
                    </x-slot:header>

                    <div class="text-xs font-medium text-gray-600 leading-relaxed space-y-3">
                        <p>
                            Berdasarkan ekstraksi sensor geospasial di <strong>{{ $analysis->block_name }}</strong>, model mendeteksi tingkat serangan hama ulat kantong (bagworm) sebesar <span class="text-rose-600 font-bold" x-text="analysisResults.infested_percent + '%'"></span> (<span x-text="analysisResults.infested"></span> pohon <strong>Terdampak</strong>), serta indikasi penyakit non-hama seperti Ganoderma sebesar <span class="text-amber-600 font-bold" x-text="analysisResults.unhealthy_percent + '%'"></span> (<span x-text="analysisResults.unhealthy"></span> pohon <strong>Tidak Sehat</strong>).
                        </p>
                    </div>
                </x-card>

                <!-- Metadata Card -->
                <x-card>
                    <div class="space-y-4">
                        <div class="flex justify-between items-start pb-4 border-b border-gray-100">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 leading-tight">{{ $analysis->block_name }}</h3>
                            </div>
                            @if($analysis->unhealthy > 0 || $analysis->infested > 0)
                                <x-badge variant="warning">Butuh Pengendalian</x-badge>
                            @else
                                <x-badge variant="success">Normal</x-badge>
                            @endif
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Total Populasi</span>
                                <span class="text-xl font-extrabold text-gray-900 mt-1 block">{{ number_format($analysis->total) }} <span class="text-xs text-gray-500 font-medium">Pohon</span></span>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Terdampak & Penyakit</span>
                                <span class="text-xl font-extrabold text-rose-600 mt-1 block" x-text="analysisResults.affected_percentage + '%'"></span>
                            </div>
                        </div>

                        @if($analysis->description)
                            <div class="border-t border-gray-50 pt-3">
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Catatan Analisis</span>
                                <p class="text-xs font-semibold text-gray-600 mt-1 leading-relaxed">{{ $analysis->description }}</p>
                            </div>
                        @endif
                    </div>
                </x-card>
            </div>

            <!-- Right Column: Statistics & Distribution (5/12 width) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Statistics Card -->
                <x-card title="Statistik & Distribusi Kelas" subtitle="Rincian tingkat kesehatan sawit sesuai hasil klasifikasi AI">
                    <div class="space-y-5 mt-4">
                        
                        <!-- Multi-Segment Horizontal Progress Bar -->
                        <div class="space-y-1.5">
                            <div class="flex justify-between items-center text-[11px] font-bold text-gray-500">
                                <span>Distribusi Populasi</span>
                                <span>100% Pohon</span>
                            </div>
                            <!-- Styled Multi-Segment Progress Bar -->
                            <div class="h-3 w-full bg-slate-100 rounded-full flex overflow-hidden">
                                <div class="bg-green-600 h-full transition-all duration-500" :style="'width: ' + analysisResults.healthy_percent + '%'" :title="'Sehat: ' + analysisResults.healthy_percent + '%'"></div>
                                <div class="bg-rose-500 h-full transition-all duration-500" :style="'width: ' + analysisResults.infested_percent + '%'" :title="'Terdampak: ' + analysisResults.infested_percent + '%'"></div>
                                <div class="bg-amber-500 h-full transition-all duration-500" :style="'width: ' + analysisResults.unhealthy_percent + '%'" :title="'Tidak Sehat: ' + analysisResults.unhealthy_percent + '%'"></div>
                            </div>
                        </div>

                        <!-- Class stats with metrics and badges -->
                        <div class="space-y-3.5">
                            <!-- Sehat -->
                            <div class="flex items-center justify-between border-b border-gray-50 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <x-badge variant="success" class="!px-2.5 !py-0.5">Sehat</x-badge>
                                    <span class="text-xs font-bold text-gray-500">Kondisi Normal</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-extrabold text-gray-900" x-text="analysisResults.healthy"></span>
                                    <span class="text-xs font-bold text-gray-400 ml-1.5" x-text="analysisResults.healthy_percent + '%'"></span>
                                </div>
                            </div>

                            <!-- Terdampak -->
                            <div class="flex items-center justify-between border-b border-gray-50 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <x-badge variant="danger" class="!px-2.5 !py-0.5">Terdampak</x-badge>
                                    <span class="text-xs font-bold text-gray-500">Serangan Ulat Kantong</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-extrabold text-rose-600" x-text="analysisResults.infested"></span>
                                    <span class="text-xs font-bold text-gray-400 ml-1.5" x-text="analysisResults.infested_percent + '%'"></span>
                                </div>
                            </div>

                            <!-- Tidak Sehat -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <x-badge variant="warning" class="!px-2.5 !py-0.5">Tidak Sehat</x-badge>
                                    <span class="text-xs font-bold text-gray-500">Ganoderma / Non-Hama</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-extrabold text-amber-600" x-text="analysisResults.unhealthy"></span>
                                    <span class="text-xs font-bold text-gray-400 ml-1.5" x-text="analysisResults.unhealthy_percent + '%'"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </x-card>
            </div>
        </div>

        <!-- Prominent Visualizer Section (Full Width Highlight) -->
        <div class="w-full mb-8">
            <x-card title="Visualisasi Deteksi AI" subtitle="Menampilkan citra drone (UAV) yang di-overlay dengan deteksi kesehatan sawit.">
                <!-- Image View -->
                <div class="relative rounded-2xl overflow-hidden bg-slate-950 border border-slate-100 mt-4 flex items-center justify-center group shadow-inner" style="min-height: 500px; max-height: 700px;">
                    @if($analysis->result_image)
                        <img src="{{ route('hasil-analisis.image', ['id' => $analysis->id]) }}" 
                            class="w-full h-full object-contain select-none transition duration-500 max-h-[700px]" alt="Deteksi AI Overlay">
                        
                        <!-- AI Overlay Indicator Badge -->
                        <div class="absolute top-4 right-4 bg-slate-900/80 backdrop-blur-md px-3 py-1.5 rounded-lg border border-slate-700 text-[10px] font-bold text-white flex items-center gap-1.5 pointer-events-none shadow-md">
                            <span class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
                            AI OVERLAY CITRA
                        </div>
                    @else
                        <div class="text-center p-12 text-slate-400">
                            <i data-lucide="image-off" class="h-16 w-16 mx-auto mb-3 text-slate-500"></i>
                            <p class="text-sm font-semibold">Citra overlay tidak tersedia.</p>
                        </div>
                    @endif
                </div>
            </x-card>
        </div>

        <!-- Segmen Hasil Deteksi (Tiles) -->
        @if(!empty($tileImages))
            <x-card title="Proses Deteksi per Segmen (Tiles)" subtitle="Citra orthophoto yang dipotong menjadi ubin/segmen kecil oleh sistem tiler untuk dianalisis oleh AI.">
                <div x-data="{ showAll: false, activeModalImage: null, activeModalTitle: '' }">
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 mt-4">
                        @foreach($tileImages as $index => $tileName)
                            <div class="relative group rounded-xl overflow-hidden border border-gray-100 bg-slate-50 transition duration-300 hover:shadow-md hover:border-gray-200 cursor-zoom-in"
                                 x-show="showAll || {{ $index }} < 10"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 @click="activeModalImage = '{{ route('hasil-analisis.tile-image', ['id' => $analysis->id, 'filename' => $tileName]) }}'; activeModalTitle = '{{ $tileName }}'">
                                
                                <div class="aspect-square w-full overflow-hidden bg-slate-900 flex items-center justify-center relative">
                                    <img src="{{ route('hasil-analisis.tile-image', ['id' => $analysis->id, 'filename' => $tileName]) }}" 
                                         class="w-full h-full object-cover transition duration-300 group-hover:scale-105" 
                                         alt="Segmen {{ $index + 1 }}" 
                                         loading="lazy">
                                    
                                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-2.5">
                                        <span class="text-[9px] font-bold text-white bg-slate-900/80 px-2 py-1 rounded-md border border-slate-700">
                                            Segmen #{{ $index + 1 }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-2.5 bg-white text-center border-t border-gray-50">
                                    <span class="text-[10px] font-semibold text-gray-500 block truncate">{{ $tileName }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if(count($tileImages) > 10)
                        <div class="mt-6 flex justify-center">
                            <button type="button" 
                                    @click="showAll = !showAll"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-slate-50 text-xs font-bold text-gray-700 transition duration-300 shadow-sm">
                                <span x-text="showAll ? 'Tampilkan Lebih Sedikit' : 'Lihat Semua ({{ count($tileImages) }} Segmen)'"></span>
                                <svg x-show="!showAll" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                <svg x-show="showAll" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                            </button>
                        </div>
                    @endif

                    <!-- Lightbox Modal -->
                    <template x-teleport="body">
                        <div x-show="activeModalImage" 
                             class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 sm:p-6"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             @keydown.escape.window="activeModalImage = null"
                             style="display: none;">
                            
                            <!-- Backdrop Click -->
                            <div class="absolute inset-0 cursor-zoom-out" @click="activeModalImage = null"></div>

                            <!-- Modal Box -->
                            <div class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-800 max-w-3xl w-full overflow-hidden flex flex-col max-h-[90vh]"
                                 x-show="activeModalImage"
                                 x-transition:enter="transition ease-out duration-350"
                                 x-transition:enter-start="opacity-0 transform scale-95 translate-y-4"
                                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-250"
                                 x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 transform scale-95 translate-y-4">
                                
                                <!-- Header -->
                                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-900 dark:text-white" x-text="activeModalTitle"></h3>
                                        <p class="text-[10px] font-semibold text-slate-500 mt-0.5">Detail Citra Segmen Deteksi AI</p>
                                    </div>
                                    <button type="button" 
                                             @click="activeModalImage = null"
                                             class="p-1.5 rounded-lg text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition duration-200">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Image Body -->
                                <div class="flex-1 bg-slate-950 p-2 flex items-center justify-center overflow-auto min-h-0">
                                    <img :src="activeModalImage" 
                                         class="max-w-full max-h-[70vh] object-contain select-none rounded-lg" 
                                         alt="Preview Segmen">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </x-card>
        @endif

    </div>
</x-layouts.app>
