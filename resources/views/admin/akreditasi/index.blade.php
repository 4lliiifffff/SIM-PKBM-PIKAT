@extends('layouts.admin')

@section('judul_halaman', 'Kesiapan 8 Standar Akreditasi BAN-PDM')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span>Utama</span>
        <span>/</span>
        <span class="font-medium text-ink-900">Akreditasi BAN-PDM</span>
    </nav>
@endsection

@section('konten')
@php
    $konfigurasiButir = $konfigurasiButir ?? \App\Services\Akreditasi\KonfigurasiButirAkreditasi::semua();
    $totalButirUpload = $totalButirUpload ?? count(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirUpload());
    $totalButirOtomatis = $totalButirOtomatis ?? count(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirOtomatis());
    $totalButirUploadTerunggah = $totalButirUploadTerunggah ?? $dokumenPerButir->filter(fn ($d) => ! empty($d->file_url) && ($konfigurasiButir[$d->butir_ke]['perlu_upload'] ?? false))->count();
    $totalButirOtomatisTerpenuhi = $totalButirOtomatisTerpenuhi ?? collect(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirOtomatis())->filter(fn ($bt) => (bool) ($cekData[$bt] ?? false))->count();
    $dokumenTerunggah = $dokumenPerButir->filter(fn ($d) => ! empty($d->file_url))->sortBy('butir_ke');
    $persenGlobal = $totalButir > 0 ? round($totalTerpenuhi / $totalButir * 100) : 0;
@endphp

