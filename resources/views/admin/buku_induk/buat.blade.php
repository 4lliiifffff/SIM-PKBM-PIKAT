@extends('layouts.admin')

@section('judul_halaman', 'Tambah Siswa Baru — Buku Induk')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Tambah Baru</span>
    </nav>
@endsection

@section('konten')
    <div class="max-w-3xl mx-auto">
        {{-- Header --}}
        <div class="flex items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">
                    Tambah Siswa Baru
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Masukkan data awal untuk mendaftarkan siswa baru ke Buku Induk Register Abadi.
                </p>
            </div>
            <a href="{{ route('admin.buku_induk.index') }}"
               class="inline-flex items-center justify-center gap-2 px-3 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                ← Kembali
            </a>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.buku_induk.simpan') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Card Akun Siswa --}}
            <div class="bg-white rounded-xl border border-surface-border p-6">
                <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    1. Pengaturan Akun Portal & Pasfoto
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nama Pengguna (Username untuk login)*</label>
                        <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" required placeholder="Contoh: nisn atau nama_pendek"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('nama_pengguna') border-rose-500 @enderror">
                        @error('nama_pengguna')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Alamat Email*</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Contoh: siswa@simpikat.test"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('email') border-rose-500 @enderror">
                        @error('email')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Kata Sandi (Default: password123)</label>
                        <input type="password" name="kata_sandi" placeholder="Boleh dikosongkan"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Pasfoto Resmi Murid (JPEG/PNG/WebP, Max 2MB)</label>
                        <input type="file" name="pasfoto" accept="image/*"
                               class="w-full px-3 py-1.5 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-ink-900 file:text-white hover:file:bg-black">
                    </div>
                </div>
            </div>

            {{-- Card Biodata Siswa --}}
            <div class="bg-white rounded-xl border border-surface-border p-6">
                <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    2. Identitas Diri Siswa
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nama Lengkap*</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Nama lengkap sesuai akta / ijazah"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nama Panggilan</label>
                        <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan') }}" placeholder="Nama panggilan sehari-hari"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Jenis Kelamin*</label>
                        <select name="jenis_kelamin" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tempat Lahir*</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Contoh: Jakarta"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tanggal Lahir*</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">NISN (opsional)</label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" placeholder="Nomor Induk Siswa Nasional"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">NIK / No. KTP (opsional)</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" placeholder="Nomor Induk Kependudukan"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Agama</label>
                        <input type="text" name="agama" value="{{ old('agama', 'Islam') }}"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Kewarganegaraan</label>
                        <input type="text" name="kewarganegaraan" value="{{ old('kewarganegaraan', 'WNI') }}"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                </div>
            </div>

            {{-- Card Kontak & Penempatan --}}
            <div class="bg-white rounded-xl border border-surface-border p-6">
                <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    3. Kontak & Program Pendidikan
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nomor WhatsApp / HP*</label>
                        <input type="text" name="nomor_wa" value="{{ old('nomor_wa') }}" required placeholder="Contoh: 0812xxxxxxxx"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Program Pendidikan*</label>
                        <select name="program_pendidikan" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                            @foreach($paketList as $paket)
                                <option value="{{ $paket->judul }}" {{ old('program_pendidikan') == $paket->judul ? 'selected' : '' }}>
                                    {{ $paket->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tingkat Kelas Penempatan*</label>
                        <select name="tingkat_kelas" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                            <option value="1">Kelas 1 (Paket A)</option>
                            <option value="2">Kelas 2 (Paket A)</option>
                            <option value="3">Kelas 3 (Paket A)</option>
                            <option value="4">Kelas 4 (Paket A)</option>
                            <option value="5">Kelas 5 (Paket A)</option>
                            <option value="6">Kelas 6 (Paket A)</option>
                            <option value="7">Kelas 7 (Paket B)</option>
                            <option value="8">Kelas 8 (Paket B)</option>
                            <option value="9">Kelas 9 (Paket B)</option>
                            <option value="10" selected>Kelas 10 (Paket C)</option>
                            <option value="11">Kelas 11 (Paket C)</option>
                            <option value="12">Kelas 12 (Paket C)</option>
                            <option value="Vokasi">Kursus / Vokasi</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Alamat Tempat Tinggal Lengkap</label>
                        <textarea name="alamat_lengkap" rows="3" placeholder="Masukkan alamat lengkap RT/RW, Kecamatan, Kota"
                                  class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 resize-none">{{ old('alamat_lengkap') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end gap-3">
                <button type="reset" class="px-4 py-2 border border-surface-border rounded-lg text-xs font-bold uppercase tracking-wider text-muted-600 hover:bg-surface-muted transition-colors">
                    Reset Form
                </button>
                <button type="submit" class="px-6 py-2 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                    Simpan Siswa Baru
                </button>
            </div>
        </form>
    </div>

    <script>
        (function() {
            // Load Cropper.css and Cropper.js dynamically
            const cropperCss = "https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css";
            const cropperJs = "https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js";
            
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = cropperCss;
            document.head.appendChild(link);
            
            const script = document.createElement('script');
            script.src = cropperJs;
            script.onload = () => {
                initPasfotoCropper();
            };
            document.head.appendChild(script);
            
            // Append Cropper HTML Modal to body
            const modalHtml = `
            <div id="cropper-modal" class="fixed inset-0 z-[999] hidden flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
                <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl flex flex-col">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="font-bold text-sm text-slate-800 uppercase tracking-wider">Potong Pasfoto (Rasio 3:4)</h3>
                        <button type="button" id="crop-close-btn" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
                    </div>
                    <div class="p-6 flex-1 flex flex-col items-center justify-center bg-slate-50 min-h-[300px] max-h-[400px]">
                        <div class="w-full h-full max-h-[300px] overflow-hidden flex items-center justify-center">
                            <img id="cropper-image" src="" class="max-w-full max-h-full block">
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between gap-4">
                        <div class="flex gap-2">
                            <button type="button" id="crop-rotate-left" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">🔄 Putar</button>
                            <button type="button" id="crop-rotate-right" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">🔄 Putar</button>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" id="crop-cancel-btn" class="px-4 py-2 border border-slate-200 text-slate-500 hover:bg-slate-50 rounded-lg text-xs font-semibold uppercase tracking-wider">Batal</button>
                            <button type="button" id="crop-apply-btn" class="px-4 py-2 bg-ink-900 hover:bg-black text-white rounded-lg text-xs font-semibold uppercase tracking-wider">Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>`;
            
            const div = document.createElement('div');
            div.innerHTML = modalHtml;
            document.body.appendChild(div.firstElementChild);
            
            let cropperInstance = null;
            let currentFileInput = null;
            let currentFile = null;
            
            function initPasfotoCropper() {
                const fileInput = document.querySelector('input[name="pasfoto"]');
                if (!fileInput) return;
                
                fileInput.addEventListener('change', function(e) {
                    if (e.target.files && e.target.files[0]) {
                        currentFileInput = e.target;
                        currentFile = e.target.files[0];
                        
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            const modal = document.getElementById('cropper-modal');
                            const img = document.getElementById('cropper-image');
                            img.src = event.target.result;
                            modal.classList.remove('hidden');
                            
                            if (cropperInstance) {
                                cropperInstance.destroy();
                            }
                            
                            cropperInstance = new Cropper(img, {
                                aspectRatio: 3 / 4,
                                viewMode: 1,
                                dragMode: 'move',
                                autoCropArea: 0.9,
                                restore: false,
                                guides: true,
                                center: true,
                                highlight: false,
                                cropBoxMovable: true,
                                cropBoxResizable: true,
                                toggleDragModeOnDblclick: false,
                            });
                        };
                        reader.readAsDataURL(currentFile);
                    }
                });
                
                // Modal actions
                const closeBtn = document.getElementById('crop-close-btn');
                const cancelBtn = document.getElementById('crop-cancel-btn');
                const closeAction = () => {
                    document.getElementById('cropper-modal').classList.add('hidden');
                    if (cropperInstance) {
                        cropperInstance.destroy();
                        cropperInstance = null;
                    }
                    if (currentFileInput) currentFileInput.value = "";
                };
                if (closeBtn) closeBtn.addEventListener('click', closeAction);
                if (cancelBtn) cancelBtn.addEventListener('click', closeAction);
                
                // Rotate
                const rotLeft = document.getElementById('crop-rotate-left');
                const rotRight = document.getElementById('crop-rotate-right');
                if (rotLeft) rotLeft.addEventListener('click', () => cropperInstance && cropperInstance.rotate(-90));
                if (rotRight) rotRight.addEventListener('click', () => cropperInstance && cropperInstance.rotate(90));
                
                // Apply
                const applyBtn = document.getElementById('crop-apply-btn');
                if (applyBtn) {
                    applyBtn.addEventListener('click', () => {
                        if (cropperInstance && currentFileInput) {
                            cropperInstance.getCroppedCanvas({
                                width: 300,
                                height: 400
                            }).toBlob((blob) => {
                                const croppedFile = new File([blob], currentFile.name, {
                                    type: 'image/jpeg',
                                    lastModified: Date.now()
                                });
                                
                                const dataTransfer = new DataTransfer();
                                dataTransfer.items.add(croppedFile);
                                currentFileInput.files = dataTransfer.files;
                                
                                document.getElementById('cropper-modal').classList.add('hidden');
                                cropperInstance.destroy();
                                cropperInstance = null;
                            }, 'image/jpeg', 0.9);
                        }
                    });
                }
            }
        })();
    </script>
@endsection
