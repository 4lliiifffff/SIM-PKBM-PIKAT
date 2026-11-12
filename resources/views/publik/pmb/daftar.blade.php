@extends('layouts.publik')

@section('judul', 'Pendaftaran Murid Baru (PMB) - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Formulir pendaftaran Penerimaan Murid Baru (PMB) kesetaraan Paket A, Paket B, dan Paket C.')

@section('konten')
<section class="py-16 bg-surface-base border-b border-surface-border relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    
    <div class="wadah relative z-2 max-w-2xl mx-auto">
        {{-- Header Section --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-serif italic text-ink-900 mt-2 tracking-tight">
                Formulir Pendaftaran
            </h1>
            <p class="text-sm sm:text-base text-muted-600 mt-3 font-medium max-w-md mx-auto leading-relaxed">
                Silakan lengkapi data diri Anda secara jujur untuk mendaftar sebagai murid baru.
            </p>
            <div class="mt-4">
                <a href="{{ route('pmb.status') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-surface-border hover:border-navy-300 text-xs font-bold text-navy-800 shadow-2xs transition-colors">
                    <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5" />
                    <span>Sudah Mendaftar? Cek Status Pendaftaran PMB</span>
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-surface-border p-4 sm:p-7 md:p-10 shadow-xs">
            @if($errors->any())
                <div class="mb-6 p-4 bg-merah-50 border border-merah-100 rounded-2xl text-xs text-merah-700 space-y-1">
                    <p class="font-bold text-merah-800 flex items-center gap-1.5 mb-1.5">
                        <x-komponen.ikon nama="silang" kelas="w-4 h-4 text-merah-600" />
                        Terdapat isian formulir yang belum memenuhi persyaratan:
                    </p>
                    @foreach ($errors->all() as $error)
                        <p class="font-medium">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('pmb.daftar.simpan') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  x-data="{ sedangKirim: false }"
                  @submit="if(sedangKirim){ $event.preventDefault(); return; } sedangKirim = true"
                  class="space-y-6">
                @csrf

                {{-- Kategori Pendaftar --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2.5">
                        Kategori Pendaftar <span class="text-status-crimson font-bold">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <label class="flex items-center gap-3 p-3.5 sm:p-4 border border-surface-border rounded-xl sm:rounded-2xl cursor-pointer hover:bg-surface-base transition-colors">
                            <input type="radio" name="kategori_pendaftar" value="calon_murid" {{ old('kategori_pendaftar', 'calon_murid') === 'calon_murid' ? 'checked' : '' }} required class="text-navy-800 focus:ring-navy-800">
                            <div>
                                <span class="text-sm font-bold text-ink-900 block">Calon Murid</span>
                                <span class="text-[10px] text-muted-600 font-medium">Mendaftar sendiri</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 sm:p-4 border border-surface-border rounded-xl sm:rounded-2xl cursor-pointer hover:bg-surface-base transition-colors">
                            <input type="radio" name="kategori_pendaftar" value="orang_tua" {{ old('kategori_pendaftar') === 'orang_tua' ? 'checked' : '' }} required class="text-navy-800 focus:ring-navy-800">
                            <div>
                                <span class="text-sm font-bold text-ink-900 block">Orang Tua / Wali</span>
                                <span class="text-[10px] text-muted-600 font-medium">Mendaftarkan anak</span>
                            </div>
                        </label>
                    </div>
                    @error('kategori_pendaftar')
                        <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Lengkap & Jenis Kelamin --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Nama Lengkap Calon Murid <span class="text-status-crimson font-bold">*</span>
                        </label>
                        <input type="text"
                               name="nama_lengkap"
                               value="{{ old('nama_lengkap') }}"
                               required
                               placeholder="Contoh: Budi Santoso"
                               class="w-full px-4 py-3 border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('nama_lengkap') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('nama_lengkap')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Jenis Kelamin
                        </label>
                        <x-komponen.ui.dropdown-searchable
                            name="jenis_kelamin"
                            id="pmb_jenis_kelamin"
                            placeholder="Pilih..."
                            :opsi="['L' => 'Laki-laki', 'P' => 'Perempuan']"
                            :value="old('jenis_kelamin')"
                            ukuran="md"
                            clearable="true"
                        />
                        @error('jenis_kelamin')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Identitas Kependudukan (Opsional saat daftar, wajib untuk Buku Induk) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            NIK (16 Digit)
                        </label>
                        <input type="text"
                               name="nik"
                               value="{{ old('nik') }}"
                               maxlength="16"
                               inputmode="numeric"
                               pattern="[0-9]{16}"
                               placeholder="16 digit NIK"
                               class="w-full px-4 py-3 border rounded-2xl text-sm font-mono text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('nik') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('nik')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            NISN (10 Digit)
                        </label>
                        <input type="text"
                               name="nisn"
                               value="{{ old('nisn') }}"
                               maxlength="10"
                               inputmode="numeric"
                               pattern="[0-9]{10}"
                               placeholder="Jika sudah punya"
                               class="w-full px-4 py-3 border rounded-2xl text-sm font-mono text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('nisn') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('nisn')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Tempat Lahir
                        </label>
                        <input type="text"
                               name="tempat_lahir"
                               value="{{ old('tempat_lahir') }}"
                               placeholder="Kota / Kabupaten"
                               class="w-full px-4 py-3 border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('tempat_lahir') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('tempat_lahir')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Wa & Tanggal Lahir --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Nomor WhatsApp Aktif <span class="text-status-crimson font-bold">*</span>
                        </label>
                        <input type="tel"
                               name="nomor_wa"
                               value="{{ old('nomor_wa') }}"
                               required
                               pattern="[0-9+\s\-()]{9,20}"
                               placeholder="Contoh: 08123456789"
                               class="w-full px-4 py-3 border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('nomor_wa') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('nomor_wa')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Tanggal Lahir <span class="text-status-crimson font-bold">*</span>
                        </label>
                        <input type="date"
                               name="tanggal_lahir"
                               value="{{ old('tanggal_lahir') }}"
                               max="{{ date('Y-m-d') }}"
                               required
                               class="w-full px-4 py-3 border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('tanggal_lahir') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('tanggal_lahir')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Program Tujuan --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                        Tujuan Program Pendidikan <span class="text-status-crimson font-bold">*</span>
                    </label>
                    <x-komponen.ui.dropdown-searchable
                        name="tujuan_program"
                        id="pmb_tujuan_program"
                        placeholder="-- Pilih Program --"
                        :opsi="$programs->pluck('judul', 'judul')->toArray()"
                        :value="old('tujuan_program')"
                        required="true"
                        ukuran="md"
                    />
                    @error('tujuan_program')
                        <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Data Orang Tua / Wali (Opsional) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Nama Ayah Kandung
                        </label>
                        <input type="text"
                               name="nama_ayah"
                               value="{{ old('nama_ayah') }}"
                               placeholder="Opsional"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Nama Ibu Kandung
                        </label>
                        <input type="text"
                               name="nama_ibu"
                               value="{{ old('nama_ibu') }}"
                               placeholder="Opsional"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Nama Wali (Jika Ada)
                        </label>
                        <input type="text"
                               name="nama_wali"
                               value="{{ old('nama_wali') }}"
                               placeholder="Opsional"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                </div>

                {{-- Asal & Domisili --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Daerah Asal <span class="text-status-crimson font-bold">*</span>
                        </label>
                        <input type="text"
                               name="daerah_asal"
                               value="{{ old('daerah_asal') }}"
                               required
                               placeholder="Contoh: Bandung, Jawa Barat"
                               class="w-full px-4 py-3 border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('daerah_asal') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('daerah_asal')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Domisili Saat Ini <span class="text-status-crimson font-bold">*</span>
                        </label>
                        <input type="text"
                               name="domisili_saat_ini"
                               value="{{ old('domisili_saat_ini') }}"
                               required
                               placeholder="Contoh: Jakarta Selatan"
                               class="w-full px-4 py-3 border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium @error('domisili_saat_ini') border-status-crimson-border ring-1 ring-status-crimson @else border-surface-border @enderror">
                        @error('domisili_saat_ini')
                            <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Upload Dokumen Persyaratan --}}
                <div class="p-3.5 sm:p-5 bg-slate-50 border border-slate-200 rounded-xl sm:rounded-2xl space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-200 pb-2 gap-1 sm:gap-0">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-navy-800 flex items-center gap-2">
                            <span></span> Dokumen Persyaratan (Opsional / Dapat Menyusul)
                        </h3>
                        <span class="text-[11px] text-slate-500">Maks. 5MB (JPG, PNG, PDF)</span>
                    </div>

                    {{-- Kelompok 1: Kependudukan & Identitas --}}
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">1. Identitas & Dokumen Kependudukan</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_pasfoto',
                                    'label' => 'Pas Foto Resmi (3x4 / 4x6)',
                                    'accept' => 'image/jpeg,image/png,image/webp',
                                    'aspectRatio' => '3:4',
                                    'hint' => 'Rasio 3:4. Format: JPG, PNG, WebP (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_pasfoto') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_kk',
                                    'label' => 'Kartu Keluarga (KK)',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Format: PDF, JPG, PNG (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_kk') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_akta',
                                    'label' => 'Akta Kelahiran',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Format: PDF, JPG, PNG (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_akta') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_murid',
                                    'label' => 'KTP / KIA Murid',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Opsional: Kosongkan jika murid belum memiliki KTP/KIA',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_ktp_murid') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_ayah',
                                    'label' => 'KTP Ayah Kandung',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Scan/foto KTP Ayah Kandung (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_ktp_ayah') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_ibu',
                                    'label' => 'KTP Ibu Kandung',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Scan/foto KTP Ibu Kandung (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_ktp_ibu') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_wali',
                                    'label' => 'KTP Wali Murid (Opsional)',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Hanya diisi jika murid diasuh oleh wali, bukan orang tua kandung',
                                    'height' => 'h-28'
                                ])
                                @error('berkas_ktp_wali') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Kelompok 2: Akademik & Kebutuhan Khusus --}}
                    <div class="pt-2 border-t border-slate-200">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">2. Akademik & Layanan Kebutuhan Khusus</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ijazah',
                                    'label' => 'Ijazah Terakhir / SKL',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Ijazah jenjang sebelumnya (SD/SMP) atau SKL (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_ijazah') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_rapor',
                                    'label' => 'Rapor Terakhir / Transkrip Nilai',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Scan/foto buku rapor semester/jenjang terakhir (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                                @error('berkas_rapor') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_surat_psikolog',
                                    'label' => 'Surat Keterangan / Asesmen Psikolog (Opsional)',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Khusus murid berkebutuhan khusus (ABK) atau rekomendasi asesmen psikolog',
                                    'height' => 'h-28'
                                ])
                                @error('berkas_surat_psikolog') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Domisili Luar Negeri --}}
                <div class="py-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="apakah_luar_negeri" value="1" {{ old('apakah_luar_negeri') ? 'checked' : '' }}
                               class="text-navy-800 focus:ring-navy-800 rounded">
                        <span class="text-xs sm:text-sm font-medium text-slate-600">Saya berdomisili di luar negeri saat ini</span>
                    </label>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan_pmb" rows="3" placeholder="Informasi pendukung, riwayat sekolah, dll..."
                              class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium resize-none @error('catatan_pmb') border-status-crimson-border @enderror">{{ old('catatan_pmb') }}</textarea>
                    @error('catatan_pmb') <p class="text-xs text-status-crimson font-medium mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4 border-t border-surface-border">
                    <button type="submit"
                            :disabled="sedangKirim"
                            :class="sedangKirim ? 'opacity-70 cursor-not-allowed' : ''"
                            class="w-full py-3.5 bg-navy-800 hover:bg-navy-700 text-white font-bold uppercase tracking-wider text-xs sm:text-sm rounded-xl sm:rounded-2xl transition-all shadow-md active:scale-[0.99] min-h-[46px] flex items-center justify-center cursor-pointer">
                        <span x-text="sedangKirim ? 'Memproses Pendaftaran...' : 'Kirim Pendaftaran Murid Baru'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