<div x-data="{
    filterStatus: 'semua',
    filterTipe: 'semua',
    cariTeks: '',
    uploadStandar: 1,
    uploadButir: 1,
    uploadLabelButir: '',
    uploadJudul: '',
    uploadDeskripsi: '',
    uploadContohBukti: '',
    uploadLabelProfil: 'Dokumen Bukti Fisik',
    uploadHint: 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
    uploadStatusOk: false,
    uploadFileUrl: '',
    uploadTipeFile: '',
    bukaModalUpload(cfg) {
        if (!cfg) return;
        this.uploadStandar = cfg.standar || 1;
        this.uploadButir = cfg.butir || 1;
        this.uploadLabelButir = cfg.labelButir || cfg.judul || '';
        this.uploadJudul = cfg.judul || cfg.labelButir || '';
        this.uploadDeskripsi = cfg.deskripsi || '';
        this.uploadContohBukti = cfg.contohBukti || '';
        this.uploadLabelProfil = cfg.labelProfil || 'Dokumen Bukti Fisik';
        this.uploadHint = cfg.hint || 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)';
        this.uploadStatusOk = !!cfg.adaFile;
        this.uploadFileUrl = cfg.fileUrl || '';
        this.uploadTipeFile = cfg.tipeFile || '';

        window.dispatchEvent(new CustomEvent('update-dropzone-config', {
            detail: {
                id: 'akreditasi_bukti_fisik_upload',
                reset: true,
                accept: cfg.accept || '.pdf,.jpg,.jpeg,.png,.webp',
                maxSize: cfg.maxSize || 10,
                hint: this.uploadHint,
                required: !this.uploadStatusOk,
            }
        }));

        const modal = document.getElementById('modal-upload-akreditasi');
        if (modal && typeof modal.showModal === 'function') {
            modal.showModal();
        }
    },
    bukaModalTodo() {
        const modal = document.getElementById('modal-todo-akreditasi');
        if (modal && typeof modal.showModal === 'function') {
            modal.showModal();
        }
    }
}">
    {{-- Inline Alert Error Validasi Unggahan (Agar tidak hilang bila toast otomatis tertutup) --}}
    @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 flex items-start gap-3">
            <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
            <div class="space-y-1">
                <div class="font-bold text-rose-900">Gagal menyimpan dokumen bukti fisik:</div>
                <ul class="list-disc list-inside space-y-0.5 text-rose-800">
                    @foreach($errors->all() as $pesanError)
                        <li>{{ $pesanError }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">Kesiapan 8 Standar Akreditasi</h1>
            <p class="text-xs text-muted-600 font-medium mt-1">
                Pemantauan Kepatuhan 8 Standar Nasional Pendidikan (SNP) BAN-PDM: {{ $totalButirUpload }} Butir Upload Bukti Fisik &amp; {{ $totalButirOtomatis }} Butir Otomatis Data Sistem
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tipe="button" @click="bukaModalTodo()" varian="warning" ukuran="sm" ikon="clipboard-document-list" kelas="w-full sm:w-auto justify-center min-h-[44px] shadow-xs">
                Daftar Tugas Belum Lengkap ({{ $totalBelumLengkap }})
            </x-komponen.ui.tombol>
            <a href="{{ route('admin.akreditasi.cetak_audit') }}" target="_blank"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-black transition-colors min-h-[44px] shadow-xs">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
                <span>Cetak Rekap Kesiapan (A4)</span>
            </a>
            <div class="grid grid-cols-2 gap-2.5 sm:flex sm:items-center">
                <div class="bg-white border border-surface-border rounded-xl px-4 py-2 text-center shadow-xs">
                    <div class="text-lg sm:text-xl font-bold font-mono text-ink-900">{{ $totalTerpenuhi }}<span class="text-xs text-muted-400 font-normal">/{{ $totalButir }}</span></div>
                    <div class="text-[9px] text-muted-600 font-bold uppercase tracking-wider">Terpenuhi</div>
                </div>
                <div class="bg-white border border-surface-border rounded-xl px-4 py-2 text-center shadow-xs">
                    <div class="text-lg sm:text-xl font-bold font-mono {{ $persenGlobal >= 75 ? 'text-emerald-700' : ($persenGlobal >= 50 ? 'text-amber-700' : 'text-rose-700') }}">
                        {{ $persenGlobal }}%
                    </div>
                    <div class="text-[9px] text-muted-600 font-bold uppercase tracking-wider">Kepatuhan</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Progress Bar Global & Klasifikasi Bukti --}}
    <div class="bg-white border border-surface-border rounded-2xl p-5 sm:p-6 mb-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full {{ $persenGlobal >= 80 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                <span class="text-xs font-bold text-ink-900 uppercase tracking-wider">Tingkat Kesiapan Akreditasi Nasional (8 Standar SNP)</span>
            </div>
            <span class="text-xs font-semibold text-muted-600">{{ $totalTerpenuhi }} dari {{ $totalButir }} Indikator Terpenuhi ({{ $persenGlobal }}%)</span>
        </div>
        <div class="w-full bg-surface-alt rounded-full h-3.5 overflow-hidden p-0.5">
            <div class="h-full rounded-full transition-all duration-700 {{ $persenGlobal >= 75 ? 'bg-emerald-600' : ($persenGlobal >= 50 ? 'bg-amber-500' : 'bg-rose-600') }}"
                 style="width: {{ $persenGlobal }}%"></div>
        </div>
        <div class="flex justify-between text-[10px] text-muted-400 mt-2 font-medium">
            <span>0% (Belum Siap)</span>
            <span class="hidden sm:inline">50% (Kesiapan Menengah)</span>
            <span class="hidden sm:inline">75% (Kesiapan Layak)</span>
            <span class="text-emerald-700 font-bold">100% (Target Akreditasi A Unggul)</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-4 pt-4 border-t border-slate-100">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-sky-50/70 border border-sky-200/80">
                <div class="w-9 h-9 rounded-xl bg-white border border-sky-200 text-sky-700 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="upload" kelas="w-4 h-4" />
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-sky-800">Butir Upload Bukti Fisik</div>
                    <div class="text-sm font-bold font-mono text-ink-900">
                        {{ $totalButirUploadTerunggah }} <span class="text-xs font-normal text-muted-500">/ {{ $totalButirUpload }} Berkas</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80">
                <div class="w-9 h-9 rounded-xl bg-white border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="shield" kelas="w-4 h-4" />
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-800">Butir Otomatis Data Sistem</div>
                    <div class="text-sm font-bold font-mono text-ink-900">
                        {{ $totalButirOtomatisTerpenuhi }} <span class="text-xs font-normal text-muted-500">/ {{ $totalButirOtomatis }} Terverifikasi</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="document" kelas="w-4 h-4" />
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Prinsip Verifikasi</div>
                    <div class="text-[11px] font-semibold text-ink-900 leading-snug">
                        Hanya {{ $totalButirUpload }} butir bukti hukum/fisik yang memerlukan unggahan berkas
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Toolbar Filter Cepat & Pencarian --}}
    <div class="bg-white border border-surface-border rounded-2xl p-4 mb-6 shadow-xs space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-slate-700 mr-1 flex items-center gap-1.5">
                    <x-komponen.ikon nama="filter" kelas="w-3.5 h-3.5 text-slate-500" />
                    <span>Filter Kesiapan:</span>
                </span>
                <button type="button" @click="filterStatus = 'semua'"
                        :class="filterStatus === 'semua' ? 'bg-slate-900 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200'"
                        class="px-3 py-1.5 rounded-lg text-xs transition-colors flex items-center gap-1.5 min-h-[38px]">
                    <span>Semua Butir</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="filterStatus === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-800'">{{ $totalButir }}</span>
                </button>
                <button type="button" @click="filterStatus = 'belum'"
                        :class="filterStatus === 'belum' ? 'bg-rose-700 text-white font-bold shadow-xs ring-2 ring-rose-300' : 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200'"
                        class="px-3 py-1.5 rounded-lg text-xs transition-colors flex items-center gap-1.5 min-h-[38px]">
                    <x-komponen.ikon nama="alert" kelas="w-3.5 h-3.5" />
                    <span>Belum Lengkap Saja</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="filterStatus === 'belum' ? 'bg-white text-rose-800 shadow-2xs font-black' : 'bg-rose-100 text-rose-800'">{{ $totalBelumLengkap }}</span>
                </button>
                <button type="button" @click="filterStatus = 'lengkap'"
                        :class="filterStatus === 'lengkap' ? 'bg-emerald-700 text-white font-bold shadow-xs ring-2 ring-emerald-300' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200'"
                        class="px-3 py-1.5 rounded-lg text-xs transition-colors flex items-center gap-1.5 min-h-[38px]">
                    <x-komponen.ikon nama="check-circle" kelas="w-3.5 h-3.5" />
                    <span>Sudah Lengkap</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="filterStatus === 'lengkap' ? 'bg-white text-emerald-800 shadow-2xs font-black' : 'bg-emerald-100 text-emerald-800'">{{ $totalTerpenuhi }}</span>
                </button>
            </div>

            <div class="relative w-full lg:w-72">
                <x-komponen.ikon nama="search" kelas="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input type="text" x-model="cariTeks" placeholder="Cari butir / bukti fisik..."
                       class="w-full pl-9 pr-8 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-slate-900 bg-slate-50 focus:bg-white transition-colors min-h-[38px]">
                <button type="button" x-show="cariTeks !== ''" x-cloak @click="cariTeks = ''" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1">
                    <x-komponen.ikon nama="x" kelas="w-3.5 h-3.5" />
                </button>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold text-slate-700 mr-1 flex items-center gap-1.5">
                <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5 text-slate-500" />
                <span>Jenis Bukti:</span>
            </span>
            <button type="button" @click="filterTipe = 'semua'"
                    :class="filterTipe === 'semua' ? 'bg-navy-900 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors flex items-center gap-1.5 min-h-[36px]">
                <span>Semua Tipe</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="filterTipe === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-800'">{{ $totalButir }}</span>
            </button>
            <button type="button" @click="filterTipe = 'upload'"
                    :class="filterTipe === 'upload' ? 'bg-sky-700 text-white font-bold shadow-xs ring-2 ring-sky-200' : 'bg-sky-50 text-sky-800 hover:bg-sky-100 border border-sky-200'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors flex items-center gap-1.5 min-h-[36px]">
                <x-komponen.ikon nama="upload" kelas="w-3.5 h-3.5" />
                <span>Perlu Upload File</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="filterTipe === 'upload' ? 'bg-white text-sky-900' : 'bg-sky-100 text-sky-800'">{{ $totalButirUpload }}</span>
            </button>
            <button type="button" @click="filterTipe = 'otomatis'"
                    :class="filterTipe === 'otomatis' ? 'bg-slate-800 text-white font-bold shadow-xs ring-2 ring-slate-300' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors flex items-center gap-1.5 min-h-[36px]">
                <x-komponen.ikon nama="shield" kelas="w-3.5 h-3.5" />
                <span>Otomatis Data Sistem</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="filterTipe === 'otomatis' ? 'bg-white text-slate-900' : 'bg-slate-200 text-slate-800'">{{ $totalButirOtomatis }}</span>
            </button>
        </div>
    </div>

    {{-- Grid 8 Standar & Quick Link ke Sub-Modul Terkait --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php
            $standarLinks = [
                1 => ['url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'skl']), 'label' => 'Modul Kurikulum (SKL)'],
                2 => ['url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']), 'label' => 'Modul Kurikulum (Isi)'],
                3 => ['url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'rpp']), 'label' => 'Modul Kurikulum (RPP)'],
                4 => ['url' => route('admin.pengguna.index', ['peran' => 'tutor']),             'label' => 'Modul SDM & Pendidik'],
                5 => ['url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']),   'label' => 'Modul Sarpras & SHM'],
                6 => ['url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'rencana']), 'label' => 'Modul Pengelolaan'],
                7 => ['url' => route('admin.keuangan.index', ['tab' => 'kas_harian']),            'label' => 'Modul Keuangan & Kas'],
                8 => ['url' => route('admin.buku_induk.index', ['status' => 'aktif']),           'label' => 'Modul Penilaian & Rapor'],
            ];
        @endphp

        @foreach($progressStandar as $nomor => $standar)
            @php
                $persen = $standar['persen'];
                $warna = $persen >= 75 ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                       : ($persen >= 40 ? 'bg-amber-50 text-amber-800 border-amber-200'
                       : 'bg-rose-50 text-rose-800 border-rose-200');
                $warnaBar = $persen >= 75 ? 'bg-emerald-600' : ($persen >= 40 ? 'bg-amber-500' : 'bg-rose-500');
                $jmlUploadSt = $standar['jumlah_upload'] ?? 0;
                $jmlOtomatisSt = $standar['jumlah_otomatis'] ?? 0;
                $upTerunggahSt = $standar['upload_terunggah'] ?? 0;
            @endphp
            <div class="bg-white border border-surface-border rounded-xl p-4 hover:border-slate-400 hover:shadow-xs transition-all duration-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400">Standar {{ $nomor }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $warna }}">{{ $persen }}%</span>
                    </div>
                    <h3 class="text-xs font-bold text-ink-900 leading-tight mb-2">{{ $standar['label'] }}</h3>
                    <div class="w-full bg-surface-alt rounded-full h-1.5 mb-2.5">
                        <div class="h-1.5 rounded-full {{ $warnaBar }}" style="width: {{ $persen }}%"></div>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 mb-3">
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-sky-50 text-sky-800 border border-sky-200/80">
                            {{ $upTerunggahSt }}/{{ $jmlUploadSt }} Berkas
                        </span>
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 border border-slate-200/80">
                            {{ $jmlOtomatisSt }} Otomatis
                        </span>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[10px]">
                    <span class="text-slate-500 font-medium">{{ $standar['terpenuhi'] }}/{{ $standar['total'] }} Butir</span>
                    <a href="{{ $standarLinks[$nomor]['url'] }}" class="font-bold text-slate-900 hover:text-amber-600 transition-colors">
                        {{ $standarLinks[$nomor]['label'] }} &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Detail 8 Standar & Peta 72 Butir --}}
    <div class="space-y-4 mb-8">
        @foreach($progressStandar as $nomor => $standar)
            @php
                $kurangSt = $standar['total'] - $standar['terpenuhi'];
                $uploadTotalSt = $standar['jumlah_upload'] ?? 0;
                $otomatisTotalSt = $standar['jumlah_otomatis'] ?? 0;
                $uploadTerunggahSt = $standar['upload_terunggah'] ?? 0;
                $uploadLengkapSt = 0;
                $uploadBelumSt = 0;
                $otomatisLengkapSt = 0;
                $otomatisBelumSt = 0;

                foreach ($standar['butir_list'] as $btCek) {
                    $isUpCek = (bool) ($konfigurasiButir[$btCek]['perlu_upload'] ?? false);
                    $dokCek = $dokumenPerButir[$btCek] ?? null;
                    $okCek = (bool) ($cekData[$btCek] ?? false) || ($dokCek !== null && ! empty($dokCek->file_url));
                    if ($isUpCek) {
                        $okCek ? $uploadLengkapSt++ : $uploadBelumSt++;
                    } else {
                        $okCek ? $otomatisLengkapSt++ : $otomatisBelumSt++;
                    }
                }
            @endphp
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs"
                 x-data="{ buka: {{ $kurangSt > 0 ? 'true' : 'false' }} }"
                 x-show="
                    (filterTipe === 'semua' && (filterStatus === 'semua' || (filterStatus === 'belum' && {{ $kurangSt }} > 0) || (filterStatus === 'lengkap' && {{ $standar['terpenuhi'] }} > 0)))
                    || (filterTipe === 'upload' && {{ $uploadTotalSt }} > 0 && (filterStatus === 'semua' || (filterStatus === 'belum' && {{ $uploadBelumSt }} > 0) || (filterStatus === 'lengkap' && {{ $uploadLengkapSt }} > 0)))
                    || (filterTipe === 'otomatis' && {{ $otomatisTotalSt }} > 0 && (filterStatus === 'semua' || (filterStatus === 'belum' && {{ $otomatisBelumSt }} > 0) || (filterStatus === 'lengkap' && {{ $otomatisLengkapSt }} > 0)))
                 ">
                <button type="button" @click="buka = !buka"
                    class="w-full flex items-center justify-between px-4 sm:px-6 py-4 hover:bg-slate-50 transition-colors text-left border-b border-transparent"
                    :class="buka ? 'border-slate-100 bg-slate-50/50' : ''">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-ink-900 text-white text-xs font-bold font-mono flex items-center justify-center shrink-0">{{ $nomor }}</span>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-ink-900">Standar {{ $nomor }}: {{ $standar['label'] }}</div>
                            <div class="text-xs text-muted-600 mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                <span>{{ $standar['terpenuhi'] }} dari {{ $standar['total'] }} butir terpenuhi</span>
                                <span>·</span>
                                <span class="text-sky-700 font-semibold">{{ $uploadTerunggahSt }}/{{ $uploadTotalSt }} berkas fisik</span>
                                <span>·</span>
                                <span class="text-slate-500">{{ $otomatisTotalSt }} otomatis</span>
                                @if($kurangSt > 0)
                                    <span>·</span>
                                    <span class="text-rose-600 font-semibold">{{ $kurangSt }} belum lengkap</span>
                                @else
                                    <span>·</span>
                                    <span class="text-emerald-600 font-semibold">Lengkap 100%</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0 ml-2">
                        @php
                            $persen = $standar['persen'];
                            $warnaPersen = $persen >= 75 ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : ($persen >= 40 ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-rose-700 bg-rose-50 border-rose-200');
                        @endphp
                        <span class="text-xs font-bold font-mono px-2.5 py-1 rounded-full border {{ $warnaPersen }}">{{ $persen }}%</span>
                        <x-komponen.ikon nama="chevron-down" kelas="w-4 h-4 text-slate-400 transition-transform" ::class="buka ? 'rotate-180' : ''" />
                    </div>
                </button>

                <div x-show="buka" x-collapse x-cloak class="border-t border-surface-border">
                    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-100">
                        @foreach($standar['butir_list'] as $butir)
                            @php
                                $cfgButir      = $konfigurasiButir[$butir];
                                $perluUpload   = (bool) ($cfgButir['perlu_upload'] ?? false);
                                $terpenuhi     = (bool) ($cekData[$butir] ?? false);
                                $dokFisik      = $dokumenPerButir[$butir] ?? null;
                                $adaFileFisik  = $dokFisik !== null && ! empty($dokFisik->file_url);
                                $statusOk      = $terpenuhi || $adaFileFisik;
                                $subInfo       = $subModulMap[$butir] ?? null;
                                $labelItem     = $butirLabel[$butir] ?? "Butir {$butir}";
                                $syaratItem    = $syaratButir[$butir] ?? 'Data operasional belum tercatat atau belum ada berkas bukti fisik terunggah.';
                                $searchIndex   = \Illuminate\Support\Str::lower(
                                    "butir {$butir} {$labelItem} {$syaratItem} ".($cfgButir['contoh_bukti'] ?? '').' '.($cfgButir['sumber_otomatis'] ?? '')
                                );
                                $payloadUpload = $perluUpload ? [
                                    'standar' => $nomor,
                                    'butir' => $butir,
                                    'labelButir' => $labelItem,
                                    'judul' => $dokFisik?->judul ?: $labelItem,
                                    'deskripsi' => $dokFisik?->deskripsi ?? '',
                                    'contohBukti' => $cfgButir['contoh_bukti'] ?? '',
                                    'labelProfil' => $cfgButir['label_profil'] ?? 'Dokumen Bukti Fisik',
                                    'accept' => $cfgButir['accept'] ?? '.pdf,.jpg,.jpeg,.png,.webp',
                                    'hint' => $cfgButir['hint'] ?? 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
                                    'maxSize' => $cfgButir['max_size_mb'] ?? 10,
                                    'adaFile' => $adaFileFisik,
                                    'fileUrl' => $adaFileFisik ? asset('storage/' . $dokFisik->file_url) : '',
                                    'tipeFile' => $dokFisik?->tipe_file ?? '',
                                ] : null;
                            @endphp
                            <div class="p-4 hover:bg-slate-50/70 transition-colors flex flex-col justify-between border-b border-slate-100"
                                 data-search="{{ $searchIndex }}"
                                 x-show="
                                    (filterStatus === 'semua' || (filterStatus === 'belum' && !{{ $statusOk ? 'true' : 'false' }}) || (filterStatus === 'lengkap' && {{ $statusOk ? 'true' : 'false' }}))
                                    && (filterTipe === 'semua' || (filterTipe === 'upload' && {{ $perluUpload ? 'true' : 'false' }}) || (filterTipe === 'otomatis' && !{{ $perluUpload ? 'true' : 'false' }}))
                                    && (cariTeks.trim() === '' || ($el.dataset.search || '').includes(cariTeks.trim().toLowerCase()))
                                 ">
                                <div>
                                    <div class="flex flex-wrap items-start justify-between gap-2 mb-1.5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 {{ $statusOk ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                @if($statusOk)
                                                    <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                                                @else
                                                    <x-komponen.ikon nama="x" kelas="w-3 h-3" />
                                                @endif
                                            </span>
                                            <span class="text-xs font-bold font-mono text-slate-900">Butir {{ $butir }}</span>
                                            @if($perluUpload)
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200">
                                                    <x-komponen.ikon nama="upload" kelas="w-2.5 h-2.5" />
                                                    <span>Upload Bukti</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                                                    <x-komponen.ikon nama="shield" kelas="w-2.5 h-2.5" />
                                                    <span>Otomatis Sistem</span>
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $statusOk ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                            {{ $statusOk ? 'Terpenuhi' : 'Belum Terisi' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-900 font-semibold pl-7">{{ $labelItem }}</p>

                                    {{-- Panduan Bukti Fisik atau Sumber Data Otomatis --}}
                                    @if($perluUpload)
                                        <div class="mt-2 ml-7 p-2.5 bg-sky-50/50 border border-sky-200/70 rounded-lg text-[11px] leading-relaxed text-slate-700">
                                            <span class="font-bold text-sky-900">Bukti Fisik:</span>
                                            <span>{{ $cfgButir['contoh_bukti'] }}</span>
                                            <div class="text-[10px] text-sky-700 font-mono mt-1">{{ $cfgButir['hint'] }}</div>
                                        </div>
                                    @else
                                        <div class="mt-2 ml-7 text-[11px] leading-relaxed text-slate-500 flex items-start gap-1.5">
                                            <x-komponen.ikon nama="info" kelas="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" />
                                            <span>{{ $cfgButir['sumber_otomatis'] }}</span>
                                        </div>
                                    @endif

                                    @if(!$statusOk)
                                        <div class="mt-2.5 ml-7 p-2.5 bg-rose-50/80 border border-rose-200/90 rounded-lg text-xs">
                                            <div class="flex items-start gap-2">
                                                <x-komponen.ikon nama="info" kelas="w-4 h-4 text-rose-600 shrink-0 mt-0.5" />
                                                <div class="flex-1">
                                                    <span class="font-bold text-rose-900">Kekurangan Data:</span>
                                                    <span class="text-rose-800">{{ $syaratItem }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-3 pl-7 pt-2.5 border-t border-dashed border-slate-200 flex flex-col sm:flex-row sm:flex-wrap sm:items-center justify-between gap-2">
                                    {{-- Link Sub-Modul Terkait --}}
                                    @if($subInfo)
                                        <a href="{{ $subInfo['url'] }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1 text-[11px] font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-2.5 py-1.5 rounded-lg transition-colors min-h-[36px]">
                                            <span>Kelola di {{ $subInfo['modul'] }}</span>
                                            <x-komponen.ikon nama="external-link" kelas="w-3 h-3" />
                                        </a>
                                    @else
                                        <span></span>
                                    @endif

                                    {{-- Aksi Bukti Fisik (Khusus 40 Butir Upload) vs Indikator Otomatis (32 Butir) --}}
                                    <div class="flex flex-wrap items-center gap-1.5 w-full sm:w-auto justify-end">
                                        @if($perluUpload)
                                            @if($adaFileFisik)
                                                <a href="{{ asset('storage/' . $dokFisik->file_url) }}" target="_blank"
                                                   class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1 text-[11px] font-bold text-sky-700 bg-sky-50 border border-sky-200 hover:bg-sky-100 px-2.5 py-1.5 rounded-lg transition-colors min-h-[36px]"
                                                   title="{{ $dokFisik->judul }}">
                                                    <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5 shrink-0" />
                                                    <span class="truncate max-w-[130px]">{{ \Illuminate\Support\Str::limit($dokFisik->judul, 16) }}</span>
                                                    <span class="text-[10px] text-sky-600 uppercase">({{ $dokFisik->tipe_file ?? 'FILE' }})</span>
                                                </a>

                                                <button type="button"
                                                    data-upload="{{ json_encode($payloadUpload, JSON_UNESCAPED_UNICODE) }}"
                                                    @click="bukaModalUpload(JSON.parse($el.dataset.upload))"
                                                    class="inline-flex items-center justify-center gap-1 text-[11px] font-bold text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 px-2.5 py-1.5 rounded-lg transition-colors min-h-[36px]"
                                                    title="Ganti Berkas / Ubah Catatan">
                                                    <x-komponen.ikon nama="pencil" kelas="w-3.5 h-3.5" />
                                                    <span>Ganti</span>
                                                </button>

                                                <form action="{{ route('admin.akreditasi.dokumen.hapus', $dokFisik) }}" method="POST" onsubmit="return confirm('Hapus berkas bukti fisik Butir {{ $butir }}?');" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center text-rose-600 hover:bg-rose-50 border border-rose-200 rounded-lg transition-colors min-h-[36px] min-w-[36px] p-1.5" title="Hapus Dokumen">
                                                        <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button"
                                                    data-upload="{{ json_encode($payloadUpload, JSON_UNESCAPED_UNICODE) }}"
                                                    @click="bukaModalUpload(JSON.parse($el.dataset.upload))"
                                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 text-[11px] font-bold text-white bg-navy-900 hover:bg-navy-800 px-3 py-1.5 rounded-lg transition-colors min-h-[36px] shadow-2xs">
                                                    <x-komponen.ikon nama="upload" kelas="w-3.5 h-3.5" />
                                                    <span>Unggah Bukti</span>
                                                </button>
                                            @endif
                                        @else
                                            @if($adaFileFisik)
                                                <a href="{{ asset('storage/' . $dokFisik->file_url) }}" target="_blank"
                                                   class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 bg-slate-50 border border-slate-200 hover:bg-slate-100 px-2.5 py-1 rounded-lg transition-colors min-h-[34px]"
                                                   title="Arsip lama: {{ $dokFisik->judul }}">
                                                    <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5" />
                                                    <span>Arsip Lama</span>
                                                </a>
                                                <form action="{{ route('admin.akreditasi.dokumen.hapus', $dokFisik) }}" method="POST" onsubmit="return confirm('Hapus berkas arsip lama Butir {{ $butir }}?');" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center text-slate-400 hover:text-rose-600 p-1.5 min-h-[34px] min-w-[34px]" title="Hapus Arsip Lama">
                                                        <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 px-2 py-1">
                                                    <x-komponen.ikon nama="check-circle" kelas="w-3.5 h-3.5 {{ $statusOk ? 'text-emerald-600' : 'text-slate-400' }}" />
                                                    <span>Verifikasi Data Sistem</span>
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Repositori Dokumen Fisik Terunggah --}}
    <div class="bg-white border border-surface-border rounded-2xl p-5 sm:p-6 mb-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                    <x-komponen.ikon nama="document" kelas="w-4 h-4 text-slate-700" />
                    <span>Repositori Dokumen Bukti Fisik Akreditasi</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Seluruh berkas bukti fisik pada {{ $totalButirUpload }} butir unggahan tersimpan aman dan siap diunduh untuk visitasi BAN-PDM</p>
            </div>
            <span class="text-xs font-mono font-bold px-3 py-1 bg-sky-50 text-sky-800 border border-sky-200 rounded-full self-start sm:self-auto">
                Terunggah: {{ $dokumenTerunggah->count() }} / {{ $totalButirUpload }} Dokumen
            </span>
        </div>

        @if($dokumenTerunggah->count() > 0)
            {{-- Desktop Table View --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="px-4 py-2.5">Butir / Standar</th>
                            <th class="px-4 py-2.5">Nama &amp; Judul Dokumen</th>
                            <th class="px-4 py-2.5 text-center">Tipe / Ukuran</th>
                            <th class="px-4 py-2.5">Tanggal Unggah</th>
                            <th class="px-4 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($dokumenTerunggah as $dok)
                            @php
                                $cfgDok = $konfigurasiButir[$dok->butir_ke] ?? null;
                                $bisaGantiDok = (bool) ($cfgDok['perlu_upload'] ?? false);
                                $payloadDok = $bisaGantiDok ? [
                                    'standar' => $dok->standar,
                                    'butir' => $dok->butir_ke,
                                    'labelButir' => $butirLabel[$dok->butir_ke] ?? "Butir {$dok->butir_ke}",
                                    'judul' => $dok->judul,
                                    'deskripsi' => $dok->deskripsi ?? '',
                                    'contohBukti' => $cfgDok['contoh_bukti'] ?? '',
                                    'labelProfil' => $cfgDok['label_profil'] ?? 'Dokumen Bukti Fisik',
                                    'accept' => $cfgDok['accept'] ?? '.pdf,.jpg,.jpeg,.png,.webp',
                                    'hint' => $cfgDok['hint'] ?? 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
                                    'maxSize' => $cfgDok['max_size_mb'] ?? 10,
                                    'adaFile' => true,
                                    'fileUrl' => asset('storage/' . $dok->file_url),
                                    'tipeFile' => $dok->tipe_file ?? '',
                                ] : null;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-4 py-3 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    Standar {{ $dok->standar }} - Butir {{ $dok->butir_ke }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    <div class="font-bold text-slate-800">{{ $dok->judul }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $butirLabel[$dok->butir_ke] ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                        {{ $dok->tipe_file ?? 'FILE' }}
                                    </span>
                                    @if($dok->ukuran_file)
                                        <span class="text-[10px] text-slate-400 ml-1">{{ round($dok->ukuran_file / 1024) }} KB</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-500 whitespace-nowrap font-mono">
                                    {{ $dok->updated_at?->format('d/m/Y H:i') ?? $dok->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                    <a href="{{ asset('storage/' . $dok->file_url) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-900 text-white rounded-lg text-[11px] font-bold hover:bg-black transition-colors">
                                        <span>Unduh / Buka</span>
                                        <x-komponen.ikon nama="external-link" kelas="w-3 h-3" />
                                    </a>
                                    @if($bisaGantiDok)
                                        <button type="button"
                                            data-upload="{{ json_encode($payloadDok, JSON_UNESCAPED_UNICODE) }}"
                                            @click="bukaModalUpload(JSON.parse($el.dataset.upload))"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 border border-slate-300 text-slate-700 rounded-lg text-[11px] font-bold hover:bg-slate-100 transition-colors">
                                            <x-komponen.ikon nama="pencil" kelas="w-3 h-3" />
                                            <span>Ganti</span>
                                        </button>
                                    @endif
                                    <form action="{{ route('admin.akreditasi.dokumen.hapus', $dok) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 border border-rose-200 text-rose-700 rounded-lg text-[11px] font-bold hover:bg-rose-50 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card View --}}
            <div class="block md:hidden divide-y divide-slate-100">
                @foreach($dokumenTerunggah as $dok)
                    @php
                        $cfgDok = $konfigurasiButir[$dok->butir_ke] ?? null;
                        $bisaGantiDok = (bool) ($cfgDok['perlu_upload'] ?? false);
                        $payloadDok = $bisaGantiDok ? [
                            'standar' => $dok->standar,
                            'butir' => $dok->butir_ke,
                            'labelButir' => $butirLabel[$dok->butir_ke] ?? "Butir {$dok->butir_ke}",
                            'judul' => $dok->judul,
                            'deskripsi' => $dok->deskripsi ?? '',
                            'contohBukti' => $cfgDok['contoh_bukti'] ?? '',
                            'labelProfil' => $cfgDok['label_profil'] ?? 'Dokumen Bukti Fisik',
                            'accept' => $cfgDok['accept'] ?? '.pdf,.jpg,.jpeg,.png,.webp',
                            'hint' => $cfgDok['hint'] ?? 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
                            'maxSize' => $cfgDok['max_size_mb'] ?? 10,
                            'adaFile' => true,
                            'fileUrl' => asset('storage/' . $dok->file_url),
                            'tipeFile' => $dok->tipe_file ?? '',
                        ] : null;
                    @endphp
                    <div class="py-3.5 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-slate-100 text-slate-700">
                                Standar {{ $dok->standar }} - Butir {{ $dok->butir_ke }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-sky-50 text-sky-800 border border-sky-200">
                                {{ $dok->tipe_file ?? 'FILE' }} @if($dok->ukuran_file)· {{ round($dok->ukuran_file / 1024) }} KB @endif
                            </span>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 leading-snug">{{ $dok->judul }}</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $butirLabel[$dok->butir_ke] ?? '' }}</p>
                            <p class="text-[10px] text-slate-400 mt-1 font-mono">Diperbarui: {{ $dok->updated_at?->format('d/m/Y H:i') ?? $dok->created_at?->format('d/m/Y H:i') ?? '-' }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2 pt-1">
                            <a href="{{ asset('storage/' . $dok->file_url) }}" target="_blank"
                               class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-black transition-colors min-h-[44px]">
                                <x-komponen.ikon nama="external-link" kelas="w-3.5 h-3.5" />
                                <span>Unduh / Buka</span>
                            </a>
                            <div class="flex items-center gap-2 w-full">
                                @if($bisaGantiDok)
                                    <button type="button"
                                        data-upload="{{ json_encode($payloadDok, JSON_UNESCAPED_UNICODE) }}"
                                        @click="bukaModalUpload(JSON.parse($el.dataset.upload))"
                                        class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 border border-slate-300 text-slate-800 rounded-lg text-xs font-bold hover:bg-slate-50 transition-colors min-h-[44px]">
                                        <x-komponen.ikon nama="pencil" kelas="w-3.5 h-3.5" />
                                        <span>Ganti</span>
                                    </button>
                                @endif
                                <form action="{{ route('admin.akreditasi.dokumen.hapus', $dok) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');" class="flex-1">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 border border-rose-200 text-rose-700 rounded-lg text-xs font-bold hover:bg-rose-50 transition-colors min-h-[44px]">
                                        <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-slate-400 text-xs">
                Belum ada dokumen bukti fisik terunggah di repositori. Gunakan tombol <strong>Unggah Bukti</strong> pada {{ $totalButirUpload }} butir yang memerlukan lampiran berkas fisik.
            </div>
        @endif
    </div>

    {{-- Matriks Integrasi Sub-Modul Akreditasi --}}
    <div class="bg-white border border-surface-border rounded-2xl p-5 sm:p-6 shadow-xs">
        <h3 class="font-bold text-sm text-slate-900 mb-1">Matriks Integrasi 8 Standar ke Sub-Modul SIMPIKAT</h3>
        <p class="text-xs text-slate-500 mb-5">Setiap butir telah dipetakan ke modul sistem masing-masing untuk memudahkan pengisian data operasional berkala</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            @php
                $subModulCards = [
                    [
                        'judul' => 'Kurikulum & RPP',
                        'standar' => 'Standar 1, 2, 3',
                        'butir' => 'Butir 1-15',
                        'url' => route('admin.akreditasi.kurikulum.index', ['tab' => 'kurikulum']),
                        'desc' => 'SKL, Kurikulum Merdeka, Revisi, Kalender, Silabus, RPP, Metode Interaktif & Desa Binaan'
                    ],
                    [
                        'judul' => 'Sarana & Prasarana',
                        'standar' => 'Standar 5',
                        'butir' => 'Butir 24-29, 44',
                        'url' => route('admin.akreditasi.sarpras.index', ['tab' => 'inventaris']),
                        'desc' => 'Peralatan belajar, bahan ajar, modul teks Kurikulum Merdeka, lab komputer & legalitas SHM'
                    ],
                    [
                        'judul' => 'Pengelolaan Lembaga',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 38-43, 48-54',
                        'url' => route('admin.akreditasi.pengelolaan.index', ['tab' => 'rencana']),
                        'desc' => 'Renstra 5 tahun, RKT, survei IKBM, monev TPMI, dan laporan rekomendasi tindak lanjut'
                    ],
                    [
                        'judul' => 'Buku Besar & Keuangan',
                        'standar' => 'Standar 7',
                        'butir' => 'Butir 55-62',
                        'url' => route('admin.keuangan.index', ['tab' => 'kas_harian']),
                        'desc' => 'Bagan akun COA, pencatatan kas harian, buku kas umum BOSP, dan laporan keuangan lembaga'
                    ],
                    [
                        'judul' => 'Profil Pimpinan',
                        'standar' => 'Standar 4 & 6',
                        'butir' => 'Butir 30-31',
                        'url' => route('admin.akreditasi.profil_pimpinan'),
                        'desc' => 'Kualifikasi akademik Kepala PKBM, pengalaman kerja manajerial, dan sertifikat diklat kepemimpinan'
                    ],
                    [
                        'judul' => 'Struktur Organisasi',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 45-46',
                        'url' => route('admin.akreditasi.struktur_organisasi'),
                        'desc' => 'Bagan organisasi Yayasan, Kepala PKBM, Tata Usaha, Humas TIK & Koordinator Paket A/B/C'
                    ],
                    [
                        'judul' => 'Forum Masyarakat',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 32-33',
                        'url' => route('admin.akreditasi.forum_masyarakat'),
                        'desc' => 'Forum konsultasi warga/tokoh masyarakat dan SK pembentukan pengurus perwakilan masyarakat'
                    ],
                    [
                        'judul' => 'Mitra Kerjasama (MoU)',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 47',
                        'url' => route('admin.akreditasi.mitra_kerjasama'),
                        'desc' => 'Perjanjian kerjasama (MoU) dengan Dunia Usaha / Dunia Industri (DUDI) dan instansi mitra'
                    ],
                ];
            @endphp
            @foreach($subModulCards as $card)
                <a href="{{ $card['url'] }}"
                   class="flex flex-col justify-between p-4 bg-slate-50 hover:bg-white border border-slate-200 hover:border-slate-900 rounded-xl transition-all group">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[10px] font-mono font-bold text-amber-800 bg-amber-100/70 px-2 py-0.5 rounded">{{ $card['standar'] }}</span>
                            <span class="text-[10px] font-bold text-slate-400 group-hover:text-slate-900">{{ $card['butir'] }}</span>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-amber-800 transition-colors">{{ $card['judul'] }}</h4>
                        <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">{{ $card['desc'] }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-slate-200/60 flex items-center justify-end text-[11px] font-bold text-slate-700 group-hover:text-slate-900">
                        <span>Buka Modul</span>
                        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 ml-1 transition-transform group-hover:translate-x-0.5" />
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- MODAL UNIVERSAL OPERASIONAL: UPLOAD DOKUMEN BUKTI FISIK --}}
    <x-komponen.ui.modal-operasional
        id="modal-upload-akreditasi"
        judul="Unggah Dokumen Bukti Fisik Akreditasi"
        subjudul="Lampirkan berkas bukti fisik resmi sesuai ketentuan butir terpilih"
        ikon="upload"
        warnaIkon="navy"
        lebar="md"
        formAction="{{ route('admin.akreditasi.dokumen.upload') }}"
        formMethod="POST"
        enctype="multipart/form-data"
        teksSubmit="Simpan Dokumen"
        varianSubmit="primary">

        <input type="hidden" name="standar" :value="uploadStandar">
        <input type="hidden" name="butir_ke" :value="uploadButir">
        <input type="hidden" name="status" value="ada">

        <div class="space-y-4">
            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl text-xs space-y-1.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] font-mono font-bold uppercase text-slate-500">
                        Standar <span x-text="uploadStandar"></span> · Butir <span x-text="uploadButir"></span>
                    </span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-sky-100 text-sky-900" x-text="uploadLabelProfil"></span>
                </div>
                <div class="font-bold text-slate-900" x-text="uploadLabelButir"></div>
                <div x-show="uploadContohBukti" class="pt-1.5 border-t border-slate-200/80 text-[11px] text-slate-600 leading-relaxed">
                    <span class="font-bold text-slate-800">Panduan Bukti Fisik:</span>
                    <span x-text="uploadContohBukti"></span>
                </div>
            </div>

            <template x-if="uploadStatusOk && uploadFileUrl">
                <div class="p-3 bg-sky-50 border border-sky-200 rounded-xl text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="font-bold text-sky-900">Dokumen Aktif Tersimpan:</div>
                        <a :href="uploadFileUrl" target="_blank" class="text-sky-700 underline font-semibold inline-flex items-center gap-1 mt-0.5">
                            <span x-text="'Buka Berkas (' + (uploadTipeFile || 'FILE').toUpperCase() + ')'"></span>
                            <x-komponen.ikon nama="external-link" kelas="w-3 h-3" />
                        </a>
                        <p class="text-[10px] text-sky-800/80 mt-1">Kosongkan area unggah di bawah jika hanya ingin mengubah judul atau catatan tanpa mengganti file.</p>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-sky-100 text-sky-800 rounded self-start sm:self-center shrink-0">Terunggah</span>
                </div>
            </template>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumen Bukti <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" x-model="uploadJudul" required placeholder="Contoh: SK Pengurus Forum / KOSP Paket A, B, C"
                       class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan / Keterangan Dokumen</label>
                <textarea name="deskripsi" rows="2" x-model="uploadDeskripsi" placeholder="Nomor SK, tahun penetapan, atau catatan kesesuaian dokumen..."
                          class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-slate-900"></textarea>
            </div>

            <div>
                @include('komponen.ui.drag-drop-upload', [
                    'id' => 'akreditasi_bukti_fisik_upload',
                    'name' => 'file_dokumen',
                    'label' => 'Pilih File Berkas Bukti Fisik',
                    'accept' => '.pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx',
                    'required' => false,
                    'hint' => 'Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, WebP (Maks. 10MB)',
                    'maxSize' => 10,
                    'crop' => false,
                    'height' => 'h-28',
                ])
            </div>
        </div>
    </x-komponen.ui.modal-operasional>

    {{-- MODAL OPERASIONAL: DAFTAR TUGAS AKREDITASI (TO-DO LIST) --}}
    <x-komponen.ui.modal-operasional
        id="modal-todo-akreditasi"
        judul="Daftar Butir yang Belum Lengkap"
        subjudul="Rangkuman seluruh butir yang memerlukan pengisian data sistem atau unggahan berkas bukti fisik"
        ikon="clipboard-document-list"
        warnaIkon="rose"
        lebar="2xl"
        teksBatal="Tutup">

        <div class="space-y-4">
            @if(count($butirBelumLengkap) > 0)
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 flex items-start gap-2">
                    <x-komponen.ikon nama="info" kelas="w-4 h-4 text-amber-700 shrink-0 mt-0.5" />
                    <div>
                        Terdapat <strong>{{ count($butirBelumLengkap) }} butir indikator</strong> yang belum lengkap. Lengkapi data di sub-modul terkait untuk butir <strong>Otomatis Sistem</strong>, dan unggah dokumen resmi pada butir berlabel <strong>Upload Bukti</strong>.
                    </div>
                </div>

                <div class="space-y-2.5">
                    @foreach($butirBelumLengkap as $b)
                        @php
                            $butirPerluUpload = (bool) ($b['perlu_upload'] ?? false);
                            $payloadTodo = $butirPerluUpload ? [
                                'standar' => $b['standar'],
                                'butir' => $b['butir'],
                                'labelButir' => $b['judul'],
                                'judul' => $b['judul'],
                                'deskripsi' => '',
                                'contohBukti' => $b['contoh_bukti'] ?? '',
                                'labelProfil' => $b['label_profil'] ?? 'Dokumen Bukti Fisik',
                                'accept' => $b['accept'] ?? '.pdf,.jpg,.jpeg,.png,.webp',
                                'hint' => $b['hint'] ?? 'Format: PDF, JPG, PNG, WebP (Maks. 10MB)',
                                'maxSize' => $b['max_size_mb'] ?? 10,
                                'adaFile' => false,
                                'fileUrl' => '',
                                'tipeFile' => '',
                            ] : null;
                        @endphp
                        <div class="p-3.5 border border-slate-200 rounded-xl hover:border-slate-400 bg-white transition-colors">
                            <div class="flex flex-wrap items-start justify-between gap-2 mb-1.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-rose-100 text-rose-800">
                                        Butir {{ $b['butir'] }}
                                    </span>
                                    @if($butirPerluUpload)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-50 text-sky-800 border border-sky-200">
                                            Upload Bukti
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                            Otomatis Sistem
                                        </span>
                                    @endif
                                    <span class="text-[10px] font-bold text-slate-500">
                                        Standar {{ $b['standar'] }}: {{ $b['nama_standar'] }}
                                    </span>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">
                                    Belum Lengkap
                                </span>
                            </div>

                            <h4 class="text-xs font-bold text-slate-900">{{ $b['judul'] }}</h4>
                            <p class="text-xs text-rose-700 font-medium mt-1 bg-rose-50/70 p-2 rounded-lg border border-rose-100">
                                {{ $b['syarat'] }}
                            </p>
                            @if($butirPerluUpload && !empty($b['contoh_bukti']))
                                <p class="text-[11px] text-sky-900 mt-1.5 bg-sky-50/70 p-2 rounded-lg border border-sky-100">
                                    <strong>Contoh Bukti:</strong> {{ $b['contoh_bukti'] }}
                                </p>
                            @endif

                            <div class="mt-2.5 pt-2 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                @if($b['sub_modul'])
                                    <a href="{{ $b['sub_modul']['url'] }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1 text-[11px] font-bold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition-colors min-h-[38px]">
                                        <span>Input di {{ $b['sub_modul']['modul'] }}</span>
                                        <x-komponen.ikon nama="external-link" kelas="w-3.5 h-3.5" />
                                    </a>
                                @else
                                    <span></span>
                                @endif

                                @if($butirPerluUpload)
                                    <button type="button"
                                            data-upload="{{ json_encode($payloadTodo, JSON_UNESCAPED_UNICODE) }}"
                                            @click="document.getElementById('modal-todo-akreditasi').close(); bukaModalUpload(JSON.parse($el.dataset.upload))"
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 text-[11px] font-bold text-white bg-navy-900 hover:bg-navy-800 px-3 py-1.5 rounded-lg transition-colors min-h-[38px]">
                                        <x-komponen.ikon nama="upload" kelas="w-3.5 h-3.5" />
                                        <span>Unggah Bukti Fisik</span>
                                    </button>
                                @else
                                    <span class="text-[11px] font-medium text-slate-500 italic">
                                        Dilengkapi melalui data operasional modul terkait
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-emerald-700 text-xs">
                    <x-komponen.ikon nama="check-circle" kelas="w-8 h-8 text-emerald-600 mx-auto mb-2" />
                    <div class="font-bold text-sm">Luar Biasa!</div>
                    <div class="text-slate-500 mt-1">Seluruh 72 butir indikator telah terpenuhi lengkap.</div>
                </div>
            @endif
        </div>
    </x-komponen.ui.modal-operasional>
</div>
@endsection
