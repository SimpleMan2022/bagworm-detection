<x-wireframe.layout>
    <x-slot:title>Hasil Analisis Wireframe</x-slot:title>

    <div class="space-y-6">
        
        <!-- Header & Action Buttons -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 pb-4 bg-white p-6 rounded-2xl shadow-sm">
            <div class="flex items-center gap-3">
                <a href="/wireframe/dashboard" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 rounded-full text-xs font-bold transition">
                    &larr; Kembali
                </a>
                <div class="space-y-2">
                    <h2 class="text-xl font-bold text-gray-900">Hasil Analisis</h2>
                    <div class="wf-line-placeholder w-40"></div>
                </div>
            </div>
            <div class="flex gap-2">
                <div class="h-9 w-20 bg-gray-200 rounded-full"></div>
                <div class="h-9 w-24 bg-gray-300 rounded-full"></div>
            </div>
        </div>

        <!-- Prominent Visualizer Section (Full Width Highlight) -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
            <div class="space-y-1">
                <h3 class="text-sm font-bold text-gray-900">Visualisasi Deteksi AI</h3>
                <div class="wf-line-placeholder w-64"></div>
            </div>

            <!-- Big Map/Overlay Placeholder (Figma Wireframe style: Solid gray with X lines) -->
            <div class="relative rounded-2xl wf-image-placeholder flex items-center justify-center overflow-hidden" style="height: 400px;">
                <!-- Overlay badge wireframe -->
                <div class="absolute top-4 right-4 h-6 w-20 bg-gray-900/90 rounded-full flex items-center justify-center"></div>
                <!-- Box label centered -->
                <div class="text-center z-10 bg-white/95 px-6 py-4 rounded-xl max-w-sm shadow-sm border border-gray-150">
                    <div class="h-8 w-8 bg-gray-300 rounded-lg mx-auto mb-2 flex items-center justify-center">
                        <i data-lucide="map" class="h-4 w-4 text-gray-600"></i>
                    </div>
                    <div class="wf-line-placeholder w-32 mx-auto mb-1.5"></div>
                    <div class="wf-line-placeholder-sm w-48 mx-auto"></div>
                </div>
            </div>
        </div>

        <!-- Segmen Hasil Deteksi (Tiles) -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
            <div class="space-y-1">
                <h3 class="text-sm font-bold text-gray-900">Proses Deteksi per Segmen (Tiles)</h3>
                <div class="wf-line-placeholder w-80"></div>
            </div>

            <!-- Grid of 5 Figma Tiles -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                <div class="rounded-xl overflow-hidden bg-white border border-gray-200 p-2 space-y-2">
                    <div class="aspect-square w-full wf-image-placeholder"></div>
                    <div class="wf-line-placeholder-sm w-12 mx-auto"></div>
                </div>
                <div class="rounded-xl overflow-hidden bg-white border border-gray-200 p-2 space-y-2">
                    <div class="aspect-square w-full wf-image-placeholder"></div>
                    <div class="wf-line-placeholder-sm w-14 mx-auto"></div>
                </div>
                <div class="rounded-xl overflow-hidden bg-white border border-gray-200 p-2 space-y-2">
                    <div class="aspect-square w-full wf-image-placeholder"></div>
                    <div class="wf-line-placeholder-sm w-16 mx-auto"></div>
                </div>
                <div class="rounded-xl overflow-hidden bg-white border border-gray-200 p-2 space-y-2">
                    <div class="aspect-square w-full wf-image-placeholder"></div>
                    <div class="wf-line-placeholder-sm w-10 mx-auto"></div>
                </div>
                <div class="rounded-xl overflow-hidden bg-white border border-gray-200 p-2 space-y-2">
                    <div class="aspect-square w-full wf-image-placeholder"></div>
                    <div class="wf-line-placeholder-sm w-12 mx-auto"></div>
                </div>
            </div>
            
            <div class="mt-4 flex justify-center">
                <div class="h-8 w-36 bg-gray-200 rounded-full"></div>
            </div>
        </div>

        <!-- 2 Column Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Column: AI Summary & Block Metadata -->
            <div class="lg:col-span-7 space-y-6">
                <!-- AI Summary Card -->
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <div class="flex items-center gap-2 border-b border-gray-100 pb-2">
                        <div class="h-5 w-5 bg-gray-200 rounded"></div>
                        <h4 class="text-xs font-bold text-gray-900">Ringkasan AI Agronomis</h4>
                    </div>
                    
                    <!-- Content Lines representation -->
                    <div class="space-y-2.5">
                        <div class="wf-line-placeholder w-full"></div>
                        <div class="wf-line-placeholder w-11/12"></div>
                        <div class="wf-line-placeholder w-10/12"></div>
                    </div>
                </div>

                <!-- Metadata Card -->
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-5">
                    <div class="flex justify-between items-start border-b border-gray-100 pb-3">
                        <div class="space-y-1">
                            <h3 class="text-sm font-bold text-gray-900">Detail Blok</h3>
                            <div class="wf-line-placeholder w-20"></div>
                        </div>
                        <div class="h-6 w-16 bg-gray-200 rounded-full"></div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <span class="text-[9px] font-bold text-gray-400 block uppercase">Total Pohon</span>
                            <div class="wf-line-placeholder w-16"></div>
                        </div>
                        <div class="space-y-1.5">
                            <span class="text-[9px] font-bold text-gray-400 block uppercase">Persentase Terdampak</span>
                            <div class="wf-line-placeholder w-12"></div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-3 space-y-2">
                        <span class="text-[9px] font-bold text-gray-400 block uppercase">Catatan</span>
                        <div class="space-y-1.5">
                            <div class="wf-line-placeholder w-full"></div>
                            <div class="wf-line-placeholder w-3/4"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Statistics & Distribution -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Statistics Card -->
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-5">
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-gray-900">Statistik & Distribusi Kelas</h3>
                        <div class="wf-line-placeholder w-40"></div>
                    </div>

                    <!-- Progress Bar Representation -->
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-[10px] text-gray-400 font-bold">
                            <span>Penyebaran Populasi</span>
                            <div class="wf-line-placeholder w-8"></div>
                        </div>
                        <!-- Mock multi segment progress bar (Figma style) -->
                        <div class="h-3 w-full bg-gray-100 rounded-full flex overflow-hidden">
                            <div class="bg-gray-300 h-full border-r border-white" style="width: 70%;"></div>
                            <div class="bg-gray-400 h-full border-r border-white" style="width: 20%;"></div>
                            <div class="bg-gray-500 h-full" style="width: 10%;"></div>
                        </div>
                    </div>

                    <!-- Details of health classifications -->
                    <div class="space-y-3 pt-2">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 bg-gray-300 rounded"></span>
                                <span class="text-xs font-bold text-gray-600">Sehat</span>
                            </div>
                            <div class="wf-line-placeholder w-12"></div>
                        </div>

                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 bg-gray-400 rounded"></span>
                                <span class="text-xs font-bold text-gray-600">Terdampak</span>
                            </div>
                            <div class="wf-line-placeholder w-12"></div>
                        </div>

                        <div class="flex items-center justify-between pb-0.5">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 bg-gray-500 rounded"></span>
                                <span class="text-xs font-bold text-gray-600">Tidak Sehat</span>
                            </div>
                            <div class="wf-line-placeholder w-12"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-wireframe.layout>
