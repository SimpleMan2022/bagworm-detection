<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wireframe - Halaman Login</title>
    <!-- Tailwind CSS CDN for styling the wireframe -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'Helvetica', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Modern Figma Low-Fidelity Wireframe Styles */
        body {
            background-color: #F3F4F6; /* Light gray background */
        }
        
        /* Image placeholder with cross lines (X) */
        .wf-image-placeholder {
            position: relative;
            background-color: #E5E7EB; /* Solid gray */
            border-radius: 0.75rem;
            overflow: hidden;
        }
        .wf-image-placeholder::before,
        .wf-image-placeholder::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-repeat: no-repeat;
            pointer-events: none;
        }
        .wf-image-placeholder::before {
            background-image: linear-gradient(to top right, transparent calc(50% - 1px), #9CA3AF 50%, transparent calc(50% + 1px));
        }
        .wf-image-placeholder::after {
            background-image: linear-gradient(to bottom right, transparent calc(50% - 1px), #9CA3AF 50%, transparent calc(50% + 1px));
        }

        /* Solid gray pills and lines representing content */
        .wf-line-placeholder {
            background-color: #E5E7EB;
            border-radius: 9999px;
            height: 0.75rem;
        }
        .wf-line-placeholder-sm {
            background-color: #E5E7EB;
            border-radius: 9999px;
            height: 0.5rem;
        }
        .wf-block-placeholder {
            background-color: #E5E7EB;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body class="min-h-screen text-gray-800 antialiased p-4 sm:p-6 font-sans">
    <div class="max-w-7xl mx-auto space-y-6">
        
        <!-- Top Navigation Bar for Wireframe Switcher (Figma style: solid rounded elements) -->
        <header class="bg-white rounded-2xl p-4 flex flex-col md:flex-row items-center justify-between gap-4 shadow-sm border border-gray-200">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 bg-gray-300 rounded-xl flex items-center justify-center">
                    <i data-lucide="layout" class="h-5 w-5 text-gray-600"></i>
                </div>
                <div>
                    <h1 class="text-sm font-black text-gray-950 uppercase tracking-tight">PalmVision AI</h1>
                    <div class="wf-line-placeholder w-24 mt-1"></div>
                </div>
            </div>
            
            <nav class="flex flex-wrap gap-2">
                <a href="/wireframe/dashboard" class="px-4 py-2 text-xs font-bold rounded-xl border border-gray-200 transition duration-200 bg-white text-gray-700 hover:bg-gray-100">
                    [ Dashboard ]
                </a>
                <a href="/wireframe/hasil-analisis" class="px-4 py-2 text-xs font-bold rounded-xl border border-gray-200 transition duration-200 bg-white text-gray-700 hover:bg-gray-100">
                    [ Hasil Analisis ]
                </a>
                <a href="/wireframe/riwayat" class="px-4 py-2 text-xs font-bold rounded-xl border border-gray-200 transition duration-200 bg-white text-gray-700 hover:bg-gray-100">
                    [ Riwayat Analisis ]
                </a>
                <a href="/wireframe/login" class="px-4 py-2 text-xs font-bold rounded-xl border border-gray-800 transition duration-200 bg-gray-900 text-white">
                    [ Halaman Login ]
                </a>
                <a href="/wireframe/kelola-staff" class="px-4 py-2 text-xs font-bold rounded-xl border border-gray-200 transition duration-200 bg-white text-gray-700 hover:bg-gray-100">
                    [ Kelola Staff ]
                </a>
                <a href="/login" class="px-4 py-2 text-xs font-bold rounded-xl border border-green-600 bg-green-50 text-green-700 hover:bg-green-100 transition duration-200 flex items-center gap-1">
                    <i data-lucide="arrow-left" class="h-3 w-3"></i> Kembali ke Login Asli
                </a>
            </nav>
        </header>

        <!-- Main Workspace (Grid layout for login wireframe + annotation panel) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Side: Login Page Wireframe Preview (8 cols) -->
            <div class="lg:col-span-8 space-y-4">
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">[ PRATINJAU WIREFRAME - HALAMAN LOGIN ]</span>
                        <div class="flex gap-1">
                            <span class="h-2 w-2 rounded-full bg-red-300"></span>
                            <span class="h-2 w-2 rounded-full bg-yellow-300"></span>
                            <span class="h-2 w-2 rounded-full bg-green-300"></span>
                        </div>
                    </div>

                    <!-- Canvas Box imitating screen size -->
                    <div class="relative w-full aspect-video rounded-xl overflow-hidden border border-gray-200 bg-gray-100 flex items-center justify-center">
                        
                        <!-- 1. Background Video Placeholder (wf-image-placeholder style) -->
                        <div class="absolute inset-0 wf-image-placeholder opacity-75"></div>
                        <div class="absolute inset-0 bg-slate-900/40"></div>
                        
                        <!-- Video Placeholder Label -->
                        <div class="absolute top-4 left-4 bg-gray-900/80 backdrop-blur text-[9px] font-black text-gray-300 px-3 py-1.5 rounded-full border border-gray-700 flex items-center gap-1.5">
                            <i data-lucide="video" class="h-3.5 w-3.5"></i>
                            [ VIDEO BACKGROUND: bg-vid.mp4 ]
                        </div>

                        <!-- 2. Centered Login Card -->
                        <div class="relative z-10 w-full max-w-[320px] bg-white rounded-2xl p-6 shadow-xl border border-gray-200">
                            
                            <!-- Header Logo & Title -->
                            <div class="text-center mb-5">
                                <!-- Logo placeholder -->
                                <div class="mx-auto h-12 w-12 wf-image-placeholder mb-2 flex items-center justify-center">
                                    <span class="text-[8px] font-black text-gray-400">[ LOGO ]</span>
                                </div>
                                <h2 class="text-base font-bold text-gray-900 tracking-tight">
                                    PalmVision <span class="text-gray-400">[ AI ]</span>
                                </h2>
                                <div class="wf-line-placeholder w-36 mx-auto mt-1.5"></div>
                                <div class="wf-line-placeholder-sm w-48 mx-auto mt-1"></div>
                            </div>

                            <!-- Login Form -->
                            <div class="space-y-3.5">
                                <!-- Email Field -->
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Alamat Email</span>
                                    </div>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-gray-400 pointer-events-none">
                                            <i data-lucide="mail" class="h-3.5 w-3.5"></i>
                                        </span>
                                        <div class="w-full rounded-lg border border-gray-200 py-2 pl-8 pr-3 bg-gray-50 text-[10px] font-bold text-gray-400">
                                            [ Input: email ]
                                        </div>
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-[9px] font-black text-gray-400 uppercase tracking-wider">Kata Sandi</span>
                                    </div>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-gray-400 pointer-events-none">
                                            <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                                        </span>
                                        <div class="w-full rounded-lg border border-gray-200 py-2 pl-8 pr-8 bg-gray-50 text-[10px] font-bold text-gray-400">
                                            [ Input: password ]
                                        </div>
                                        <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400">
                                            <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        </span>
                                    </div>
                                </div>

                                <!-- Remember Me checkbox -->
                                <div class="flex items-center gap-1.5">
                                    <div class="h-3.5 w-3.5 rounded border border-gray-300 bg-gray-50 flex items-center justify-center">
                                        <!-- small square representing checkbox -->
                                    </div>
                                    <span class="text-[9px] font-bold text-gray-400">Ingat saya</span>
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-1">
                                    <div class="w-full bg-gray-800 text-white rounded-lg py-2 text-center text-[10px] font-black tracking-wider flex items-center justify-center gap-1.5 cursor-pointer hover:bg-gray-700 transition">
                                        <i data-lucide="log-in" class="h-3.5 w-3.5"></i>
                                        MASUK KE SISTEM
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right Side: Annotations & Specifications (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- UI Annotations Card -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <div class="border-b border-gray-150 pb-2">
                        <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            <i data-lucide="file-text" class="h-4.5 w-4.5 text-gray-500"></i>
                            Spesifikasi & Rincian UI
                        </h3>
                        <div class="wf-line-placeholder w-32 mt-1.5"></div>
                    </div>

                    <ul class="space-y-3.5 text-xs text-gray-600 font-bold">
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">1</div>
                            <div>
                                <span class="text-gray-900 block font-black">Latar Belakang Video Sinematik</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Menggunakan pemutar video MP4 berulang (looped) dengan overlay gelap (overlay opacity 50%) untuk tampilan premium.</p>
                            </div>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">2</div>
                            <div>
                                <span class="text-gray-900 block font-black">Logo & Judul Brand</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Menampilkan logo resmi PalmVision AI dan slogan dinamis di bagian atas form login.</p>
                            </div>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">3</div>
                            <div>
                                <span class="text-gray-900 block font-black">Form Validasi Kredensial</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Input field untuk email dan password dilengkapi icon petunjuk visual (mail & lock) dan validasi error inline.</p>
                            </div>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">4</div>
                            <div>
                                <span class="text-gray-900 block font-black">Lihat/Sembunyikan Sandi</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Dilengkapi tombol mata (eye toggle) interaktif menggunakan Alpine.js untuk menampilkan sandi secara langsung.</p>
                            </div>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <div class="h-5 w-5 bg-gray-200 rounded-full flex items-center justify-center text-[10px] text-gray-600 shrink-0">5</div>
                            <div>
                                <span class="text-gray-900 block font-black">Ingat Saya (Remember Me)</span>
                                <p class="text-[10px] text-gray-400 mt-0.5">Checkbox opsional untuk menyimpan session cookie agar user tidak perlu login berulang kali.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Wireframe Footer -->
        <footer class="bg-white p-4 rounded-2xl text-center text-xs font-bold text-gray-400 border border-gray-200 shadow-sm">
            <div class="wf-line-placeholder w-48 mx-auto"></div>
        </footer>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>
