<x-layouts.app>
    <x-slot:title>Analisis Tile Citra</x-slot:title>

    <div class="max-w-4xl mx-auto space-y-8" x-data="{
        /* ── State ──────────────────────────────────────────────── */
        stage: 'idle',   // idle | analyzing | done | error
        selectedSample: null,
        fileSelected: false,
        fileName: '',
        fileSizeStr: '',
        isDragging: false,
        fileRef: null,

        /* ── Results ─────────────────────────────────────────────── */
        result: null,
        errorMsg: '',

        /* ── Computed helpers ─────────────────────────────────────── */
        get isReady() {
            return this.selectedSample !== null || this.fileSelected;
        },
        get statusBadgeClass() {
            if (!this.result) return '';
            if (this.result.infested > 0)  return 'bg-red-100 text-red-700 border-red-200';
            if (this.result.unhealthy > 0) return 'bg-amber-100 text-amber-700 border-amber-200';
            return 'bg-green-100 text-green-700 border-green-200';
        },
        get statusLabel() {
            if (!this.result) return '';
            if (this.result.total === 0) return 'Tidak Ada Pohon Terdeteksi';
            if (this.result.infested > 0)  return 'Terdampak Ulat Kantong';
            if (this.result.unhealthy > 0) return 'Tidak Sehat (Ganoderma)';
            return 'Kondisi Sehat';
        },
        get statusIcon() {
            if (!this.result || this.result.total === 0) return 'scan-search';
            if (this.result.infested > 0)  return 'bug';
            if (this.result.unhealthy > 0) return 'leaf';
            return 'shield-check';
        },

        /* ── Handlers ────────────────────────────────────────────── */
        selectSample(key) {
            this.selectedSample = key;
            this.fileSelected   = false;
            this.fileRef        = null;
            this.fileName       = '';
            this.result         = null;
            this.stage          = 'idle';
        },
        triggerFileInput() {
            this.$refs.fileInput.click();
        },
        handleFileSelect(e) {
            const files = e.target.files || e.dataTransfer.files;
            if (!files.length) return;
            const file = files[0];
            if (!file.type.match(/image\/(jpeg|png)/)) {
                alert('Format file harus JPEG atau PNG!');
                return;
            }
            this.fileRef        = file;
            this.fileName       = file.name;
            this.fileSizeStr    = (file.size / 1024).toFixed(0) + ' KB';
            this.fileSelected   = true;
            this.selectedSample = null;
            this.result         = null;
            this.stage          = 'idle';
        },
        clearFile() {
            this.fileRef        = null;
            this.fileSelected   = false;
            this.fileName       = '';
            this.selectedSample = null;
            this.result         = null;
            this.stage          = 'idle';
        },

        /* ── Analyze ─────────────────────────────────────────────── */
        analyze() {
            if (!this.isReady) return;

            this.stage  = 'analyzing';
            this.result = null;
            this.errorMsg = '';

            const fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');

            if (this.selectedSample) {
                fd.append('sample', this.selectedSample);
            } else {
                fd.append('image', this.fileRef);
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route('analisis-tile.analyze') }}');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.onload = () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        this.result = JSON.parse(xhr.responseText);
                        this.stage  = 'done';
                    } catch(e) {
                        this.errorMsg = 'Respons server tidak valid.';
                        this.stage    = 'error';
                    }
                } else {
                    try {
                        this.errorMsg = JSON.parse(xhr.responseText).message || 'Gagal menjalankan deteksi.';
                    } catch(e) {
                        this.errorMsg = 'Gagal menjalankan deteksi (status ' + xhr.status + ').';
                    }
                    this.stage = 'error';
                }
            };

            xhr.onerror = () => {
                this.errorMsg = 'Kesalahan jaringan saat menghubungi server.';
                this.stage    = 'error';
            };

            xhr.send(fd);
        }
    }">

        <!-- ── Header ────────────────────────────────────────────────── -->
        <div class="flex items-center gap-4">
            <x-button variant="outline" href="/dashboard" icon="arrow-left" class="!p-2.5 !rounded-xl"></x-button>
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Analisis Tile Citra</h2>
                <p class="text-sm font-medium text-gray-500 mt-0.5">Uji deteksi model AI pada satu gambar segmen tile — tanpa memerlukan nama blok.</p>
            </div>
        </div>

        <!-- ── Input Card ─────────────────────────────────────────────── -->
        <x-card class="shadow-sm">
            <div class="space-y-6">

                <!-- Sample Images -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3">
                        <i data-lucide="image" class="inline h-4 w-4 mr-1 text-green-600"></i>
                        Pilih Gambar Contoh (Cepat)
                    </label>
                    <div class="grid grid-cols-3 gap-4">

                        <!-- Healthy -->
                        <button type="button" @click="selectSample('healthy')"
                            class="group relative rounded-2xl overflow-hidden border-2 transition-all duration-200 focus:outline-none"
                            :class="selectedSample === 'healthy' ? 'border-green-500 ring-4 ring-green-500/15 shadow-lg' : 'border-gray-100 hover:border-green-300'">
                            <img src="{{ asset('images/health.jpg') }}" alt="Healthy"
                                class="w-full h-36 object-cover transition-transform duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex flex-col items-start justify-end p-3">
                                <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full"
                                    :class="selectedSample === 'healthy' ? 'bg-green-500 text-white' : 'bg-white/20 text-white backdrop-blur-sm'">
                                    <i data-lucide="shield-check" class="h-3 w-3"></i> Sehat
                                </span>
                                <p class="text-[11px] text-white/80 font-semibold mt-0.5">healthy.jpg</p>
                            </div>
                            <template x-if="selectedSample === 'healthy'">
                                <div class="absolute top-2 right-2 bg-green-500 text-white rounded-full p-0.5">
                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                </div>
                            </template>
                        </button>

                        <!-- Unhealthy -->
                        <button type="button" @click="selectSample('unhealthy')"
                            class="group relative rounded-2xl overflow-hidden border-2 transition-all duration-200 focus:outline-none"
                            :class="selectedSample === 'unhealthy' ? 'border-amber-500 ring-4 ring-amber-500/15 shadow-lg' : 'border-gray-100 hover:border-amber-300'">
                            <img src="{{ asset('images/unhealthy.jpg') }}" alt="Unhealthy"
                                class="w-full h-36 object-cover transition-transform duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex flex-col items-start justify-end p-3">
                                <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full"
                                    :class="selectedSample === 'unhealthy' ? 'bg-amber-500 text-white' : 'bg-white/20 text-white backdrop-blur-sm'">
                                    <i data-lucide="leaf" class="h-3 w-3"></i> Tidak Sehat
                                </span>
                                <p class="text-[11px] text-white/80 font-semibold mt-0.5">unhealthy.jpg</p>
                            </div>
                            <template x-if="selectedSample === 'unhealthy'">
                                <div class="absolute top-2 right-2 bg-amber-500 text-white rounded-full p-0.5">
                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                </div>
                            </template>
                        </button>

                        <!-- Infested -->
                        <button type="button" @click="selectSample('infested')"
                            class="group relative rounded-2xl overflow-hidden border-2 transition-all duration-200 focus:outline-none"
                            :class="selectedSample === 'infested' ? 'border-red-500 ring-4 ring-red-500/15 shadow-lg' : 'border-gray-100 hover:border-red-300'">
                            <img src="{{ asset('images/infested.png') }}" alt="Infested"
                                class="w-full h-36 object-cover transition-transform duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex flex-col items-start justify-end p-3">
                                <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full"
                                    :class="selectedSample === 'infested' ? 'bg-red-500 text-white' : 'bg-white/20 text-white backdrop-blur-sm'">
                                    <i data-lucide="bug" class="h-3 w-3"></i> Terdampak
                                </span>
                                <p class="text-[11px] text-white/80 font-semibold mt-0.5">infested.png</p>
                            </div>
                            <template x-if="selectedSample === 'infested'">
                                <div class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-0.5">
                                    <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                </div>
                            </template>
                        </button>

                    </div>
                </div>

                <!-- Divider -->
                <div class="flex items-center gap-3">
                    <div class="flex-1 h-px bg-gray-100"></div>
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">atau unggah gambar sendiri</span>
                    <div class="flex-1 h-px bg-gray-100"></div>
                </div>

                <!-- Upload Zone -->
                <div
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="isDragging = false; handleFileSelect($event)"
                    @click="triggerFileInput()"
                    class="border-2 border-dashed rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 flex flex-col items-center justify-center min-h-[140px]"
                    :class="isDragging ? 'border-green-600 bg-green-50/20 ring-4 ring-green-600/10' : (fileSelected ? 'border-green-200 bg-slate-50/50' : 'border-gray-200 hover:border-green-500 hover:bg-slate-50/30')">
                    <input type="file" x-ref="fileInput" @change="handleFileSelect" class="hidden" accept=".jpg,.jpeg,.png">

                    <div class="p-3 rounded-xl mb-3 transition duration-300"
                        :class="fileSelected ? 'bg-green-50 border border-green-100 text-green-600' : 'bg-slate-50 border border-slate-100 text-gray-400'">
                        <i :data-lucide="fileSelected ? 'file-check' : 'image-up'" class="h-7 w-7"></i>
                    </div>

                    <template x-if="!fileSelected">
                        <div>
                            <p class="text-sm font-bold text-gray-900">Seret & letakkan gambar, atau <span class="text-green-600">pilih file</span></p>
                            <p class="text-xs text-gray-400 font-medium mt-1">Mendukung JPEG dan PNG</p>
                        </div>
                    </template>

                    <template x-if="fileSelected">
                        <div class="space-y-1" @click.stop>
                            <p class="text-sm font-bold text-gray-900" x-text="fileName"></p>
                            <p class="text-xs text-gray-400 font-bold" x-text="fileSizeStr"></p>
                            <button type="button" @click="clearFile()"
                                class="inline-flex items-center gap-1 text-[10px] font-bold text-red-500 hover:text-red-700 mt-1">
                                <i data-lucide="x" class="h-3 w-3"></i> Hapus
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Action Row -->
                <div class="border-t border-gray-50 pt-5 flex items-center justify-between">
                    <p class="text-xs text-gray-400 font-semibold">
                        <span x-show="!isReady">Pilih contoh gambar atau unggah file untuk memulai.</span>
                        <span x-show="isReady && selectedSample" x-text="'Gambar contoh terpilih: ' + selectedSample"></span>
                        <span x-show="isReady && fileSelected" x-text="'File dipilih: ' + fileName"></span>
                    </p>
                    <x-button variant="primary" icon="scan-eye" @click="analyze()"
                        ::disabled="!isReady || stage === 'analyzing'">
                        <span x-text="stage === 'analyzing' ? 'Mendeteksi...' : 'Jalankan Deteksi'">Jalankan Deteksi</span>
                    </x-button>
                </div>

            </div>
        </x-card>

        <!-- ── Analyzing State ─────────────────────────────────────────── -->
        <x-card x-show="stage === 'analyzing'" class="py-12 px-6 shadow-sm" style="display:none;">
            <div class="max-w-xs mx-auto text-center space-y-5">
                <div class="relative flex items-center justify-center h-20 w-20 mx-auto">
                    <span class="animate-ping absolute inline-flex h-16 w-16 rounded-full bg-green-400 opacity-20"></span>
                    <div class="relative z-10 p-4 bg-green-600 text-white rounded-2xl shadow-lg">
                        <i data-lucide="scan-eye" class="h-7 w-7 animate-pulse"></i>
                    </div>
                </div>
                <div>
                    <p class="text-base font-bold text-gray-900">Model AI Sedang Mendeteksi</p>
                    <p class="text-xs text-gray-400 font-semibold mt-1 animate-pulse">Menganalisis gambar tile...</p>
                </div>
                <!-- Indeterminate bar -->
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    <div class="h-full rounded-full"
                         style="width:100%; background: linear-gradient(90deg, #bbf7d0 0%, #16a34a 40%, #bbf7d0 60%, #bbf7d0 100%); background-size: 200% 100%; animation: shimmer 1.5s ease-in-out infinite;">
                    </div>
                </div>
            </div>
        </x-card>

        <!-- ── Error State ─────────────────────────────────────────────── -->
        <x-card x-show="stage === 'error'" class="shadow-sm" style="display:none;">
            <div class="flex items-start gap-4 p-2">
                <div class="p-3 bg-red-50 border border-red-100 rounded-2xl text-red-500 shrink-0">
                    <i data-lucide="alert-circle" class="h-6 w-6"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-900">Deteksi Gagal</p>
                    <p class="text-xs text-red-600 font-semibold mt-0.5" x-text="errorMsg"></p>
                    <button @click="stage = 'idle'; errorMsg = ''" class="mt-3 text-xs font-bold text-gray-500 hover:text-gray-700 underline">Coba Lagi</button>
                </div>
            </div>
        </x-card>

        <!-- ── Results Card ────────────────────────────────────────────── -->
        <template x-if="stage === 'done' && result">
            <div class="space-y-6">

                <!-- Status Banner -->
                <x-card class="shadow-sm">
                    <div class="flex items-center gap-5">
                        <div class="p-4 rounded-2xl border shrink-0 transition" :class="statusBadgeClass">
                            <i :data-lucide="statusIcon" class="h-7 w-7"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Hasil Deteksi Tile</p>
                            <h3 class="text-xl font-black text-gray-900" x-text="statusLabel"></h3>
                            <p class="text-xs font-semibold text-gray-500 mt-0.5">
                                Total objek terdeteksi: <span class="text-gray-800 font-bold" x-text="result.total"></span>
                                &nbsp;·&nbsp; Tingkat kesehatan: <span class="font-bold" x-text="result.health_percentage.toFixed(1) + '%'"
                                    :class="result.health_percentage >= 85 ? 'text-green-600' : result.health_percentage >= 60 ? 'text-amber-600' : 'text-red-600'"></span>
                            </p>
                        </div>
                        <x-button variant="outline" icon="rotate-ccw" @click="clearFile(); stage = 'idle'" class="!py-2 !px-3 text-xs shrink-0">
                            Uji Ulang
                        </x-button>
                    </div>
                </x-card>

                <!-- Stats + Annotated Image -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

                    <!-- Count Cards -->
                    <div class="md:col-span-2 grid grid-cols-1 gap-3">

                        <x-card class="shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="p-3 rounded-xl bg-green-50 border border-green-100">
                                    <i data-lucide="shield-check" class="h-5 w-5 text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Sehat</p>
                                    <p class="text-2xl font-black text-green-600" x-text="result.healthy"></p>
                                </div>
                            </div>
                        </x-card>

                        <x-card class="shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="p-3 rounded-xl bg-red-50 border border-red-100">
                                    <i data-lucide="bug" class="h-5 w-5 text-red-600"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Terdampak (Ulat)</p>
                                    <p class="text-2xl font-black text-red-600" x-text="result.infested"></p>
                                </div>
                            </div>
                        </x-card>

                        <x-card class="shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-100">
                                    <i data-lucide="leaf" class="h-5 w-5 text-amber-600"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tidak Sehat (Ganoderma)</p>
                                    <p class="text-2xl font-black text-amber-600" x-text="result.unhealthy"></p>
                                </div>
                            </div>
                        </x-card>

                    </div>

                    <!-- Annotated Image -->
                    <x-card class="md:col-span-3 shadow-sm overflow-hidden !p-0">
                        <div class="bg-slate-800 px-4 py-2.5 flex items-center justify-between">
                            <p class="text-xs font-bold text-slate-300 flex items-center gap-1.5">
                                <i data-lucide="scan-face" class="h-3.5 w-3.5"></i>
                                Hasil Anotasi Bounding Box
                            </p>
                            <a :href="result.annotated_image" target="_blank"
                                class="text-[10px] font-bold text-slate-400 hover:text-white transition flex items-center gap-1">
                                <i data-lucide="external-link" class="h-3 w-3"></i> Buka penuh
                            </a>
                        </div>
                        <img :src="result.annotated_image" alt="Annotated detection"
                            class="w-full object-contain max-h-80 bg-slate-900">
                    </x-card>

                </div>

                <!-- Detection Table (only if there are results) -->
                <template x-if="result.detections && result.detections.length > 0">
                    <x-card class="shadow-sm">
                        <div class="mb-4">
                            <h4 class="text-sm font-bold text-gray-900">Detail Deteksi Individual</h4>
                            <p class="text-xs text-gray-400 font-semibold mt-0.5">Setiap objek yang terdeteksi beserta koordinat bounding box dan confidence score.</p>
                        </div>
                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="w-full text-xs">
                                <thead class="bg-slate-50 border-b border-slate-100">
                                    <tr>
                                        <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">#</th>
                                        <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                                        <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">Confidence</th>
                                        <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">Koordinat (x1,y1,x2,y2)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <template x-for="(det, i) in result.detections" :key="i">
                                        <tr class="hover:bg-slate-50/50 transition-colors">
                                            <td class="px-4 py-2.5 font-bold text-gray-400" x-text="i + 1"></td>
                                            <td class="px-4 py-2.5">
                                                <span class="inline-flex items-center gap-1 font-bold px-2 py-0.5 rounded-full text-[10px] uppercase"
                                                    :class="det.class === 'Healthy' ? 'bg-green-50 text-green-700 border border-green-200'
                                                           : det.class === 'Infested' ? 'bg-red-50 text-red-700 border border-red-200'
                                                           : 'bg-amber-50 text-amber-700 border border-amber-200'"
                                                    x-text="det.class === 'Healthy' ? 'Sehat' : det.class === 'Infested' ? 'Terdampak' : 'Tidak Sehat'">
                                                </span>
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                        <div class="h-full rounded-full bg-green-500" :style="'width: ' + (det.conf * 100) + '%'"></div>
                                                    </div>
                                                    <span class="font-bold text-gray-700" x-text="(det.conf * 100).toFixed(1) + '%'"></span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2.5 font-mono text-gray-500"
                                                x-text="det.x1 + ', ' + det.y1 + ', ' + det.x2 + ', ' + det.y2">
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </x-card>
                </template>

                <!-- No detections -->
                <template x-if="result.total === 0">
                    <x-card class="shadow-sm">
                        <div class="flex items-center gap-3 py-2">
                            <i data-lucide="scan-search" class="h-5 w-5 text-gray-300"></i>
                            <p class="text-sm font-semibold text-gray-400">Tidak ada objek pohon yang terdeteksi pada gambar ini dengan threshold confidence 25%.</p>
                        </div>
                    </x-card>
                </template>

            </div>
        </template>

    </div>

    <style>
        @keyframes shimmer {
            0%   { background-position: 200% center; }
            100% { background-position: -200% center; }
        }
    </style>
</x-layouts.app>
