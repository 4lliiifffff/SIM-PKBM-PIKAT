@extends('layouts.admin')

@section('judul_halaman', 'Monitoring Data Dapodik Murid')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-3">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Admin</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-slate-900 transition-colors">Buku Induk Murid</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-bold">Monitoring Dapodik</span>
    </nav>
@endsection

@section('konten')
<div class="space-y-6" x-data="{
    modalKonfirmasiOpen: false,
    konfirmasiAction: '',
    konfirmasiNamaMurid: '',
    konfirmasiNamaSiswa: '',
    konfirmasiProgram: '',

    bukaModalKonfirmasi(action, namaSiswa, program) {
        this.konfirmasiAction = action;
        this.konfirmasiNamaMurid = namaSiswa;
        this.konfirmasiNamaSiswa = namaSiswa;
        this.konfirmasiProgram = program;
        document.getElementById('modal-konfirmasi-sah').showModal();
    }
}">

    {{-- Header Modul Monitoring & Tautan Cepat --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-navy-50 text-navy-800 border border-navy-100 shadow-2xs">
                    <x-komponen.ikon nama="clipboard-document-list" kelas="w-5 h-5 text-navy-800" />
                </span>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Monitoring Data Dapodik Murid</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Dashboard buku kendali kelengkapan identitas, antrean NISN, dan sinkronisasi Dapodik untuk 92 murid aktif. <span class="sr-only">Monitoring Data Dapodik Kesiswaan</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
            <x-komponen.ui.tombol
                tautan="https://upload.fk-pkbmbdg.id"
                target="_blank"
                varian="secondary"
                ukuran="sm"
                ikon="external-link"
                posisiIkon="kanan"
                kelas="w-full sm:w-auto min-h-[44px] justify-center">
                Portal FK-PKBM Kota Bandung
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Ringkasan Bento Statistik Interaktif (Klik untuk Filter Cepat) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        {{-- Card 1: Total Murid Aktif --}}
        <a href="{{ route('admin.pengajuan_dapodik.index', ['program' => $filterProgram, 'q' => $pencarian]) }}"
           class="p-4 rounded-2xl bg-white border transition-all text-left block group shadow-2xs hover:shadow-xs {{ empty($filterStatusDapodik) ? 'border-navy-600 ring-2 ring-navy-600/10' : 'border-slate-200/90 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Murid</span>
                @if(empty($filterStatusDapodik))
                    <span class="w-2 h-2 rounded-full bg-navy-600"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1 tracking-tight group-hover:text-navy-900 transition-colors">
                {{ number_format($statistik['total_murid']) }}
            </div>
            <div class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 truncate">Seluruh murid aktif</div>
        </a>

        {{-- Card 2: Belum Ber-NISN --}}
        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'belum_nisn', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="p-4 rounded-2xl bg-amber-50/60 border transition-all text-left block group shadow-2xs hover:shadow-xs {{ $filterStatusDapodik === 'belum_nisn' ? 'border-amber-600 ring-2 ring-amber-600/10 bg-amber-50' : 'border-amber-200/80 hover:border-amber-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] sm:text-[11px] font-bold text-amber-800 uppercase tracking-wider block">Belum Ber-NISN</span>
                @if($filterStatusDapodik === 'belum_nisn')
                    <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-amber-900 mt-1 tracking-tight">
                {{ number_format($statistik['belum_nisn']) }}
            </div>
            <div class="text-[10px] sm:text-[11px] text-amber-700 mt-0.5 truncate">Antrean Approval PD Baru</div>
        </a>

        {{-- Card 3: NISN Terdata Lengkap --}}
        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'sudah_nisn', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="p-4 rounded-2xl bg-emerald-50/60 border transition-all text-left block group shadow-2xs hover:shadow-xs {{ $filterStatusDapodik === 'sudah_nisn' ? 'border-emerald-600 ring-2 ring-emerald-600/10 bg-emerald-50' : 'border-emerald-200/80 hover:border-emerald-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] sm:text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">NISN Terdata</span>
                @if($filterStatusDapodik === 'sudah_nisn')
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-emerald-900 mt-1 tracking-tight">
                {{ number_format($statistik['sudah_nisn']) }}
            </div>
            <div class="text-[10px] sm:text-[11px] text-emerald-700 mt-0.5 truncate">Identitas Dapodik lengkap</div>
        </a>

        {{-- Card 4: Murid Pindahan Mutasi --}}
        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'pindahan', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="p-4 rounded-2xl bg-sky-50/60 border transition-all text-left block group shadow-2xs hover:shadow-xs {{ $filterStatusDapodik === 'pindahan' ? 'border-sky-600 ring-2 ring-sky-600/10 bg-sky-50' : 'border-sky-200/80 hover:border-sky-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] sm:text-[11px] font-bold text-sky-800 uppercase tracking-wider block">Murid Pindahan</span>
                @if($filterStatusDapodik === 'pindahan')
                    <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-sky-900 mt-1 tracking-tight">
                {{ number_format($statistik['pindahan']) }}
            </div>
            <div class="text-[10px] sm:text-[11px] text-sky-700 mt-0.5 truncate">Mutasi dari sekolah luar</div>
        </a>

        {{-- Card 5: Terkonfirmasi Sah --}}
        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'terkonfirmasi', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="p-4 rounded-2xl bg-white border transition-all text-left block group shadow-2xs hover:shadow-xs col-span-2 sm:col-span-1 {{ $filterStatusDapodik === 'terkonfirmasi' ? 'border-slate-800 ring-2 ring-slate-800/10 bg-slate-50' : 'border-slate-200/90 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Terkonfirmasi Sah</span>
                @if($filterStatusDapodik === 'terkonfirmasi')
                    <span class="w-2 h-2 rounded-full bg-slate-800"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1 tracking-tight">
                {{ number_format($statistik['terkonfirmasi']) }}
            </div>
            <div class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 truncate">Disahkan di SP Dapodik</div>
        </a>
    </div>

    {{-- Pusat Panduan & Unduh 8 Template Resmi Pelaporan FK-PKBM Kota Bandung --}}
    <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs space-y-4" x-data="{ bukaPanduan: false }">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-amber-100 text-amber-900 shrink-0 mt-0.5 border border-amber-200">
                    <x-komponen.ikon nama="information-circle" kelas="w-5 h-5 text-amber-900" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">
                        8 Format Template Resmi Pelaporan Dapodik (FK-PKBM Kota Bandung)
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Unduh format Excel resmi jika perlu melaporkan perbaikan data murid ke Dinas Pendidikan atau melalui portal resmi upload.fk-pkbmbdg.id.
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                <a href="https://upload.fk-pkbmbdg.id/assets/dokumen/Surat_Pengantar_Approve_PD_Baru.docx"
                   target="_blank"
                   class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold text-navy-800 bg-navy-50 hover:bg-navy-100 rounded-xl transition-colors border border-navy-200 min-h-[44px]">
                    <x-komponen.ikon nama="document-arrow-down" kelas="w-4 h-4 text-navy-800" />
                    <span>Contoh Pengantar (.docx)</span>
                </a>
                <button type="button"
                        @click="bukaPanduan = !bukaPanduan"
                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors min-h-[44px] cursor-pointer">
                    <span x-text="bukaPanduan ? 'Tutup Daftar Template' : 'Lihat 8 Template'"></span>
                    <x-komponen.ikon nama="chevron-down" kelas="w-3.5 h-3.5 transition-transform" ::class="{ 'rotate-180': bukaPanduan }" />
                </button>
            </div>
        </div>

        {{-- Daftar 8 Template Eksternal --}}
        <div x-show="bukaPanduan" x-transition class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($kategoriList as $kategoriKey => $katInfo)
                <div class="p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-white hover:border-slate-300 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-1 mb-1">
                            <span class="text-[10px] font-mono font-bold text-slate-400">Kategori #{{ $katInfo['id_kategori'] ?? 1 }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-slate-200/80 text-slate-700">Resmi</span>
                        </div>
                        <h3 class="text-xs font-bold text-slate-900 leading-snug">{{ $katInfo['label'] ?? '' }}</h3>
                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $katInfo['deskripsi'] }}</p>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-slate-200/60 flex items-center justify-between">
                        <a href="{{ $katInfo['template_url'] }}"
                           target="_blank"
                           class="text-[11px] font-bold text-navy-800 hover:text-navy-950 inline-flex items-center gap-1 min-h-[36px]">
                            <x-komponen.ikon nama="arrow-down-tray" kelas="w-3.5 h-3.5" />
                            <span>Unduh Template Excel</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Quick Tab Status Filter Bar --}}
    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
        <a href="{{ route('admin.pengajuan_dapodik.index', ['program' => $filterProgram, 'q' => $pencarian]) }}"
           class="px-3.5 py-2 rounded-xl font-bold whitespace-nowrap transition-all min-h-[40px] flex items-center gap-1.5 {{ empty($filterStatusDapodik) ? 'bg-navy-800 text-white shadow-2xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span>Semua Murid</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ empty($filterStatusDapodik) ? 'bg-navy-700 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $statistik['total_murid'] }}</span>
        </a>

        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'belum_nisn', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="px-3.5 py-2 rounded-xl font-bold whitespace-nowrap transition-all min-h-[40px] flex items-center gap-1.5 {{ $filterStatusDapodik === 'belum_nisn' ? 'bg-amber-600 text-white shadow-2xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span>Antrean Approval NISN</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $filterStatusDapodik === 'belum_nisn' ? 'bg-amber-700 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $statistik['belum_nisn'] }}</span>
        </a>

        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'sudah_nisn', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="px-3.5 py-2 rounded-xl font-bold whitespace-nowrap transition-all min-h-[40px] flex items-center gap-1.5 {{ $filterStatusDapodik === 'sudah_nisn' ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span>NISN Lengkap</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $filterStatusDapodik === 'sudah_nisn' ? 'bg-emerald-700 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $statistik['sudah_nisn'] }}</span>
        </a>

        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'pindahan', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="px-3.5 py-2 rounded-xl font-bold whitespace-nowrap transition-all min-h-[40px] flex items-center gap-1.5 {{ $filterStatusDapodik === 'pindahan' ? 'bg-sky-600 text-white shadow-2xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span>Murid Pindahan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $filterStatusDapodik === 'pindahan' ? 'bg-sky-700 text-white' : 'bg-sky-100 text-sky-800' }}">{{ $statistik['pindahan'] }}</span>
        </a>

        <a href="{{ route('admin.pengajuan_dapodik.index', ['status_dapodik' => 'terkonfirmasi', 'program' => $filterProgram, 'q' => $pencarian]) }}"
           class="px-3.5 py-2 rounded-xl font-bold whitespace-nowrap transition-all min-h-[40px] flex items-center gap-1.5 {{ $filterStatusDapodik === 'terkonfirmasi' ? 'bg-slate-800 text-white shadow-2xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span>Terkonfirmasi Sah</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $filterStatusDapodik === 'terkonfirmasi' ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $statistik['terkonfirmasi'] }}</span>
        </a>
    </div>

    {{-- Filter & Pencarian Bar --}}
    @php
        $opsiProgram = [
            'Paket A' => 'Paket A (Kesetaraan SD)',
            'Paket B' => 'Paket B (Kesetaraan SMP)',
            'Paket C' => 'Paket C (Kesetaraan SMA)',
        ];

        $opsiStatusDapodik = [
            'belum_nisn'       => 'Belum Ber-NISN (Antrean Approval)',
            'sudah_nisn'       => 'NISN Sudah Terdata Lengkap',
            'pindahan'         => 'Murid Pindahan / Mutasi',
            'belum_konfirmasi' => 'Belum Dikonfirmasi Dapodik',
            'terkonfirmasi'    => 'Terkonfirmasi Sah Dapodik',
        ];

        $filterAktif = ($pencarian !== null && $pencarian !== '') || ($filterProgram !== null && $filterProgram !== '') || ($filterStatusDapodik !== null && $filterStatusDapodik !== '');
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-2xs">
        <form method="GET" action="{{ route('admin.pengajuan_dapodik.index') }}" class="flex flex-col md:flex-row gap-3 items-stretch md:items-center">
            @if($filterStatusDapodik)
                <input type="hidden" name="status_dapodik" value="{{ $filterStatusDapodik }}">
            @endif

            {{-- Kotak Pencarian --}}
            <div class="relative flex-1 min-w-[200px]">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                    <x-komponen.ikon nama="magnifying-glass" kelas="w-4 h-4" />
                </span>
                <input type="text"
                       name="q"
                       value="{{ $pencarian }}"
                       placeholder="Cari nama murid, NISN, NIK, atau no register..."
                       class="w-full pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl bg-white text-slate-900 focus:outline-none focus:border-navy-800 focus:ring-2 focus:ring-navy-800/10 placeholder-slate-400 min-h-[44px] transition-all">
            </div>

            {{-- Dropdown Program Searchable --}}
            <div class="w-full md:w-56">
                <x-komponen.ui.dropdown-searchable
                    name="program"
                    :value="$filterProgram"
                    placeholder="Semua Program"
                    :opsi="$opsiProgram"
                    :clearable="true"
                    searchPlaceholder="Cari program kesetaraan..."
                    ukuran="md"
                />
            </div>

            {{-- Dropdown Status Dapodik Searchable --}}
            <div class="w-full md:w-64">
                <x-komponen.ui.dropdown-searchable
                    name="status_dapodik"
                    :value="$filterStatusDapodik"
                    placeholder="Semua Status Dapodik"
                    :opsi="$opsiStatusDapodik"
                    :clearable="true"
                    searchPlaceholder="Cari status Dapodik..."
                    ukuran="md"
                />
            </div>

            {{-- Tombol Filter & Reset --}}
            <div class="flex items-center gap-2 shrink-0">
                <x-komponen.ui.tombol
                    tipe="submit"
                    varian="primary"
                    ukuran="sm"
                    ikon="magnifying-glass"
                    label="Filter"
                    kelas="flex-1 md:flex-none justify-center min-h-[44px]"
                />

                @if($filterAktif)
                    <x-komponen.ui.tombol
                        tautan="{{ route('admin.pengajuan_dapodik.index') }}"
                        varian="secondary"
                        ukuran="sm"
                        ikon="rotate-ccw"
                        label="Reset"
                        kelas="flex-1 md:flex-none justify-center min-h-[44px]"
                    />
                @endif
            </div>
        </form>

        {{-- Indikator Filter Aktif --}}
        @if($filterAktif)
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-2 flex-wrap text-xs">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-amber-50 border border-amber-200 text-amber-700 rounded-full text-[10px] font-bold uppercase tracking-wider">
                    <x-komponen.ikon nama="filter" kelas="w-3 h-3" />
                    Filter Monitoring Aktif
                </span>
                <span class="text-slate-500 font-medium">
                    Menampilkan {{ $daftarMurid->total() }} murid sesuai kriteria
                </span>
            </div>
        @endif
    </div>

    {{-- Data Monitoring: Tabel Desktop & Kartu Mobile --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-2xs">
        {{-- VIEW DESKTOP: TABEL RELASIONAL TABULAR --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Murid / No. Register</th>
                        <th class="py-3.5 px-4">Identitas Kependudukan (NIK & Ibu Kandung)</th>
                        <th class="py-3.5 px-4">Status NISN Dapodik</th>
                        <th class="py-3.5 px-4">Program & Penempatan Rombel</th>
                        <th class="py-3.5 px-4">Status Pengesahan</th>
                        <th class="py-3.5 px-4 text-center">Aksi Monitoring</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($daftarMurid as $s)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- Nama Murid & Nomor Register --}}
                            <td class="py-3.5 px-4 align-top">
                                <div class="font-bold text-slate-900 text-sm">
                                    <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="hover:text-navy-800 transition-colors">
                                        {{ $s->nama_lengkap }}
                                    </a>
                                </div>
                                <div class="text-[11px] font-mono text-slate-500 mt-0.5">
                                    {{ $s->nomor_register }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    {{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} &bull; {{ $s->tempat_lahir ?: '-' }}, {{ $s->tanggal_lahir ? $s->tanggal_lahir->format('d/m/Y') : '-' }}
                                </div>
                            </td>

                            {{-- Identitas Kependudukan (NIK & Nama Ibu Kandung) --}}
                            <td class="py-3.5 px-4 align-top">
                                <div class="font-mono text-slate-800 flex items-center gap-1.5">
                                    <span class="text-slate-400">NIK:</span>
                                    @if($s->nik && strlen($s->nik) === 16)
                                        <span class="font-semibold text-slate-900">{{ $s->nik }}</span>
                                        <span class="text-emerald-600 inline-flex items-center" title="NIK Valid 16 Digit"><x-komponen.ikon nama="centang" kelas="w-4 h-4" /></span>
                                    @else
                                        <span class="font-semibold text-rose-600">{{ $s->nik ?: 'Belum Dicatat' }}</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                                    <span class="text-slate-400">Ibu:</span>
                                    <span class="font-medium text-slate-700">{{ $s->nama_ibu ?: '-' }}</span>
                                </div>
                            </td>

                            {{-- Status NISN Dapodik --}}
                            <td class="py-3.5 px-4 align-top">
                                @if($s->nisn)
                                    <div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <x-komponen.ikon nama="check" kelas="w-3.5 h-3.5 text-emerald-700" />
                                            NISN: {{ $s->nisn }}
                                        </span>
                                    </div>
                                    <div class="text-[10px] text-emerald-700 mt-0.5">Identitas terdaftar aktif</div>
                                @else
                                    <div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            <x-komponen.ikon nama="clock" kelas="w-3.5 h-3.5 text-amber-700" />
                                            Antrean Approval Murid Baru
                                        </span>
                                    </div>
                                    <div class="text-[10px] text-amber-700 mt-0.5">Menunggu approval SP Dapodik pusat</div>
                                @endif
                            </td>

                            {{-- Program & Rombel --}}
                            <td class="py-3.5 px-4 align-top">
                                <div class="font-bold text-slate-900">
                                    {{ $s->program_pendidikan }} (Kelas {{ $s->tingkat_kelas }})
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    Rombel: <span class="font-medium text-slate-700">{{ $s->rombel ? $s->rombel->nama_rombel : ($s->diterima_di_kelompok ?: 'Belum Masuk Rombel') }}</span>
                                </div>
                                @if($s->pindahan_dari_sekolah)
                                    <div class="mt-1">
                                        <span class="text-[10px] px-2 py-0.5 rounded-md font-bold bg-sky-50 text-sky-800 border border-sky-200 inline-block">
                                            Mutasi dari: {{ $s->pindahan_dari_sekolah }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            {{-- Status Pengesahan --}}
                            <td class="py-3.5 px-4 align-top">
                                @if($s->status_konfirmasi_dapodik === 'terkonfirmasi')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <x-komponen.ikon nama="check-badge" kelas="w-3.5 h-3.5 text-emerald-700" />
                                        Dapodik Sah
                                    </span>
                                    @if($s->nomor_surat_konfirmasi_dapodik)
                                        <div class="text-[10px] font-mono text-emerald-700 mt-1">
                                            No: {{ $s->nomor_surat_konfirmasi_dapodik }}
                                        </div>
                                    @endif
                                @elseif($s->status_konfirmasi_dapodik === 'belum_dikonfirmasi')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        <x-komponen.ikon nama="clock" kelas="w-3.5 h-3.5 text-amber-700" />
                                        Menunggu Pengesahan Disdik
                                    </span>
                                    @if($s->tingkat_kelas_pengajuan && $s->tingkat_kelas_pengajuan != $s->tingkat_kelas)
                                        <div class="text-[10px] text-amber-700 mt-0.5">
                                            Diajukan ke Kelas {{ $s->tingkat_kelas_pengajuan }}
                                        </div>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700">
                                        @if($s->nisn) Terdaftar @else Perlu Registrasi @endif
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi Monitoring --}}
                            <td class="py-3.5 px-4 align-top text-center">
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                    {{-- Cetak Surat Pengantar A4 --}}
                                    <a href="{{ route('admin.pengajuan_dapodik.cetak_pengantar', $s->id) }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-navy-800 hover:bg-navy-50 border border-transparent hover:border-navy-200 transition-colors"
                                       title="Cetak Surat Pengantar Resmi (A4)">
                                        <x-komponen.ikon nama="printer" kelas="w-4 h-4 text-navy-800" />
                                    </a>

                                    {{-- Konfirmasi Sah Dapodik --}}
                                    @if($s->status_konfirmasi_dapodik !== 'terkonfirmasi')
                                        <button type="button"
                                                @click="bukaModalKonfirmasi(
                                                    '{{ route('admin.pengajuan_dapodik.konfirmasi', $s->id) }}',
                                                    '{{ $s->nama_lengkap }}',
                                                    '{{ $s->program_pendidikan }}'
                                                )"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-emerald-600 hover:bg-emerald-50 border border-transparent hover:border-emerald-200 transition-colors cursor-pointer"
                                                title="Sahkan Status Dapodik Murid">
                                            <x-komponen.ikon nama="check-circle" kelas="w-4 h-4 text-emerald-600" />
                                        </button>
                                    @endif

                                    {{-- Detail Buku Induk --}}
                                    <a href="{{ route('admin.buku_induk.tampil', $s->id) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-500 hover:bg-slate-100 border border-transparent hover:border-slate-200 transition-colors"
                                       title="Buka Lembar Buku Induk">
                                        <x-komponen.ikon nama="eye" kelas="w-4 h-4 text-slate-500" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-2">
                                        <x-komponen.ikon nama="folder-open" kelas="w-6 h-6 text-slate-400" />
                                    </div>
                                    <p class="text-xs font-bold text-slate-700">Tidak ada data murid yang sesuai filter</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Silakan sesuaikan kata kunci pencarian atau reset filter.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- VIEW MOBILE: TRANSFORMASI MUTLAK TABEL KE KARTU (MANDATORY TABLE-TO-CARD) --}}
        <div class="block md:hidden divide-y divide-slate-100">
            @forelse($daftarMurid as $s)
                <div class="p-4 sm:p-5 space-y-3.5 hover:bg-slate-50/50 transition-colors">
                    {{-- Header Kartu: Status & Program --}}
                    <div class="flex items-start justify-between gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-navy-50 text-navy-800 border border-navy-100">
                            {{ $s->program_pendidikan }} &bull; Kelas {{ $s->tingkat_kelas }}
                        </span>
                        <div>
                            @if($s->status_konfirmasi_dapodik === 'terkonfirmasi')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    <x-komponen.ikon nama="check-badge" kelas="w-3.5 h-3.5 text-emerald-700" />
                                    Dapodik Sah
                                </span>
                            @elseif($s->status_konfirmasi_dapodik === 'belum_dikonfirmasi')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                    <x-komponen.ikon nama="clock" kelas="w-3.5 h-3.5 text-amber-700" />
                                    Belum Konfirmasi
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                    @if($s->nisn) Terdaftar @else Belum Ada NISN @endif
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Data Murid --}}
                    <div>
                        <div class="text-sm font-bold text-slate-900">
                            <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="hover:text-navy-800">
                                {{ $s->nama_lengkap }}
                            </a>
                        </div>
                        <div class="text-xs font-mono text-slate-500 mt-0.5">
                            {{ $s->nomor_register }}
                        </div>
                        <div class="text-[11px] text-slate-400 mt-0.5">
                            {{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} &bull; {{ $s->tempat_lahir ?: '-' }}, {{ $s->tanggal_lahir ? $s->tanggal_lahir->format('d/m/Y') : '-' }}
                        </div>
                    </div>

                    {{-- Metadata Kunci: NIK, Ibu Kandung & NISN --}}
                    <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-slate-50/80 border border-slate-100 text-xs">
                        <div>
                            <span class="text-[10px] text-slate-400 block">NIK Murid:</span>
                            <span class="font-mono font-medium text-slate-800 text-[11px]">{{ $s->nik ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 block">Nama Ibu Kandung:</span>
                            <span class="font-medium text-slate-800 text-[11px] truncate block">{{ $s->nama_ibu ?: '-' }}</span>
                        </div>
                        <div class="col-span-2 pt-1.5 border-t border-slate-200/50">
                            <span class="text-[10px] text-slate-400 block mb-0.5">Status Identitas Dapodik:</span>
                            @if($s->nisn)
                                <span class="inline-flex items-center gap-1 text-[11px] font-mono font-bold text-emerald-800">
                                    <x-komponen.ikon nama="check" kelas="w-3.5 h-3.5 text-emerald-700" />
                                    NISN: {{ $s->nisn }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-800">
                                    <x-komponen.ikon nama="clock" kelas="w-3 h-3 text-amber-700" />
                                    Antrean Approval Murid Baru (Belum Ber-NISN)
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Informasi Rombel & Pindahan --}}
                    <div class="text-xs text-slate-600 flex items-center justify-between">
                        <span>Rombel: <strong class="text-slate-900">{{ $s->rombel ? $s->rombel->nama_rombel : ($s->diterima_di_kelompok ?: 'Belum Masuk Rombel') }}</strong></span>
                        @if($s->pindahan_dari_sekolah)
                            <span class="text-[10px] font-bold text-sky-800 bg-sky-50 px-2 py-0.5 rounded border border-sky-200">Pindahan</span>
                        @endif
                    </div>

                    {{-- Tombol Aksi Mobile Ergonomis (Target Sentuh Minimal 44x44px) --}}
                    <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                        <a href="{{ route('admin.pengajuan_dapodik.cetak_pengantar', $s->id) }}"
                           target="_blank"
                           class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-navy-800 bg-navy-50 hover:bg-navy-100 rounded-xl transition-colors min-h-[44px] border border-navy-100">
                            <x-komponen.ikon nama="printer" kelas="w-4 h-4 text-navy-800" />
                            <span>Cetak Pengantar</span>
                        </a>

                        @if($s->status_konfirmasi_dapodik !== 'terkonfirmasi')
                            <button type="button"
                                    @click="bukaModalKonfirmasi(
                                        '{{ route('admin.pengajuan_dapodik.konfirmasi', $s->id) }}',
                                        '{{ $s->nama_lengkap }}',
                                        '{{ $s->program_pendidikan }}'
                                    )"
                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors min-h-[44px] shadow-xs cursor-pointer">
                                <x-komponen.ikon nama="check-circle" kelas="w-4 h-4 text-white" />
                                <span>Sahkan</span>
                            </button>
                        @endif

                        <a href="{{ route('admin.buku_induk.tampil', $s->id) }}"
                           class="inline-flex items-center justify-center w-11 h-11 rounded-xl text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 transition-colors shrink-0"
                           title="Buka Buku Induk">
                            <x-komponen.ikon nama="eye" kelas="w-4 h-4" />
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500 text-xs">
                    Tidak ada data murid yang sesuai kriteria pencarian.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($daftarMurid->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $daftarMurid->links() }}
            </div>
        @endif
    </div>

    {{-- ============================================================ --}}
    {{-- MODAL PENGESAHAN KONFIRMASI SAH DAPODIK                      --}}
    {{-- ============================================================ --}}
    <x-komponen.ui.modal-operasional
        id="modal-konfirmasi-sah"
        judul="Konfirmasi Sah Dapodik"
        subjudul="Mengesahkan status verifikasi data murid di SP Dapodik pusat"
        ikon="check-badge"
        warnaIkon="emerald"
        lebar="lg">

        <form :action="konfirmasiAction" method="POST" class="space-y-4">
            @csrf

            {{-- Banner Informasi Murid --}}
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-100 text-xs">
                <div class="font-bold text-emerald-950">Murid: <span x-text="konfirmasiNamaMurid"></span></div>
                <div class="text-[11px] text-emerald-800 mt-0.5">Program: <span x-text="konfirmasiProgram"></span></div>
                <p class="text-[10px] text-emerald-700 mt-2">
                    Aksi ini mencatat bahwa data murid telah disahkan oleh Dinas Pendidikan Kota Bandung dan memperbarui status murid di Buku Induk menjadi sah.
                </p>
            </div>

            {{-- Nomor Surat / Kode Konfirmasi Dapodik --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Surat / Bukti Konfirmasi Dapodik <span class="text-rose-500">*</span></label>
                <input type="text"
                       name="nomor_konfirmasi_dapodik"
                       required
                       placeholder="Nomor bukti atau surat konfirmasi sah Dapodik..."
                       class="w-full text-xs font-mono rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
            </div>

            {{-- Tanggal Konfirmasi Sah --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Konfirmasi Sah <span class="text-rose-500">*</span></label>
                <input type="date"
                       name="tanggal_konfirmasi_sah"
                       value="{{ date('Y-m-d') }}"
                       required
                       class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
            </div>

            {{-- Catatan Verifikasi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Pengesahan</label>
                <textarea name="catatan_verifikasi"
                          rows="2"
                          placeholder="Catatan hasil verifikasi dan sinkronisasi Dapodik pusat..."
                          class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 p-2.5"></textarea>
            </div>

            {{-- Modal Footer --}}
            <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                <button type="button"
                        onclick="document.getElementById('modal-konfirmasi-sah').close()"
                        class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 text-xs font-bold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors cursor-pointer text-center flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                        class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                    Sahkan Dapodik
                </button>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

</div>
@endsection
