@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Murid')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Murid</span>
    </nav>
@endsection

@section('konten')
    {{-- Kartu Sambutan Murid --}}
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="flex items-start gap-4 max-w-2xl">
                @if($murid && $murid->pasfoto_url)
                    <div class="w-16 h-20 rounded-2xl border border-surface-border overflow-hidden bg-surface-muted shrink-0 shadow-xs hidden sm:block">
                        <img src="{{ asset('storage/' . $murid->pasfoto_url) }}" alt="Pasfoto {{ $murid->nama_lengkap }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 text-indigo-800 text-[11px] font-bold rounded-full mb-3 border border-indigo-200">
                        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                        Portal Informasi Akademik Murid SIMPIKAT
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-ink-900 mb-2">
                        Selamat Datang, {{ Auth::user()->nama }}!
                    </h2>
                    <p class="text-muted-600 text-xs sm:text-sm leading-relaxed font-medium">
                        Ruang belajar dan informasi akademik resmi PKBM Pintar Berbakat. Anda dapat mengakses lembar e-Rapor capaian kompetensi, modul ajar digital, informasi rombel, berkas persyaratan, serta kartu pelajar digital Anda.
                    </p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 w-full lg:w-auto">
                <x-komponen.ui.tombol tautan="{{ route('murid.raport') }}" varian="primary" ukuran="md" ikon="document" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Lihat e-Rapor
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.index') }}" varian="secondary" ukuran="md" ikon="book" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Bahan Ajar
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('murid.kartu') }}" varian="secondary" ukuran="md" ikon="card" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Kartu Pelajar
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    @if(!$murid)
        {{-- Empty State bila Akun Belum Tertaut Buku Induk --}}
        <div class="bg-white rounded-3xl border border-surface-border p-10 text-center shadow-xs max-w-xl mx-auto">
            <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center mx-auto mb-4">
                <x-komponen.ikon nama="information-circle" kelas="w-8 h-8" />
            </div>
            <h3 class="text-lg font-bold text-ink-900 mb-2">Data Buku Induk Belum Terhubung</h3>
            <p class="text-xs sm:text-sm text-muted-600 leading-relaxed mb-6">
                Akun login Anda saat ini belum terhubung ke data Buku Induk Murid. Silakan hubungi Bagian Tata Usaha PKBM Pintar Berbakat untuk menyelesaikan penautan data kesiswaan Anda.
            </p>
            <x-komponen.ui.tombol tautan="{{ route('murid.profil.index') }}" varian="secondary" ukuran="md" ikon="user" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Buka Profil Akun
            </x-komponen.ui.tombol>
        </div>
    @else
        {{-- Banner Notifikasi Penyetaraan Kelas Dapodik Murid Pindahan --}}
        @if($murid->is_pindahan)
            @if($murid->is_pindahan_belum_dikonfirmasi)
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
                                    Kelas {{ $murid->tingkat_kelas }} (Belum Terverifikasi Dapodik)
                                </span>
                            </div>
                            <p class="text-xs text-amber-800 leading-relaxed">
                                Anda terdaftar aktif di <span class="font-bold text-amber-950">Kelas {{ $murid->tingkat_kelas }}</span> (sesuai rombel) sebagai murid pindahan dari <span class="font-bold text-amber-950">{{ $murid->pindahan_dari_sekolah }}</span>. Status mutasi Dapodik Anda sedang dalam proses verifikasi berkas surat mutasi dan transkrip rapor asal oleh staf Tata Usaha.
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
                        Penyetaraan mutasi dari {{ $murid->pindahan_dari_sekolah }} telah disahkan resmi ke <span class="font-bold text-emerald-950">Kelas {{ $murid->tingkat_kelas }}</span> (No. Surat: {{ $murid->nomor_surat_konfirmasi_dapodik }}).
                    </div>
                </div>
            @endif
        @endif

        {{-- Pemberitahuan Halus Status Tagihan Semester / SPP Jika Terdapat Tunggakan Jatuh Tempo --}}
        @if(($ringkasanTagihan['total_tunggakan_berjalan'] ?? 0) > 0)
            <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-200 shadow-xs flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 border border-amber-200">
                    <x-komponen.ikon nama="wallet" kelas="w-4 h-4" />
                </div>
                <div class="text-xs text-amber-900 leading-relaxed">
                    <span class="font-bold uppercase tracking-wider block sm:inline">Informasi Administrasi Pendidikan:</span>
                    Terdapat tunggakan jatuh tempo sebesar <strong class="font-mono">Rp {{ number_format((float) $ringkasanTagihan['total_tunggakan_berjalan'], 0, ',', '.') }}</strong>. Mohon koordinasikan penyelesaian pembayaran melalui Portal Orang Tua atau Tata Usaha sebelum batas angsuran terakhir agar akses belajar tetap aktif tanpa kendala.
                </div>
            </div>
        @endif

        {{-- Grid Statistik Bento 4 Kolom Identitas Murid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-6">
            <div class="bg-white rounded-2xl border border-surface-border p-4 sm:p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nomor Register Murid</span>
                <span class="text-sm sm:text-base font-bold text-ink-900 font-mono block mt-1 truncate">{{ $murid->nomor_register ?: '-' }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">NIS: {{ $murid->nomor_induk ?: '-' }}</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-4 sm:p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">NISN / NIK</span>
                <span class="text-sm sm:text-base font-bold text-ink-900 font-mono block mt-1 truncate">{{ $murid->nisn ?: '-' }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5 truncate">NIK: {{ $murid->nik ?: '-' }}</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-4 sm:p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Program &amp; Tingkat</span>
                <span class="text-sm sm:text-base font-bold text-ink-900 block mt-1">{{ \App\Models\Murid::normalisasiProgramDasar($murid->program_pendidikan) ?: '-' }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">Kelas {{ $murid->tingkat_kelas ?: '-' }} ({{ fase_kurikulum_merdeka($murid->tingkat_kelas) }})</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-4 sm:p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Status Buku Induk</span>
                <div class="mt-1">
                    @if($murid->is_dikunci)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                            Terkunci &amp; Sah
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            <x-komponen.ikon nama="unlock" kelas="w-3 h-3" />
                            Tahap Verifikasi
                        </span>
                    @endif
                </div>
                <span class="text-[10px] text-muted-600 block mt-1">Status Murid: {{ ucfirst($murid->status_murid ?? 'Aktif') }}</span>
            </div>
        </div>

        {{-- Ringkasan Metrik SSOT (Dokumen, Kehadiran, Modul, Administrasi Read-Only) --}}
        @php
            $totalWajib = count($statusDokumenWajib) ?: 4;
            $sisaTagihan = (float) ($ringkasanTagihan['total_belum_dibayar'] ?? 0);
            $totalKewajiban = (float) ($ringkasanTagihan['total_kewajiban'] ?? 0);
            $labelTagihan = $totalKewajiban <= 0
                ? 'Tidak Ada'
                : ($sisaTagihan <= 0 ? 'Lunas' : 'Rp ' . number_format($sisaTagihan, 0, ',', '.'));
            $subteksTagihan = $totalKewajiban <= 0
                ? 'Tidak ada tagihan aktif tercatat'
                : ($sisaTagihan <= 0
                    ? 'Seluruh tagihan aktif telah lunas'
                    : ($murid->wali
                        ? 'Pembayaran melalui Portal Orang Tua (' . $murid->wali->nama . ')'
                        : 'Koordinasi pembayaran melalui Tata Usaha PKBM'));
            $warnaTagihan = $totalKewajiban <= 0 ? 'slate' : ($sisaTagihan <= 0 ? 'emerald' : 'amber');
        @endphp
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-8">
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Berkas Wajib',
                'nilai'   => $jumlahDokumenWajibLengkap . ' / ' . $totalWajib,
                'subteks' => $totalDokumen . ' total berkas terunggah',
                'warna'   => $jumlahDokumenWajibLengkap >= $totalWajib ? 'emerald' : 'amber',
                'icon'    => 'archive',
            ])
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Tingkat Kehadiran',
                'nilai'   => $ringkasanKehadiran['persentase'] . '%',
                'subteks' => $ringkasanKehadiran['total_hari'] > 0
                    ? $ringkasanKehadiran['hadir'] . ' hadir dari ' . $ringkasanKehadiran['total_hari'] . ' hari efektif'
                    : 'Belum ada catatan presensi',
                'warna'   => $ringkasanKehadiran['total_hari'] === 0 ? 'slate' : ($ringkasanKehadiran['persentase'] >= 85 ? 'emerald' : ($ringkasanKehadiran['persentase'] >= 70 ? 'amber' : 'rose')),
                'icon'    => 'clipboard-check',
            ])
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Modul Tersedia',
                'nilai'   => number_format($totalBahanAjar, 0, ',', '.'),
                'subteks' => 'Bahan ajar rombel & materi umum',
                'warna'   => 'indigo',
                'icon'    => 'book',
            ])
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Status Administrasi',
                'nilai'   => $labelTagihan,
                'subteks' => $subteksTagihan,
                'warna'   => $warnaTagihan,
                'icon'    => 'wallet',
            ])
        </div>

        {{-- Bento Grid Fitur Murid (4 Kolom) --}}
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
                            Wali kelas sedang diproses oleh bagian tata usaha.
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

            {{-- Kartu 3: e-Rapor & Capaian Belajar (SSOT Status Pengesahan) --}}
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
                            <x-komponen.ikon nama="chart" kelas="w-6 h-6" />
                        </div>
                        @if($raporTerbaru)
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full border text-right {{ $raporTerbaru->badge_class_pengesahan }}">
                                {{ $raporTerbaru->label_pengesahan_kepsek }}
                            </span>
                        @else
                            <span class="text-xs font-bold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-full border border-slate-200">
                                Belum Ada Rapor
                            </span>
                        @endif
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-ink-900 mb-1">
                        Lembar e-Rapor
                    </h3>
                    <p class="text-xs text-muted-600 mb-4 leading-relaxed">
                        @if($raporTerbaru)
                            @php
                                $namaTa = $raporTerbaru->tahunAjaran?->nama ?? 'Tahun Ajaran Aktif';
                                $smtTa = ucfirst((string) ($raporTerbaru->tahunAjaran?->semester ?? ''));
                            @endphp
                            @if($raporTerbaru->boleh_cetak_resmi)
                                Rapor {{ $namaTa }}{{ $smtTa ? ' Semester ' . $smtTa : '' }} telah disahkan oleh Kepala Sekolah dan siap dicetak resmi.
                            @else
                                Rapor {{ $namaTa }}{{ $smtTa ? ' Semester ' . $smtTa : '' }} berstatus {{ strtolower($raporTerbaru->label_pengesahan_kepsek) }}.
                            @endif
                        @else
                            Lembar penilaian capaian kompetensi akan diterbitkan di akhir semester berjalan.
                        @endif
                    </p>
                </div>
                <div class="pt-4 border-t border-surface-border flex items-center justify-between gap-2">
                    <a href="{{ route('murid.raport') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-800 hover:underline">
                        Buka Lembar Rapor
                        <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                    </a>
                    @if($raporTerbaru && $raporTerbaru->boleh_cetak_resmi)
                        <a href="{{ route('murid.raport.cetak', $raporTerbaru->id) }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:underline">
                            <x-komponen.ikon nama="printer" kelas="w-3.5 h-3.5" />
                            Cetak A4
                        </a>
                    @endif
                </div>
            </div>

            {{-- Kartu 4: Berkas Persyaratan & Kartu Pelajar --}}
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                            <x-komponen.ikon nama="archive" kelas="w-6 h-6" />
                        </div>
                        <span class="text-xs font-bold font-mono px-2.5 py-1 rounded-full border {{ $jumlahDokumenWajibLengkap >= $totalWajib ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                            {{ $jumlahDokumenWajibLengkap }}/{{ $totalWajib }} Wajib
                        </span>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-ink-900 mb-1">
                        Berkas &amp; Kartu Digital
                    </h3>
                    <p class="text-xs text-muted-600 mb-4 leading-relaxed">
                        Kelola berkas persyaratan (KK, Akta, Pasfoto, Ijazah) serta unduh Kartu Pelajar Digital resmi Anda.
                    </p>
                </div>
                <div class="pt-4 border-t border-surface-border flex items-center justify-between gap-2">
                    <a href="{{ route('murid.dokumen.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 hover:underline">
                        Berkas Saya
                        <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                    </a>
                    <a href="{{ route('murid.kartu') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-navy-800 hover:underline">
                        <x-komponen.ikon nama="card" kelas="w-3.5 h-3.5" />
                        Kartu Pelajar
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection
