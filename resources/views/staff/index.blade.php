<x-layouts.app>
    <x-slot:title>Kelola Staff Lapangan</x-slot:title>

    <div class="space-y-6">
        
        <!-- Title Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Kelola Staff Lapangan</h2>
                <p class="text-sm font-medium text-gray-500 mt-0.5">Daftar pengguna dengan hak akses Staff Lapangan yang terdaftar dalam sistem.</p>
            </div>
            <x-button variant="primary" icon="plus" href="{{ route('staff.create') }}">
                Tambah Staff Baru
            </x-button>
        </div>

        <!-- Success/Error Alert -->
        @if(session('success'))
            <x-alert type="success" title="Berhasil" dismissible="true">
                {{ session('success') }}
            </x-alert>
        @endif

        @if(session('error'))
            <x-alert type="danger" title="Error" dismissible="true">
                {{ session('error') }}
            </x-alert>
        @endif

        <!-- Staff List Section -->
        <div class="space-y-4">
            @if($staffs->count() > 0)
                <x-table :headers="['Nama', 'Email', 'Tanggal Terdaftar', 'Aksi']">
                    @foreach($staffs as $staff)
                        <tr class="hover:bg-slate-50/40 transition-colors">
                            <td class="px-6 py-4.5 font-bold text-sm text-gray-900">
                                <div class="flex items-center gap-3">
                                    <!-- Avatar initials placeholder -->
                                    <div class="h-9 w-9 rounded-full bg-green-50 border border-green-100 flex items-center justify-center font-bold text-green-700 text-sm">
                                        {{ strtoupper(substr($staff->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm text-gray-900">{{ $staff->name }}</div>
                                        <div class="text-xs text-gray-400 font-semibold uppercase">Staff Lapangan</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4.5 font-semibold text-sm text-gray-500">
                                {{ $staff->email }}
                            </td>
                            <td class="px-6 py-4.5 font-semibold text-xs text-gray-500">
                                {{ $staff->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4.5">
                                <div class="flex items-center gap-2">
                                    <x-button variant="outline" class="!py-1.5 !px-3 text-xs" icon="edit-2" href="{{ route('staff.edit', $staff->id) }}">
                                        Edit
                                    </x-button>
                                    
                                    <form action="{{ route('staff.destroy', $staff->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun staff ini? Tindakan ini tidak dapat dibatalkan.')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 shadow-sm hover:bg-red-50 hover:text-red-700 transition active:scale-95">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>

                <!-- Pagination Links -->
                <div class="mt-4">
                    {{ $staffs->links() }}
                </div>
            @else
                <!-- Empty State View -->
                <div class="bg-white border border-gray-100 rounded-2xl p-16 text-center shadow-sm shadow-slate-100/40">
                    <div class="max-w-sm mx-auto space-y-5">
                        <div class="inline-flex p-4 bg-slate-50 border border-slate-100 rounded-2xl text-gray-400">
                            <i data-lucide="users" class="h-8 w-8"></i>
                        </div>
                        <div class="space-y-1.5">
                            <h3 class="text-base font-bold text-gray-900">Belum ada staff terdaftar</h3>
                            <p class="text-xs text-gray-400 font-semibold leading-relaxed">Saat ini tidak ada staff lapangan yang terdaftar. Klik tombol di bawah ini untuk mendaftarkan staff baru.</p>
                        </div>
                        <x-button variant="primary" class="text-xs" icon="plus" href="{{ route('staff.create') }}">
                            Tambah Staff Baru
                        </x-button>
                    </div>
                </div>
            @endif
        </div>

    </div>
</x-layouts.app>
