@extends('layouts.admin')

@section('judul_halaman', 'Edit Buku Induk - ' . $murid->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Edit</span>
    </nav>
@endsection

@section('konten')
    @php
        $tabAwal = 'diri';
        if ($errors->hasAny(['tinggi_badan', 'berat_badan', 'golongan_darah', 'penyakit_pernah_diderita', 'kelainan_jasmani', 'pendidikan_sebelumnya_lulusan', 'pendidikan_sebelumnya_tanggal_ijazah', 'pendidikan_sebelumnya_nomor_ijazah', 'pendidikan_sebelumnya_lama_belajar'])) {
            $tabAwal = 'kesehatan';
        } elseif ($errors->hasAny(['nama_ayah', 'nama_ibu', 'nama_wali', 'wali_id', 'hubungan_wali', 'pekerjaan_ayah', 'pekerjaan_ibu', 'penghasilan_ayah', 'penghasilan_ibu', 'telepon_ayah', 'telepon_ibu', 'telepon_wali'])) {
            $tabAwal = 'keluarga';
        } elseif ($errors->hasAny(['kesenian', 'olahraga', 'kemasyarakatan', 'organisasi', 'melanjutkan_ke', 'bekerja_pada'])) {
            $tabAwal = 'kegemaran';
        } elseif ($errors->hasAny(['beasiswa', 'prestasi', 'meninggalkan_alasan', 'meninggalkan_tanggal'])) {
            $tabAwal = 'prestasi';
        }
    @endphp
    <div class="max-w-5xl mx-auto" x-data="{ tab: '{{ $tabAwal }}' }">
        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">
                    Edit Buku Induk
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Ubah rincian data register abadi {{ $murid->nama_lengkap }} ({{ $murid->nomor_register }}).
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}"
                   class="inline-flex items-center justify-center gap-2 px-3.5 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                    ← Detail Murid
                </a>
            </div>
        </div>

        {{-- Indikator Kelengkapan Data Buku Induk Bagian A-L (REC-11) --}}
        @if(isset($kelengkapan))
            <div class="mb-6 p-4 rounded-xl bg-white border border-surface-border shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-2">
                    <div class="flex items-center gap-2">
                        <x-komponen.ikon nama="clipboard-document-check" kelas="w-5 h-5 text-navy-700" />
                        <h3 class="text-xs sm:text-sm font-bold text-ink-900">Kelengkapan Data Register Abadi (Bagian A–L)</h3>
                    </div>
                    <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-full {{ $kelengkapan['persentase'] >= 80 ? 'bg-emerald-100 text-emerald-800' : ($kelengkapan['persentase'] >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                        {{ $kelengkapan['persentase'] }}% Terisi ({{ $kelengkapan['terisi'] }}/{{ $kelengkapan['total_kolom'] }} Data Pokok)
                    </span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mb-3">
                    <div class="bg-navy-700 h-2 rounded-full transition-all duration-500" style="width: {{ $kelengkapan['persentase'] }}%"></div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 text-[11px]">
                    @foreach($kelengkapan['rincian_bagian'] ?? [] as $kodeBagian => $infoBagian)
                        <div class="p-2 rounded-lg bg-surface-base border border-surface-border flex items-center justify-between">
                            <span class="font-bold text-ink-900 truncate">Bagian {{ $kodeBagian }}</span>
                            <span class="font-mono font-semibold {{ $infoBagian['persentase'] == 100 ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $infoBagian['persentase'] }}%
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Banner Pesan Validasi --}}
        @if ($errors && method_exists($errors, 'any') && $errors->any())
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

        {{-- Form Edit --}}
        <form method="POST" action="{{ route('admin.buku_induk.update', $murid->id) }}" enctype="multipart/form-data"
              onsubmit="if (this.dataset.submitting === 'true') { return false; } this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); }"
              class="space-y-8">
            @csrf
            @method('PUT')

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
                            this.pesanNotif = 'Dokumen berhasil dipindai dan kolom-kolom Buku Induk telah diperbarui otomatis.';
                            this.ringkasan = d.ringkasan_ekstraksi || null;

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

                            // Tab Identitas & Tinggal (A-B)
                            setVal('input[name=nama_lengkap]', d.nama_lengkap);
                            setVal('input[name=nama_panggilan]', d.nama_panggilan);
                            setVal('input[name=nik]', d.nik);
                            setVal('input[name=nisn]', d.nisn);
                            setVal('select[name=jenis_kelamin]', d.jenis_kelamin);
                            setVal('input[name=tempat_lahir]', d.tempat_lahir);
                            setVal('input[name=tanggal_lahir]', d.tanggal_lahir);
                            setVal('input[name=agama]', d.agama);
                            setVal('input[name=kewarganegaraan]', d.kewarganegaraan);
                            setVal('input[name=anak_keberapa]', d.anak_keberapa);
                            setVal('textarea[name=alamat_lengkap]', d.alamat_gabungan || d.alamat_lengkap);

                            // Tab Pendidikan (D)
                            setVal('input[name=pendidikan_sebelumnya_lulusan]', d.pendidikan_sebelumnya_lulusan);
                            setVal('input[name=pendidikan_sebelumnya_nomor_sttb]', d.pendidikan_sebelumnya_nomor_sttb);
                            setVal('input[name=pendidikan_sebelumnya_tanggal_sttb]', d.pendidikan_sebelumnya_tanggal_sttb);

                            // Tab Orang Tua & Wali (E-G)
                            setVal('input[name=nama_ayah]', d.nama_ayah);
                            setVal('input[name=tempat_lahir_ayah]', d.tempat_lahir_ayah);
                            setVal('input[name=tanggal_lahir_ayah]', d.tanggal_lahir_ayah);
                            setVal('input[name=agama_ayah]', d.agama_ayah);
                            setVal('input[name=pekerjaan_ayah]', d.pekerjaan_ayah);
                            setVal('input[name=pendidikan_ayah]', d.pendidikan_ayah);

                            setVal('input[name=nama_ibu]', d.nama_ibu);
                            setVal('input[name=tempat_lahir_ibu]', d.tempat_lahir_ibu);
                            setVal('input[name=tanggal_lahir_ibu]', d.tanggal_lahir_ibu);
                            setVal('input[name=agama_ibu]', d.agama_ibu);
                            setVal('input[name=pekerjaan_ibu]', d.pekerjaan_ibu);
                            setVal('input[name=pendidikan_ibu]', d.pendidikan_ibu);

                            setVal('input[name=nama_wali]', d.nama_wali);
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
                                Lengkapi Buku Induk Otomatis (Vision AI Auto-Fill)
                                <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-200">Vision AI</span>
                            </h3>
                            <p class="text-xs text-muted-600">
                                Unggah foto Kartu Keluarga (KK), Akta Kelahiran, atau Ijazah murid untuk melengkapi otomatis kolom yang masih kosong.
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

            {{-- Tab Navigation --}}
            <div class="flex flex-wrap border-b border-surface-border gap-2 mb-6">
                <button type="button" @click="tab = 'diri'" :class="tab === 'diri' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all flex items-center gap-1.5">
                    <span>A-B. Diri & Tinggal</span>
                    @if($errors->hasAny(['nama_lengkap', 'nama_panggilan', 'nomor_induk', 'nik', 'nisn', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan', 'anak_keberapa', 'status_yatim', 'bahasa_harian', 'alamat_lengkap', 'nomor_wa', 'email', 'tinggal_dengan', 'jarak_sekolah']))
                        <span class="w-2 h-2 rounded-full bg-rose-500 inline-block animate-pulse"></span>
                    @endif
                </button>
                <button type="button" @click="tab = 'kesehatan'" :class="tab === 'kesehatan' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all flex items-center gap-1.5">
                    <span>C-D. Sehat & Didik</span>
                    @if($errors->hasAny(['golongan_darah', 'tinggi_badan', 'berat_badan', 'penyakit_diderita', 'kelainan_jasmani', 'pendidikan_sebelumnya_lulusan', 'pendidikan_sebelumnya_tanggal_sttb', 'pendidikan_sebelumnya_nomor_sttb', 'pendidikan_sebelumnya_lama_belajar', 'pindahan_dari_sekolah', 'pindahan_alasan', 'nomor_surat_pernyataan', 'tingkat_kelas_pengajuan']))
                        <span class="w-2 h-2 rounded-full bg-rose-500 inline-block animate-pulse"></span>
                    @endif
                </button>
                <button type="button" @click="tab = 'keluarga'" :class="tab === 'keluarga' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all flex items-center gap-1.5">
                    <span>E-G. Orang Tua & Wali</span>
                    @if($errors->hasAny(['nama_ayah', 'nama_ibu', 'nama_wali', 'wali_id', 'hubungan_wali', 'pekerjaan_ayah', 'pekerjaan_ibu', 'penghasilan_ayah', 'penghasilan_ibu', 'telepon_ayah', 'telepon_ibu', 'telepon_wali']))
                        <span class="w-2 h-2 rounded-full bg-rose-500 inline-block animate-pulse"></span>
                    @endif
                </button>
                <button type="button" @click="tab = 'kegemaran'" :class="tab === 'kegemaran' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all flex items-center gap-1.5">
                    <span>H-J. Hobi & Rencana</span>
                    @if($errors->hasAny(['kesenian', 'olahraga', 'kemasyarakatan', 'organisasi', 'melanjutkan_ke', 'bekerja_pada']))
                        <span class="w-2 h-2 rounded-full bg-rose-500 inline-block animate-pulse"></span>
                    @endif
                </button>
                <button type="button" @click="tab = 'prestasi'" :class="tab === 'prestasi' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all flex items-center gap-1.5">
                    <span>K-L. Prestasi & Lain</span>
                    @if($errors->hasAny(['beasiswa', 'prestasi', 'meninggalkan_alasan', 'meninggalkan_tanggal']))
                        <span class="w-2 h-2 rounded-full bg-rose-500 inline-block animate-pulse"></span>
                    @endif
                </button>
            </div>

            {{-- TAB 1: IDENTITAS & TINGGAL (A-B) --}}
            <div x-show="tab === 'diri'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">A. Keterangan Tentang Diri Murid</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Lengkap <span class="text-rose-500 font-bold">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $murid->nama_lengkap) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none @error('nama_lengkap') border-rose-500 ring-1 ring-rose-500 @enderror">
                            @error('nama_lengkap')
                                <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan', $murid->nama_panggilan) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Induk Murid (NIS Lokal PKBM)</label>
                            <input type="text" name="nomor_induk" value="{{ old('nomor_induk', $murid->nomor_induk) }}" placeholder="Contoh: 26100109" class="w-full px-3 py-2 text-xs font-mono border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Induk Kependudukan (NIK 16 Digit)</label>
                            <input type="text" name="nik" value="{{ old('nik', $murid->nik) }}" maxlength="16" placeholder="Contoh: 3273010108000002" class="w-full px-3 py-2 text-xs font-mono border border-surface-border rounded-lg bg-surface-base focus:outline-none @error('nik') border-rose-500 ring-1 ring-rose-500 @enderror">
                            @error('nik')
                                <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">NISN (Nomor Induk Murid Nasional Kemendikbud)</label>
                            <input type="text" name="nisn" value="{{ old('nisn', $murid->nisn) }}" maxlength="10" placeholder="10 Digit NISN (atau kosongkan jika antrean baru)" class="w-full px-3 py-2 text-xs font-mono border border-surface-border rounded-lg bg-surface-base focus:outline-none @error('nisn') border-rose-500 ring-1 ring-rose-500 @enderror">
                            @error('nisn')
                                <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jenis Kelamin <span class="text-rose-500 font-bold">*</span></label>
                            <select name="jenis_kelamin" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none @error('jenis_kelamin') border-rose-500 ring-1 ring-rose-500 @enderror">
                                <option value="L" {{ old('jenis_kelamin', $murid->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $murid->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat Lahir <span class="text-rose-500 font-bold">*</span></label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $murid->tempat_lahir) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none @error('tempat_lahir') border-rose-500 ring-1 ring-rose-500 @enderror">
                            @error('tempat_lahir')
                                <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tanggal Lahir <span class="text-rose-500 font-bold">*</span></label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $murid->tanggal_lahir ? $murid->tanggal_lahir->toDateString() : '') }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none @error('tanggal_lahir') border-rose-500 ring-1 ring-rose-500 @enderror">
                            @error('tanggal_lahir')
                                <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama" value="{{ old('agama', $murid->agama) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan" value="{{ old('kewarganegaraan', $murid->kewarganegaraan) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Anak Keberapa</label>
                            <input type="number" name="anak_keberapa" min="1" value="{{ old('anak_keberapa', $murid->anak_keberapa) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jumlah Saudara Kandung</label>
                            <input type="number" name="jumlah_saudara_kandung" min="0" value="{{ old('jumlah_saudara_kandung', $murid->jumlah_saudara_kandung) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jumlah Saudara Tiri</label>
                            <input type="number" name="jumlah_saudara_tiri" min="0" value="{{ old('jumlah_saudara_tiri', $murid->jumlah_saudara_tiri) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jumlah Saudara Angkat</label>
                            <input type="number" name="jumlah_saudara_angkat" min="0" value="{{ old('jumlah_saudara_angkat', $murid->jumlah_saudara_angkat) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Anak Yatim / Yatim Piatu</label>
                            <select name="status_yatim" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <option value="" {{ $murid->status_yatim == '' ? 'selected' : '' }}>Bukan Anak Yatim</option>
                                <option value="Yatim" {{ $murid->status_yatim == 'Yatim' ? 'selected' : '' }}>Anak Yatim</option>
                                <option value="Piatu" {{ $murid->status_yatim == 'Piatu' ? 'selected' : '' }}>Anak Piatu</option>
                                <option value="Yatim Piatu" {{ $murid->status_yatim == 'Yatim Piatu' ? 'selected' : '' }}>Yatim Piatu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Bahasa Sehari-hari Di Rumah</label>
                            <input type="text" name="bahasa_harian" value="{{ old('bahasa_harian', $murid->bahasa_harian) }}" placeholder="Contoh: Bahasa Indonesia / Jawa / Sunda" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            @include('komponen.ui.drag-drop-upload', [
                                'name' => 'pasfoto',
                                'label' => 'Pasfoto Resmi Murid (JPEG/PNG/WebP, Max 2MB)',
                                'accept' => 'image/*',
                                'aspectRatio' => '3:4',
                                'hint' => 'Rasio 3:4 (Pasfoto). Format: JPG, PNG, WebP (Maks. 2MB)',
                                'default' => $murid->pasfoto_url ? asset('storage/' . $murid->pasfoto_url) : null,
                                'height' => 'h-32'
                            ])
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">B. Keterangan Tempat Tinggal</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Lengkap</label>
                            <textarea name="alamat_lengkap" rows="3" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_lengkap', $murid->alamat_lengkap) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon / WhatsApp <span class="text-rose-500 font-bold">*</span></label>
                            <input type="text" name="nomor_wa" value="{{ old('nomor_wa', $murid->nomor_wa) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none @error('nomor_wa') border-rose-500 ring-1 ring-rose-500 @enderror">
                            @error('nomor_wa')
                                <p class="text-rose-500 text-[10px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $murid->email) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tinggal / Kost</label>
                            <input type="text" name="tinggal_dengan" value="{{ old('tinggal_dengan', $murid->tinggal_dengan) }}" placeholder="Contoh: Tinggal dengan Orang Tua / Kost / Asrama" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Jarak Tempat Tinggal ke Sekolah</label>
                            <input type="text" name="jarak_sekolah" value="{{ old('jarak_sekolah', $murid->jarak_sekolah) }}" placeholder="Contoh: 2 KM" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: KESEHATAN & PENDIDIKAN (C-D) --}}
            <div x-show="tab === 'kesehatan'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">C. Keterangan Kesehatan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Golongan Darah</label>
                            <input type="text" name="golongan_darah" value="{{ old('golongan_darah', $murid->golongan_darah) }}" placeholder="A / B / AB / O" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tinggi & Berat Badan</label>
                            <div class="flex items-center gap-2">
                                <input type="number" name="tinggi_badan" min="0" max="300" value="{{ old('tinggi_badan', $murid->tinggi_badan) }}" placeholder="Tinggi (cm)" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="number" name="berat_badan" min="0" max="500" value="{{ old('berat_badan', $murid->berat_badan) }}" placeholder="Berat (kg)" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penyakit Yang Pernah Diderita</label>
                            <textarea name="penyakit_diderita" rows="2" placeholder="Contoh: TBC, Cacar, Malaria, atau kosongkan jika tidak ada" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('penyakit_diderita', $murid->penyakit_diderita) }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kelainan Jasmani</label>
                            <input type="text" name="kelainan_jasmani" value="{{ old('kelainan_jasmani', $murid->kelainan_jasmani) }}" placeholder="Tulis kelainan fisik jika ada" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">D. Keterangan Pendidikan</h3>
                    <div class="space-y-4">
                        <div class="bg-surface-base p-4 rounded-lg border border-surface-border">
                            <h4 class="text-xs font-bold text-ink-900 uppercase mb-3">1. Pendidikan Sebelumnya</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Lulusan Dari</label>
                                    <input type="text" name="pendidikan_sebelumnya_lulusan" value="{{ old('pendidikan_sebelumnya_lulusan', $murid->pendidikan_sebelumnya_lulusan) }}" placeholder="Contoh: SMP Pintar" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Tanggal STTB / Ijazah</label>
                                    <input type="date" name="pendidikan_sebelumnya_tanggal_sttb" value="{{ old('pendidikan_sebelumnya_tanggal_sttb', $murid->pendidikan_sebelumnya_tanggal_sttb ? $murid->pendidikan_sebelumnya_tanggal_sttb->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Nomor STTB / Ijazah</label>
                                    <input type="text" name="pendidikan_sebelumnya_nomor_sttb" value="{{ old('pendidikan_sebelumnya_nomor_sttb', $murid->pendidikan_sebelumnya_nomor_sttb) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Lama Belajar</label>
                                    <input type="text" name="pendidikan_sebelumnya_lama_belajar" value="{{ old('pendidikan_sebelumnya_lama_belajar', $murid->pendidikan_sebelumnya_lama_belajar) }}" placeholder="Contoh: 3 Tahun" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-base p-4 rounded-lg border border-surface-border">
                            <div class="flex items-center justify-between border-b border-surface-border pb-2 mb-3">
                                <h4 class="text-xs font-bold text-ink-900 uppercase">2. Pindahan & Konfirmasi Dapodik</h4>
                                @if($murid->is_pindahan)
                                    @if($murid->is_pindahan_terkonfirmasi)
                                        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase bg-emerald-100 text-emerald-800">Terkonfirmasi Dapodik</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase bg-amber-100 text-amber-800">Menunggu Konfirmasi</span>
                                    @endif
                                @endif
                            </div>

                            <div class="p-3 rounded-lg bg-amber-50/80 border border-amber-200 text-amber-900 text-[11px] mb-3 leading-relaxed">
                                <p class="font-bold flex items-center gap-1 mb-0.5">
                                    <x-komponen.ikon nama="information-circle" kelas="w-3.5 h-3.5" />
                                    Aturan Konfirmasi Dapodik
                                </p>
                                Murid pindahan langsung ditempatkan di kelas rombel yang sesuai (misal: Kelas 9). Status Dapodik diberi label Belum Terverifikasi sampai surat pernyataan dan transkrip rapor diverifikasi dan disahkan oleh dinas.
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Dari Sekolah Asal</label>
                                    <input type="text" name="pindahan_dari_sekolah" value="{{ old('pindahan_dari_sekolah', $murid->pindahan_dari_sekolah) }}" placeholder="Contoh: SMA Negeri 1 / PKBM Lain" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Alasan Pindah</label>
                                    <input type="text" name="pindahan_alasan" value="{{ old('pindahan_alasan', $murid->pindahan_alasan) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Tingkat Kelas Pengajuan (Sesuai Rapor Asal)</label>
                                    <input type="text" name="tingkat_kelas_pengajuan" value="{{ old('tingkat_kelas_pengajuan', $murid->tingkat_kelas_pengajuan ?? $murid->tingkat_kelas) }}" placeholder="Contoh: 12" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Nomor Surat Pernyataan Murid/Ortu</label>
                                    <input type="text" name="nomor_surat_pernyataan" value="{{ old('nomor_surat_pernyataan', $murid->nomor_surat_pernyataan) }}" placeholder="Contoh: SP-MUTASI/2026/01" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Status Konfirmasi Dapodik</label>
                                    <select name="status_konfirmasi_dapodik" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                        <option value="belum_dikonfirmasi" {{ old('status_konfirmasi_dapodik', $murid->status_konfirmasi_dapodik) === 'belum_dikonfirmasi' ? 'selected' : '' }}>
                                            Belum Terverifikasi Dapodik (Sesuai Rombel)
                                        </option>
                                        <option value="terkonfirmasi" {{ old('status_konfirmasi_dapodik', $murid->status_konfirmasi_dapodik) === 'terkonfirmasi' ? 'selected' : '' }}>
                                            Terkonfirmasi Sah Dapodik
                                        </option>
                                        <option value="bukan_pindahan" {{ old('status_konfirmasi_dapodik', $murid->status_konfirmasi_dapodik) === 'bukan_pindahan' ? 'selected' : '' }}>
                                            Bukan Pindahan (Murni Mulai Awal)
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Nomor Surat Pengesahan Dapodik</label>
                                    <input type="text" name="nomor_surat_konfirmasi_dapodik" value="{{ old('nomor_surat_konfirmasi_dapodik', $murid->nomor_surat_konfirmasi_dapodik) }}" placeholder="Contoh: 421.9/120/DISDIK/2026" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-base p-4 rounded-lg border border-surface-border">
                            <h4 class="text-xs font-bold text-ink-900 uppercase mb-3">3. Diterima Di Sekolah Ini</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Program Pendidikan*</label>
                                    <select name="program_pendidikan" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                        @foreach($paketList as $paket)
                                            <option value="{{ $paket->judul }}" {{ $murid->program_pendidikan == $paket->judul ? 'selected' : '' }}>
                                                {{ $paket->judul }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Tingkat Kelas Penempatan*</label>
                                    <input type="text" name="tingkat_kelas" value="{{ old('tingkat_kelas', $murid->tingkat_kelas) }}" required class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Diterima di Tingkat</label>
                                    <input type="text" name="diterima_di_tingkat" value="{{ old('diterima_di_tingkat', $murid->diterima_di_tingkat) }}" placeholder="Contoh: Kelas X" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Diterima di Kelompok / Rombel</label>
                                    <input type="text" name="diterima_di_kelompok" value="{{ old('diterima_di_kelompok', $murid->diterima_di_kelompok) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Jurusan</label>
                                    <input type="text" name="diterima_di_jurusan" value="{{ old('diterima_di_jurusan', $murid->diterima_di_jurusan) }}" placeholder="Umum / IPS / IPA" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-muted-600 mb-1">Tanggal Diterima</label>
                                    <input type="date" name="diterima_di_tanggal" value="{{ old('diterima_di_tanggal', $murid->diterima_di_tanggal ? $murid->diterima_di_tanggal->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none">
                                </div>
                                <div class="sm:col-span-2 pt-2 border-t border-surface-border">
                                    <label class="block text-[10px] font-bold text-ink-900 uppercase tracking-wider mb-1 flex items-center gap-1.5">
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
                                        :value="old('tutor_id', $murid->tutor_id)"
                                        placeholder="Pilih Tutor Pembimbing Terdaftar"
                                        :opsi="$opsiTutor"
                                        :clearable="true"
                                        searchPlaceholder="Cari nama tutor atau username"
                                        ukuran="sm"
                                    />
                                    <p class="text-[11px] text-muted-600 mt-1 leading-relaxed">
                                        Tutor yang ditugaskan membimbing capaian belajar dan input nilai e-Rapor peserta didik ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 3: DATA ORANG TUA / AYAH, IBU, WALI (E-G) --}}
            <div x-show="tab === 'keluarga'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                {{-- Ayah Kandung --}}
                <div class="border-b border-surface-border pb-6">
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider mb-4">E. Keterangan Tentang Ayah Kandung</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Ayah</label>
                            <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $murid->nama_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat & Tanggal Lahir</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="tempat_lahir_ayah" value="{{ old('tempat_lahir_ayah', $murid->tempat_lahir_ayah) }}" placeholder="Tempat" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="date" name="tanggal_lahir_ayah" value="{{ old('tanggal_lahir_ayah', $murid->tanggal_lahir_ayah ? $murid->tanggal_lahir_ayah->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama_ayah" value="{{ old('agama_ayah', $murid->agama_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan_ayah" value="{{ old('kewarganegaraan_ayah', $murid->kewarganegaraan_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_ayah" value="{{ old('pendidikan_ayah', $murid->pendidikan_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $murid->pekerjaan_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan per Bulan</label>
                            <input type="text" name="penghasilan_ayah" value="{{ old('penghasilan_ayah', $murid->penghasilan_ayah) }}" placeholder="Contoh: Rp 3.000.000" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon Ayah</label>
                            <input type="text" name="telepon_ayah" value="{{ old('telepon_ayah', $murid->telepon_ayah) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Ayah</label>
                            <textarea name="alamat_ayah" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_ayah', $murid->alamat_ayah) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Status Keberadaan</label>
                            <input type="text" name="status_hidup_ayah" value="{{ old('status_hidup_ayah', $murid->status_hidup_ayah) }}" placeholder="Masih Hidup / Meninggal Dunia Tahun..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                {{-- Ibu Kandung --}}
                <div class="border-b border-surface-border pb-6">
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider mb-4">F. Keterangan Tentang Ibu Kandung</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Ibu</label>
                            <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $murid->nama_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat & Tanggal Lahir</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="tempat_lahir_ibu" value="{{ old('tempat_lahir_ibu', $murid->tempat_lahir_ibu) }}" placeholder="Tempat" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="date" name="tanggal_lahir_ibu" value="{{ old('tanggal_lahir_ibu', $murid->tanggal_lahir_ibu ? $murid->tanggal_lahir_ibu->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama_ibu" value="{{ old('agama_ibu', $murid->agama_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan_ibu" value="{{ old('kewarganegaraan_ibu', $murid->kewarganegaraan_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_ibu" value="{{ old('pendidikan_ibu', $murid->pendidikan_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $murid->pekerjaan_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan per Bulan</label>
                            <input type="text" name="penghasilan_ibu" value="{{ old('penghasilan_ibu', $murid->penghasilan_ibu) }}" placeholder="Contoh: Rp 3.000.000" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon Ibu</label>
                            <input type="text" name="telepon_ibu" value="{{ old('telepon_ibu', $murid->telepon_ibu) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Ibu</label>
                            <textarea name="alamat_ibu" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_ibu', $murid->alamat_ibu) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Status Keberadaan</label>
                            <input type="text" name="status_hidup_ibu" value="{{ old('status_hidup_ibu', $murid->status_hidup_ibu) }}" placeholder="Masih Hidup / Meninggal Dunia Tahun..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                {{-- Wali Murid --}}
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider mb-4">G. Keterangan Tentang Wali</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Wali</label>
                            <input type="text" name="nama_wali" value="{{ old('nama_wali', $murid->nama_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tempat & Tanggal Lahir</label>
                            <div class="flex items-center gap-2">
                                <input type="text" name="tempat_lahir_wali" value="{{ old('tempat_lahir_wali', $murid->tempat_lahir_wali) }}" placeholder="Tempat" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <input type="date" name="tanggal_lahir_wali" value="{{ old('tanggal_lahir_wali', $murid->tanggal_lahir_wali ? $murid->tanggal_lahir_wali->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Agama</label>
                            <input type="text" name="agama_wali" value="{{ old('agama_wali', $murid->agama_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan_wali" value="{{ old('kewarganegaraan_wali', $murid->kewarganegaraan_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_wali" value="{{ old('pendidikan_wali', $murid->pendidikan_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Pekerjaan</label>
                            <input type="text" name="pekerjaan_wali" value="{{ old('pekerjaan_wali', $murid->pekerjaan_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan per Bulan</label>
                            <input type="text" name="penghasilan_wali" value="{{ old('penghasilan_wali', $murid->penghasilan_wali) }}" placeholder="Contoh: Rp 3.000.000" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nomor Telepon Wali</label>
                            <input type="text" name="telepon_wali" value="{{ old('telepon_wali', $murid->telepon_wali) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alamat Rumah Wali</label>
                            <textarea name="alamat_wali" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('alamat_wali', $murid->alamat_wali) }}</textarea>
                        </div>

                        {{-- Akun Pengguna Orang Tua Terhubung --}}
                        <div class="sm:col-span-2 p-4 rounded-xl bg-surface-subtle border border-surface-border mt-2">
                            <label class="block text-xs font-bold text-ink-900 mb-1.5 flex items-center gap-1.5">
                                <x-komponen.ikon nama="users" kelas="w-4 h-4 text-navy-800" />
                                Tautkan Akun Login Orang Tua (User Portal SIMPIKAT)
                            </label>
                            @php
                                $opsiWali = [];
                                if (isset($daftarWali)) {
                                    foreach($daftarWali as $dw) {
                                        $opsiWali[$dw->id] = $dw->nama . ' (@' . $dw->nama_pengguna . ')';
                                    }
                                }
                            @endphp
                            <x-komponen.ui.dropdown-searchable
                                name="wali_id"
                                :value="old('wali_id', $murid->wali_id)"
                                placeholder="Pilih Akun Orang Tua Terdaftar..."
                                :opsi="$opsiWali"
                                :clearable="true"
                                searchPlaceholder="Cari nama orang tua atau username..."
                                ukuran="sm"
                            />
                            <p class="text-[11px] text-muted-600 mt-2 leading-relaxed">
                                Menghubungkan murid ini ke akun pengguna orang tua terdaftar agar dapat mengakses dashboard <code class="font-mono text-ink-900 font-semibold">/orang-tua</code>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 4: HOBI, PERKEMBANGAN & SELESAI PENDIDIKAN (H-J) --}}
            <div x-show="tab === 'kegemaran'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">H. Kegemaran Murid</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kesenian</label>
                            <input type="text" name="hobi_kesenian" value="{{ old('hobi_kesenian', $murid->hobi_kesenian) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Olah Raga</label>
                            <input type="text" name="hobi_olahraga" value="{{ old('hobi_olahraga', $murid->hobi_olahraga) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kemasyarakatan / Organisasi</label>
                            <input type="text" name="hobi_organisasi" value="{{ old('hobi_organisasi', $murid->hobi_organisasi) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Kegemaran Lain-lain</label>
                            <input type="text" name="hobi_lainnya" value="{{ old('hobi_lainnya', $murid->hobi_lainnya) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">I. Keterangan Perkembangan Murid</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Menerima Beasiswa</label>
                            <textarea name="perkembangan_beasiswa" rows="2" placeholder="Contoh: Tahun 2025/Paket C dari Kemdikbud" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('perkembangan_beasiswa', $murid->perkembangan_beasiswa) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Tanggal Meninggalkan Sekolah</label>
                            <input type="date" name="meninggalkan_sekolah_tanggal" value="{{ old('meninggalkan_sekolah_tanggal', $murid->meninggalkan_sekolah_tanggal ? $murid->meninggalkan_sekolah_tanggal->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Alasan Meninggalkan Sekolah</label>
                            <input type="text" name="meninggalkan_sekolah_alasan" value="{{ old('meninggalkan_sekolah_alasan', $murid->meninggalkan_sekolah_alasan) }}" placeholder="Lulus / Pindah Sekolah / Mengundurkan Diri" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Akhir Pendidikan (Tamat Belajar)</label>
                            <input type="text" name="akhir_pendidikan_tamat" value="{{ old('akhir_pendidikan_tamat', $murid->akhir_pendidikan_tamat) }}" placeholder="Tamat Belajar / Lulus Tanggal..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">STTB Nomor</label>
                            <input type="text" name="akhir_pendidikan_nomor_sttb" value="{{ old('akhir_pendidikan_nomor_sttb', $murid->akhir_pendidikan_nomor_sttb) }}" placeholder="Nomor Ijazah Kelulusan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">J. Keterangan Setelah Selesai Pendidikan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Melanjutkan Di</label>
                            <input type="text" name="selesai_melanjutkan_di" value="{{ old('selesai_melanjutkan_di', $murid->selesai_melanjutkan_di) }}" placeholder="Nama Perguruan Tinggi / Lembaga Kursus Lanjutan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Bekerja Mulai Tanggal</label>
                            <input type="date" name="selesai_bekerja_tanggal" value="{{ old('selesai_bekerja_tanggal', $murid->selesai_bekerja_tanggal ? $murid->selesai_bekerja_tanggal->toDateString() : '') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Nama Perusahaan / Lembaga</label>
                            <input type="text" name="selesai_bekerja_perusahaan" value="{{ old('selesai_bekerja_perusahaan', $murid->selesai_bekerja_perusahaan) }}" placeholder="Tempat Bekerja" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Penghasilan Bekerja</label>
                            <input type="text" name="selesai_bekerja_penghasilan" value="{{ old('selesai_bekerja_penghasilan', $murid->selesai_bekerja_penghasilan) }}" placeholder="Rata-rata penghasilan per bulan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 5: PRESTASI & LAIN-LAIN (K-L) --}}
            <div x-show="tab === 'prestasi'" class="bg-white rounded-xl border border-surface-border p-6 space-y-6">
                <div>
                    <div class="flex items-center justify-between border-b border-surface-border pb-2 mb-4">
                        <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider">K. Catatan Prestasi</h3>
                        <button type="button" onclick="tambahBarisPrestasi()" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">
                            Tambah Baris
                        </button>
                    </div>

                    <div id="wrapper-prestasi" class="space-y-3">
                        @if($murid->catatan_prestasi && is_array($murid->catatan_prestasi))
                            @foreach($murid->catatan_prestasi as $idx => $pres)
                                <div class="flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base">
                                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <input type="text" name="prestasi_nama[]" value="{{ $pres['nama'] ?? '' }}" placeholder="Nama Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                        <input type="text" name="prestasi_tahun[]" value="{{ $pres['tahun'] ?? '' }}" placeholder="Tahun Dicapai" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                        <input type="text" name="prestasi_keterangan[]" value="{{ $pres['keterangan'] ?? '' }}" placeholder="Tingkat / Keterangan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                    </div>
                                    <button type="button" onclick="hapusBarisPrestasi(this)" class="text-rose-500 hover:text-rose-700 p-1 rounded hover:bg-rose-50 transition-colors" title="Hapus"><x-komponen.ikon nama="silang" kelas="w-4 h-4" /></button>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base">
                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    <input type="text" name="prestasi_nama[]" placeholder="Nama Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                    <input type="text" name="prestasi_tahun[]" placeholder="Tahun Dicapai" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                    <input type="text" name="prestasi_keterangan[]" placeholder="Tingkat / Keterangan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                                </div>
                                <button type="button" onclick="hapusBarisPrestasi(this)" class="text-rose-500 hover:text-rose-700 p-1 rounded hover:bg-rose-50 transition-colors" title="Hapus"><x-komponen.ikon nama="silang" kelas="w-4 h-4" /></button>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-2 mb-4">L. Lain-lain</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1">Catatan Lain-lain</label>
                            <textarea name="lain_lain" rows="4" placeholder="Keterangan lain yang dirasa perlu..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ old('lain_lain', $murid->lain_lain) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 pt-4 border-t border-surface-border">
                <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $murid->id) }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto">
                    Kembali ke Detail
                </x-komponen.ui.tombol>

                <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full sm:w-auto">
                    {{-- Simpan Parsial per Bagian Tab Aktif (REC-11) --}}
                    <button type="submit"
                            name="bagian_parsial"
                            :value="tab"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition min-h-[44px]">
                        <x-komponen.ikon nama="bookmark" kelas="w-4 h-4 text-slate-600" />
                        <span>Simpan Tab Ini Saja</span>
                    </button>

                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto min-h-[44px]">
                        Simpan Seluruh Data
                    </x-komponen.ui.tombol>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function tambahBarisPrestasi() {
                const wrapper = document.getElementById('wrapper-prestasi');
                const row = document.createElement('div');
                row.className = 'flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base';
                row.innerHTML = `
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <input type="text" name="prestasi_nama[]" placeholder="Nama Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                        <input type="text" name="prestasi_tahun[]" placeholder="Tahun Dicapai" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                        <input type="text" name="prestasi_keterangan[]" placeholder="Tingkat / Keterangan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none">
                    </div>
                    <button type="button" onclick="hapusBarisPrestasi(this)" class="text-rose-500 hover:text-rose-700 p-1 rounded hover:bg-rose-50 transition-colors" title="Hapus"><x-komponen.ikon nama="silang" kelas="w-4 h-4" /></button>
                `;
                wrapper.appendChild(row);
            }

            function hapusBarisPrestasi(button) {
                const row = button.closest('.baris-prestasi');
                row.remove();
            }
        </script>
    @endpush
@endsection
