# DOKUMENTASI CORE ENGINE & ALUR PROGRAM - PALMVISION AI
*Dokumen ini dirancang sebagai bahan pembelajaran dan referensi penyusunan Bab III (Analisis dan Perancangan) serta Bab IV (Implementasi dan Pengujian) Skripsi.*

---

## 1. Arsitektur Umum & Integrasi Sistem

Aplikasi **PalmVision AI** dibangun menggunakan arsitektur **Decoupled Service** (Layanan Terpisah) yang membagi sistem menjadi dua bagian utama:
1. **Frontend / Web Client (Laravel)**:
   * Mengatur antarmuka pengguna (Dashboard, Analisis Baru, Hasil Analisis, Riwayat).
   * Mengelola hak akses berbasis peran (RBAC) antara *Staff* (yang mengunggah citra) dan *Kepala Divisi* (yang memiliki hak menghapus data dan mengelola staff).
   * Menyimpan metadata hasil analisis ke basis data (MySQL/PostgreSQL).
   * Bertindak sebagai **Reverse Proxy** untuk menyajikan data geospasial (GeoJSON, Citra Deteksi, Map Tiles) dari AI Service guna menghindari kendala CORS (*Cross-Origin Resource Sharing*).
2. **AI Service Engine (FastAPI / Python)**:
   * Menjalankan pemrosesan citra drone (UAV) berformat **GeoTIFF** (`.tif` atau `.tiff`).
   * Menggunakan model pembelajaran mendalam (*Deep Learning* - YOLO) untuk mendeteksi objek pohon kelapa sawit dan mengklasifikasikannya ke dalam tiga kategori:
     * **Sehat** (*Healthy*)
     * **Terdampak** (*Infested* - serangan hama ulat kantong / bagworm)
     * **Tidak Sehat** (*Unhealthy* - terserang penyakit seperti Ganoderma atau defisiensi nutrisi)
   * Memecah citra berukuran besar menjadi bagian-bagian kecil (*Tiling*) untuk performa visualisasi peta interaktif.
   * Mengekstrak data spasial koordinat pohon dalam format **GeoJSON**.

---

## 2. Alur Program (Program Flow)

### A. Diagram Alur Pengunggahan & Pemrosesan AI
```mermaid
sequenceDiagram
    autonumber
    actor Staff
    participant Browser as Client Browser (JavaScript)
    participant Laravel as Laravel Backend
    participant AI as AI Service (FastAPI)
    participant DB as Database (MySQL)

    Staff->>Browser: Input Nama Blok & Pilih File GeoTIFF (.tif)
    Staff->>Browser: Klik "Mulai Analisis"
    
    Note over Browser, Laravel: Proses Chunk Upload (Potongan 1MB)
    loop Setiap Potongan Berkas (Chunk)
        Browser->>Laravel: POST /analisis-baru/upload-chunk (Chunk + Index + UUID)
        Laravel->>Laravel: Simpan sementara di storage/app/chunks/{uuid}/
        Laravel-->>Browser: Response: Chunk Stored OK
    end

    Laravel->>Laravel: Gabungkan (Merge) semua chunk menjadi file asli
    Laravel-->>Browser: Response: Upload Completed + temp_path

    Browser->>Laravel: POST /analisis-baru (Submit Metadata & temp_path)
    
    Note over Laravel, AI: Proses Inferensi AI
    Laravel->>AI: POST /detect (Kirim file UAV utuh dari temp_path)
    AI->>AI: Jalankan deteksi objek (YOLO) & buat GeoJSON & Map Tiles
    AI-->>Laravel: Response JSON (Jumlah pohon per kelas, path GeoJSON, path tiles, path overlay)
    
    Laravel->>Laravel: Hapus file UAV temporer (temp_path) untuk menghemat storage
    Laravel->>DB: Simpan hasil analisis (Analysis::create())
    Laravel-->>Browser: Response JSON (Success, Redirect URL hasil-analisis/{id})
    Browser->>Staff: Tampilkan halaman Hasil Analisis dengan visualisasi peta/citra
```

---

## 3. Penjelasan Mekanisme Utama (Core Features)

### A. Mekanisme Chunk Upload (Unggah Bertahap)
* **Mengapa digunakan?** 
  Citra drone UAV (GeoTIFF) berukuran sangat besar (50 MB hingga ratusan MB). Jika diunggah secara konvensional melalui satu request POST HTTP, proses tersebut akan sering gagal karena batasan memori server (`upload_max_filesize` dan `post_max_size` di PHP) atau batas waktu koneksi (*connection timeout*).
