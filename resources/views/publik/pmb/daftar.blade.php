@extends('layouts.publik')

@section('judul', 'Pendaftaran Murid Baru (PMB) - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Formulir pendaftaran Penerimaan Murid Baru (PMB) kesetaraan Paket A, B, C, dan Vokasi.')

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
                Silakan lengkapi data diri Anda secara jujur untuk mendaftar sebagai peserta didik baru.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-surface-border p-4 sm:p-7 md:p-10 shadow-xs">
            @if($errors->any())
                <div class="mb-6 p-4 bg-merah-50 border border-merah-100 rounded-2xl text-xs text-merah-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="font-bold">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('pmb.daftar.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Kategori Pendaftar --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2.5">Kategori Pendaftar</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <label class="flex items-center gap-3 p-3.5 sm:p-4 border border-surface-border rounded-xl sm:rounded-2xl cursor-pointer hover:bg-surface-base transition-colors">
                            <input type="radio" name="kategori_pendaftar" value="calon_siswa" checked required class="text-navy-800 focus:ring-navy-800">
                            <div>
                                <span class="text-sm font-bold text-ink-900 block">Calon Murid</span>
                                <span class="text-[10px] text-muted-600 font-medium">Mendaftar sendiri</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3.5 sm:p-4 border border-surface-border rounded-xl sm:rounded-2xl cursor-pointer hover:bg-surface-base transition-colors">
                            <input type="radio" name="kategori_pendaftar" value="orang_tua" required class="text-navy-800 focus:ring-navy-800">
                            <div>
                                <span class="text-sm font-bold text-ink-900 block">Orang Tua / Wali</span>
                                <span class="text-[10px] text-muted-600 font-medium">Mendaftarkan anak</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Nama Lengkap --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nama Lengkap Calon Murid</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Contoh: Budi Santoso"
                           class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                </div>

                {{-- Wa & Tanggal Lahir --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Nomor WhatsApp Aktif</label>
                        <input type="text" name="nomor_wa" value="{{ old('nomor_wa') }}" required placeholder="Contoh: 08123456789"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                </div>

                {{-- Program Tujuan --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Tujuan Program Pendidikan</label>
                    <select name="tujuan_program" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                        <option value="">-- Pilih Program --</option>
                        @foreach($programs as $prog)
                            <option value="{{ $prog->judul }}" {{ old('tujuan_program') == $prog->judul ? 'selected' : '' }}>
                                {{ $prog->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Asal & Domisili --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Daerah Asal</label>
                        <input type="text" name="daerah_asal" value="{{ old('daerah_asal') }}" required placeholder="Contoh: Bandung, Jawa Barat"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Domisili Saat Ini</label>
                        <input type="text" name="domisili_saat_ini" value="{{ old('domisili_saat_ini') }}" required placeholder="Contoh: Jakarta Selatan"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium">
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
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_kk',
                                    'label' => 'Kartu Keluarga (KK)',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Format: PDF, JPG, PNG (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_akta',
                                    'label' => 'Akta Kelahiran',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Format: PDF, JPG, PNG (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_siswa',
                                    'label' => 'KTP / KIA Murid',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Opsional: Kosongkan jika murid belum memiliki KTP/KIA',
                                    'height' => 'h-32'
                                ])
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_ayah',
                                    'label' => 'KTP Ayah Kandung',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Scan/foto KTP Ayah Kandung (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_ibu',
                                    'label' => 'KTP Ibu Kandung',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Scan/foto KTP Ibu Kandung (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                            </div>
                            <div class="sm:col-span-2">
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_ktp_wali',
                                    'label' => 'KTP Wali Murid (Opsional)',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Hanya diisi jika murid diasuh oleh wali, bukan orang tua kandung',
                                    'height' => 'h-28'
                                ])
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
                            </div>
                            <div>
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_rapor',
                                    'label' => 'Rapor Terakhir / Transkrip Nilai',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Scan/foto buku rapor semester/jenjang terakhir (Maks. 5MB)',
                                    'height' => 'h-32'
                                ])
                            </div>
                            <div class="sm:col-span-2">
                                @include('komponen.ui.drag-drop-upload', [
                                    'name' => 'berkas_surat_psikolog',
                                    'label' => 'Surat Keterangan / Asesmen Psikolog (Opsional)',
                                    'accept' => 'image/jpeg,image/png,image/webp,application/pdf',
                                    'hint' => 'Khusus murid berkebutuhan khusus (ABK) atau rekomendasi asesmen psikolog',
                                    'height' => 'h-28'
                                ])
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
                              class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium resize-none">{{ old('catatan_pmb') }}</textarea>
                </div>

                <div class="pt-4 border-t border-surface-border">
                    <button type="submit" class="w-full py-3.5 bg-navy-800 hover:bg-navy-700 text-white font-bold uppercase tracking-wider text-xs sm:text-sm rounded-xl sm:rounded-2xl transition-all shadow-md active:scale-[0.99] min-h-[46px] flex items-center justify-center">
                        Kirim Pendaftaran Murid Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
