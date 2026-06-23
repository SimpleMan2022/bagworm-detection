<x-layouts.app>
    <x-slot:title>Analisis Baru</x-slot:title>

    <div class="max-w-4xl mx-auto space-y-8" x-data="{
        blockName: '',
        description: '',
        fileSelected: false,
        fileName: '',
        fileSizeStr: '',
        isDragging: false,
        analysisStatus: 'idle', // idle, analyzing
        progress: 0,
        currentStep: '',
        steps: [
            'Mengunggah berkas citra UAV...',
            'Membaca data geospasial perkebunan...',
            'Menyiapkan pemrosesan peta...',
            'Menganalisis populasi & mendeteksi kesehatan pohon...',
            'Menyusun laporan analisis akhir...'
        ],
        triggerFileInput() {
            this.$refs.fileInput.click();
        },
        handleFileSelect(e) {
            const files = e.target.files || e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (!file.name.endsWith('.tif') && !file.name.endsWith('.tiff')) {
                    alert('Format file salah! Harap unggah citra GeoTIFF (.tif atau .tiff)');
                    return;
                }
                this.fileName = file.name;
                this.fileSizeStr = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                this.fileSelected = true;
                this.analysisStatus = 'idle';
            }
        },
        simulatePreset() {
            this.fileName = 'orthomosaic_uav_blok_c14_highres.tif';
            this.fileSizeStr = '148.42 MB';
            this.fileSelected = true;
            this.blockName = 'Blok C-14';
            this.description = 'Hasil terbang drone eBee X tanggal 4 Juni pagi hari.';
            this.analysisStatus = 'idle';
        },
        startAnalysis() {
            if (!this.blockName) {
                alert('Silakan masukkan nama blok terlebih dahulu!');
                return;
            }
            this.analysisStatus = 'analyzing';
            this.progress = 0;
            this.currentStep = this.steps[0];
            
            // Start simulated steps visual effect (progresses up to 85% while waiting for upload/predict)
            let stepInterval = setInterval(() => {
                if (this.progress < 85) {
                    this.progress += 1;
                    if (this.progress === 20) {
                        this.currentStep = this.steps[1];
                    } else if (this.progress === 40) {
                        this.currentStep = this.steps[2];
                    } else if (this.progress === 60) {
                        this.currentStep = this.steps[3];
                    } else if (this.progress === 80) {
                        this.currentStep = this.steps[4];
                    }
                }
            }, 250);

            // Get file data
            let fileInput = this.$refs.fileInput;
            let file = fileInput.files[0];
            let fileUuid = 'uav_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            
            if (!file) {
                // Preset simulation mode: send a small mock binary file in 1 chunk
                file = new File([new Uint8Array(100)], this.fileName, { type: 'image/tiff' });
            }

            const chunkSize = 1 * 1024 * 1024; // 1 MB chunks (fits under PHP default 2MB limit)
            const totalChunks = Math.ceil(file.size / chunkSize);
            let currentChunkIndex = 0;
            let retryCount = 0;
            const maxRetries = 5;

            const uploadNextChunk = () => {
                if (this.analysisStatus !== 'analyzing') return;

                const start = currentChunkIndex * chunkSize;
                const end = Math.min(start + chunkSize, file.size);
                const chunkSlice = file.slice(start, end);

                let chunkFormData = new FormData();
                chunkFormData.append('_token', '{{ csrf_token() }}');
                chunkFormData.append('chunk', chunkSlice);
                chunkFormData.append('chunk_index', currentChunkIndex);
                chunkFormData.append('total_chunks', totalChunks);
                chunkFormData.append('file_uuid', fileUuid);
                chunkFormData.append('filename', file.name);

                let xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route('analisis-baru.upload-chunk') }}');
                xhr.setRequestHeader('Accept', 'application/json');

                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        let response;
                        try {
                            response = JSON.parse(xhr.responseText);
                        } catch (e) {
                            clearInterval(stepInterval);
                            console.error('JSON Parse Error:', e, xhr.responseText);
                            alert('Gagal mengunggah: Respon server tidak valid (bukan JSON).\n\nDetail Respon:\n' + xhr.responseText.substring(0, 500));
                            this.analysisStatus = 'idle';
                            return;
                        }
                        
                        // Reset retry count upon successful upload
                        retryCount = 0;

                        // Update progress bar based on chunk uploads (occupies 0% - 50% range)
                        let chunkProgress = Math.round(((currentChunkIndex + 1) / totalChunks) * 50);
                        if (this.progress < chunkProgress) {
                            this.progress = chunkProgress;
                        }

                        if (response.completed) {
                            // All chunks uploaded and merged. Now submit the form metadata.
                            this.currentStep = 'Pengunggahan selesai. Menjalankan analisis AI...';
                            this.submitMetadata(response.temp_path, stepInterval);
                        } else {
                            // Upload next chunk with a short delay to prevent local server socket exhaustion
                            currentChunkIndex++;
                            setTimeout(() => {
                                uploadNextChunk();
                            }, 50);
                        }
                    } else {
                        // Retry on server errors (status 5xx)
                        if (xhr.status >= 500 && retryCount < maxRetries) {
                            retryCount++;
                            this.currentStep = `Server error ${xhr.status}. Mencoba kembali potongan #${currentChunkIndex + 1} (${retryCount}/${maxRetries})...`;
                            setTimeout(() => {
                                uploadNextChunk();
                            }, retryCount * 1500);
                        } else {
                            clearInterval(stepInterval);
                            alert('Gagal mengunggah bagian file (Status ' + xhr.status + '): ' + xhr.responseText.substring(0, 500));
                            this.analysisStatus = 'idle';
                        }
                    }
                };

                xhr.onerror = () => {
                    // Retry on network/connection drops
                    if (retryCount < maxRetries) {
                        retryCount++;
                        this.currentStep = `Koneksi terputus. Mencoba kembali potongan #${currentChunkIndex + 1} (${retryCount}/${maxRetries})...`;
                        console.warn(`Network error on chunk ${currentChunkIndex}. Retrying in ${retryCount * 1500}ms...`);
                        setTimeout(() => {
                            uploadNextChunk();
                        }, retryCount * 1500);
                    } else {
                        clearInterval(stepInterval);
                        alert('Kesalahan jaringan saat mengunggah bagian file setelah beberapa kali percobaan.');
                        this.analysisStatus = 'idle';
                    }
                };

                xhr.send(chunkFormData);
            };

            // Start upload process
            uploadNextChunk();
        },
        submitMetadata(tempPath, stepInterval) {
            let metaFormData = new FormData();
            metaFormData.append('_token', '{{ csrf_token() }}');
            metaFormData.append('block_name', this.blockName);
            metaFormData.append('description', this.description);
            metaFormData.append('temp_path', tempPath);

            let xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route('analisis-baru.store') }}');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.onload = () => {
                clearInterval(stepInterval);
                if (xhr.status >= 200 && xhr.status < 300) {
                    let response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        console.error('JSON Parse Error:', e, xhr.responseText);
                        alert('Gagal memproses hasil: Respon server tidak valid (bukan JSON).\n\nDetail Respon:\n' + xhr.responseText.substring(0, 500));
                        this.analysisStatus = 'idle';
                        return;
                    }
                    this.progress = 100;
                    this.currentStep = 'Analisis Selesai! Mengalihkan ke hasil...';
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 800);
                } else {
                    let errorText = 'Gagal menjalankan analisis AI pada citra.';
                    try {
                        let res = JSON.parse(xhr.responseText);
                        errorText = res.message || errorText;
                    } catch(e) {}
                    alert('Gagal (Status ' + xhr.status + '): ' + errorText);
                    this.analysisStatus = 'idle';
                }
            };

            xhr.onerror = () => {
                clearInterval(stepInterval);
                alert('Kesalahan jaringan saat menginisiasi analisis AI.');
                this.analysisStatus = 'idle';
            };

            xhr.send(metaFormData);
        },
        resetForm() {
            this.blockName = '';
            this.description = '';
            this.fileSelected = false;
            this.fileName = '';
            this.fileSizeStr = '';
            this.analysisStatus = 'idle';
            this.progress = 0;
        }
    }">

        <!-- Header -->
        <div class="flex items-center gap-4">
            <x-button variant="outline" href="/dashboard" icon="arrow-left" class="!p-2.5 !rounded-xl"></x-button>
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Analisis Citra Baru</h2>
                <p class="text-sm font-medium text-gray-500 mt-0.5">Unggah citra drone GeoTIFF untuk mendeteksi ulat kantong & kesehatan kelapa sawit.</p>
            </div>
        </div>

        <!-- Main Card Form -->
        <x-card x-show="analysisStatus !== 'analyzing'" class="shadow-sm">
            <div class="space-y-6">
                <!-- Preset Helper Banner -->
                <div class="bg-green-50/50 border border-green-100 p-4 rounded-2xl flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-green-100 text-green-700 rounded-xl">
                            <i data-lucide="info" class="h-5 w-5"></i>
                        </div>
                        <div class="text-xs font-semibold text-gray-700 leading-relaxed">
                            Butuh file uji coba cepat? Anda bisa menggunakan preset sampel otomatis untuk simulasi.
                        </div>
                    </div>
                    <x-button variant="secondary" class="!py-1.5 !px-3 text-xs" icon="plus" @click="simulatePreset()">
                        Gunakan Presets
                    </x-button>
                </div>

                <!-- Input Nama Blok -->
                <div>
                    <label for="block_name" class="block text-sm font-bold text-gray-700 mb-2">Nama Blok / Lokasi <span class="text-red-500">*</span></label>
                    <input type="text" id="block_name" x-model="blockName" placeholder="Contoh: Blok C-14 Utara" 
                        class="w-full rounded-xl border border-gray-200 py-3 px-4 text-sm font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-600 transition duration-200">
                </div>

                <!-- Input Deskripsi -->
                <div>
                    <label for="description" class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Analisis <span class="text-gray-400 font-medium">(Opsional)</span></label>
                    <textarea id="description" x-model="description" rows="3" placeholder="Tambahkan catatan penerbangan drone, resolusi sensor, atau cuaca..." 
                        class="w-full rounded-xl border border-gray-200 py-3 px-4 text-sm font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-600 transition duration-200"></textarea>
                </div>

                <!-- File Upload Zone -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Citra UAV GeoTIFF (.tif / .tiff) <span class="text-red-500">*</span></label>
                    
                    <div 
                        @dragover.prevent="isDragging = true" 
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="isDragging = false; handleFileSelect($event)"
                        @click="triggerFileInput()"
                        class="border-2 border-dashed rounded-2xl p-8 text-center cursor-pointer transition-all duration-200 flex flex-col items-center justify-center min-h-[220px]"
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
                    <x-button variant="primary" icon="zap" @click="startAnalysis()" ::disabled="!fileSelected || !blockName">
                        Mulai Analisis
                    </x-button>
                </div>
            </div>
        </x-card>

        <!-- Loading State Area (Processing View) -->
        <x-card x-show="analysisStatus === 'analyzing'" class="py-12 px-6 shadow-sm" style="display: none;">
            <div class="max-w-md mx-auto text-center space-y-6">
                <!-- Custom Processing Animation -->
                <div class="relative flex items-center justify-center h-24 w-24 mx-auto">
                    <!-- Ping radar rings -->
                    <span class="animate-ping absolute inline-flex h-20 w-20 rounded-full bg-green-400 opacity-20"></span>
                    <span class="animate-pulse absolute inline-flex h-14 w-14 rounded-full bg-green-100/50"></span>
                    <div class="relative z-10 p-4 bg-green-600 text-white rounded-3xl shadow-xl shadow-green-600/20">
                        <i data-lucide="scan-face" class="h-8 w-8 animate-pulse"></i>
                    </div>
                </div>

                <!-- Progress info -->
                <div class="space-y-2">
                    <h3 class="text-lg font-bold text-gray-900">Sedang Memproses Citra UAV</h3>
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider animate-pulse" x-text="currentStep"></p>
                </div>

                <!-- Progress Bar -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold text-gray-600">
                        <span>Progress Analisis</span>
                        <span x-text="progress + '%'"></span>
                    </div>
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden border border-slate-200/50">
                        <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-full rounded-full transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                    <p class="text-xs text-gray-500 font-semibold leading-relaxed">
                        Sistem sedang memproses citra UAV Anda secara otomatis. Mohon jangan menutup halaman ini, Anda akan dialihkan secara otomatis setelah laporan analisis selesai dibuat.
                    </p>
                </div>
            </div>
        </x-card>

    </div>
</x-layouts.app>
