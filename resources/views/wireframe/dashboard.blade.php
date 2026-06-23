<x-wireframe.layout>
    <x-slot:title>Dashboard Wireframe</x-slot:title>

    <div class="space-y-6">
        
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 pb-4 bg-white p-6 rounded-2xl shadow-sm">
            <div class="space-y-2">
                <h2 class="text-xl font-bold text-gray-900">Dashboard</h2>
                <div class="wf-line-placeholder w-64"></div>
            </div>
            <div class="h-10 w-32 bg-gray-300 rounded-xl"></div>
        </div>

        <!-- 5 Stats Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            
            <!-- Card 1 -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Total Analisis</span>
                        <div class="wf-line-placeholder w-12"></div>
                    </div>
                    <div class="h-9 w-9 bg-gray-200 rounded-lg"></div>
                </div>
                <div class="wf-line-placeholder-sm w-20"></div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Total Pohon</span>
                        <div class="wf-line-placeholder w-16"></div>
                    </div>
                    <div class="h-9 w-9 bg-gray-200 rounded-lg"></div>
                </div>
                <div class="wf-line-placeholder-sm w-24"></div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Pohon Sehat</span>
                        <div class="wf-line-placeholder w-10"></div>
                    </div>
                    <div class="h-9 w-9 bg-gray-200 rounded-lg"></div>
                </div>
                <div class="wf-line-placeholder-sm w-20"></div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Pohon Terdampak</span>
                        <div class="wf-line-placeholder w-14"></div>
                    </div>
                    <div class="h-9 w-9 bg-gray-200 rounded-lg"></div>
                </div>
                <div class="wf-line-placeholder-sm w-16"></div>
            </div>

            <!-- Card 5 -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Pohon Tidak Sehat</span>
                        <div class="wf-line-placeholder w-12"></div>
                    </div>
                    <div class="h-9 w-9 bg-gray-200 rounded-lg"></div>
                </div>
                <div class="wf-line-placeholder-sm w-20"></div>
            </div>

        </div>

        <!-- Charts Layout Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Side: Line Graph Placeholder (2/3 width) -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex justify-between items-center border-b border-gray-150 pb-3">
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-gray-900">Kecenderungan Kesehatan Tanaman</h3>
                        <div class="wf-line-placeholder w-48"></div>
                    </div>
                    <div class="h-6 w-20 bg-gray-200 rounded-full"></div>
                </div>

                <!-- Wireframe Graph area -->
                <div class="relative h-60 bg-gray-50 rounded-xl flex items-center justify-center overflow-hidden border border-gray-200">
                    <!-- Subtle grid lines -->
                    <div class="absolute inset-0 flex flex-col justify-between p-6 opacity-40">
                        <div class="border-b border-gray-300 w-full"></div>
                        <div class="border-b border-gray-300 w-full"></div>
                        <div class="border-b border-gray-300 w-full"></div>
                        <div class="border-b border-gray-300 w-full"></div>
                    </div>
                    <!-- Wireframe graph line -->
                    <svg class="absolute inset-0 w-full h-full p-6" viewBox="0 0 500 150" preserveAspectRatio="none">
                        <path d="M 0 110 L 100 80 L 200 95 L 300 60 L 400 70 L 500 30" fill="none" stroke="#9CA3AF" stroke-width="2.5" />
                        <circle cx="0" cy="110" r="5" fill="#9CA3AF" />
                        <circle cx="100" cy="80" r="5" fill="#9CA3AF" />
                        <circle cx="200" cy="95" r="5" fill="#9CA3AF" />
                        <circle cx="300" cy="60" r="5" fill="#9CA3AF" />
                        <circle cx="400" cy="70" r="5" fill="#9CA3AF" />
                        <circle cx="500" cy="30" r="5" fill="#9CA3AF" />
                    </svg>
                    
                    <span class="text-xs font-bold text-gray-400 z-10 bg-white/95 px-4 py-2 rounded-xl border border-gray-200 shadow-sm">[ Grafik Tren Line ]</span>
                </div>
            </div>

            <!-- Right Side: Donut Chart Placeholder (1/3 width) -->
            <div class="lg:col-span-1 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex justify-between items-center border-b border-gray-150 pb-3">
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-gray-900">Distribusi Kelas</h3>
                        <div class="wf-line-placeholder w-32"></div>
                    </div>
                </div>

                <div class="flex flex-col items-center justify-center py-2 space-y-6">
                    <!-- Donut representation -->
                    <div class="h-32 w-32 rounded-full border-[10px] border-gray-200 flex items-center justify-center relative bg-gray-50">
                        <div class="h-14 w-14 rounded-full bg-white flex items-center justify-center"></div>
                    </div>

                    <!-- Legend list -->
                    <div class="w-full space-y-3 text-xs font-bold text-gray-500">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-1.5">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 bg-gray-300 rounded"></span>
                                <span>Sehat</span>
                            </div>
                            <div class="wf-line-placeholder w-8"></div>
                        </div>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-1.5">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 bg-gray-400 rounded"></span>
                                <span>Terdampak</span>
                            </div>
                            <div class="wf-line-placeholder w-8"></div>
                        </div>
                        <div class="flex items-center justify-between pb-0.5">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 bg-gray-500 rounded"></span>
                                <span>Tidak Sehat</span>
                            </div>
                            <div class="wf-line-placeholder w-8"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Recent Analyses Table Section -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-gray-900">Analisis Terbaru</h3>
                    <div class="wf-line-placeholder w-56"></div>
                </div>
                <div class="h-6 w-16 bg-gray-200 rounded-full"></div>
            </div>

            <!-- Table mock layout -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs font-bold">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-400">
                            <th class="p-3">Nama Blok</th>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Status Dominan</th>
                            <th class="p-3">Persentase Kesehatan</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-600">
                        <tr>
                            <td class="p-3">
                                <div class="wf-line-placeholder w-20"></div>
                            </td>
                            <td class="p-3">
                                <div class="wf-line-placeholder-sm w-16"></div>
                            </td>
                            <td class="p-3">
                                <div class="h-5 w-16 bg-gray-200 rounded-full"></div>
                            </td>
                            <td class="p-3">
                                <div class="wf-line-placeholder w-12"></div>
                            </td>
                            <td class="p-3">
                                <div class="h-5 w-10 bg-gray-300 rounded-md"></div>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-3">
                                <div class="wf-line-placeholder w-16"></div>
                            </td>
                            <td class="p-3">
                                <div class="wf-line-placeholder-sm w-16"></div>
                            </td>
                            <td class="p-3">
                                <div class="h-5 w-16 bg-gray-200 rounded-full"></div>
                            </td>
                            <td class="p-3">
                                <div class="wf-line-placeholder w-12"></div>
                            </td>
                            <td class="p-3">
                                <div class="h-5 w-10 bg-gray-300 rounded-md"></div>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-3">
                                <div class="wf-line-placeholder w-24"></div>
                            </td>
                            <td class="p-3">
                                <div class="wf-line-placeholder-sm w-16"></div>
                            </td>
                            <td class="p-3">
                                <div class="h-5 w-16 bg-gray-200 rounded-full"></div>
                            </td>
                            <td class="p-3">
                                <div class="wf-line-placeholder w-12"></div>
                            </td>
                            <td class="p-3">
                                <div class="h-5 w-10 bg-gray-300 rounded-md"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-wireframe.layout>
