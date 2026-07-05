<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50/50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} - PalmVision AI</title>
    <meta name="description" content="PalmVision AI - Sistem Analisis Kesehatan Kelapa Sawit Berbasis Kecerdasan Buatan">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AlpineJS for interactive components -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons for modern, crisp UI icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>
<body class="h-full font-sans text-gray-800 antialiased" x-data="{ 
    sidebarOpen: false, 
    guideOpen: false, 
    guideStep: 0,
    init() {
        if (!localStorage.getItem('pv_guide_seen')) {
            setTimeout(() => { this.guideOpen = true; }, 1200);
        }
    },
    closeGuide() {
        localStorage.setItem('pv_guide_seen', 'true');
        this.guideOpen = false;
    }
}">
    <div class="min-h-screen bg-slate-50/50">
        
        <!-- Mobile Sidebar Overlay & Sidebar (Alpine.js controlled) -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-gray-900/80 lg:hidden" 
             role="dialog" 
             aria-modal="true"
             style="display: none;"></div>

        <!-- Mobile Sidebar Container -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-gray-100 flex flex-col lg:hidden"
             style="display: none;"
             @click.away="sidebarOpen = false">
            
            <!-- Mobile Sidebar Header -->
            <div class="flex h-16 shrink-0 items-center justify-between px-6 border-b border-gray-50">
                <a href="/" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo.png') }}" alt="PalmVision AI Logo" class="h-10 w-10 object-contain rounded-xl shadow-md">
                    <span class="text-lg font-bold tracking-tight text-gray-900">PalmVision <span class="text-green-600">AI</span></span>
                </a>
                <button type="button" @click="sidebarOpen = false" class="-m-2.5 p-2.5 text-gray-400 hover:text-gray-500 rounded-lg">
                    <span class="sr-only">Close sidebar</span>
                    <i data-lucide="x" class="h-6 w-6"></i>
                </button>
            </div>

            <!-- Mobile Navigation -->
            <nav class="flex flex-1 flex-col px-6 py-6 overflow-y-auto">
                <ul role="list" class="flex flex-1 flex-col gap-y-7">
                    <li>
                        <ul role="list" class="-mx-2 space-y-1.5">
                            <li>
                                <a href="/dashboard" class="flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold {{ Request::is('dashboard') || Request::is('/') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    <i data-lucide="layout-dashboard" class="h-5 w-5 {{ Request::is('dashboard') || Request::is('/') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                    Dashboard
                                </a>
                            </li>
                            @if(auth()->user()->role === 'staff')
                            <li>
                                <a href="/analisis-baru" class="flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold {{ Request::is('analisis-baru') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    <i data-lucide="scan-eye" class="h-5 w-5 {{ Request::is('analisis-baru') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                    Analisis Baru
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->role === 'kepala_divisi')
                            <li>
                                <a href="/kelola-staff" class="flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold {{ Request::is('kelola-staff*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    <i data-lucide="users" class="h-5 w-5 {{ Request::is('kelola-staff*') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                    Kelola Staff
                                </a>
                            </li>
                            @endif
                            <li>
                                <a href="/riwayat" class="flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold {{ Request::is('riwayat') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                    <i data-lucide="history" class="h-5 w-5 {{ Request::is('riwayat') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                    Riwayat Analisis
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="mt-auto border-t border-gray-100 pt-4">
                        <div class="flex items-center gap-x-3 p-2">
                            <img class="h-10 w-10 rounded-full bg-slate-50 border border-slate-100 object-cover" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256&h=256" alt="User profile">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->role === 'kepala_divisi' ? 'Kepala Divisi' : 'Staff Lapangan' }}</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Desktop Sidebar -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-72 lg:flex-col">
            <div class="flex flex-col flex-1 min-h-0 bg-white border-r border-gray-100">
                <!-- Sidebar Header / Logo -->
                <div class="flex h-16 shrink-0 items-center px-6 border-b border-gray-50">
                    <a href="/" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo.png') }}" alt="PalmVision AI Logo" class="h-10 w-10 object-contain rounded-xl shadow-md">
                        <span class="text-lg font-bold tracking-tight text-gray-900">PalmVision <span class="text-green-600">AI</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-1 flex flex-col px-6 py-6 overflow-y-auto">
                    <ul role="list" class="flex flex-1 flex-col gap-y-7">
                        <li>
                            <ul role="list" class="-mx-2 space-y-1.5">
                                <li>
                                    <a href="/dashboard" class="group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold transition-all duration-200 {{ Request::is('dashboard') || Request::is('/') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        <i data-lucide="layout-dashboard" class="h-5 w-5 transition-colors duration-200 {{ Request::is('dashboard') || Request::is('/') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                        Dashboard
                                    </a>
                                </li>
                                @if(auth()->user()->role === 'staff')
                                <li>
                                    <a href="/analisis-baru" class="group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold transition-all duration-200 {{ Request::is('analisis-baru') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        <i data-lucide="scan-eye" class="h-5 w-5 transition-colors duration-200 {{ Request::is('analisis-baru') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                        Analisis Baru
                                    </a>
                                </li>
                                @endif
                                @if(auth()->user()->role === 'kepala_divisi')
                                <li>
                                    <a href="/kelola-staff" class="group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold transition-all duration-200 {{ Request::is('kelola-staff*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        <i data-lucide="users" class="h-5 w-5 transition-colors duration-200 {{ Request::is('kelola-staff*') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                        Kelola Staff
                                    </a>
                                </li>
                                @endif
                                <li>
                                    <a href="/riwayat" class="group flex gap-x-3 rounded-xl p-3 text-sm leading-6 font-semibold transition-all duration-200 {{ Request::is('riwayat') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        <i data-lucide="history" class="h-5 w-5 transition-colors duration-200 {{ Request::is('riwayat') ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-500' }}"></i>
                                        Riwayat Analisis
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <!-- Sidebar Footer Info -->
                        <li class="mt-auto border-t border-gray-100 pt-5">
                            <div class="flex items-center gap-x-3 p-1">
                                <img class="h-10 w-10 rounded-full bg-slate-50 border border-slate-100 object-cover" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256&h=256" alt="User profile">
                                <div class="overflow-hidden">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->role === 'kepala_divisi' ? 'Kepala Divisi' : 'Staff Lapangan' }}</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Main Content Wrapper -->
        <div class="lg:pl-72 flex flex-col min-h-screen">
            
            <!-- Top Navbar -->
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between border-b border-gray-100 bg-white/80 backdrop-blur-md px-4 sm:px-6 lg:px-8">
                <!-- Left Section: Title & Toggle -->
                <div class="flex items-center gap-4">
                    <button type="button" @click="sidebarOpen = true" class="-m-2.5 p-2.5 text-gray-500 lg:hidden hover:text-gray-700 rounded-lg">
                        <span class="sr-only">Open sidebar</span>
                        <i data-lucide="menu" class="h-6 w-6"></i>
                    </button>
                    
                    <!-- Navigation / Page Title -->
                    <div>
                        <h1 class="text-lg font-semibold text-gray-900">{{ $title ?? 'Dashboard' }}</h1>
                    </div>
                </div>

                <!-- Right Section: Alerts/Notifications & User Profile Dropdown -->
                <div class="flex items-center gap-x-4 lg:gap-x-6">
                    
                    <!-- Help/Guide Tour Button -->
                    <button type="button" @click="guideOpen = true; guideStep = 0" class="-m-2.5 p-2.5 text-gray-400 hover:text-gray-500 rounded-full transition-colors duration-200 flex items-center gap-1.5 focus:outline-none" title="Bantuan & Panduan">
                        <i data-lucide="help-circle" class="h-6 w-6"></i>
                        <span class="hidden sm:inline text-xs font-extrabold text-gray-500">Panduan</span>
                    </button>

                    <!-- Notifications Dropdown -->
                    <div class="relative" x-data="{ notificationsOpen: false }">
                        <button type="button" @click="notificationsOpen = !notificationsOpen" class="relative -m-2.5 p-2.5 text-gray-400 hover:text-gray-500 rounded-full transition-colors duration-200">
                            <span class="sr-only">View notifications</span>
                            <i data-lucide="bell" class="h-6 w-6"></i>
                            <span class="absolute top-2.5 right-2.5 flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="notificationsOpen"
                             @click.away="notificationsOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 z-50 mt-3 w-80 origin-top-right rounded-2xl bg-white p-4 shadow-xl ring-1 ring-gray-900/5 focus:outline-none border border-gray-50"
                             style="display: none;">
                            <div class="flex items-center justify-between border-b border-gray-50 pb-2 mb-2">
                                <h3 class="text-sm font-semibold text-gray-900">Notifikasi</h3>
                                <a href="#" class="text-xs font-semibold text-green-600 hover:text-green-700">Tandai dibaca</a>
                            </div>
                            <div class="space-y-3.5 py-1">
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                                        <i data-lucide="alert-triangle" class="h-4.5 w-4.5"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-800">Serangan Ulat Kantong Terdeteksi!</p>
                                        <p class="text-[11px] text-gray-500">Blok B12 • Tingkat keparahan tinggi</p>
                                        <span class="text-[10px] text-gray-400">10 menit yang lalu</span>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-green-50 text-green-600 flex items-center justify-center">
                                        <i data-lucide="check-circle-2" class="h-4.5 w-4.5"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-800">Analisis Drone Selesai</p>
                                        <p class="text-[11px] text-gray-500">142 pohon dianalisis di Blok A5</p>
                                        <span class="text-[10px] text-gray-400">1 jam yang lalu</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 border-t border-gray-50 pt-2 text-center">
                                <a href="#" class="text-xs font-semibold text-gray-500 hover:text-gray-700">Lihat Semua Notifikasi</a>
                            </div>
                        </div>
                    </div>

                    <!-- Separator -->
                    <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-gray-100" aria-hidden="true"></div>

                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ profileOpen: false }">
                        <button type="button" @click="profileOpen = !profileOpen" class="-m-1.5 flex items-center p-1.5 group focus:outline-none" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                            <span class="sr-only">Open user menu</span>
                            <img class="h-9 w-9 rounded-xl bg-slate-50 border border-slate-100 object-cover" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256&h=256" alt="User Profile">
                            <span class="hidden md:flex md:items-center">
                                <span class="ml-3 text-sm font-semibold text-gray-700 group-hover:text-gray-900" aria-hidden="true">{{ auth()->user()->name }}</span>
                                <i data-lucide="chevron-down" class="ml-1.5 h-4 w-4 text-gray-400 group-hover:text-gray-500 transition-transform" :class="profileOpen ? 'rotate-180' : ''"></i>
                            </span>
                        </button>

                        <!-- Profile Dropdown Menu -->
                        <div x-show="profileOpen"
                             @click.away="profileOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 z-50 mt-2.5 w-48 origin-top-right rounded-2xl bg-white py-2 shadow-xl ring-1 ring-gray-900/5 focus:outline-none border border-gray-50"
                             role="menu" 
                             aria-orientation="vertical" 
                             aria-labelledby="user-menu-button" 
                             tabindex="-1"
                             style="display: none;">
                            <a href="/profil" class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 hover:bg-slate-50 font-medium" role="menuitem" tabindex="-1">
                                <i data-lucide="user" class="h-4 w-4 text-gray-400"></i> Profil Saya
                            </a>

                            <div class="h-px bg-gray-100 my-1"></div>
                            <form method="POST" action="/logout" class="block w-full">
                                @csrf
                                <button type="submit" class="flex items-center gap-2.5 w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-medium" role="menuitem" tabindex="-1">
                                    <i data-lucide="log-out" class="h-4 w-4 text-red-500"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </header>

            <!-- Layout Content Area -->
            <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8">
                <!-- Custom Breadcrumbs / Subtitle (optional) -->
                @if(isset($breadcrumb))
                    <nav class="mb-4 flex" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-2 text-xs font-semibold text-gray-500">
                            <li><a href="/" class="hover:text-green-600">Home</a></li>
                            @foreach($breadcrumb as $name => $url)
                                <li><i data-lucide="chevron-right" class="h-3 w-3 text-gray-400"></i></li>
                                <li>
                                    @if($loop->last)
                                        <span class="text-gray-900">{{ $name }}</span>
                                    @else
                                        <a href="{{ $url }}" class="hover:text-green-600">{{ $name }}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </nav>
                @endif

                <!-- Main Blade Content Slot -->
                <div class="mx-auto max-w-7xl">
                    {{ $slot }}
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-100 py-4 px-4 sm:px-6 lg:px-8 text-center text-xs text-gray-400 font-medium">
                <div class="mx-auto max-w-7xl flex flex-col sm:flex-row items-center justify-between gap-2">
                    <p>&copy; {{ date('Y') }} PalmVision AI. Hak Cipta Dilindungi.</p>
                    <p class="flex items-center gap-1.5">
                        <span>Powered by Deep Learning & Computer Vision</span>
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                        <span class="text-green-600 font-semibold">V1.0.0</span>
                    </p>
                </div>
            </footer>

        </div>
    </div>


    <!-- ═══════════════════════════════════════════════════════════ -->
    <!-- USER GUIDE TOUR MODAL                                     -->
    <!-- ═══════════════════════════════════════════════════════════ -->
    <div x-show="guideOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="closeGuide()"></div>

        <!-- Modal Box -->
        <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-100 z-10 overflow-hidden flex flex-col justify-between"
             x-show="guideOpen"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">

            <!-- Close icon -->
            <button @click="closeGuide()" class="absolute top-4 right-4 p-2 text-gray-400 hover:text-gray-600 rounded-full hover:bg-slate-50 transition duration-150">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

            <!-- Guide Slide Content -->
            <div class="space-y-6 flex-1 min-h-[340px] flex flex-col justify-center">
                
                <!-- Slide 0: Welcome -->
                <div x-show="guideStep === 0" class="text-center space-y-4" x-transition>
                    <div class="mx-auto w-16 h-16 rounded-2xl bg-green-50 border border-green-100 text-green-600 flex items-center justify-center shadow-inner">
                        <i data-lucide="trees" class="h-8 w-8"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900">Selamat Datang di PalmVision AI</h3>
                        <p class="text-xs text-gray-400 font-semibold mt-1">Sistem Cerdas Analisis Kesehatan Kebun Kelapa Sawit</p>
                    </div>
                    <p class="text-sm text-gray-600 font-medium leading-relaxed max-w-xs mx-auto">
                        PalmVision AI memetakan populasi pohon kelapa sawit dan mengidentifikasi pohon terdampak hama <strong>Ulat Kantong (Infested)</strong> serta penyakit <strong>Ganoderma (Tidak Sehat)</strong> dari citra drone.
                    </p>
                    <div class="pt-2 text-left bg-slate-50 border border-slate-100 rounded-2xl p-4 space-y-2">
                        <div class="flex items-center gap-2 text-xs font-bold text-gray-700">
                            <i data-lucide="shield-check" class="h-4.5 w-4.5 text-green-500"></i>
                            <span>Deteksi Cepat & Akurat (YOLOv8)</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs font-bold text-gray-700">
                            <i data-lucide="map" class="h-4.5 w-4.5 text-green-500"></i>
                            <span>Ekspor Laporan Geospasial GeoJSON</span>
                        </div>
                    </div>
                </div>

                <!-- Slide 1: Full GeoTIFF Analysis -->
                <div x-show="guideStep === 1" class="space-y-4" x-transition style="display: none;">
                    <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-100 text-green-600 flex items-center justify-center">
                        <i data-lucide="satellite-dish" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">1. Analisis Penuh GeoTIFF</h3>
                        <p class="text-xs text-gray-400 font-semibold mt-0.5">Pemetaan blok berskala besar menggunakan citra drone.</p>
                    </div>
                    <p class="text-sm text-gray-600 font-medium leading-relaxed">
                        Fitur utama untuk memetakan satu blok kebun utuh:
                    </p>
                    <ul class="text-xs space-y-2.5 text-gray-600 font-semibold">
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-[10px]">1</span>
                            <span><strong>Pilih Blok/Lokasi:</strong> Blok 1-15 dari dropdown atau isi manual jika belum terdaftar.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-[10px]">2</span>
                            <span><strong>Unggah GeoTIFF (.tif / .tiff):</strong> Upload aman dengan resumable chunk (bisa dilanjutkan jika koneksi terputus).</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-[10px]">3</span>
                            <span><strong>Proses Latar Belakang:</strong> Otomatis membagi citra menjadi segmen-segmen tile, mendeteksi objek, dan memadukan peta visual.</span>
                        </li>
                    </ul>
                </div>

                <!-- Slide 2: Quick Tile Testing -->
                <div x-show="guideStep === 2" class="space-y-4" x-transition style="display: none;">
                    <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-100 text-green-600 flex items-center justify-center">
                        <i data-lucide="scan-search" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">2. Uji Tile Cepat</h3>
                        <p class="text-xs text-gray-400 font-semibold mt-0.5">Tes kecerdasan buatan pada gambar kecil tanpa nama blok.</p>
                    </div>
                    <p class="text-sm text-gray-600 font-medium leading-relaxed">
                        Gunakan tab <strong>Uji Tile Cepat</strong> jika hanya ingin menguji kemampuan deteksi model secara instan:
                    </p>
                    <ul class="text-xs space-y-2.5 text-gray-600 font-semibold">
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-[10px]">A</span>
                            <span><strong>Gambar Contoh:</strong> Klik salah satu thumbnail contoh (Sehat, Tidak Sehat, Terdampak) untuk hasil instan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-[10px]">B</span>
                            <span><strong>Unggah Mandiri:</strong> Seret atau pilih file gambar JPEG/PNG apa saja untuk mendeteksi koordinat pohon secara lokal.</span>
                        </li>
                    </ul>
                </div>

                <!-- Slide 3: Reports and Overlay Map -->
                <div x-show="guideStep === 3" class="space-y-4" x-transition style="display: none;">
                    <div class="w-12 h-12 rounded-xl bg-green-50 border border-green-100 text-green-600 flex items-center justify-center">
                        <i data-lucide="file-text" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">3. Laporan & Peta Hasil</h3>
                        <p class="text-xs text-gray-400 font-semibold mt-0.5">Analisis visual terperinci kondisi kebun sawit.</p>
                    </div>
                    <p class="text-sm text-gray-600 font-medium leading-relaxed">
                        Halaman detail riwayat analisis menyajikan data lengkap untuk pengambilan keputusan:
                    </p>
                    <div class="grid grid-cols-2 gap-2 text-[10px] font-bold text-gray-700">
                        <div class="bg-slate-50 border border-slate-100 p-2.5 rounded-xl flex items-center gap-1.5">
                            <i data-lucide="eye" class="h-4 w-4 text-green-600"></i>
                            <span>Peta Overlay Interaktif</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 p-2.5 rounded-xl flex items-center gap-1.5">
                            <i data-lucide="download" class="h-4 w-4 text-green-600"></i>
                            <span>Download Laporan PDF</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 p-2.5 rounded-xl flex items-center gap-1.5">
                            <i data-lucide="map-pin" class="h-4 w-4 text-green-600"></i>
                            <span>Unduh GIS (GeoJSON)</span>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 p-2.5 rounded-xl flex items-center gap-1.5">
                            <i data-lucide="pie-chart" class="h-4 w-4 text-green-600"></i>
                            <span>Statistik & Grafik</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer Section -->
            <div class="border-t border-gray-100 pt-5 flex items-center justify-between mt-6 shrink-0">
                
                <!-- Dots indicators -->
                <div class="flex items-center gap-1.5">
                    <template x-for="i in [0, 1, 2, 3]" :key="i">
                        <button type="button" @click="guideStep = i" 
                            class="h-2 rounded-full transition-all duration-200"
                            :class="guideStep === i ? 'w-5 bg-green-600' : 'w-2 bg-gray-200 hover:bg-gray-300'"></button>
                    </template>
                </div>

                <!-- Action buttons -->
                <div class="flex items-center gap-2">
                    <button type="button" @click="closeGuide()" 
                        class="text-xs font-bold text-gray-400 hover:text-gray-600 px-3 py-2 rounded-xl transition duration-150">
                        Lewati
                    </button>
                    
                    <button type="button" x-show="guideStep > 0" @click="guideStep--" 
                        class="text-xs font-bold text-gray-600 bg-slate-50 hover:bg-slate-100 px-3.5 py-2 rounded-xl transition duration-150 border border-slate-100">
                        Kembali
                    </button>
                    
                    <button type="button" x-show="guideStep < 3" @click="guideStep++" 
                        class="text-xs font-bold text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-xl transition duration-150 shadow-md shadow-green-600/10 flex items-center gap-1">
                        Lanjut
                        <i data-lucide="chevron-right" class="h-3 w-3"></i>
                    </button>
                    
                    <button type="button" x-show="guideStep === 3" @click="closeGuide()" 
                        class="text-xs font-bold text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-xl transition duration-150 shadow-md shadow-green-600/10">
                        Mulai Sekarang
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
