<x-layouts.app>
    <x-slot:title>Analisis Citra</x-slot:title>

    <div class="max-w-4xl mx-auto space-y-8" x-data="{
        /* ── Tab switcher ────────────────────────────────────────── */
        activeTab: 'full', // 'full' | 'tile'

        /* ── Tile analysis state ─────────────────────────────────── */
        tileStage: 'idle',   // idle | analyzing | done | error
        tileSelectedSample: null,
        tileFileSelected: false,
        tileFileName: '',
        tileFileSizeStr: '',
        tileDragging: false,
        tileFileRef: null,
        tileResult: null,
        tileErrorMsg: '',
        get tileIsReady() { return this.tileSelectedSample !== null || this.tileFileSelected; },
        get tileStatusLabel() {
            if (!this.tileResult) return '';
            if (this.tileResult.total === 0) return 'Tidak Ada Pohon Terdeteksi';
            if (this.tileResult.infested > 0) return 'Terdampak Ulat Kantong';
            if (this.tileResult.unhealthy > 0) return 'Tidak Sehat (Ganoderma)';
            return 'Kondisi Sehat';
        },
        get tileStatusBadge() {
            if (!this.tileResult) return '';
            if (this.tileResult.infested > 0) return 'bg-red-50 text-red-700 border-red-200';
            if (this.tileResult.unhealthy > 0) return 'bg-amber-50 text-amber-700 border-amber-200';
            return 'bg-green-50 text-green-700 border-green-200';
        },
        selectSample(key) {
            this.tileSelectedSample = key;
            this.tileFileSelected = false; this.tileFileRef = null;
            this.tileResult = null; this.tileStage = 'idle';
        },
        triggerTileInput() { this.$refs.tileInput.click(); },
        handleTileSelect(e) {
            const files = e.target.files || e.dataTransfer.files;
            if (!files.length) return;
            const file = files[0];
            if (!file.type.match(/image\/(jpeg|png)/)) { alert('Format harus JPEG atau PNG!'); return; }
            this.tileFileRef = file;
            this.tileFileName = file.name;
            this.tileFileSizeStr = (file.size / 1024).toFixed(0) + ' KB';
            this.tileFileSelected = true;
            this.tileSelectedSample = null;
            this.tileResult = null; this.tileStage = 'idle';
        },
        clearTile() {
            this.tileFileRef = null; this.tileFileSelected = false;
            this.tileFileName = ''; this.tileSelectedSample = null;
            this.tileResult = null; this.tileStage = 'idle';
        },
        runTileAnalysis() {
            if (!this.tileIsReady) return;
            this.tileStage = 'analyzing'; this.tileResult = null; this.tileErrorMsg = '';
            const fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            if (this.tileSelectedSample) { fd.append('sample', this.tileSelectedSample); }
            else { fd.append('image', this.tileFileRef); }
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route('analisis-tile.analyze') }}');
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.onload = () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try { this.tileResult = JSON.parse(xhr.responseText); this.tileStage = 'done'; }
                    catch(e) { this.tileErrorMsg = 'Respons server tidak valid.'; this.tileStage = 'error'; }
                } else {
                    try { this.tileErrorMsg = JSON.parse(xhr.responseText).message || 'Gagal.'; }
                    catch(e) { this.tileErrorMsg = 'Error ' + xhr.status; }
                    this.tileStage = 'error';
                }
            };
            xhr.onerror = () => { this.tileErrorMsg = 'Kesalahan jaringan.'; this.tileStage = 'error'; };
            xhr.send(fd);
        },

        /* ── Block selection ───────────────────────────────────────── */
        blockSelection: '',
        customBlockName: '',
        blockName: '',
        existingBlocks: {{ json_encode($existingBlocks) }},
        isBlockExists(name) {
            if (!name) return false;
            return this.existingBlocks.map(b => b.toLowerCase().trim()).includes(name.toLowerCase().trim());
        },
        handleBlockSelectionChange() {
            if (this.blockSelection === 'custom') {
                this.blockName = this.customBlockName;
            } else {
                this.blockName = this.blockSelection;
            }
        },

        /* ── File state ─────────────────────────────────────────────── */
        fileSelected: false,
        fileName: '',
        fileSizeStr: '',
        isDragging: false,
        fileReference: null,

        /* ── Pipeline state ─────────────────────────────────────────── */
        // Stages: idle | beginning | uploading | processing | done
        stage: 'idle',

        // The DB analysis ID obtained from the /begin endpoint
        analysisId: null,

        // Upload progress (0-100)
        uploadProgress: 0,
        uploadedBytes: 0,
        totalBytes: 0,
        uploadSpeed: '',       // e.g. '2.4 MB/s'
        uploadEta: '',         // e.g. '~12s left'
        uploadSpeedSamples: [],

        // AI processing step label
        aiStep: 'Menjalankan deteksi AI pada citra...',
        aiSteps: [
            'Membaca data geospasial perkebunan...',
            'Menyiapkan tile segmentasi citra...',
            'Menganalisis populasi & mendeteksi kesehatan pohon...',
            'Menerapkan Non-Maximum Suppression...',
            'Membuat overlay deteksi & laporan GeoJSON...',
            'Menyusun laporan analisis akhir...',
        ],

        /* ── LocalStorage helpers ────────────────────────────────────── */
        LS_ID_KEY: 'pv_analysis_id',
        LS_BLOCK_KEY: 'pv_block_name',
        LS_STATUS_KEY: 'pv_status',
        LS_TEMP_KEY: 'pv_temp_path',

        saveSession(id, blockName, status, tempPath) {
            localStorage.setItem(this.LS_ID_KEY, id);
            localStorage.setItem(this.LS_BLOCK_KEY, blockName);
            localStorage.setItem(this.LS_STATUS_KEY, status);
            if (tempPath) localStorage.setItem(this.LS_TEMP_KEY, tempPath);
        },
        clearSession() {
            localStorage.removeItem(this.LS_ID_KEY);
            localStorage.removeItem(this.LS_BLOCK_KEY);
            localStorage.removeItem(this.LS_STATUS_KEY);
            localStorage.removeItem(this.LS_TEMP_KEY);
        },

        /* ── Lifecycle ───────────────────────────────────────────────── */
        init() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('tab') === 'tile') {
                this.activeTab = 'tile';
            }

            // On page load, check if there was an in-progress analysis
            let savedId     = localStorage.getItem(this.LS_ID_KEY);
            let savedStatus = localStorage.getItem(this.LS_STATUS_KEY);
            let savedBlock  = localStorage.getItem(this.LS_BLOCK_KEY);
            let savedTemp   = localStorage.getItem(this.LS_TEMP_PATH);

            if (savedId && savedStatus === 'processing') {
                // Upload already done – go straight to AI processing
                this.analysisId = parseInt(savedId);
                this.blockName  = savedBlock || '';
                this.stage      = 'processing';
                this.uploadProgress = 100;
                this.startAiProcessing(savedTemp || '');
            }
        },

        /* ── File select ─────────────────────────────────────────────── */
        triggerFileInput() {
            if (this.stage !== 'idle') return;
            this.$refs.fileInput.click();
        },
        handleFileSelect(e) {
            const files = e.target.files || e.dataTransfer.files;
            if (files.length === 0) return;
            const file = files[0];
            if (!file.name.match(/\.(tif|tiff)$/i)) {
                alert('Format file salah! Harap unggah citra GeoTIFF (.tif atau .tiff)');
                return;
            }
            this.fileReference = file;
            this.fileName      = file.name;
            this.fileSizeStr   = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            this.totalBytes    = file.size;
            this.fileSelected  = true;
            this.stage         = 'idle';
        },

        /* ── Begin: create DB record, then start upload ──────────────── */
        startAnalysis() {
            if (!this.blockName) {
                alert('Silakan pilih nama blok terlebih dahulu!');
                return;
            }
            if (!this.fileReference) {
                alert('Silakan pilih berkas citra GeoTIFF terlebih dahulu!');
                return;
            }
            if (this.isBlockExists(this.blockName)) return;

            this.stage = 'beginning';

            let formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('block_name', this.blockName);

            let xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route('analisis-baru.begin') }}');
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.onload = () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    let res;
                    try { res = JSON.parse(xhr.responseText); } catch(e) {
                        alert('Respons tidak valid dari server saat memulai analisis.');
                        this.stage = 'idle'; return;
                    }
                    this.analysisId = res.analysis_id;
                    this.saveSession(this.analysisId, this.blockName, 'uploading', '');
                    this.startUpload();
                } else {
                    let msg = 'Gagal memulai analisis.';
                    try { msg = JSON.parse(xhr.responseText).message || msg; } catch(e) {}
                    alert(msg);
                    this.stage = 'idle';
                }
            };
            xhr.onerror = () => { alert('Kesalahan jaringan saat memulai analisis.'); this.stage = 'idle'; };
            xhr.send(formData);
        },

        /* ── Upload: chunked upload with real progress ───────────────── */
        startUpload() {
            this.stage          = 'uploading';
            this.uploadProgress = 0;
            this.uploadedBytes  = 0;
            this.uploadSpeedSamples = [];

            const file        = this.fileReference;
            const fileUuid    = 'uav_' + file.name.replace(/[^a-zA-Z0-9\._-]/g, '') + '_' + file.size;
            const chunkSize   = 2 * 1024 * 1024; // 2 MB
            const totalChunks = Math.ceil(file.size / chunkSize);
            let currentIndex  = 0;
            let retryCount    = 0;
            const maxRetries  = 5;
            let lastTimestamp = Date.now();
            let lastBytes     = 0;

            const updateSpeed = (newBytes) => {
                const now    = Date.now();
                const dt     = (now - lastTimestamp) / 1000; // seconds
                const db     = newBytes - lastBytes;
                if (dt > 0) {
                    const bps = db / dt;
                    this.uploadSpeedSamples.push(bps);
                    if (this.uploadSpeedSamples.length > 5) this.uploadSpeedSamples.shift();
                    const avg = this.uploadSpeedSamples.reduce((a,b) => a+b, 0) / this.uploadSpeedSamples.length;
                    const mbps = avg / (1024 * 1024);
                    this.uploadSpeed = mbps.toFixed(1) + ' MB/s';
                    const remaining = file.size - newBytes;
                    const etaSec = avg > 0 ? Math.round(remaining / avg) : 0;
                    this.uploadEta = etaSec > 0 ? '~' + etaSec + 's tersisa' : '';
                }
                lastTimestamp = now;
                lastBytes     = newBytes;
            };

            const uploadNext = () => {
                if (this.stage !== 'uploading') return;

                if (currentIndex >= totalChunks) return;

                const start      = currentIndex * chunkSize;
                const end        = Math.min(start + chunkSize, file.size);
                const chunkSlice = file.slice(start, end);

                let fd = new FormData();
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('chunk', chunkSlice);
                fd.append('chunk_index', currentIndex);
                fd.append('total_chunks', totalChunks);
                fd.append('file_uuid', fileUuid);
                fd.append('filename', file.name);
                fd.append('analysis_id', this.analysisId);

                let xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route('analisis-baru.upload-chunk') }}');
                xhr.setRequestHeader('Accept', 'application/json');

                // Track upload progress for this chunk via XHR upload events
                xhr.upload.onprogress = (ev) => {
                    if (ev.lengthComputable) {
                        const chunkUploaded = start + ev.loaded;
                        this.uploadedBytes  = chunkUploaded;
                        this.uploadProgress = Math.min(99, Math.round((chunkUploaded / file.size) * 100));
                        updateSpeed(chunkUploaded);
                    }
                };

                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        let res;
                        try { res = JSON.parse(xhr.responseText); } catch(e) {
                            alert('Respon server tidak valid.'); this.stage = 'idle'; return;
                        }
                        retryCount = 0;

                        if (res.completed) {
                            this.uploadProgress = 100;
                            this.uploadedBytes  = file.size;
                            this.uploadSpeed    = '';
                            this.uploadEta      = '';
                            // Save processing status to localStorage
                            this.saveSession(this.analysisId, this.blockName, 'processing', res.temp_path);
                            // Transition to AI processing phase
                            this.startAiProcessing(res.temp_path);
                        } else {
                            currentIndex++;
                            uploadNext();
                        }
                    } else {
                        if (xhr.status >= 500 && retryCount < maxRetries) {
                            retryCount++;
                            setTimeout(uploadNext, retryCount * 1500);
                        } else {
                            alert('Gagal mengunggah bagian file (Status ' + xhr.status + '): ' + xhr.responseText.substring(0, 300));
                            this.stage = 'idle';
                        }
                    }
                };

                xhr.onerror = () => {
                    if (retryCount < maxRetries) {
                        retryCount++;
                        setTimeout(uploadNext, retryCount * 1500);
                    } else {
                        alert('Kesalahan jaringan saat mengunggah bagian file.');
                        this.stage = 'idle';
                    }
                };

                xhr.send(fd);
            };

            uploadNext();
        },

        /* ── AI Processing: send to /process endpoint ─────────────────── */
        startAiProcessing(tempPath) {
            this.stage  = 'processing';
            this.aiStep = this.aiSteps[0];

            // Rotate AI step labels every 7 seconds while waiting
            let stepIdx = 0;
            let stepInterval = setInterval(() => {
                stepIdx = (stepIdx + 1) % this.aiSteps.length;
                this.aiStep = this.aiSteps[stepIdx];
            }, 7000);

            let fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('analysis_id', this.analysisId);
            fd.append('temp_path', tempPath);

            let xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route('analisis-baru.process') }}');
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.timeout = 0; // No timeout – AI can take several minutes

            xhr.onload = () => {
                clearInterval(stepInterval);
                if (xhr.status >= 200 && xhr.status < 300) {
                    let res;
                    try { res = JSON.parse(xhr.responseText); } catch(e) {
                        alert('Respons tidak valid setelah analisis selesai.'); return;
                    }
                    this.stage  = 'done';
                    this.aiStep = 'Analisis selesai! Mengalihkan...';
                    this.clearSession();
                    setTimeout(() => { window.location.href = res.redirect; }, 800);
                } else {
                    let msg = 'Gagal menjalankan analisis AI.';
                    try { msg = JSON.parse(xhr.responseText).message || msg; } catch(e) {}
                    alert('Gagal (Status ' + xhr.status + '): ' + msg);
                    this.stage = 'idle';
                    this.clearSession();
                }
            };

            xhr.onerror = () => {
                clearInterval(stepInterval);
                alert('Kesalahan jaringan saat menjalankan analisis AI.');
                this.stage = 'idle';
                this.clearSession();
            };

            xhr.send(fd);
        },

        /* ── Reset ───────────────────────────────────────────────────── */
        resetForm() {
            this.clearSession();
            this.blockSelection   = '';
            this.customBlockName  = '';
            this.blockName        = '';
            this.fileSelected     = false;
            this.fileName         = '';
            this.fileSizeStr      = '';
            this.fileReference    = null;
            this.stage            = 'idle';
            this.analysisId       = null;
            this.uploadProgress   = 0;
            this.uploadedBytes    = 0;
            this.totalBytes       = 0;
            this.uploadSpeed      = '';
            this.uploadEta        = '';
        }
    }">

        <!-- Header -->
        <div class="flex items-center gap-4">
            <x-button variant="outline" href="/dashboard" icon="arrow-left" class="!p-2.5 !rounded-xl"></x-button>
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Analisis Citra</h2>
                <p class="text-sm font-medium text-gray-500 mt-0.5">Analisis kebun penuh dari GeoTIFF atau uji deteksi cepat pada tile tunggal.</p>
            </div>
        </div>

        <!-- Tab Switcher -->
        <div x-show="stage === 'idle'" class="flex gap-1 p-1 bg-slate-100 rounded-2xl">
            <button @click="activeTab = 'full'; tileResult = null"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-sm font-bold transition-all duration-200"
                :class="activeTab === 'full' ? 'bg-white text-green-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'">
                <i data-lucide="satellite-dish" class="h-4 w-4"></i>
                Analisis Penuh GeoTIFF
            </button>
            <button @click="activeTab = 'tile'"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-sm font-bold transition-all duration-200"
                :class="activeTab === 'tile' ? 'bg-white text-green-700 shadow-sm' : 'text-gray-500 hover:text-gray-700'">
                <i data-lucide="scan-search" class="h-4 w-4"></i>
                Uji Tile Cepat
            </button>
        </div>

        <!-- ═══ FULL ANALYSIS FORM ═══ -->
        <x-card x-show="stage === 'idle' && activeTab === 'full'" class="shadow-sm">
            <div class="space-y-6">

                <!-- Input Nama Blok -->
                <div>
                    <label for="block_selection" class="block text-sm font-bold text-gray-700 mb-2">Nama Blok / Lokasi <span class="text-red-500">*</span></label>

                    <select id="block_selection" x-model="blockSelection" @change="handleBlockSelectionChange()"
                        class="w-full rounded-xl border border-gray-200 py-3.5 px-4 text-sm font-medium text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-600 transition duration-200">
                        <option value="">Pilih Blok / Lokasi...</option>
                        @for ($i = 1; $i <= 15; $i++)
                            @php
                                $blockTitle = "Blok " . $i;
                                $isAnalyzed = in_array($blockTitle, $existingBlocks);
                            @endphp
                            <option value="{{ $blockTitle }}" {{ $isAnalyzed ? 'disabled class=text-gray-400' : '' }}>
                                {{ $blockTitle }} {{ $isAnalyzed ? '— Sudah Dianalisis' : '' }}
                            </option>
                        @endfor
                        <option value="custom">Tulis Manual (Isi Sendiri)...</option>
                    </select>

                    <div x-show="blockSelection === 'custom'" x-transition class="mt-3">
                        <label for="custom_block_name" class="block text-xs font-bold text-gray-500 mb-1">Masukkan Nama Blok/Lokasi Secara Manual</label>
                        <input type="text" id="custom_block_name" x-model="customBlockName" @input="blockName = customBlockName" placeholder="Contoh: Blok C-14 Utara"
                            class="w-full rounded-xl border border-gray-200 py-3 px-4 text-sm font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-600 transition duration-200">
                    </div>

                    <template x-if="blockName && isBlockExists(blockName)">
                        <div class="mt-2.5 flex items-center gap-2 text-xs font-bold text-red-600 bg-red-50 border border-red-100 rounded-xl py-2 px-3">
                            <i data-lucide="alert-triangle" class="h-4 w-4 shrink-0 text-red-500"></i>
                            <span>Blok ini sudah dianalisis sebelumnya dan tidak dapat dianalisis kembali.</span>
                        </div>
                    </template>
                </div>

                <!-- File Upload Zone -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Citra UAV GeoTIFF (.tif / .tiff) <span class="text-red-500">*</span></label>

                    <div
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="isDragging = false; handleFileSelect($event)"
                        @click="triggerFileInput()"
                        class="border-2 border-dashed rounded-2xl p-8 text-center cursor-pointer transition-all duration-200 flex flex-col items-center justify-center min-h-[200px]"
                        :class="isDragging ? 'border-green-600 bg-green-50/20 ring-4 ring-green-600/10' : (fileSelected ? 'border-green-200 bg-slate-50/50' : 'border-gray-200 hover:border-green-500 hover:bg-slate-50/30')"
                    >
                        <input type="file" x-ref="fileInput" @change="handleFileSelect" class="hidden" accept=".tif,.tiff">

                        <div class="p-4 bg-slate-50 border border-slate-100 rounded-2xl text-gray-400 mb-4 transition duration-300"
                            :class="fileSelected ? 'bg-green-50 border-green-100 text-green-600' : ''">
                            <i :data-lucide="fileSelected ? 'file-check' : 'upload-cloud'" class="h-8 w-8"></i>
                        </div>

                        <template x-if="!fileSelected">
                            <div>
                                <p class="text-sm font-bold text-gray-900">Seret & letakkan file di sini, atau <span class="text-green-600">pilih file</span></p>
                                <p class="text-xs text-gray-400 font-medium mt-1.5">Mendukung format GeoTIFF (.tif, .tiff) hingga 250 MB</p>
                            </div>
                        </template>

                        <template x-if="fileSelected">
                            <div class="space-y-1">
                                <p class="text-sm font-bold text-gray-900 truncate max-w-lg" x-text="fileName"></p>
                                <p class="text-xs text-gray-400 font-bold" x-text="'Ukuran: ' + fileSizeStr"></p>
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full mt-2 uppercase">File Siap</span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="border-t border-gray-50 pt-6 flex items-center justify-end gap-3">
                    <x-button variant="outline" href="/dashboard">Batal</x-button>
                    <x-button variant="primary" icon="zap" @click="startAnalysis()" ::disabled="!fileSelected || !blockName || isBlockExists(blockName)">
                        Mulai Analisis
                    </x-button>
                </div>
            </div>
        </x-card>

        <!-- ═══════════════════════════════════════════════════════════ -->
        <!-- BEGINNING — waiting for DB record creation                -->
        <!-- ═══════════════════════════════════════════════════════════ -->
        <x-card x-show="stage === 'beginning'" class="shadow-sm py-10 px-6" style="display:none;">
            <div class="max-w-sm mx-auto text-center space-y-4">
                <div class="inline-flex p-4 rounded-2xl bg-green-50 border border-green-100 text-green-600">
                    <i data-lucide="loader-circle" class="h-8 w-8 animate-spin"></i>
                </div>
                <p class="text-sm font-bold text-gray-700">Mempersiapkan sesi analisis...</p>
            </div>
        </x-card>

        <!-- ═══════════════════════════════════════════════════════════ -->
        <!-- UPLOADING — split from AI, shows real byte progress        -->
        <!-- ═══════════════════════════════════════════════════════════ -->
        <x-card x-show="stage === 'uploading'" class="shadow-sm" style="display:none;">
            <div class="space-y-6 px-2">

                <!-- Header -->
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Mengunggah Citra ke Server</h3>
                        <p class="text-xs text-gray-400 font-semibold mt-0.5" x-text="fileName"></p>
                    </div>
                    <span class="text-2xl font-black tabular-nums" :class="uploadProgress < 100 ? 'text-green-600' : 'text-emerald-600'" x-text="uploadProgress + '%'"></span>
                </div>

                <!-- Big upload bar (YouTube-style) -->
                <div>
                    <div class="w-full bg-slate-100 rounded-full overflow-hidden" style="height: 10px; border-radius: 99px;">
                        <div class="h-full rounded-full transition-all duration-200"
                            style="background: linear-gradient(90deg, #16a34a, #059669, #10b981);"
                            :style="'width: ' + uploadProgress + '%; transition: width 0.2s ease;'">
                        </div>
                    </div>
                    <!-- Thin shimmer line below bar -->
                    <div class="mt-1 flex items-center justify-between text-[10px] font-semibold text-gray-400">
                        <span x-text="(uploadedBytes / (1024*1024)).toFixed(1) + ' MB / ' + (totalBytes / (1024*1024)).toFixed(1) + ' MB'"></span>
                        <span x-text="uploadSpeed + (uploadEta ? '  ·  ' + uploadEta : '')"></span>
                    </div>
                </div>

                <!-- Info -->
                <div class="bg-amber-50 border border-amber-100 rounded-2xl px-4 py-3 flex items-start gap-3">
                    <i data-lucide="info" class="h-4 w-4 text-amber-500 shrink-0 mt-0.5"></i>
                    <p class="text-xs text-amber-700 font-semibold leading-relaxed">
                        Berkas sedang diunggah ke server. Jangan tutup tab ini. Jika terjadi gangguan koneksi, sistem akan mencoba ulang secara otomatis.
                    </p>
                </div>
            </div>
        </x-card>

        <!-- ═══════════════════════════════════════════════════════════ -->
        <!-- PROCESSING — AI detection, indeterminate                   -->
        <!-- ═══════════════════════════════════════════════════════════ -->
        <x-card x-show="stage === 'processing' || stage === 'done'" class="py-12 px-6 shadow-sm" style="display:none;">
            <div class="max-w-md mx-auto text-center space-y-6">

                <!-- Radar animation -->
                <div class="relative flex items-center justify-center h-24 w-24 mx-auto">
                    <span class="animate-ping absolute inline-flex h-20 w-20 rounded-full bg-green-400 opacity-20"></span>
                    <span class="animate-pulse absolute inline-flex h-14 w-14 rounded-full bg-green-100/50"></span>
                    <div class="relative z-10 p-4 bg-green-600 text-white rounded-3xl shadow-xl shadow-green-600/20">
                        <i data-lucide="scan-face" class="h-8 w-8 animate-pulse"></i>
                    </div>
                </div>

                <div class="space-y-1">
                    <h3 class="text-lg font-bold text-gray-900">Analisis AI Sedang Berjalan</h3>
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider animate-pulse" x-text="aiStep"></p>
                </div>

                <!-- Upload complete indicator -->
                <div class="flex items-center gap-3 bg-green-50 border border-green-100 rounded-2xl px-4 py-3">
                    <div class="p-1.5 bg-green-600 rounded-full shrink-0">
                        <i data-lucide="check" class="h-3.5 w-3.5 text-white"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-bold text-green-700">Berkas Terunggah 100%</p>
                        <p class="text-[10px] text-green-600 font-semibold" x-text="fileName"></p>
                    </div>
                </div>

                <!-- Indeterminate progress -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold text-gray-600">
                        <span>Proses Deteksi AI</span>
                        <span class="text-gray-400 font-semibold animate-pulse">Memproses...</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden border border-slate-200/50">
                        <div class="h-full rounded-full animate-[shimmer_1.6s_ease-in-out_infinite]"
                             style="width: 100%; background: linear-gradient(90deg, #bbf7d0 0%, #16a34a 40%, #bbf7d0 60%, #bbf7d0 100%); background-size: 200% 100%; animation: shimmer 1.6s ease-in-out infinite;">
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4">
                    <p class="text-xs text-gray-500 font-semibold leading-relaxed">
                        Sistem mendeteksi kondisi setiap pohon kelapa sawit pada citra. Proses ini membutuhkan waktu beberapa menit. Anda akan dialihkan otomatis saat selesai.
                    </p>
                </div>
            </div>
        </x-card>


        <!-- ═══ TILE ANALYSIS SECTION ═══ -->
        <div x-show="stage === 'idle' && activeTab === 'tile'" style="display:none;" class="space-y-6">

            <!-- Input card -->
            <x-card class="shadow-sm">
                <div class="space-y-6">

                    <!-- Sample thumbnails -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">
                            <i data-lucide="image" class="inline h-4 w-4 mr-1 text-green-600"></i>
                            Pilih Gambar Contoh (Cepat)
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <template x-for="s in [{key:'healthy',label:'Sehat',icon:'shield-check',color:'green',src:'{{ asset('images/health.jpg') }}',name:'health.jpg'},{key:'unhealthy',label:'Tidak Sehat',icon:'leaf',color:'amber',src:'{{ asset('images/unhealthy.png') }}',name:'unhealthy.png'},{key:'infested',label:'Terdampak',icon:'bug',color:'red',src:'{{ asset('images/infested.png') }}',name:'infested.png'}]" :key="s.key">
                                <button type="button" @click="selectSample(s.key)"
                                    class="group relative rounded-2xl overflow-hidden border-2 focus:outline-none transition-all duration-200"
                                    :class="tileSelectedSample === s.key ? `border-${s.color}-500 ring-4 ring-${s.color}-500/15 shadow-lg` : `border-gray-100 hover:border-${s.color}-300`">
                                    <img :src="s.src" :alt="s.label" class="w-full h-36 object-cover transition-transform duration-300 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex flex-col items-start justify-end p-3">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full"
                                            :class="tileSelectedSample === s.key ? `bg-${s.color}-500 text-white` : 'bg-white/20 text-white backdrop-blur-sm'">
                                            <i :data-lucide="s.icon" class="h-3 w-3"></i>
                                            <span x-text="s.label"></span>
                                        </span>
                                        <p class="text-[11px] text-white/80 font-semibold mt-0.5" x-text="s.name"></p>
                                    </div>
                                    <template x-if="tileSelectedSample === s.key">
                                        <div class="absolute top-2 right-2 bg-green-500 text-white rounded-full p-0.5">
                                            <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                        </div>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-px bg-gray-100"></div>
                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">atau unggah gambar sendiri</span>
                        <div class="flex-1 h-px bg-gray-100"></div>
                    </div>

                    <!-- Upload zone -->
                    <div
                        @dragover.prevent="tileDragging = true"
                        @dragleave.prevent="tileDragging = false"
                        @drop.prevent="tileDragging = false; handleTileSelect($event)"
                        @click="triggerTileInput()"
                        class="border-2 border-dashed rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 flex flex-col items-center justify-center min-h-[140px]"
                        :class="tileDragging ? 'border-green-600 bg-green-50/20 ring-4 ring-green-600/10' : (tileFileSelected ? 'border-green-200 bg-slate-50/50' : 'border-gray-200 hover:border-green-500 hover:bg-slate-50/30')">
                        <input type="file" x-ref="tileInput" @change="handleTileSelect" class="hidden" accept=".jpg,.jpeg,.png">
                        <div class="p-3 rounded-xl mb-3 transition duration-300"
                            :class="tileFileSelected ? 'bg-green-50 border border-green-100 text-green-600' : 'bg-slate-50 border border-slate-100 text-gray-400'">
                            <i :data-lucide="tileFileSelected ? 'file-check' : 'image-up'" class="h-7 w-7"></i>
                        </div>
                        <template x-if="!tileFileSelected">
                            <div>
                                <p class="text-sm font-bold text-gray-900">Seret & letakkan gambar, atau <span class="text-green-600">pilih file</span></p>
                                <p class="text-xs text-gray-400 font-medium mt-1">Mendukung JPEG dan PNG</p>
                            </div>
                        </template>
                        <template x-if="tileFileSelected">
                            <div class="space-y-1" @click.stop>
                                <p class="text-sm font-bold text-gray-900" x-text="tileFileName"></p>
                                <p class="text-xs text-gray-400 font-bold" x-text="tileFileSizeStr"></p>
                                <button type="button" @click="clearTile()" class="inline-flex items-center gap-1 text-[10px] font-bold text-red-500 hover:text-red-700 mt-1">
                                    <i data-lucide="x" class="h-3 w-3"></i> Hapus
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- Actions -->
                    <div class="border-t border-gray-50 pt-5 flex items-center justify-between">
                        <p class="text-xs text-gray-400 font-semibold">
                            <span x-show="!tileIsReady">Pilih contoh atau unggah gambar untuk memulai.</span>
                            <span x-show="tileIsReady && tileSelectedSample" x-text="'Contoh terpilih: ' + tileSelectedSample"></span>
                            <span x-show="tileIsReady && tileFileSelected" x-text="'File: ' + tileFileName"></span>
                        </p>
                        <x-button variant="primary" icon="scan-eye" @click="runTileAnalysis()" ::disabled="!tileIsReady || tileStage === 'analyzing'">
                            <span x-text="tileStage === 'analyzing' ? 'Mendeteksi...' : 'Jalankan Deteksi'">Jalankan Deteksi</span>
                        </x-button>
                    </div>
                </div>
            </x-card>

            <!-- Analyzing -->
            <x-card x-show="tileStage === 'analyzing'" class="py-10 shadow-sm" style="display:none;">
                <div class="max-w-xs mx-auto text-center space-y-4">
                    <div class="relative flex items-center justify-center h-20 w-20 mx-auto">
                        <span class="animate-ping absolute inline-flex h-16 w-16 rounded-full bg-green-400 opacity-20"></span>
                        <div class="relative z-10 p-4 bg-green-600 text-white rounded-2xl shadow-lg">
                            <i data-lucide="scan-eye" class="h-7 w-7 animate-pulse"></i>
                        </div>
                    </div>
                    <p class="text-base font-bold text-gray-900">Model AI Mendeteksi...</p>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        <div class="h-full rounded-full" style="width:100%; background:linear-gradient(90deg,#bbf7d0 0%,#16a34a 40%,#bbf7d0 60%,#bbf7d0 100%); background-size:200% 100%; animation:shimmer 1.5s ease-in-out infinite;"></div>
                    </div>
                </div>
            </x-card>

            <!-- Error -->
            <x-card x-show="tileStage === 'error'" class="shadow-sm" style="display:none;">
                <div class="flex items-start gap-4 p-2">
                    <div class="p-3 bg-red-50 border border-red-100 rounded-2xl text-red-500 shrink-0"><i data-lucide="alert-circle" class="h-6 w-6"></i></div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">Deteksi Gagal</p>
                        <p class="text-xs text-red-600 font-semibold mt-0.5" x-text="tileErrorMsg"></p>
                        <button @click="tileStage = 'idle'" class="mt-2 text-xs font-bold text-gray-500 hover:text-gray-700 underline">Coba Lagi</button>
                    </div>
                </div>
            </x-card>

            <!-- Results -->
            <template x-if="tileStage === 'done' && tileResult">
                <div class="space-y-5">
                    <!-- Status banner -->
                    <x-card class="shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="p-4 rounded-2xl border shrink-0" :class="tileStatusBadge">
                                <i :data-lucide="tileResult.infested > 0 ? 'bug' : tileResult.unhealthy > 0 ? 'leaf' : 'shield-check'" class="h-7 w-7"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-0.5">Hasil Deteksi Tile</p>
                                <h3 class="text-xl font-black text-gray-900" x-text="tileStatusLabel"></h3>
                                <p class="text-xs font-semibold text-gray-500 mt-0.5">
                                    <span x-text="tileResult.total + ' objek terdeteksi'"></span>
                                    &nbsp;·&nbsp;
                                    <span :class="tileResult.health_percentage >= 85 ? 'text-green-600' : tileResult.health_percentage >= 60 ? 'text-amber-600' : 'text-red-600'" class="font-bold" x-text="'Kesehatan: ' + tileResult.health_percentage.toFixed(1) + '%'"></span>
                                </p>
                            </div>
                            <x-button variant="outline" icon="rotate-ccw" @click="clearTile(); tileStage='idle'" class="!py-2 !px-3 text-xs shrink-0">Uji Ulang</x-button>
                        </div>
                    </x-card>

                    <!-- Stats + image -->
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
                        <div class="md:col-span-2 grid grid-cols-1 gap-3">
                            <x-card class="shadow-sm"><div class="flex items-center gap-3"><div class="p-3 rounded-xl bg-green-50 border border-green-100"><i data-lucide="shield-check" class="h-5 w-5 text-green-600"></i></div><div><p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Sehat</p><p class="text-2xl font-black text-green-600" x-text="tileResult.healthy"></p></div></div></x-card>
                            <x-card class="shadow-sm"><div class="flex items-center gap-3"><div class="p-3 rounded-xl bg-red-50 border border-red-100"><i data-lucide="bug" class="h-5 w-5 text-red-600"></i></div><div><p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Terdampak</p><p class="text-2xl font-black text-red-600" x-text="tileResult.infested"></p></div></div></x-card>
                            <x-card class="shadow-sm"><div class="flex items-center gap-3"><div class="p-3 rounded-xl bg-amber-50 border border-amber-100"><i data-lucide="leaf" class="h-5 w-5 text-amber-600"></i></div><div><p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tidak Sehat</p><p class="text-2xl font-black text-amber-600" x-text="tileResult.unhealthy"></p></div></div></x-card>
                        </div>
                        <x-card class="md:col-span-3 shadow-sm overflow-hidden !p-0">
                            <div class="bg-slate-800 px-4 py-2.5 flex items-center justify-between">
                                <p class="text-xs font-bold text-slate-300 flex items-center gap-1.5"><i data-lucide="scan-face" class="h-3.5 w-3.5"></i> Hasil Anotasi</p>
                                <a :href="tileResult.annotated_image" target="_blank" class="text-[10px] font-bold text-slate-400 hover:text-white flex items-center gap-1"><i data-lucide="external-link" class="h-3 w-3"></i> Buka penuh</a>
                            </div>
                            <img :src="tileResult.annotated_image" alt="Annotated" class="w-full object-contain max-h-80 bg-slate-900">
                        </x-card>
                    </div>

                    <!-- Detection table -->
                    <template x-if="tileResult.detections && tileResult.detections.length > 0">
                        <x-card class="shadow-sm">
                            <p class="text-sm font-bold text-gray-900 mb-3">Detail Setiap Deteksi</p>
                            <div class="overflow-x-auto rounded-xl border border-gray-100">
                                <table class="w-full text-xs">
                                    <thead class="bg-slate-50 border-b border-slate-100">
                                        <tr>
                                            <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">#</th>
                                            <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">Kelas</th>
                                            <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">Confidence</th>
                                            <th class="px-4 py-2.5 text-left font-bold text-gray-500 uppercase tracking-wider">BBox (x1,y1,x2,y2)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        <template x-for="(det, i) in tileResult.detections" :key="i">
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="px-4 py-2.5 font-bold text-gray-400" x-text="i+1"></td>
                                                <td class="px-4 py-2.5">
                                                    <span class="inline-flex items-center gap-1 font-bold px-2 py-0.5 rounded-full text-[10px] uppercase"
                                                        :class="det.class==='Healthy' ? 'bg-green-50 text-green-700 border border-green-200' : det.class==='Infested' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-700 border border-amber-200'"
                                                        x-text="det.class==='Healthy' ? 'Sehat' : det.class==='Infested' ? 'Terdampak' : 'Tidak Sehat'"></span>
                                                </td>
                                                <td class="px-4 py-2.5">
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-14 bg-slate-100 rounded-full h-1.5 overflow-hidden"><div class="h-full rounded-full bg-green-500" :style="'width:' + (det.conf*100) + '%'"></div></div>
                                                        <span class="font-bold text-gray-700" x-text="(det.conf*100).toFixed(1)+'%'"></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-2.5 font-mono text-gray-400" x-text="det.x1+', '+det.y1+', '+det.x2+', '+det.y2"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </x-card>
                    </template>
                </div>
            </template>
        </div>

    </div>

    <style>
        @keyframes shimmer {
            0%   { background-position: 200% center; }
            100% { background-position: -200% center; }
        }
    </style>
</x-layouts.app>

