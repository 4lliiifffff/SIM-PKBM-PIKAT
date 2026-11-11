{{-- =========================================================================
     MODAL SCANNER DOKUMEN FISIK BOSP OTOMATIS JADI PDF
     Memanfaatkan WebRTC Camera, Canvas Image Enhancer & PDF Compiler Terintegrasi
     ========================================================================= --}}
<dialog id="modal-scanner-bosp" class="modal modal-sheet-mobile rounded-t-[28px] sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 max-w-4xl w-full sm:w-[96vw] max-h-[94vh] overflow-y-auto m-0 mt-auto sm:m-auto">
    {{-- Handle Bar Grabber khusus mode Mobile (Bottom Sheet Presensi Pikat Style) --}}
    <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]">
        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
    </div>

    <div class="bg-white p-3.5 sm:p-6 space-y-4">
        
        {{-- Header Modal --}}
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 pr-2">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="camera" kelas="w-5 h-5" />
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm sm:text-base font-black text-slate-900 leading-tight truncate">Pemindai Dokumen Fisik LPJ</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 font-medium truncate">Potret nota, kuitansi, atau berkas langsung jadi PDF resmi.</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalScannerBosp()" class="p-2 rounded-xl text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center">
                <x-komponen.ikon nama="x" kelas="w-5 h-5" />
            </button>
        </div>

        {{-- Konten Utama Grid: Kamera Viewfinder (Kiri) & Formulir Metadata + Daftar Halaman (Kanan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">
            
            {{-- Kolom Kiri: Kamera / Viewfinder & Kontrol Shutter (7 Kolom) --}}
            <div class="lg:col-span-7 flex flex-col gap-3">
                
                {{-- Viewfinder Layar Kamera --}}
                <div class="relative bg-slate-950 rounded-2xl overflow-hidden aspect-[4/3] flex items-center justify-center border border-slate-800 shadow-inner">
                    
                    {{-- Elemen Video Stream --}}
                    <video id="scanner-video" autoplay playsinline class="w-full h-full object-contain"></video>
                    
                    {{-- Kanvas Tersembunyi untuk Capture & Image Filter Processing --}}
                    <canvas id="scanner-canvas" class="hidden"></canvas>

                    {{-- Panduan Bingkai Dokumen (Overlay Viewfinder) --}}
                    <div id="scanner-overlay-guide" class="absolute inset-3 sm:inset-4 pointer-events-none border-2 border-dashed border-emerald-400/70 rounded-xl flex flex-col justify-between p-2 sm:p-3">
                        <div class="flex justify-between items-start">
                            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 border-t-2 border-l-2 border-emerald-400"></span>
                            <span class="bg-black/65 text-emerald-300 text-[9px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full border border-emerald-500/30 text-center">
                                Posisikan Dokumen Dalam Bingkai
                            </span>
                            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 border-t-2 border-r-2 border-emerald-400"></span>
                        </div>
                        <div class="flex justify-between items-end">
                            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 border-b-2 border-l-2 border-emerald-400"></span>
                            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 border-b-2 border-r-2 border-emerald-400"></span>
                        </div>
                    </div>

                    {{-- Indikator Loading Kamera / Pesan Error --}}
                    <div id="scanner-camera-status" class="absolute inset-0 bg-slate-900/90 flex flex-col items-center justify-center p-4 text-center z-10">
                        <div class="w-10 h-10 border-3 border-emerald-500 border-t-transparent rounded-full animate-spin mb-3"></div>
                        <p class="text-xs font-bold text-white">Menghubungkan ke Kamera Perangkat...</p>
                        <p class="text-[11px] text-slate-400 mt-1 max-w-xs">Pastikan Anda telah memberikan izin akses kamera pada peramban web.</p>
                        
                        {{-- Tombol Beralih ke Unggah Foto Jika Kamera Tidak Tersedia --}}
                        <div class="mt-4 flex flex-col gap-2 w-full max-w-xs">
                            <label for="scanner-file-fallback" class="min-h-[44px] px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-bold cursor-pointer transition-colors border border-slate-700 inline-flex items-center justify-center gap-2">
                                <x-komponen.ikon nama="image" kelas="w-4 h-4 text-emerald-400" />
                                <span>Pilih Foto dari Galeri / Berkas</span>
                            </label>
                            <input type="file" id="scanner-file-fallback" accept="image/*" multiple class="hidden" onchange="tanganiUploadFotoFallback(this)">
                        </div>
                    </div>
                </div>

                {{-- Toolbar Kontrol Kamera & Pilihan Filter --}}
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-2.5 sm:p-3 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
                    
                    {{-- Pilihan Kamera & Filter --}}
                    <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                        {{-- Pilihan Sumber Kamera (Depan / Belakang) --}}
                        <select id="scanner-camera-select" onchange="gantiPerangkatKamera(this.value)" class="text-xs rounded-lg border border-slate-200 bg-white px-2.5 py-2 font-medium text-slate-800 focus:ring-1 focus:ring-slate-900 min-h-[40px]">
                            <option value="">Deteksi Kamera...</option>
                        </select>

                        {{-- Pilihan Filter Penjernih Dokumen --}}
                        <select id="scanner-filter-mode" onchange="ubahFilterDokumen(this.value)" class="text-xs rounded-lg border border-slate-200 bg-white px-2.5 py-2 font-medium text-slate-800 focus:ring-1 focus:ring-slate-900 min-h-[40px]">
                            <option value="bw">Filter: Bersih (B&W)</option>
                            <option value="contrast">Filter: Kontras Tinggi</option>
                            <option value="color">Filter: Warna Tajam</option>
                            <option value="original">Filter: Foto Asli</option>
                        </select>
                    </div>

                    {{-- Tombol Potret / Shutter Utama --}}
                    <div class="w-full sm:w-auto">
                        <x-komponen.ui.tombol onclick="ambilFotoLembar()" varian="emerald" ukuran="md" ikon="camera" kelas="w-full sm:w-auto min-h-[44px]">
                            Potret Lembar Ini
                        </x-komponen.ui.tombol>
                    </div>
                </div>

                {{-- Galeri Thumbnail Lembar yang Telah Dipindai --}}
                <div class="bg-white border border-slate-200 rounded-xl p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                            <x-komponen.ikon nama="folder" kelas="w-3.5 h-3.5 text-slate-400" />
                            Halaman Terpindai (<span id="scanner-total-halaman-label" class="text-emerald-600 font-extrabold">0</span> Lembar)
                        </span>
                        <button type="button" onclick="resetSemuaHalamanScan()" class="text-[11px] text-rose-600 hover:text-rose-800 font-bold min-h-[36px] px-2 py-1 flex items-center">
                            Reset Halaman
                        </button>
                    </div>

                    {{-- Container List Halaman --}}
                    <div id="scanner-pages-container" class="flex items-center gap-2.5 overflow-x-auto py-1 min-h-[90px] border border-dashed border-slate-200 rounded-lg p-2 bg-slate-50/50">
                        <p id="scanner-pages-empty" class="text-xs text-slate-400 text-center w-full py-4">
                            Belum ada lembar yang dipotret. Klik tombol <strong>"Potret Lembar Ini"</strong> di atas.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Kolom Kanan: Formulir Metadata BOSP & Simpan PDF (5 Kolom) --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-4">
                
                <form id="form-scanner-bosp" onsubmit="eksekusiSimpanScanPdf(event)" class="space-y-3.5">
                    <input type="hidden" name="tahun_anggaran" id="scan-tahun-anggaran" value="{{ $tahun }}">
                    <input type="hidden" name="tahap" id="scan-tahap" value="tahunan">

                    {{-- Kategori Lampiran BOSP --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            Kategori Dokumen BOSP <span class="text-rose-500">*</span>
                        </label>
                        <select name="kategori_lampiran" id="scan-kategori-select" onchange="toggleKategoriKustomScan(this.value)" required
                                class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm font-medium text-slate-900 focus:ring-2 focus:ring-slate-900 min-h-[44px]">
                            <optgroup label="Kategori Standar LPJ BOSP">
                                @foreach($semuaKategori as $katKey => $katItem)
                                    <option value="{{ $katKey }}" {{ $katKey === 'kuitansi' ? 'selected' : '' }}>
                                        {{ is_array($katItem) ? ($katItem['label'] ?? $katKey) : $katItem }}
                                    </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Kategori Lainnya">
                                <option value="kustom_baru">+ Tambah Kategori Kustom Baru...</option>
                            </optgroup>
                        </select>
                    </div>

                    {{-- Input Teks Kategori Kustom --}}
                    <div id="wrapper-kategori-kustom-scan" class="hidden">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kategori Baru <span class="text-rose-500">*</span></label>
                        <input type="text" name="kategori_kustom" id="scan-kategori-kustom" placeholder="e.g. Bukti Pembelian Bahan Ajar"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm font-medium text-slate-900 focus:ring-2 focus:ring-slate-900 min-h-[44px]">
                    </div>

                    {{-- Judul / Keterangan Dokumen --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-bold text-slate-700 uppercase">
                                Judul / Keterangan Dokumen <span class="text-rose-500">*</span>
                            </label>
                            {{-- Generator Nama Cepat --}}
                            <div class="flex items-center gap-1">
                                <button type="button" onclick="isiJudulCepat('Kuitansi Belanja ATK & Modul')" class="text-[10px] text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded font-semibold transition-colors min-h-[28px]">ATK</button>
                                <button type="button" onclick="isiJudulCepat('Kuitansi Konsumsi Pembelajaran')" class="text-[10px] text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded font-semibold transition-colors min-h-[28px]">Konsumsi</button>
                                <button type="button" onclick="isiJudulCepat('Bukti Pembayaran Honor Tutor')" class="text-[10px] text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded font-semibold transition-colors min-h-[28px]">Honor</button>
                            </div>
                        </div>
                        <input type="text" name="judul_dokumen" id="scan-judul-dokumen" placeholder="e.g. Kuitansi Belanja Modul Pembelajaran Paket B" required
                               class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm font-medium text-slate-900 focus:ring-2 focus:ring-slate-900 min-h-[44px]">
                    </div>

                    {{-- Nomor Surat / Berkas & Tanggal --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Nota / Surat</label>
                            <input type="text" name="nomor_surat_berkas" id="scan-nomor-surat" placeholder="e.g. NOTA-2026/04/012"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm text-slate-900 focus:ring-2 focus:ring-slate-900 min-h-[44px]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Berkas</label>
                            <input type="date" name="tanggal_berkas" id="scan-tanggal-berkas" value="{{ date('Y-m-d') }}"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm text-slate-900 focus:ring-2 focus:ring-slate-900 min-h-[44px]">
                        </div>
                    </div>

                    {{-- Urutan Kompilasi Bundel --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Urut Kompilasi</label>
                        <input type="number" name="urutan" id="scan-urutan" min="1" max="999" value="{{ $totalBerkas + 1 }}"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm text-slate-900 focus:ring-2 focus:ring-slate-900 min-h-[44px]">
                        <span class="text-[10px] text-slate-400 mt-1 block">Otomatis dimasukkan ke urutan nomor ini dalam bundel PDF LPJ.</span>
                    </div>

                    {{-- Ringkasan Output PDF --}}
                    <div class="bg-emerald-50/60 border border-emerald-200/60 rounded-xl p-3 text-emerald-950 space-y-1">
                        <div class="flex items-center gap-1.5 text-xs font-bold text-emerald-800">
                            <x-komponen.ikon nama="file-pdf" kelas="w-4 h-4 text-emerald-600" />
                            <span>Format Otomatis Output PDF</span>
                        </div>
                        <p class="text-[11px] text-emerald-700 leading-relaxed">
                            Setiap lembar yang dipotret akan disatukan menjadi 1 berkas PDF standar A4, terkompresi ringan, beresolusi tinggi, dan langsung terindeks pada arsip BOSP {{ $tahun }}.
                        </p>
                    </div>

                    {{-- Tombol Aksi Bawah --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-2">
                        <x-komponen.ui.tombol onclick="tutupModalScannerBosp()" varian="secondary" ukuran="md" kelas="w-full sm:w-auto min-h-[44px]">
                            Batal
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol id="btn-submit-scan" tipe="submit" varian="primary" ukuran="md" ikon="file-pdf" kelas="w-full sm:w-auto min-h-[44px]">
                            Konversi & Simpan PDF
                        </x-komponen.ui.tombol>
                    </div>
                </form>

            </div>

        </div>

    </div>
</dialog>

{{-- SCRIPT INTERAKTIF SCANNER BOSP & CANVAS IMAGE PROCESSOR --}}
<script>
let scannerMediaStream = null;
let daftarLembarHasilScan = []; // Menyimpan array Base64 Data URL
let currentFilterMode = 'bw';

/**
 * Buka Modal Scanner Dokumen & Mulai Stream Kamera
 */
async function bukaModalScannerDokumen(kategoriDefault = null, judulDefault = '') {
    const modal = document.getElementById('modal-scanner-bosp');
    if (!modal) return;

    if (kategoriDefault) {
        const selectKat = document.getElementById('scan-kategori-select');
        if (selectKat) {
            selectKat.value = kategoriDefault;
            toggleKategoriKustomScan(kategoriDefault);
        }
    }

    if (judulDefault) {
        const inputJudul = document.getElementById('scan-judul-dokumen');
        if (inputJudul) inputJudul.value = judulDefault;
    }

    modal.showModal();
    await inisialisasiKameraScanner();
}

/**
 * Tutup Modal Scanner & Hentikan Stream Kamera
 */
function tutupModalScannerBosp() {
    const modal = document.getElementById('modal-scanner-bosp');
    if (modal) modal.close();
    hentikanStreamKamera();
}

/**
 * Inisialisasi Kamera WebRTC
 */
async function inisialisasiKameraScanner(deviceId = null) {
    const video = document.getElementById('scanner-video');
    const statusOverlay = document.getElementById('scanner-camera-status');
    const cameraSelect = document.getElementById('scanner-camera-select');

    hentikanStreamKamera();
    if (statusOverlay) statusOverlay.classList.remove('hidden');

    try {
        const constraints = {
            video: deviceId ? { deviceId: { exact: deviceId } } : {
                facingMode: { ideal: 'environment' },
                width: { ideal: 1920 },
                height: { ideal: 1080 }
            },
            audio: false
        };

        scannerMediaStream = await navigator.mediaDevices.getUserMedia(constraints);
        if (video) {
            video.srcObject = scannerMediaStream;
            video.onloadedmetadata = () => {
                video.play();
                if (statusOverlay) statusOverlay.classList.add('hidden');
            };
        }

        // Muat daftar perangkat kamera jika belum diisi
        if (cameraSelect && cameraSelect.options.length <= 1) {
            const devices = await navigator.mediaDevices.enumerateDevices();
            const videoDevices = devices.filter(d => d.kind === 'videoinput');
            cameraSelect.innerHTML = '';
            videoDevices.forEach((dev, i) => {
                const opt = document.createElement('option');
                opt.value = dev.deviceId;
                opt.text = dev.label || `Kamera ${i + 1}`;
                cameraSelect.appendChild(opt);
            });
        }
    } catch (err) {
        console.error('Gagal mengakses kamera:', err);
        if (statusOverlay) {
            statusOverlay.classList.remove('hidden');
            statusOverlay.innerHTML = `
                <div class="w-8 h-8 text-amber-400 mb-2">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <p class="text-xs font-bold text-white">Kamera Tidak Dapat Diakses</p>
                <p class="text-[11px] text-slate-300 mt-1 max-w-xs">${err.message || 'Periksa izin kamera pada browser Anda.'}</p>
                <label for="scanner-file-fallback" class="mt-3 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold cursor-pointer transition-colors">
                    Pilih Foto dari Galeri / Berkas
                </label>
            `;
        }
    }
}

/**
 * Hentikan Stream Kamera untuk Menghemat Daya Baterai / Memori
 */
function hentikanStreamKamera() {
    if (scannerMediaStream) {
        scannerMediaStream.getTracks().forEach(track => track.stop());
        scannerMediaStream = null;
    }
}

/**
 * Ganti Perangkat Kamera
 */
function gantiPerangkatKamera(deviceId) {
    if (deviceId) {
        inisialisasiKameraScanner(deviceId);
    }
}

/**
 * Ubah Mode Filter Dokumen
 */
function ubahFilterDokumen(mode) {
    currentFilterMode = mode;
}

/**
 * Potret Lembaran Dokumen dari Video Stream ke Canvas
 */
function ambilFotoLembar() {
    const video = document.getElementById('scanner-video');
    const canvas = document.getElementById('scanner-canvas');
    if (!video || !canvas || !scannerMediaStream) {
        window.notifikasi.peringatan('Kamera belum aktif. Silakan pilih foto dari galeri berkas.', 'Kamera Belum Aktif');
        return;
    }

    const videoWidth = video.videoWidth || 1280;
    const videoHeight = video.videoHeight || 720;

    canvas.width = videoWidth;
    canvas.height = videoHeight;
    const ctx = canvas.getContext('2d');

    // Gambar frame saat ini ke canvas
    ctx.drawImage(video, 0, 0, videoWidth, videoHeight);

    // Terapkan filter pengolahan citra dokumen (B&W / Contrast / Color)
    terapkanFilterCanvas(ctx, videoWidth, videoHeight, currentFilterMode);

    // Dapatkan data URL JPEG
    const base64Data = canvas.toDataURL('image/jpeg', 0.90);
    tambahLembarKeGaleri(base64Data);
}

/**
 * Filter Pengolahan Citra Canvas (Clean Document B&W, Contrast, Color Boost)
 */
function terapkanFilterCanvas(ctx, width, height, mode) {
    if (mode === 'original') return;

    const imgData = ctx.getImageData(0, 0, width, height);
    const data = imgData.data;

    if (mode === 'bw') {
        // High Contrast Document Grayscale / Adaptive Threshold
        for (let i = 0; i < data.length; i += 4) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];
            // Luminance
            let v = 0.299 * r + 0.587 * g + 0.114 * b;
            // Contrast Stretch & White Background Boost
            if (v > 150) {
                v = Math.min(255, v * 1.25);
            } else if (v < 100) {
                v = Math.max(0, v * 0.75);
            }
            data[i] = v;
            data[i + 1] = v;
            data[i + 2] = v;
        }
    } else if (mode === 'contrast') {
        // High Contrast Color
        const factor = (259 * (128 + 50)) / (255 * (259 - 50));
        for (let i = 0; i < data.length; i += 4) {
            data[i] = factor * (data[i] - 128) + 128;
            data[i + 1] = factor * (data[i + 1] - 128) + 128;
            data[i + 2] = factor * (data[i + 2] - 128) + 128;
        }
    } else if (mode === 'color') {
        // Color Boost (Membersihkan kertas abu-abu dan menonjolkan stempel/tanda tangan)
        for (let i = 0; i < data.length; i += 4) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];
            // Jika mendekati warna kertas terang (abu-abu putih), cerahkan jadi putih bersih
            if (r > 160 && g > 160 && b > 160) {
                data[i] = Math.min(255, r * 1.15);
                data[i + 1] = Math.min(255, g * 1.15);
                data[i + 2] = Math.min(255, b * 1.15);
            }
        }
    }

    ctx.putImageData(imgData, 0, 0);
}

/**
 * Tambah Lembar Hasil Scan ke Galeri Multi-Halaman
 */
function tambahLembarKeGaleri(base64Data) {
    daftarLembarHasilScan.push(base64Data);
    renderGaleriLembarScan();
}

/**
 * Render Ulang Thumbnail Galeri Lembar Scan
 */
function renderGaleriLembarScan() {
    const container = document.getElementById('scanner-pages-container');
    const labelTotal = document.getElementById('scanner-total-halaman-label');
    if (!container) return;

    if (labelTotal) labelTotal.textContent = daftarLembarHasilScan.length;

    if (daftarLembarHasilScan.length === 0) {
        container.innerHTML = `
            <p id="scanner-pages-empty" class="text-xs text-slate-400 text-center w-full py-4">
                Belum ada lembar yang dipotret. Klik tombol <strong>"Potret Lembar Ini"</strong> di atas.
            </p>
        `;
        return;
    }

    container.innerHTML = '';
    daftarLembarHasilScan.forEach((dataUrl, idx) => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'relative shrink-0 w-16 h-20 bg-slate-900 rounded-lg overflow-hidden border border-slate-300 shadow-xs group';
        itemDiv.innerHTML = `
            <img src="${dataUrl}" class="w-full h-full object-cover">
            <span class="absolute bottom-0.5 left-0.5 bg-black/70 text-white text-[9px] font-bold px-1 rounded">
                Hlm ${idx + 1}
            </span>
            <button type="button" onclick="hapusLembarScan(${idx})" class="absolute top-0.5 right-0.5 p-1 bg-rose-600/90 text-white rounded hover:bg-rose-700 transition-colors opacity-90 group-hover:opacity-100" title="Hapus Halaman Ini">
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        `;
        container.appendChild(itemDiv);
    });
}

/**
 * Hapus Lembar Tertentu
 */
function hapusLembarScan(index) {
    daftarLembarHasilScan.splice(index, 1);
    renderGaleriLembarScan();
}

/**
 * Reset Seluruh Halaman Scan
 */
function resetSemuaHalamanScan() {
    if (daftarLembarHasilScan.length > 0 && !confirm('Hapus seluruh lembar foto yang telah dipotret?')) {
        return;
    }
    daftarLembarHasilScan = [];
    renderGaleriLembarScan();
}

/**
 * Tangani Upload Berkas Foto Fallback dari Galeri HP / PC
 */
function tanganiUploadFotoFallback(input) {
    if (!input.files || input.files.length === 0) return;

    Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = new Image();
            img.onload = () => {
                const canvas = document.createElement('canvas');
                canvas.width = img.width;
                canvas.height = img.height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);
                terapkanFilterCanvas(ctx, img.width, img.height, currentFilterMode);
                tambahLembarKeGaleri(canvas.toDataURL('image/jpeg', 0.90));
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });

    input.value = '';
}

/**
 * Toggle Input Teks Kategori Kustom pada Modal Scanner
 */
function toggleKategoriKustomScan(val) {
    const wrap = document.getElementById('wrapper-kategori-kustom-scan');
    const input = document.getElementById('scan-kategori-kustom');
    if (wrap && input) {
        if (val === 'kustom_baru') {
            wrap.classList.remove('hidden');
            input.required = true;
        } else {
            wrap.classList.add('hidden');
            input.required = false;
        }
    }
}

/**
 * Isi Cepat Judul Dokumen
 */
function isiJudulCepat(teks) {
    const inputJudul = document.getElementById('scan-judul-dokumen');
    if (inputJudul) {
        inputJudul.value = teks;
        inputJudul.focus();
    }
}

/**
 * Eksekusi Simpan & Konversi Scan PDF ke Server Laravel
 */
async function eksekusiSimpanScanPdf(event) {
    event.preventDefault();

    if (daftarLembarHasilScan.length === 0) {
        window.notifikasi.peringatan('Silakan potret minimal 1 lembar dokumen sebelum menyimpan.', 'Dokumen Masih Kosong');
        return;
    }

    const form = document.getElementById('form-scanner-bosp');
    const btnSubmit = document.getElementById('btn-submit-scan');
    const formData = new FormData(form);

    // Masukkan daftar gambar hasil scan
    daftarLembarHasilScan.forEach(imgBase64 => {
        formData.append('daftar_gambar[]', imgBase64);
    });

    const teksTombolAsli = btnSubmit.innerHTML;
    btnSubmit.disabled = true;
    btnSubmit.innerHTML = `
        <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
        <span>Mengonversi ke PDF...</span>
    `;

    try {
        const response = await fetch("{{ route('admin.bosp.lampiran.scan') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const parsed = await window.parseJsonResponAman(response);
        const result = parsed.body;

        if (parsed.status >= 200 && parsed.status < 300 && result.sukses) {
            tutupModalScannerBosp();
            window.location.reload();
        } else {
            window.notifikasi.error(result.pesan || 'Gagal mengonversi dokumen ke PDF.', 'Konversi Gagal');
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = teksTombolAsli;
        }
    } catch (err) {
        console.error('Error saat menyimpan scan PDF:', err);
        window.notifikasi.error('Terjadi kesalahan jaringan atau server saat memproses dokumen.', 'Gagal Memproses');
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = teksTombolAsli;
    }
}
</script>
