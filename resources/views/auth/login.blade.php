<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - PalmVision AI</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="h-full font-sans antialiased flex items-center justify-center p-4 bg-slate-950 relative overflow-hidden">

    {{-- Background Video --}}
    <video autoplay muted loop playsinline preload="auto"
           class="absolute inset-0 w-full h-full object-cover -z-20"
           onerror="this.style.display='none'">
        <source src="{{ asset('videos/bg-vid.mp4') }}" type="video/mp4">
    </video>

    <div class="absolute inset-0 bg-slate-950/50 -z-10"></div>

    <div class="w-full max-w-sm relative z-10">
        <div class="bg-white rounded-3xl p-8 shadow-2xl">

            {{-- Header --}}
            <div class="text-center mb-7">
                <img src="{{ asset('images/logo.png') }}" alt="PalmVision Logo" class="mx-auto h-16 w-auto mb-4 object-contain">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    PalmVision <span class="text-green-600">AI</span>
                </h1>
                <p class="text-sm text-gray-500 mt-1">Sistem Deteksi Ulat Kantong & Kesehatan Sawit</p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i data-lucide="mail" class="h-4 w-4"></i>
                        </span>
                        <input type="email" name="email" id="email" required
                               value="{{ old('email') }}"
                               placeholder="nama@perusahaan.com"
                               class="w-full rounded-xl border border-gray-200 py-2.5 pl-9 pr-4 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition @error('email') border-red-400 @enderror">
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i data-lucide="lock" class="h-4 w-4"></i>
                        </span>
                        <input :type="show ? 'text' : 'password'" name="password" id="password" required
                               placeholder="••••••••"
                               class="w-full rounded-xl border border-gray-200 py-2.5 pl-9 pr-10 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition">
                        <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i :data-lucide="show ? 'eye-off' : 'eye'" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember"
                           class="rounded border-gray-300 text-green-600 focus:ring-green-500 focus:ring-offset-0">
                    <label for="remember" class="text-xs font-semibold text-gray-500 select-none cursor-pointer">
                        Ingat saya
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-2.5 px-4 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-xl text-sm font-bold transition-all duration-150 hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2 shadow-lg shadow-green-600/20">
                    <i data-lucide="log-in" class="h-4 w-4"></i>
                    Masuk ke Sistem
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();
        });

        document.addEventListener('alpine:initialized', () => {
            if (window.lucide) window.lucide.createIcons();
        });
    </script>
</body>
</html>