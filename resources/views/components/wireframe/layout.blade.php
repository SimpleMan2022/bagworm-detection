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
        </header>

        <!-- Main Body Wrapper -->
        <div class="flex flex-col lg:flex-row gap-6">
            
            <!-- Left Sidebar Navigation Wireframe -->
            <aside class="w-full lg:w-64 p-5 rounded-2xl bg-white shrink-0 self-start space-y-6 border border-gray-200 shadow-sm">
                <div class="space-y-2">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Menu Utama</span>
                    <div class="wf-line-placeholder w-12"></div>
                </div>
                
                <ul class="space-y-1 text-xs font-bold">
                    <li>
                        <a href="/wireframe/dashboard" class="flex items-center gap-3 p-3 rounded-xl {{ Request::is('*dashboard') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50' }}">
                            <div class="h-4 w-4 bg-gray-300 rounded"></div>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/hasil-analisis" class="flex items-center gap-3 p-3 rounded-xl {{ Request::is('*hasil-analisis') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50' }}">
                            <div class="h-4 w-4 bg-gray-300 rounded"></div>
                            Hasil Analisis
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/riwayat" class="flex items-center gap-3 p-3 rounded-xl {{ Request::is('*riwayat') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50' }}">
                            <div class="h-4 w-4 bg-gray-300 rounded"></div>
                            Riwayat Analisis
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/login" class="flex items-center gap-3 p-3 rounded-xl {{ Request::is('*login') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50' }}">
                            <div class="h-4 w-4 bg-gray-300 rounded"></div>
                            Halaman Login
                        </a>
                    </li>
                    <li>
                        <a href="/wireframe/kelola-staff" class="flex items-center gap-3 p-3 rounded-xl {{ Request::is('*kelola-staff') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50' }}">
                            <div class="h-4 w-4 bg-gray-300 rounded"></div>
                            Kelola Staff
                        </a>
                    </li>
                </ul>

                <div class="border-t border-gray-100 pt-5 text-center space-y-2">
                    <div class="h-10 w-10 mx-auto rounded-full bg-gray-300 flex items-center justify-center"></div>
                    <div class="wf-line-placeholder w-24 mx-auto"></div>
                    <div class="wf-line-placeholder-sm w-16 mx-auto"></div>
                </div>
            </aside>

            <!-- Main Panel -->
            <main class="flex-1 space-y-6">
                {{ $slot }}
            </main>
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