* **Bagaimana cara kerjanya?**
  1. Di sisi klien (`analisis-baru.blade.php`), file dipotong secara dinamis oleh JavaScript menggunakan metode `file.slice()` menjadi potongan-potongan kecil masing-masing berukuran **1 MB**.
  2. Setiap potongan dikirim secara berurutan (*sequential*) melalui AJAX (`XMLHttpRequest`) ke endpoint `/analisis-baru/upload-chunk`.
  3. Di sisi server (`AnalysisController.php@uploadChunk`), berkas potongan ditulis ke direktori sementara `/storage/app/chunks/{uuid}/chunk_{index}`.
  4. Ketika potongan terakhir berhasil diunggah (`uploadedCount === total`), server akan menggabungkan (*merge*) kembali file-file tersebut secara biner menggunakan fungsi `fopen` dan `fwrite` ke direktori `/storage/app/temp-uploads/{uuid}_{filename}`. Setelah digabungkan, potongan-potongan kecil tersebut langsung dihapus dari disk.

### B. Mekanisme Proxy Data Geospasial
* **Mengapa digunakan?**
  AI Service (FastAPI) berjalan pada port/host eksternal (misalnya port `5000` atau dalam container Docker terpisah). Jika browser klien mencoba memuat GeoJSON atau Map Tiles secara langsung dari AI Service, browser akan memblokir request tersebut karena aturan keamanan **CORS**. Selain itu, AI Service mungkin berada di jaringan lokal privat yang tidak terekspos ke internet.
* **Bagaimana cara kerjanya?**
  Laravel bertindak sebagai perantara (*proxy*). Ketika frontend meminta gambar, file GeoJSON, atau Map Tiles, ia memanggil route Laravel:
  * `GET /hasil-analisis/{id}/image` (Proxy Gambar Overlay)
  * `GET /hasil-analisis/{id}/geojson` (Proxy File Koordinat Pohon)
  * `GET /hasil-analisis/{id}/tiles/{z}/{x}/{y}` (Proxy Ubin Peta Interaktif)
  
  Di dalam routes tersebut, Laravel akan mencari file tersebut di penyimpanan lokal terlebih dahulu (`AI_SERVICE_LOCAL_PATH`). Jika tidak ditemukan, Laravel akan melakukan request HTTP internal ke AI Service (`AI_SERVICE_URL`), lalu melakukan *stream* data tersebut kembali ke browser klien dengan header yang sesuai (`image/png` atau `application/json`).

---

## 4. Penjelasan Fungsi (Method) di Core Controller

### File: `app/Http/Controllers/AnalysisController.php`

Controller ini mengendalikan logika bisnis utama dari proses analisis kesehatan pohon kelapa sawit.

#### 1. Fungsi `uploadChunk(Request $request)`
* **Tujuan**: Menerima potongan file citra (chunk), menyimpannya secara terorganisir berdasarkan UUID sesi unggahan, dan menggabungkannya saat berkas sudah lengkap.
* **Logika Penting**:
  * Menggunakan validasi manual (`Validator::make`) untuk menghindari redirect otomatis `302` jika validasi gagal, sehingga JavaScript dapat menangani error response dengan format JSON.
  * Sanitasi nama berkas menggunakan Regex `preg_replace('/[^a-zA-Z0-9\._-]/', '', ...)` agar aman dari serangan manipulasi jalur direktori (*Path Traversal*).
  * Penggabungan biner:
    ```php
    $finalPath = $tempDir . '/' . $uuid . '_' . $filename;
    $out = fopen($finalPath, 'wb'); // Buka file tujuan dalam mode write-binary
    for ($i = 0; $i < $total; $i++) {
        $chunkFile = $chunkDir . "/chunk_{$i}";
        if (file_exists($chunkFile)) {
            $in = fopen($chunkFile, 'rb'); // Buka chunk dalam mode read-binary
            while ($buff = fread($in, 4096)) {
                fwrite($out, $buff); // Tulis chunk ke file tujuan
            }
            fclose($in);
            @unlink($chunkFile); // Hapus chunk setelah digabungkan
        }
    }
    fclose($out);
    ```

