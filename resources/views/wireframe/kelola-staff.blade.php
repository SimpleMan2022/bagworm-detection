<x-wireframe.layout>
    <x-slot:title>Kelola Staff Wireframe</x-slot:title>

    <div class="space-y-6" x-data="{ modalOpen: false, modalType: 'tambah' }">
        
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 pb-4 bg-white p-6 rounded-2xl shadow-sm">
            <div class="space-y-2">
                <h2 class="text-xl font-bold text-gray-900">Kelola Staff Lapangan</h2>
                <div class="wf-line-placeholder w-80"></div>
            </div>
            <!-- Add Staff Button Representation -->
            <button @click="modalOpen = true; modalType = 'tambah'" class="h-10 px-4 bg-gray-800 text-white rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-gray-700 transition">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Tambah Staff Baru
            </button>
        </div>

        <!-- Main Content and Annotation Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Side: Table & Directory Mock (8 cols) -->
            <div class="lg:col-span-8 space-y-4">
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <div class="flex justify-between items-center border-b border-gray-150 pb-3">
                        <div class="space-y-1">
                            <h3 class="text-sm font-bold text-gray-900">Daftar Akun Staff</h3>
                            <div class="wf-line-placeholder w-40"></div>
                        </div>
                        <div class="h-6 w-20 bg-gray-200 rounded-full"></div>
                    </div>

                    <!-- Wireframe Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs font-bold">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-gray-400">
                                    <th class="p-3">Nama</th>
                                    <th class="p-3">Email</th>
                                    <th class="p-3">Tanggal Terdaftar</th>
                                    <th class="p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-gray-600">
                                <tr>
                                    <td class="p-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold">AS</div>
                                            <div>
                                                <div class="text-gray-900">Ahmad Staff</div>
                                                <div class="wf-line-placeholder-sm w-16 mt-1"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3">ahmad@palmvision.com</td>
                                    <td class="p-3">18 Jun 2026, 10:15</td>
                                    <td class="p-3">
                                        <div class="flex gap-1.5">
                                            <button @click="modalOpen = true; modalType = 'edit'" class="h-7 px-2.5 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-lg text-[10px]">Edit</button>
                                            <button class="h-7 px-2.5 bg-white text-red-600 hover:bg-red-50 border border-red-200 rounded-lg text-[10px]">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold">BS</div>
                                            <div>
                                                <div class="text-gray-900">Budi Staff</div>
                                                <div class="wf-line-placeholder-sm w-12 mt-1"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3">budi@palmvision.com</td>
                                    <td class="p-3">17 Jun 2026, 14:30</td>
                                    <td class="p-3">
                                        <div class="flex gap-1.5">
                                            <button @click="modalOpen = true; modalType = 'edit'" class="h-7 px-2.5 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-lg text-[10px]">Edit</button>
                                            <button class="h-7 px-2.5 bg-white text-red-600 hover:bg-red-50 border border-red-200 rounded-lg text-[10px]">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-[10px] font-bold">CS</div>
                                            <div>
                                                <div class="text-gray-900">Chandra Staff</div>
                                                <div class="wf-line-placeholder-sm w-20 mt-1"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3">chandra@palmvision.com</td>
                                    <td class="p-3">15 Jun 2026, 09:00</td>
                                    <td class="p-3">
                                        <div class="flex gap-1.5">
                                            <button @click="modalOpen = true; modalType = 'edit'" class="h-7 px-2.5 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-lg text-[10px]">Edit</button>
                                            <button class="h-7 px-2.5 bg-white text-red-600 hover:bg-red-50 border border-red-200 rounded-lg text-[10px]">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Side: Annotations (4 cols) -->
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <div class="border-b border-gray-150 pb-2">
                        <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            <i data-lucide="info" class="h-4.5 w-4.5 text-gray-500"></i>
                            Spesifikasi Fitur CRUD
                        </h3>
                        <div class="wf-line-placeholder w-32 mt-1.5"></div>
                    </div>

                    <ul class="space-y-3.5 text-xs text-gray-600 font-bold">
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">1</div>
                            <div>
                                <span class="text-gray-900 block font-black">Restriksi Role</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Hanya dapat diakses oleh user dengan role <code>kepala_divisi</code>. Role lain akan mendapatkan response 403 Forbidden.</p>
                            </div>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">2</div>
                            <div>
                                <span class="text-gray-900 block font-black">Form Registrasi & Edit</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Memvalidasi input Nama Lengkap, Alamat Email (wajib unik), Kata Sandi (wajib diulang), dan default role diset otomatis ke <code>staff</code>.</p>
                            </div>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">3</div>
                            <div>
                                <span class="text-gray-900 block font-black">Reset Sandi Opsional</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Ketika mengedit akun staff, kolom password diperbolehkan kosong jika tidak ada rencana perubahan sandi.</p>
                            </div>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">4</div>
                            <div>
                                <span class="text-gray-900 block font-black">Konfirmasi Penghapusan</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Aksi hapus memicu alert konfirmasi browser sebelum memproses request DELETE ke server.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Wireframe Form Modal (Alpine.js controlled) -->
        <div x-show="modalOpen" class="fixed inset-0 z-50 bg-gray-900/40 flex items-center justify-center p-4" style="display: none;">
            <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-gray-200 space-y-4" @click.away="modalOpen = false">
                
                <!-- Modal Title -->
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <h3 class="text-sm font-black text-gray-900">
                        [ Form: <span x-text="modalType === 'tambah' ? 'Tambah Staff Baru' : 'Edit Staff Lapangan'"></span> ]
                    </h3>
                    <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-600">
                        <i data-lucide="x" class="h-4.5 w-4.5"></i>
                    </button>
                </div>

                <!-- Form Fields Placeholder -->
                <div class="space-y-3">
                    <div>
                        <span class="text-[10px] font-black text-gray-400 uppercase">Nama Lengkap</span>
                        <div class="w-full rounded-lg border border-gray-200 py-2.5 px-3 bg-gray-50 text-[10px] text-gray-400 font-bold mt-1">
                            [ Input: Nama ]
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-black text-gray-400 uppercase">Alamat Email</span>
                        <div class="w-full rounded-lg border border-gray-200 py-2.5 px-3 bg-gray-50 text-[10px] text-gray-400 font-bold mt-1">
                            [ Input: Email ]
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-black text-gray-400 uppercase" x-text="modalType === 'tambah' ? 'Kata Sandi' : 'Kata Sandi Baru (Opsional)'"></span>
                        <div class="w-full rounded-lg border border-gray-200 py-2.5 px-3 bg-gray-50 text-[10px] text-gray-400 font-bold mt-1">
                            [ Input: Password ]
                        </div>
                    </div>
                    <div x-show="modalType === 'tambah'">
                        <span class="text-[10px] font-black text-gray-400 uppercase">Konfirmasi Kata Sandi</span>
                        <div class="w-full rounded-lg border border-gray-200 py-2.5 px-3 bg-gray-50 text-[10px] text-gray-400 font-bold mt-1">
                            [ Input: Konfirmasi Password ]
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex justify-end gap-2 border-t border-gray-100 pt-3">
                    <button @click="modalOpen = false" class="px-3.5 py-2 border border-gray-200 rounded-lg text-[10px] font-bold hover:bg-gray-50">Batal</button>
                    <button @click="modalOpen = false" class="px-3.5 py-2 bg-gray-800 text-white rounded-lg text-[10px] font-bold hover:bg-gray-700">Simpan Akun</button>
                </div>

            </div>
        </div>

    </div>
</x-wireframe.layout>
