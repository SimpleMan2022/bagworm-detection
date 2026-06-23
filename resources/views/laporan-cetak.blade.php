<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Analisis - {{ $analysis->block_name }} - PalmVision AI</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Tailwind CSS (via Vite if available, fallback to CDN for print rendering reliability) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Instrument Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        @media print {
            /* Hide print action bar */
            .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff;
                color: #000000;
                font-size: 12px;
            }
            .print-card {
                border: 1px solid #e2e8f0 !important;
                box-shadow: none !important;
                background-color: #ffffff !important;
            }
            .page-break {
                page-break-before: always;
            }
            /* Ensure colors are printed accurately */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
        @page {
            size: A4;
            margin: 15mm 20mm 15mm 20mm;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans min-h-screen flex flex-col">

    <!-- Action Bar (Hidden when printing) -->
    <div class="no-print w-full bg-white border-b border-slate-200 py-3.5 px-6 sticky top-0 z-50 shadow-sm flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('hasil-analisis', ['id' => $analysis->id]) }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Detail
            </a>
            <span class="text-slate-300">|</span>
            <span class="text-xs font-semibold text-slate-500">Pratinjau Cetak Laporan</span>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="inline-flex items-center gap-2 border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl transition">
                Tutup Halaman
            </button>
        </div>
    </div>

    <!-- Main Report Document Wrapper (A4 container styling) -->
    <div class="max-w-[800px] w-full mx-auto bg-white p-8 sm:p-12 my-6 shadow-md border border-slate-100 flex-1 flex flex-col justify-between print:my-0 print:shadow-none print:border-none print:p-0">
        <div>
            <!-- Official Header -->
            <div class="flex items-center justify-between pb-6 border-b-2 border-slate-900">
                <div class="flex items-center gap-4">
                    <!-- Styled Logo -->
                    <div class="h-14 w-14 bg-green-600 rounded-2xl flex items-center justify-center text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight text-slate-900">PalmVision <span class="text-green-600">AI</span></h1>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-none mt-0.5">Sistem Monitoring Kesehatan Kelapa Sawit</p>
                        <p class="text-[9px] font-medium text-slate-400 mt-1 leading-none">AI-Driven UAV Precision Agriculture</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block leading-none">Dokumen Resmi</span>
                    <span class="text-sm font-extrabold text-slate-900 block mt-1">LAPORAN ANALISIS BLOK</span>
                    <span class="text-[9px] font-semibold text-slate-500 block leading-none mt-1">ID: PV-ANL-{{ str_pad($analysis->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <!-- Metadata Table Grid -->
            <div class="mt-8 grid grid-cols-2 gap-x-8 gap-y-4">
                <div>
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Identifikasi Area</h3>
                    <table class="w-full mt-2 text-xs">
                        <tr class="border-b border-slate-100">
                            <td class="py-2 text-slate-500 font-medium w-1/3">Nama Blok:</td>
                            <td class="py-2 font-bold text-slate-900">{{ $analysis->block_name }}</td>
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="py-2 text-slate-500 font-medium">Tanggal Analisis:</td>
                            <td class="py-2 font-bold text-slate-900">{{ $analysis->created_at->format('d F Y, H:i') }} WIB</td>
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="py-2 text-slate-500 font-medium">Metode Input:</td>
                            <td class="py-2 font-bold text-slate-900">UAV Orthophoto Tiling</td>
                        </tr>
                    </table>
                </div>
                <div>
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status & Verifikasi</h3>
                    <table class="w-full mt-2 text-xs">
                        <tr class="border-b border-slate-100">
                            <td class="py-2 text-slate-500 font-medium w-1/3">Petugas Cetak:</td>
                            <td class="py-2 font-bold text-slate-900">{{ auth()->user()->name }}</td>
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="py-2 text-slate-500 font-medium">Peran / Jabatan:</td>
                            <td class="py-2 font-bold text-slate-900">{{ auth()->user()->role === 'kepala_divisi' ? 'Kepala Divisi' : 'Staff Lapangan' }}</td>
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="py-2 text-slate-500 font-medium">Status Blok:</td>
                            <td class="py-2">
                                @if($analysis->infested > 0 || $analysis->unhealthy > 0)
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-extrabold text-amber-700 bg-amber-50 border border-amber-200 rounded-md">BUTUH PENGENDALIAN</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-extrabold text-green-700 bg-green-50 border border-green-200 rounded-md">NORMAL (SEHAT)</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Statistical Overview -->
            <div class="mt-8">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Statistik Hasil Deteksi AI</h3>
                
                <!-- Summary Metrics Grid -->
                <div class="grid grid-cols-4 gap-4 mt-3">
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-center print-card">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Pohon</span>
                        <span class="text-lg font-extrabold text-slate-900 mt-1 block">{{ number_format($analysis->total) }}</span>
                    </div>
                    <div class="bg-green-50/50 border border-green-100 rounded-xl p-4 text-center print-card">
                        <span class="text-[10px] font-bold text-green-700 uppercase tracking-wider block">Sehat</span>
                        <span class="text-lg font-extrabold text-green-600 mt-1 block">{{ number_format($analysis->healthy) }}</span>
                        <span class="text-[9px] font-semibold text-green-600">{{ $analysis->health_percentage }}%</span>
                    </div>
                    <div class="bg-amber-50/50 border border-amber-100 rounded-xl p-4 text-center print-card">
                        <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider block">Terdampak</span>
                        <span class="text-lg font-extrabold text-amber-600 mt-1 block">{{ number_format($analysis->infested) }}</span>
                        <span class="text-[9px] font-semibold text-amber-600">{{ $analysis->total > 0 ? round(($analysis->infested / $analysis->total) * 100, 2) : 0 }}%</span>
                    </div>
                    <div class="bg-rose-50/50 border border-rose-100 rounded-xl p-4 text-center print-card">
                        <span class="text-[10px] font-bold text-rose-700 uppercase tracking-wider block">Tidak Sehat</span>
                        <span class="text-lg font-extrabold text-rose-600 mt-1 block">{{ number_format($analysis->unhealthy) }}</span>
                        <span class="text-[9px] font-semibold text-rose-600">{{ $analysis->total > 0 ? round(($analysis->unhealthy / $analysis->total) * 100, 2) : 0 }}%</span>
                    </div>
                </div>
            </div>

            <!-- Description / Notes -->
            @if($analysis->description)
                <div class="mt-8">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Catatan Tambahan</h3>
                    <div class="mt-2 p-4 bg-slate-50 border border-slate-100 rounded-xl text-xs text-slate-600 leading-relaxed print-card">
                        {{ $analysis->description }}
                    </div>
                </div>
            @endif

            <!-- Recommendations Section -->
            <div class="mt-8">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rekomendasi Tindakan Agronomis</h3>
                <div class="mt-2 border border-slate-200 rounded-xl overflow-hidden print-card">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[9px] font-bold">
                            <tr>
                                <th class="px-4 py-2.5">Kategori Klasifikasi</th>
                                <th class="px-4 py-2.5">Rekomendasi Tindakan</th>
                                <th class="px-4 py-2.5">Prioritas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @if($analysis->infested > 0)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-amber-700">Terdampak (Ulat Kantong)</td>
                                    <td class="px-4 py-3 text-slate-600">Lakukan aplikasi insektisida sistemik / hayati (Bacillus thuringiensis) dan pasang perangkap feromon. Pasang tanaman inang musuh alami (Beneficial plants) seperti Turnera subulata.</td>
                                    <td class="px-4 py-3"><span class="inline-block px-2 py-0.5 text-[9px] font-extrabold text-red-700 bg-red-50 border border-red-200 rounded">Tinggi</span></td>
                                </tr>
                            @endif
                            @if($analysis->unhealthy > 0)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-rose-700">Tidak Sehat (Ganoderma / Lainnya)</td>
                                    <td class="px-4 py-3 text-slate-600">Lakukan sensus detail di lapangan, bongkar pohon jika positif Ganoderma tingkat lanjut untuk mencegah penularan akar. Aplikasikan Trichoderma pada tanaman sekitar.</td>
                                    <td class="px-4 py-3"><span class="inline-block px-2 py-0.5 text-[9px] font-extrabold text-orange-700 bg-orange-50 border border-orange-200 rounded">Sedang</span></td>
                                </tr>
                            @endif
                            <tr>
                                <td class="px-4 py-3 font-semibold text-green-700">Normal (Sehat)</td>
                                <td class="px-4 py-3 text-slate-600">Lanjutkan monitoring rutin UAV bulanan dan pemeliharaan standar piringan serta pemupukan berimbang sesuai rekomendasi.</td>
                                <td class="px-4 py-3"><span class="inline-block px-2 py-0.5 text-[9px] font-extrabold text-green-700 bg-green-50 border border-green-200 rounded">Rutin</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Page Break for Image Map in Print -->
            @if($analysis->result_image)
                <div class="page-break"></div>

                <div class="mt-8 print:mt-0">
                    <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lampiran Visual: Citra Overlay Deteksi AI</h3>
                    <div class="mt-3 border border-slate-200 rounded-2xl overflow-hidden bg-slate-900 flex items-center justify-center p-2 h-[450px] print-card">
                        <img src="{{ route('hasil-analisis.image', ['id' => $analysis->id]) }}" 
                             class="max-w-full max-h-full object-contain rounded-lg" 
                             alt="Deteksi AI Overlay">
                    </div>
                    <p class="text-[9px] text-slate-400 font-medium text-center mt-2">Gambar 1: Peta sebaran kesehatan kelapa sawit hasil olahan AI model PalmVision.</p>
                </div>
            @endif

        </div>

        <!-- Document Footer / Signatures -->
        <div class="mt-16 border-t border-slate-100 pt-8">
            <div class="grid grid-cols-2 text-center text-xs">
                <div>
                    <p class="text-slate-500 font-medium">Dibuat Oleh,</p>
                    <p class="text-slate-900 font-bold mt-1">Staff Lapangan Agronomi</p>
                    
                    <div class="h-16 my-2"></div> <!-- Sign space -->
                    
                    <p class="text-slate-900 font-bold border-b border-slate-300 inline-block px-6 pb-1">
                        {{ auth()->user()->role === 'staff' ? auth()->user()->name : '_______________________' }}
                    </p>
                    <p class="text-[10px] text-slate-400 mt-1">Departemen Proteksi Tanaman</p>
                </div>
                <div>
                    <p class="text-slate-500 font-medium">Disetujui Oleh,</p>
                    <p class="text-slate-900 font-bold mt-1">Kepala Divisi Proteksi & AI</p>
                    
                    <div class="h-16 my-2"></div> <!-- Sign space -->
                    
                    <p class="text-slate-900 font-bold border-b border-slate-300 inline-block px-6 pb-1">
                        {{ auth()->user()->role === 'kepala_divisi' ? auth()->user()->name : '_______________________' }}
                    </p>
                    <p class="text-[10px] text-slate-400 mt-1">Manajer Operasional</p>
                </div>
            </div>
            
            <div class="mt-12 flex items-center justify-between text-[8px] text-slate-400 font-semibold uppercase tracking-wider">
                <span>Dokumen Dihasilkan secara otomatis oleh PalmVision AI</span>
                <span>Halaman 1 dari 2</span>
            </div>
        </div>
    </div>

    <!-- Print Automatically script -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Automatically launch print dialog after images and fonts are loaded
            setTimeout(() => {
                window.print();
            }, 1000);
        });
    </script>
</body>
</html>
