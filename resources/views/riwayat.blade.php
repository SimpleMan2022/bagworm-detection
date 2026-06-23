<x-layouts.app>
    <x-slot:title>Riwayat Analisis</x-slot:title>

    <div class="space-y-6" x-data="{
        searchQuery: '',
        statusFilter: 'all',
        currentPage: 1,
        itemsPerPage: 5,
        // Dynamic data list
        historyItems: [
            @if(isset($analyses) && count($analyses) > 0)
                @foreach($analyses as $item)
                    {
                        id: {{ $item->id }},
                        tanggal: '{{ $item->created_at->format('d M Y') }}',
                        blok: '{{ addslashes($item->block_name) }}',
                        status: '{{ $item->health_percentage >= 90 ? 'sehat' : ($item->infested > 0 ? 'terdampak' : 'tidak_sehat') }}',
                        label: '{{ $item->health_percentage >= 90 ? 'Sehat' : ($item->infested > 0 ? 'Terdampak (Ulat Kantong)' : 'Tidak Sehat (Ganoderma)') }}',
                        healthPercent: '{{ number_format($item->health_percentage, 2) }}%',
                        healthVal: {{ $item->health_percentage }},
                        badge: '{{ $item->health_percentage >= 90 ? 'success' : ($item->infested > 0 ? 'warning' : 'danger') }}'
                    },
                @endforeach
            @endif
        ],
        // Reset filters
        resetFilters() {
            this.searchQuery = '';
            this.statusFilter = 'all';
            this.currentPage = 1;
        },
        // Filtered list
        get filteredItems() {
            return this.historyItems.filter(item => {
                const matchesSearch = item.blok.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                     item.tanggal.toLowerCase().includes(this.searchQuery.toLowerCase());
                const matchesStatus = this.statusFilter === 'all' || item.status === this.statusFilter;
                return matchesSearch && matchesStatus;
            });
        },
        // Paginated items
        get paginatedItems() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            return this.filteredItems.slice(start, start + this.itemsPerPage);
        },
        // Total pages
        get totalPages() {
            return Math.ceil(this.filteredItems.length / this.itemsPerPage) || 1;
        }
    }">

        <!-- Title Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Riwayat Analisis</h2>
                <p class="text-sm font-medium text-gray-500 mt-0.5">Daftar rekaman deteksi kesehatan kelapa sawit yang pernah dilakukan.</p>
            </div>
            @if(auth()->user()->role === 'staff')
            <x-button variant="primary" icon="scan-eye" href="/analisis-baru">
                Analisis Baru
            </x-button>
            @endif
        </div>

        <!-- Filter and Search Bar Card -->
        <x-card class="shadow-sm">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <!-- Search input -->
                <div class="relative w-full md:max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i data-lucide="search" class="h-4.5 w-4.5"></i>
                    </span>
                    <input type="text" x-model="searchQuery" @input="currentPage = 1" placeholder="Cari berdasarkan nama blok atau tanggal..." 
                        class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-600 transition duration-200">
                </div>

                <!-- Dropdown Status Filter -->
                <div class="flex flex-wrap w-full md:w-auto items-center gap-3">
                    <div class="w-full sm:w-48">
                        <select x-model="statusFilter" @change="currentPage = 1" 
                            class="w-full rounded-xl border border-gray-200 py-2.5 px-3.5 text-sm font-semibold text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-600 transition duration-200">
                            <option value="all">Semua Status</option>
                            <option value="sehat">Sehat</option>
                            <option value="terdampak">Terdampak (Ulat)</option>
                            <option value="tidak_sehat">Tidak Sehat (Ganoderma)</option>
                        </select>
                    </div>
                    
                    <x-button variant="outline" class="!py-2.5 w-full sm:w-auto text-xs" icon="rotate-ccw" @click="resetFilters()">
                        Reset Filter
                    </x-button>
                </div>
            </div>
        </x-card>

        <!-- Data Table & Empty State Wrapper -->
        <div class="space-y-4">
            
            <!-- Table View -->
            <div x-show="filteredItems.length > 0">
                <x-table :headers="['Tanggal', 'Nama Blok', 'Status Kesehatan', 'Persentase Kesehatan', 'Aksi']">
                    <template x-for="item in paginatedItems" :key="item.id">
                        <tr class="hover:bg-slate-50/40 transition-colors">
                            <td class="px-6 py-4.5 font-semibold text-xs text-gray-500" x-text="item.tanggal"></td>
                            <td class="px-6 py-4.5 font-bold text-sm text-gray-900" x-text="item.blok"></td>
                            <td class="px-6 py-4.5">
                                <template x-if="item.badge === 'success'">
                                    <x-badge variant="success" x-text="item.label"></x-badge>
                                </template>
                                <template x-if="item.badge === 'warning'">
                                    <x-badge variant="warning" x-text="item.label"></x-badge>
                                </template>
                                <template x-if="item.badge === 'danger'">
                                    <x-badge variant="danger" x-text="item.label"></x-badge>
                                </template>
                            </td>
                            <td class="px-6 py-4.5">
                                <span class="text-sm font-bold" 
                                    :class="item.healthVal >= 85 ? 'text-green-600' : (item.healthVal >= 70 ? 'text-amber-600' : 'text-rose-600')"
                                    x-text="item.healthPercent">
                                </span>
                            </td>
                            <td class="px-6 py-4.5">
                                <div class="flex items-center gap-2">
                                    <x-button variant="outline" class="!py-1.5 !px-3 text-xs" icon="eye" href="#" x-bind:href="'/hasil-analisis/' + item.id">
                                        Detail
                                    </x-button>
                                    <x-button variant="text" class="!py-1.5 !px-3 text-xs text-green-600 hover:text-green-700" icon="download" href="#" x-bind:href="'/hasil-analisis/' + item.id + '/geojson'" x-bind:download="item.blok + '_detection.geojson'">
                                        Download
                                    </x-button>
                                    @if(auth()->user()->role === 'kepala_divisi')
                                    <form x-bind:action="'/analisis/' + item.id" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus analisis ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 shadow-sm hover:bg-red-50 hover:text-red-700 transition active:scale-95">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </template>
                </x-table>
            </div>

            <!-- Empty State View (Alpine.js controlled) -->
            <div x-show="filteredItems.length === 0" 
                x-transition
                class="bg-white border border-gray-100 rounded-2xl p-16 text-center shadow-sm shadow-slate-100/40" 
                style="display: none;">
                <div class="max-w-sm mx-auto space-y-5">
                    <div class="inline-flex p-4 bg-slate-50 border border-slate-100 rounded-2xl text-gray-400">
                        <i data-lucide="folder-search" class="h-8 w-8"></i>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-bold text-gray-900">Riwayat Analisis Kosong</h3>
                        <p class="text-xs text-gray-400 font-semibold leading-relaxed">Tidak ditemukan data analisis yang cocok dengan kata kunci pencarian atau filter status Anda saat ini.</p>
                    </div>
                    <x-button variant="secondary" class="text-xs" icon="rotate-ccw" @click="resetFilters()">
                        Bersihkan Pencarian
                    </x-button>
                </div>
            </div>

        </div>

        <!-- Pagination Controls -->
        <div x-show="filteredItems.length > 0" class="flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gray-100 pt-6">
            <!-- Summary Info -->
            <p class="text-xs font-semibold text-gray-400">
                Menampilkan <span class="text-gray-700" x-text="Math.min(filteredItems.length, (currentPage - 1) * itemsPerPage + 1)"></span> 
                sampai <span class="text-gray-700" x-text="Math.min(filteredItems.length, currentPage * itemsPerPage)"></span> 
                dari <span class="text-gray-700" x-text="filteredItems.length"></span> baris data
            </p>

            <!-- Navigation Links -->
            <div class="flex items-center gap-1.5">
                <button type="button" 
                        @click="currentPage = Math.max(1, currentPage - 1)" 
                        :disabled="currentPage === 1"
                        class="p-2 border border-gray-200 rounded-xl text-gray-500 hover:bg-slate-50 transition active:scale-95 disabled:opacity-50 disabled:pointer-events-none">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                </button>
                
                <template x-for="page in totalPages" :key="page">
                    <button type="button" 
                            @click="currentPage = page" 
                            class="h-9 w-9 rounded-xl text-xs font-bold transition flex items-center justify-center border"
                            :class="currentPage === page ? 'bg-green-600 border-transparent text-white shadow-sm' : 'bg-white border-gray-200 text-gray-700 hover:bg-slate-50'"
                            x-text="page">
                    </button>
                </template>

                <button type="button" 
                        @click="currentPage = Math.min(totalPages, currentPage + 1)" 
                        :disabled="currentPage === totalPages"
                        class="p-2 border border-gray-200 rounded-xl text-gray-500 hover:bg-slate-50 transition active:scale-95 disabled:opacity-50 disabled:pointer-events-none">
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </button>
            </div>
        </div>

    </div>
</x-layouts.app>
