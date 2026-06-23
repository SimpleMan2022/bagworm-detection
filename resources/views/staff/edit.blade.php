<x-layouts.app>
    <x-slot:title>Edit Staff Lapangan</x-slot:title>

    <div class="max-w-2xl mx-auto space-y-6">
        
        <!-- Header -->
        <div class="flex items-center gap-3">
            <x-button variant="outline" class="!py-1.5 !px-3 text-xs" icon="arrow-left" href="{{ route('staff.index') }}">
                Kembali
            </x-button>
            <div>
                <h2 class="text-xl font-bold tracking-tight text-gray-900">Edit Akun Staff</h2>
                <p class="text-xs font-semibold text-gray-500 mt-0.5">Perbarui informasi untuk staff: {{ $staff->name }}</p>
            </div>
        </div>

        <!-- Form Card -->
        <x-card class="shadow-sm">
            <form action="{{ route('staff.update', $staff->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i data-lucide="user" class="h-4 w-4"></i>
                        </span>
                        <input type="text" name="name" id="name" required
                               value="{{ old('name', $staff->name) }}"
                               placeholder="Nama Lengkap Staff"
                               class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition @error('name') border-red-400 focus:ring-red-500/20 focus:border-red-500 @enderror">
                    </div>
                    @error('name')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i data-lucide="mail" class="h-4 w-4"></i>
                        </span>
                        <input type="email" name="email" id="email" required
                               value="{{ old('email', $staff->email) }}"
                               placeholder="email@perusahaan.com"
                               class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition @error('email') border-red-400 focus:ring-red-500/20 focus:border-red-500 @enderror">
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Info Alert -->
                <div class="p-3 bg-amber-50/50 border border-amber-100 rounded-xl text-[11px] font-bold text-amber-700 flex gap-2">
                    <i data-lucide="info" class="h-4 w-4 shrink-0 text-amber-600"></i>
                    <span>Biarkan kolom kata sandi di bawah ini kosong jika Anda tidak ingin mengubah kata sandi staff tersebut.</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Kata Sandi Baru (Opsional)
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i data-lucide="lock" class="h-4 w-4"></i>
                            </span>
                            <input type="password" name="password" id="password"
                                   placeholder="Minimal 8 Karakter"
                                   class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition @error('password') border-red-400 focus:ring-red-500/20 focus:border-red-500 @enderror">
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                            </span>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   placeholder="Ulangi Kata Sandi Baru"
                                   class="w-full rounded-xl border border-gray-200 py-2.5 pl-10 pr-4 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Footer / Action Buttons -->
                <div class="border-t border-gray-100 pt-5 flex items-center justify-end gap-3">
                    <x-button variant="outline" href="{{ route('staff.index') }}">
                        Batal
                    </x-button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl text-sm font-semibold tracking-wide transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 active:scale-[0.98] disabled:opacity-50 disabled:pointer-events-none px-4.5 py-2.5 bg-green-600 hover:bg-green-700 text-white shadow-sm shadow-green-600/10 focus:ring-green-500 border border-transparent">
                        <i data-lucide="check" class="h-4 w-4"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </x-card>

    </div>
</x-layouts.app>
