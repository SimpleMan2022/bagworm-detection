<x-wireframe.layout>
    <x-slot:title>Riwayat Analisis Wireframe</x-slot:title>

    <div class="space-y-6">
        
        <!-- Title Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 pb-4 bg-white p-6 rounded-2xl shadow-sm">
            <div class="space-y-2">
                <h2 class="text-xl font-bold text-gray-900">Riwayat Analisis</h2>
                <div class="wf-line-placeholder w-72"></div>
            </div>
            <div class="h-10 w-32 bg-gray-300 rounded-xl"></div>
        </div>

        <!-- Filter and Search Bar Card -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                
                <!-- Search input representation -->
                <div class="relative w-full md:max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i data-lucide="search" class="h-4.5 w-4.5"></i>
                    </span>
                    <input type="text" disabled placeholder="[ Cari berdasarkan nama blok atau tanggal... ]" 
                        class="w-full rounded-full border border-gray-200 py-2.5 pl-10 pr-4 text-xs font-bold text-gray-400 bg-gray-50">
                </div>

                <!-- Dropdown Status Filter representation -->
                <div class="flex flex-wrap w-full md:w-auto items-center gap-3">
                    <div class="w-full sm:w-48">
                        <div class="w-full rounded-full border border-gray-200 py-2.5 px-4 text-xs font-bold text-gray-400 bg-gray-50 flex items-center justify-between">
                            <span>[ Semua Status ]</span>
                            <div class="h-2 w-2 bg-gray-400 rounded-full"></div>
                        </div>
                    </div>
                    
                    <button disabled class="w-full sm:w-auto px-4 py-2.5 border border-gray-200 rounded-full bg-gray-50 text-xs font-bold text-gray-400 flex items-center justify-center gap-1.5">
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Data Table Section -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs font-bold">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-400">
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Nama Blok</th>
                            <th class="p-3">Status Kesehatan</th>
                            <th class="p-3">Persentase Kesehatan</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-600">
                        <tr>
                            <td class="p-3"><div class="wf-line-placeholder-sm w-16"></div></td>
                            <td class="p-3"><div class="wf-line-placeholder w-20"></div></td>
                            <td class="p-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td>
                            <td class="p-3"><div class="wf-line-placeholder w-12"></div></td>
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div class="h-6 w-12 bg-gray-200 rounded-md"></div>
                                    <div class="h-6 w-16 bg-gray-100 rounded-md"></div>
                                    <div class="h-6 w-10 bg-gray-100 rounded-md"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-3"><div class="wf-line-placeholder-sm w-16"></div></td>
                            <td class="p-3"><div class="wf-line-placeholder w-16"></div></td>
                            <td class="p-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td>
                            <td class="p-3"><div class="wf-line-placeholder w-12"></div></td>
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div class="h-6 w-12 bg-gray-200 rounded-md"></div>
                                    <div class="h-6 w-16 bg-gray-100 rounded-md"></div>
                                    <div class="h-6 w-10 bg-gray-100 rounded-md"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-3"><div class="wf-line-placeholder-sm w-16"></div></td>
                            <td class="p-3"><div class="wf-line-placeholder w-24"></div></td>
                            <td class="p-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td>
                            <td class="p-3"><div class="wf-line-placeholder w-12"></div></td>
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div class="h-6 w-12 bg-gray-200 rounded-md"></div>
                                    <div class="h-6 w-16 bg-gray-100 rounded-md"></div>
                                    <div class="h-6 w-10 bg-gray-100 rounded-md"></div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Controls representation -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gray-100 pt-6">
                <!-- Summary info placeholder -->
                <div class="wf-line-placeholder w-32"></div>

                <!-- Navigation link boxes -->
                <div class="flex items-center gap-1.5">
                    <div class="h-8 w-8 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="chevron-left" class="h-3.5 w-3.5 text-gray-400"></i>
                    </div>
                    <div class="h-8 w-8 bg-gray-800 text-white rounded-lg flex items-center justify-center text-[10px] font-bold">1</div>
                    <div class="h-8 w-8 bg-gray-100 rounded-lg flex items-center justify-center text-[10px] font-bold text-gray-500">2</div>
                    <div class="h-8 w-8 bg-gray-100 rounded-lg flex items-center justify-center text-[10px] font-bold text-gray-500">3</div>
                    <div class="h-8 w-8 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-gray-500"></i>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-wireframe.layout>
