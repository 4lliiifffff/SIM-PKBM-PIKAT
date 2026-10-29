@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Siswa')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Siswa</span>
    </nav>
@endsection

@section('konten')
    {{-- Kartu Sambutan Siswa --}}
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 text-indigo-800 text-[11px] font-bold rounded-full mb-3 border border-indigo-200">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    Portal Informasi Akademik dan Kesiswaan SIMPIKAT
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}!
                </h2>
                <p class="text-muted-600 text-xs sm:text-sm leading-relaxed font-medium">
                    Ruang belajar dan informasi akademik resmi PKBM Pintar Berbakat. Anda dapat mengakses lembar e-Rapor capaian kompetensi, modul ajar digital, jadwal rombel, berkas persyaratan, serta kartu pelajar digital Anda.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 w-full lg:w-auto">
                <x-komponen.ui.tombol tautan="{{ route('murid.raport') }}" varian="primary" ukuran="md" ikon="document" kelas="w-full sm:w-auto justify-center">
                    Lihat e-Rapor
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.index') }}" varian="secondary" ukuran="md" ikon="book" kelas="w-full sm:w-auto justify-center">
                    Bahan Ajar
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('murid.kartu') }}" varian="secondary" ukuran="md" ikon="card" kelas="w-full sm:w-auto justify-center">
                    Kartu Pelajar
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    {{-- Detail Identitas Kesiswaan --}}
    @if($siswa)
        {{-- Banner Notifikasi Penyetaraan Kelas Dapodik Murid Pindahan --}}
        @if($siswa->is_pindahan)
            @if($siswa->is_pindahan_belum_dikonfirmasi)
                <div class="mb-6 p-5 sm:p-6 rounded-2xl bg-amber-50 border border-amber-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200 mt-0.5">
                            <x-komponen.ikon nama="information-circle" kelas="w-5 h-5" />
                        </div>
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xs sm:text-sm font-bold text-amber-900 uppercase tracking-wider">
                                    Informasi Penyetaraan Tingkat Kelas Dapodik
                                </h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-200 text-amber-800">
                                    Kelas {{ $siswa->tingkat_kelas }} (Belum Terverifikasi Dapodik)
                                </span>
                            </div>
                            <p class="text-xs text-amber-800 leading-relaxed">
                                Anda terdaftar aktif di <span class="font-bold text-amber-950">Kelas {{ $siswa->tingkat_kelas }}</span> (sesuai rombel) sebagai murid pindahan dari <span class="font-bold text-amber-950">{{ $siswa->pindahan_dari_sekolah }}</span>. Status mutasi Dapodik Anda sedang dalam proses verifikasi berkas surat mutasi dan transkrip rapor asal oleh staf Tata Usaha.
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 shadow-xs flex items-center gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 border border-emerald-200">
                        <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                    </div>
                    <div class="text-xs text-emerald-800 leading-relaxed">
                        <span class="font-bold text-emerald-950 uppercase tracking-wider block sm:inline">Mutasi Dapodik Sah:</span>
                        Penyetaraan mutasi dari {{ $siswa->pindahan_dari_sekolah }} telah disahkan resmi ke <span class="font-bold text-emerald-950">Kelas {{ $siswa->tingkat_kelas }}</span> (No. Surat: {{ $siswa->nomor_surat_konfirmasi_dapodik }}).
                    </div>
                </div>
            @endif
        @endif

        {{-- Grid Statistik Bento 4 Kolom Identitas Siswa --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nomor Register Abadi</span>
                <span class="text-base font-bold text-ink-900 font-mono block mt-1">{{ $siswa->nomor_register ?: '-' }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">Buku Induk Sah Kemendikbudristek</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">NISN / NIK</span>
                <span class="text-base font-bold text-ink-900 font-mono block mt-1">{{ $siswa->nisn ?: '-' }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">NIK: {{ $siswa->nik }}</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Program dan Tingkat</span>
                <span class="text-base font-bold text-ink-900 block mt-1">{{ $siswa->program_pendidikan }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">Kelas {{ $siswa->tingkat_kelas }} ({{ $siswa->label_kategori_masuk }})</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Status Berkas Kesiswaan</span>
                <div class="mt-1">
                    @if($siswa->is_dikunci)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                            Terkunci dan Sah
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            <x-komponen.ikon nama="unlock" kelas="w-3 h-3" />
                            Sedang Diverifikasi
                        </span>
                    @endif
                </div>
                <span class="text-[10px] text-muted-600 block mt-1">Status Murid: {{ ucfirst($siswa->status_siswa ?: 'Aktif') }}</span>
            </div>
        </div>

        {{-- Bento Grid Fitur Siswa (4 Kolom) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            {{-- Kartu 1: Rombel Aktif --}}
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                            <x-komponen.ikon nama="academic" kelas="w-6 h-6" />
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 bg-surface-muted text-muted-600 rounded-full border border-surface-border">
                            Rombel
                        </span>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-ink-900 mb-1">
                        {{ $rombelAktif ? $rombelAktif->nama_rombel : 'Belum Ditentukan' }}
                    </h3>
                    <p class="text-xs text-muted-600 mb-4 leading-relaxed">
                        @if($rombelAktif && $rombelAktif->waliTutor)
                            Wali Kelas: <span class="font-semibold text-ink-900">{{ $rombelAktif->waliTutor->nama }}</span>
                        @else
                            Wali kelas sedang diproses oleh tata usaha.
                        @endif
                    </p>
                </div>
                <div class="pt-4 border-t border-surface-border">
                    <a href="{{ route('murid.rombel') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-700 hover:underline">
                        Lihat Detail Rombel
                        <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>

            {{-- Kartu 2: Bahan Ajar --}}
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center">
                            <x-komponen.ikon nama="book" kelas="w-6 h-6" />
                        </div>
                        <span class="text-xs font-bold font-mono px-2.5 py-1 bg-amber-100 text-amber-800 rounded-full">
                            {{ $totalBahanAjar }} Modul
                        </span>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-ink-900 mb-1">
                        Bank Modul Belajar
                    </h3>
                    <p class="text-xs text-muted-600 mb-4 leading-relaxed">
                        Akses modul ajar resmi Kurikulum Merdeka, buku teks digital, dan panduan belajar dari tutor.
                    </p>
                </div>
                <div class="pt-4 border-t border-surface-border">
                    <a href="{{ route('murid.bahan_ajar.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-800 hover:underline">
                        Jelajahi Modul Belajar
                        <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>

            {{-- Kartu 3: e-Rapor & Capaian Belajar --}}
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center">
                            <x-komponen.ikon nama="chart" kelas="w-6 h-6" />
                        </div>
                        <span class="text-xs font-bold font-mono px-2.5 py-1 bg-sky-100 text-sky-800 rounded-full">
                            {{ $raporTerbaru ? 'Ada Rapor' : 'Belum Terbit' }}
                        </span>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-ink-900 mb-1">
                        Lembar e-Rapor
                    </h3>
                    <p class="text-xs text-muted-600 mb-4 leading-relaxed">
                        @if($raporTerbaru)
                            Rapor {{ $raporTerbaru->semester }} {{ $raporTerbaru->tahunAjaran->tahun ?? '' }} telah disahkan oleh lembaga.
                        @else
                            Lembar penilaian capaian kompetensi akan diterbitkan di akhir semester.
                        @endif
                    </p>
                </div>
                <div class="pt-4 border-t border-surface-border">
                    <a href="{{ route('murid.raport') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-800 hover:underline">
                        Buka Lembar Rapor
                        <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>

            {{-- Kartu 4: Kartu Pelajar Digital --}}
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                            <x-komponen.ikon nama="card" kelas="w-6 h-6" />
                        </div>
                        <span class="text-xs font-bold font-mono px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full">
                            ID Card
                        </span>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-ink-900 mb-1">
                        Kartu Pelajar Digital
                    </h3>
                    <p class="text-xs text-muted-600 mb-4 leading-relaxed">
                        Kartu identitas resmi format standar ID-1 dilengkapi barcode dan QR autentikasi kesiswaan.
                    </p>
                </div>
                <div class="pt-4 border-t border-surface-border">
                    <a href="{{ route('murid.kartu') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 hover:underline">
                        Lihat Kartu Digital
                        <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection
