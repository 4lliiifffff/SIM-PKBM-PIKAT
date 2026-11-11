@extends('layouts.admin')

@section('judul_halaman', 'Tambah Murid Baru - Buku Induk')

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
                    Tambah Murid Baru
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Masukkan data awal untuk mendaftarkan murid baru ke Buku Induk Register Abadi.
                </p>
            </div>
            <a href="{{ route('admin.buku_induk.index') }}"
               class="inline-flex items-center justify-center gap-2 px-3 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                Kembali
            </a>
        </div>

        {{-- Banner Pesan Validasi --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-950">
                <div class="flex items-start gap-3">
                    <x-komponen.ikon nama="silang" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                    <div class="space-y-1">
                        <p class="font-bold text-sm">Terdapat kesalahan pengisian formulir:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-800">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.buku_induk.simpan') }}" enctype="multipart/form-data"
              onsubmit="if (this.dataset.submitting === 'true') { return false; } this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); }"
              class="space-y-6">
            @csrf

            {{-- Card Pindai Dokumen Otomatis (Vision AI) --}}
            @php
                $apiKeyTersedia = !empty(\App\Services\LayananEkstraksiDokumen::ambilApiKey());
                $modelAktif = \App\Services\LayananEkstraksiDokumen::ambilModel();
            @endphp
            <div x-data="{
                memindai: false,
                pesanNotif: null,
                tipeNotif: 'sukses',
                ringkasan: null,
                fileDokumen: null,
                pilihBerkas(e) {
                    if (e.target.files && e.target.files[0]) {
                        this.fileDokumen = e.target.files[0];
                    }
                },
                prosesScan() {
                    if (!this.fileDokumen) {
                        alert('Silakan pilih foto atau pindaian Kartu Keluarga / Akta / Ijazah terlebih dahulu.');
                        return;
                    }
                    this.memindai = true;
                    this.pesanNotif = null;
                    this.ringkasan = null;

                    const fd = new FormData();
                    fd.append('dokumen', this.fileDokumen);

                    fetch('{{ route('admin.buku_induk.ekstrak_dokumen') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: fd
                    })
                    .then(res => window.parseJsonResponAman(res))
                    .then(res => {
                        this.memindai = false;
                        if (res.status === 200 && res.body.sukses) {
                            const d = res.body.data;
                            this.tipeNotif = 'sukses';
                            this.pesanNotif = 'Dokumen berhasil dipindai dan formulir telah otomatis terisi.';
                            this.ringkasan = d.ringkasan_ekstraksi || null;

                            // Isi kolom-kolom form
                            const setVal = (selector, val) => {
                                const el = document.querySelector(selector);
                                if (el && val !== undefined && val !== null && val !== '') {
                                    el.value = val;
                                    el.classList.add('ring-2', 'ring-emerald-400', 'bg-emerald-50/50');
                                    setTimeout(() => {
                                        el.classList.remove('ring-2', 'ring-emerald-400', 'bg-emerald-50/50');
                                    }, 4000);
                                }
                            };

                            setVal('input[name=nama_lengkap]', d.nama_lengkap);
                            setVal('input[name=nama_panggilan]', d.nama_panggilan);
                            setVal('input[name=nik]', d.nik);
                            setVal('input[name=nisn]', d.nisn);
                            setVal('select[name=jenis_kelamin]', d.jenis_kelamin);
                            setVal('input[name=tempat_lahir]', d.tempat_lahir);
                            setVal('input[name=tanggal_lahir]', d.tanggal_lahir);
                            setVal('input[name=agama]', d.agama);
                            setVal('input[name=kewarganegaraan]', d.kewarganegaraan);
                            setVal('textarea[name=alamat_lengkap]', d.alamat_gabungan || d.alamat_lengkap);

                            // Usulkan Username & Email jika masih kosong
                            const elUser = document.querySelector('input[name=nama_pengguna]');
                            if (elUser && !elUser.value) {
                                if (d.nisn) {
                                    setVal('input[name=nama_pengguna]', d.nisn);
                                } else if (d.nik) {
                                    setVal('input[name=nama_pengguna]', d.nik);
                                } else if (d.nama_lengkap) {
                                    const slug = d.nama_lengkap.toLowerCase().replace(/[^a-z0-9]/g, '.').replace(/\.+/g, '.').replace(/^\.|\.$/g, '');
                                    setVal('input[name=nama_pengguna]', slug.slice(0, 25));
                                }
                            }

                            const elEmail = document.querySelector('input[name=email]');
                            if (elEmail && !elEmail.value && elUser && elUser.value) {
                                setVal('input[name=email]', elUser.value + '@simpikat.sch.id');
                            }
                        } else {
                            this.tipeNotif = 'gagal';
                            this.pesanNotif = res.body.pesan || 'Gagal memproses dokumen.';
                        }
                    })
                    .catch(err => {
                        this.memindai = false;
                        this.tipeNotif = 'gagal';
                        this.pesanNotif = 'Terjadi kesalahan jaringan: ' + err.message;
                    });
                }
            }" class="rounded-2xl border p-5 bg-gradient-to-br from-amber-50/60 via-white to-surface-base border-amber-200/80 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-amber-200/60">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-700 border border-amber-300 flex items-center justify-center shrink-0">
                            <x-komponen.ikon nama="sparkles" kelas="w-5 h-5" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-ink-900 flex items-center gap-1.5">
                                Pindai Dokumen Otomatis (Vision AI Auto-Fill)
                                <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-200">Fitur Baru</span>
                            </h3>
                            <p class="text-xs text-muted-600">
                                Unggah foto Kartu Keluarga (KK), Akta Kelahiran, atau Ijazah. Sistem akan otomatis mengisi kolom formulir di bawah.
                            </p>
                        </div>
                    </div>

                    @if($apiKeyTersedia)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0 self-start sm:self-auto">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                            AI Siap ({{ $modelAktif }})
                        </span>
                    @else
                        <a href="{{ route('admin.pengaturan', ['tab' => 'ai']) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300 hover:bg-amber-200 transition-colors shrink-0 self-start sm:self-auto">
                            <x-komponen.ikon nama="cog" kelas="w-3 h-3 text-amber-700" />
                            Kunci API Belum Diatur (Klik di sini)
                        </a>
                    @endif
                </div>

                {{-- Baris Aksi Unggah & Tombol Pindai --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <div class="sm:col-span-8">
                        <input type="file"
                               @change="pilihBerkas($event)"
                               accept="image/jpeg,image/png,image/webp,application/pdf"
                               class="block w-full text-xs text-muted-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-amber-300 file:text-xs file:font-bold file:bg-white file:text-ink-900 hover:file:bg-amber-50 cursor-pointer border border-surface-border rounded-lg bg-white p-1">
                        <span class="text-[10px] text-muted-400 mt-1 block">Format: Foto JPG, PNG, WebP atau berkas PDF (Maks. 5MB)</span>
                    </div>

                    <div class="sm:col-span-4">
                        <button type="button"
                                @click="prosesScan()"
                                :disabled="memindai || !fileDokumen"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-ink-900 hover:bg-ink-800 text-white text-xs font-bold transition-all shadow-xs disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                            <x-komponen.ikon nama="sparkles" kelas="w-4 h-4 text-amber-400" ::class="memindai ? 'animate-spin' : ''" />
                            <span x-text="memindai ? 'Memindai Dokumen' : 'Pindai & Isi Otomatis'"></span>
                        </button>
                    </div>
                </div>

                {{-- Indikator Notifikasi Hasil --}}
                <div x-show="pesanNotif" x-cloak class="p-3 rounded-xl text-xs border"
                     :class="tipeNotif === 'sukses' ? 'bg-emerald-50 text-emerald-950 border-emerald-200' : 'bg-rose-50 text-rose-950 border-rose-200'">
                    <div class="flex items-start gap-2">
                        <template x-if="tipeNotif === 'sukses'"><x-komponen.ikon nama="centang" kelas="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" /></template><template x-if="tipeNotif !== 'sukses'"><x-komponen.ikon nama="silang" kelas="w-4 h-4 text-rose-600 shrink-0 mt-0.5" /></template>
                        <div class="space-y-0.5">
                            <p class="font-bold" x-text="pesanNotif"></p>
                            <p x-show="ringkasan" x-text="ringkasan" class="text-[11px] text-emerald-800 italic"></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Akun Murid --}}
            <div class="bg-white rounded-xl border border-surface-border p-6">
                <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    1. Pengaturan Akun Portal & Pasfoto
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nama Pengguna (Username untuk login) <span class="text-rose-500 font-bold">*</span></label>
                        <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" required placeholder="Contoh: nisn atau nama_pendek"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('nama_pengguna') border-rose-500 ring-1 ring-rose-500 @enderror">
                        @error('nama_pengguna')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Alamat Email <span class="text-rose-500 font-bold">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="Contoh: murid@simpikat.test"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('email') border-rose-500 ring-1 ring-rose-500 @enderror">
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
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'pasfoto',
                            'label' => 'Pasfoto Resmi Murid (JPEG/PNG/WebP, Max 2MB)',
                            'accept' => 'image/*',
                            'aspectRatio' => '3:4',
                            'hint' => 'Rasio 3:4 (Pasfoto). Format: JPG, PNG, WebP (Maks. 2MB)',
                            'height' => 'h-32'
                        ])
                    </div>
                </div>

                {{-- Pengaturan Akun Orang Tua / Wali --}}
                <div class="mt-5 pt-4 border-t border-surface-border">
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-surface-subtle border border-surface-border">
                        <input type="checkbox" name="buat_akun_wali" id="buat_akun_wali" value="1" checked
                               class="mt-1 rounded border-surface-border text-navy-800 focus:ring-navy-800/20 w-4 h-4 cursor-pointer">
                        <div class="space-y-1">
                            <label for="buat_akun_wali" class="text-xs font-bold text-ink-900 cursor-pointer block">
                                Terbitkan Akun Login Orang Tua / Wali Sekaligus
                            </label>
                            <p class="text-[11px] text-muted-600 leading-relaxed">
                                Sistem akan otomatis membuatkan akun login orang tua dengan peran <span class="font-semibold text-ink-900">Orang Tua</span>, nama pengguna berformat <code class="font-mono font-bold text-ink-900">ortu.[username_murid]</code>, kata sandi <code class="font-mono font-bold text-ink-900">password123</code>, dan langsung menautkannya ke profil murid ini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Biodata Murid --}}
            <div class="bg-white rounded-xl border border-surface-border p-6">
                <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    2. Identitas Diri Murid
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nama Lengkap <span class="text-rose-500 font-bold">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Nama lengkap sesuai akta / ijazah"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('nama_lengkap') border-rose-500 ring-1 ring-rose-500 @enderror">
                        @error('nama_lengkap')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nama Panggilan</label>
                        <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan') }}" placeholder="Nama panggilan sehari-hari"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Jenis Kelamin <span class="text-rose-500 font-bold">*</span></label>
                        <select name="jenis_kelamin" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('jenis_kelamin') border-rose-500 ring-1 ring-rose-500 @enderror">
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tempat Lahir <span class="text-rose-500 font-bold">*</span></label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Contoh: Jakarta"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('tempat_lahir') border-rose-500 ring-1 ring-rose-500 @enderror">
                        @error('tempat_lahir')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tanggal Lahir <span class="text-rose-500 font-bold">*</span></label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('tanggal_lahir') border-rose-500 ring-1 ring-rose-500 @enderror">
                        @error('tanggal_lahir')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nomor Induk Murid (NIS Lokal PKBM - Opsional)</label>
                        <input type="text" name="nomor_induk" value="{{ old('nomor_induk') }}" placeholder="Contoh: 26100109"
                               class="w-full px-3 py-2 text-xs font-mono border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">NISN (opsional)</label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" placeholder="Nomor Induk Murid Nasional"
                               class="w-full px-3 py-2 text-xs font-mono border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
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
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nomor WhatsApp / HP <span class="text-rose-500 font-bold">*</span></label>
                        <input type="text" name="nomor_wa" value="{{ old('nomor_wa') }}" required placeholder="Contoh: 0812xxxxxxxx"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('nomor_wa') border-rose-500 ring-1 ring-rose-500 @enderror">
                        @error('nomor_wa')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Program Pendidikan <span class="text-rose-500 font-bold">*</span></label>
                        <select name="program_pendidikan" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('program_pendidikan') border-rose-500 ring-1 ring-rose-500 @enderror">
                            @foreach($paketList as $paket)
                                <option value="{{ $paket->judul }}" {{ old('program_pendidikan') == $paket->judul ? 'selected' : '' }}>
                                    {{ $paket->judul }}
                                </option>
                            @endforeach
                        </select>
                        @error('program_pendidikan')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tingkat Kelas Penempatan <span class="text-rose-500 font-bold">*</span></label>
                        <select name="tingkat_kelas" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 @error('tingkat_kelas') border-rose-500 ring-1 ring-rose-500 @enderror">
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
                        </select>
                        @error('tingkat_kelas')
                            <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    </div>
                    <div class="sm:col-span-2">
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-muted-600 mb-1.5 flex items-center gap-1.5">
                                <x-komponen.ikon nama="academic-cap" kelas="w-3.5 h-3.5 text-emerald-600" />
                                Tutor Pembimbing (Pendidik Pengampu Binaan)
                            </label>
                            @php
                                $opsiTutor = [];
                                if (isset($daftarTutor)) {
                                    foreach($daftarTutor as $dt) {
                                        $opsiTutor[$dt->id] = $dt->nama . ' (@' . $dt->nama_pengguna . ')';
                                    }
                                }
                            @endphp
                            <x-komponen.ui.dropdown-searchable
                                name="tutor_id"
                                :value="old('tutor_id')"
                                placeholder="Pilih Tutor Pembimbing Terdaftar"
                                :opsi="$opsiTutor"
                                :clearable="true"
                                searchPlaceholder="Cari nama tutor atau username"
                                ukuran="sm"
                            />
                        </div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Alamat Tempat Tinggal Lengkap</label>
                        <textarea name="alamat_lengkap" rows="3" placeholder="Masukkan alamat lengkap RT/RW, Kecamatan, Kota"
                                  class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900 resize-none">{{ old('alamat_lengkap') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Card Murid Pindahan & Dapodik (Opsional) --}}
            <div class="bg-white rounded-xl border border-surface-border p-6">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider">
                        4. Riwayat Mutasi / Pindahan (Bila Murid Pindahan)
                    </h3>
                    <span class="text-[10px] font-semibold text-muted-400 uppercase">Opsional</span>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 mb-4 space-y-1">
                    <p class="font-bold text-slate-900 flex items-center gap-1.5">
                        <x-komponen.ikon nama="information-circle" kelas="w-4 h-4 text-navy-800" />
                        Ketentuan Regulasi Mutasi Dapodik
                    </p>
                    <p class="text-[11px] leading-relaxed">
                        Murid pindahan ditempatkan langsung pada tingkat kelas rombel yang sesuai (misal: Kelas 9). Status Dapodik murid akan berstatus belum terverifikasi sampai Admin TU mengonfirmasi surat mutasi dan transkrip rapor asli dari sekolah asal.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Pindahan Dari Sekolah Asal</label>
                        <input type="text" name="pindahan_dari_sekolah" value="{{ old('pindahan_dari_sekolah') }}" placeholder="Contoh: SMA Negeri 1 Jakarta / PKBM Lentera"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Alasan Kepindahan</label>
                        <input type="text" name="pindahan_alasan" value="{{ old('pindahan_alasan') }}" placeholder="Contoh: Mengikuti perpindahan tugas orang tua"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Nomor Surat Pernyataan Murid / Orang Tua</label>
                        <input type="text" name="nomor_surat_pernyataan" value="{{ old('nomor_surat_pernyataan') }}" placeholder="Contoh: SP/MUTASI/2026/01"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tingkat Kelas Pengajuan (Sesuai Rapor Asal)</label>
                        <input type="text" name="tingkat_kelas_pengajuan" value="{{ old('tingkat_kelas_pengajuan') }}" placeholder="Contoh: 12"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-4 border-t border-surface-border">
                <x-komponen.ui.tombol tipe="reset" varian="secondary" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto">
                    Reset Form
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    Simpan Murid Baru
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
@endsection