#### 2. Fungsi `store(Request $request)`
* **Tujuan**: Menjalankan analisis AI pada berkas yang telah digabungkan, menyimpan hasilnya ke database, dan mengalihkan pengguna ke halaman laporan.
* **Logika Penting**:
  * Memvalidasi parameter input (`block_name`, `temp_path`).
  * Memanggil service AI melalui helper `$this->aiService->predict($tempPath)`.
  * Menghapus berkas temporer (`@unlink($tempPath)`) baik saat proses prediksi berhasil maupun saat terjadi error (`catch` block) untuk mencegah kebocoran penyimpanan (*disk bloat*).
  * Menghitung metrik turunan secara otomatis jika model AI mengembalikan nilai mentah:
    * `affectedPercent = round(((infested + unhealthy) / total) * 100, 2)` (Menghitung pohon bermasalah).
    * `health_percentage = round(100 - affectedPercent, 2)` (Sebagai fallback jika persentase dari AI kosong).
  * Menyimpan data ke dalam model `Analysis`. Jika database mengalami kendala/down secara tiba-tiba, controller memiliki mekanisme *fallback* untuk menyimpan data di session (`last_analysis_data`) agar data hasil tidak hilang seketika dari layar pengguna.

#### 3. Fungsi `destroy($id)`
* **Tujuan**: Menghapus catatan hasil analisis dari database berdasarkan ID.
* **Keamanan**: Dibatasi oleh middleware `role:kepala_divisi` di `routes/web.php` sehingga pengguna dengan peran `staff` tidak dapat memicu penghapusan data.

---

## 5. Penjelasan Core Service & Model

### A. File: `app/Services/AiService.php`
Service ini bertindak sebagai jembatan integrasi API antara Laravel dan FastAPI.
* **Fungsi `predict($file)`**:
  * Mendeteksi tipe input: dapat berupa path lokal berbentuk `string` maupun instance dari `UploadedFile`.
  * Melakukan HTTP Client Request dengan batas waktu toleransi yang tinggi (`timeout(300)` / 5 menit) karena proses inferensi citra satelit/drone berskala besar membutuhkan waktu komputasi GPU/CPU yang intensif.
  * Mengirimkan file menggunakan format **Multipart Form Data** dengan melampirkan stream file asli menggunakan metode `attach()` bawaan HTTP Laravel:
    ```php
    $response = Http::timeout(300)
        ->attach('file', fopen($filePath, 'r'), $fileName)
        ->post("{$this->baseUrl}/detect");
    ```

### B. File: `app/Models/Analysis.php`
Model ini merepresentasikan tabel `analyses` di database.
* **Atribut `$fillable`**:
  * `block_name`: Nama blok lahan kelapa sawit.
  * `description`: Catatan opsional dari analisis.
  * `healthy`: Jumlah kelapa sawit berkondisi sehat.
  * `infested`: Jumlah sawit terserang hama ulat kantong.
  * `unhealthy`: Jumlah sawit tidak sehat / terkena penyakit non-hama (Ganoderma).
  * `total`: Jumlah total pohon sawit terdeteksi.
  * `health_percentage`: Persentase kesehatan blok (Skala 0 - 100%).
  * `result_image`: Path relatif gambar hasil overlay deteksi.
  * `geojson`: Path relatif file GeoJSON koordinat pohon.
  * `tiles`: Path folder dari map tiles citra.
* **Mutator & Accessor untuk Atribut `tiles`**:
  Kolom `tiles` disimpan dalam database dengan format JSON. Model menggunakan metode mutator & accessor agar konversi data terjadi secara otomatis di latar belakang:
  * **Accessor (`getTilesAttribute`)**: Saat memanggil `$analysis->tiles`, data JSON di database didecode otomatis dan mengembalikan elemen pertama array (path folder tiles).
  * **Mutator (`setTilesAttribute`)**: Saat menyimpan `$analysis->tiles = 'path'`, sistem secara otomatis mengonversinya menjadi format JSON (`json_encode`) sebelum masuk ke database.

---

## 6. Integrasi Frontend (Hasil Analisis)

Halaman visualisasi hasil (`hasil-analisis.blade.php`) menggunakan pustaka **Alpine.js** untuk mengelola status antarmuka secara reaktif:
* **Visualisasi Segmen (Tiles)**: Citra orthophoto dipotong-potong menjadi segmentasi ubin kecil oleh sistem tiler AI. Frontend merender ubin-ubin ini dalam grid responsif dengan fitur *lazy loading* agar performa rendering halaman tetap cepat meskipun terdapat puluhan segmen citra.
* **Lightbox Modal**: Pengguna dapat mengklik segmen citra individu untuk memperbesar gambar dalam sebuah jendela modal interaktif tanpa memuat ulang halaman (menggunakan binding direktif `@click` dan `<template x-teleport="body">` milik Alpine.js).
* **Ekspor Data**: Menyediakan tombol unduh file spasial **GeoJSON** untuk analisis lanjutan di GIS (Sistem Informasi Geografis seperti QGIS atau ArcGIS), serta tombol **Unduh PDF** untuk mencetak laporan cetak resmi.
