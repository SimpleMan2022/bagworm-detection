<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wireframe - {{ $title ?? 'Halaman' }}</title>
    <!-- Tailwind CSS CDN for styling the wireframe -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Courier New', 'Courier', 'monospace', 'sans-serif'], // sketchy/draft font feel
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Wireframe Styles */
        .wf-box {
            border: 2px solid #4B5563; /* border-gray-600 */
            background-color: #F9FAFB; /* bg-gray-50 */
        }
        .wf-dashed {
            border: 2px dashed #9CA3AF; /* border-gray-400 */
        }
        .wf-x {
            background-image: 
                linear-gradient(to top right, transparent calc(50% - 1px), #9CA3AF, transparent calc(50% + 1px)),
                linear-gradient(to bottom right, transparent calc(50% - 1px), #9CA3AF, transparent calc(50% + 1px));
        }
        /* Grid Paper Background */
        body {
            background-color: #F3F4F6;
            background-image: 
                linear-gradient(rgba(156, 163, 175, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(156, 163, 175, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="min-h-screen text-gray-800 antialiased p-4 sm:p-6">
    <div class="max-w-7xl mx-auto space-y-6">
        
        <!-- Top Navigation Bar for Wireframe Switcher -->
        <header class="wf-box p-4 rounded-xl flex flex-col md:flex-row items-center justify-between gap-4 bg-white shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-2 wf-box bg-gray-200 rounded-lg">
                    <i data-lucide="layout" class="h-6 w-6 text-gray-700"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-wider text-gray-900">[ WIREFRAME MODE ]</h1>
                    <p class="text-xs text-gray-500 font-semibold mt-0.5">Sistem Deteksi Sawit - PalmVision AI</p>
                </div>
            </div>
            
            <nav class="flex flex-wrap gap-2">
                <a href="/wireframe/dashboard" class="px-4 py-2 text-xs font-bold rounded-lg border-2 transition duration-200 {{ Request::is('*dashboard') ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 border-gray-400 hover:bg-gray-100' }}">
                    [ Dashboard ]
                </a>
                <a href="/wireframe/hasil-analisis" class="px-4 py-2 text-xs font-bold rounded-lg border-2 transition duration-200 {{ Request::is('*hasil-analisis') ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 border-gray-400 hover:bg-gray-100' }}">
                    [ Hasil Analisis ]
                </a>
                <a href="/wireframe/riwayat" class="px-4 py-2 text-xs font-bold rounded-lg border-2 transition duration-200 {{ Request::is('*riwayat') ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 border-gray-400 hover:bg-gray-100' }}">
                    [ Riwayat Analisis ]
                </a>
                <a href="/wireframe/login" class="px-4 py-2 text-xs font-bold rounded-lg border-2 transition duration-200 {{ Request::is('*login') ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 border-gray-400 hover:bg-gray-100' }}">
                    [ Login ]
                </a>
                <a href="/wireframe/kelola-staff" class="px-4 py-2 text-xs font-bold rounded-lg border-2 transition duration-200 {{ Request::is('*kelola-staff') ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-700 border-gray-400 hover:bg-gray-100' }}">
                    [ Kelola Staff ]
                </a>
                <a href="/dashboard" class="px-4 py-2 text-xs font-bold rounded-lg border-2 border-green-600 bg-green-50 text-green-700 hover:bg-green-100 transition duration-200">
                    &larr; Kembali ke App Asli
                </a>
            </nav>
        </header>

        <!-- Main Body Wrapper -->
        <div class="flex flex-col lg:flex-row gap-6">
            
            <!-- Left Sidebar Navigation Wireframe -->
            <aside class="wf-box w-full lg:w-64 p-5 rounded-xl bg-white shrink-0 self-start space-y-6">
                <div class="border-b-2 border-gray-200 pb-3">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">[ SIDEBAR MENU ]</span>
                </div>
                <ul class="space-y-2 text-xs font-bold">
                    <li>
                        <a href="/wireframe/dashboard" class="flex items-center gap-3 p-3 rounded-lg border-2 {{ Request::is('*dashboard') ? 'bg-gray-200 border-gray-800' : 'border-transparent hover:bg-gray-100' }}">
                            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/hasil-analisis" class="flex items-center gap-3 p-3 rounded-lg border-2 {{ Request::is('*hasil-analisis') ? 'bg-gray-200 border-gray-800' : 'border-transparent hover:bg-gray-100' }}">
                            <i data-lucide="file-text" class="h-4 w-4"></i>
                            Hasil Analisis
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/riwayat" class="flex items-center gap-3 p-3 rounded-lg border-2 {{ Request::is('*riwayat') ? 'bg-gray-200 border-gray-800' : 'border-transparent hover:bg-gray-100' }}">
                            <i data-lucide="history" class="h-4 w-4"></i>
                            Riwayat Analisis
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/login" class="flex items-center gap-3 p-3 rounded-lg border-2 {{ Request::is('*login') ? 'bg-gray-200 border-gray-800' : 'border-transparent hover:bg-gray-100' }}">
                            <i data-lucide="log-in" class="h-4 w-4"></i>
                            Halaman Login
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/kelola-staff" class="flex items-center gap-3 p-3 rounded-lg border-2 {{ Request::is('*kelola-staff') ? 'bg-gray-200 border-gray-800' : 'border-transparent hover:bg-gray-100' }}">
                            <i data-lucide="users" class="h-4 w-4"></i>
                            Kelola Staff
                        </a>
                    </li>
                </ul>

                <div class="border-t-2 border-gray-200 pt-5 text-center">
                    <div class="h-10 w-10 mx-auto rounded-full bg-gray-200 border-2 border-gray-400 flex items-center justify-center font-bold text-sm">U</div>
                    <p class="text-[10px] font-bold text-gray-900 mt-2">[ NAMA USER ]</p>
                    <p class="text-[8px] font-bold text-gray-500 uppercase mt-0.5">[ ROLE: STAFF/KAPALA ]</p>
                </div>
            </aside>

            <!-- Main Panel -->
            <main class="flex-1 space-y-6">
                {{ $slot }}
            </main>
        </div>

        <!-- Wireframe Footer -->
        <footer class="wf-box p-4 rounded-xl text-center text-[10px] font-bold text-gray-500 bg-white">
            [ FOOTER WIREFRAME - COPYRIGHT &copy; 2026 PALMVISION AI - DRAFT ONLY ]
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
