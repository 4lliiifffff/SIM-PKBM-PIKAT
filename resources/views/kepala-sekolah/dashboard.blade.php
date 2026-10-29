@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Eksekutif Kepala Sekolah')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Eksekutif Kepala Sekolah</span>
    </nav>
@endsection

@section('konten')
    {{-- Banner Sambutan Pimpinan PKBM --}}
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-50 text-amber-900 text-[11px] font-bold rounded-full mb-3 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    Panel Manajerial & Eksekutif Pimpinan Lembaga
                </div>
                <h2 class="text-2xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}
                </h2>
                <p class="text-muted-600 text-sm leading-relaxed max-w-2xl font-medium">
                    Pantau kinerja menyeluruh operasional PKBM Pintar Berbakat, meliputi progress kesiapan 8 standar akreditasi, rekapitulasi data akademik warga belajar, kearsipan dana BOSP, dan pembukuan keuangan lembaga.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 w-full md:w-auto">
                <a href="{{ route('admin.akreditasi.cetak_audit') }}" target="_blank"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-black text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-xs transition-all w-full sm:w-auto">
                    <x-komponen.ikon nama="printer" kelas="w-4 h-4 text-emerald-400" />
                    <span>Cetak Audit Kesiapan</span>
                </a>
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.akreditasi') }}" varian="primary" ukuran="md" ikon="chart" kelas="w-full sm:w-auto justify-center">
                    Kesiapan Akreditasi
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.keuangan') }}" varian="secondary" ukuran="md" ikon="wallet" kelas="w-full sm:w-auto justify-center">
                    Laporan Keuangan
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    {{-- Grid Statistik Utama (Mobile-First 2 Col -> 4 Col) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Warga Belajar Aktif',
            'nilai'   => $muridAktif,
            'subteks' => "Dari total {$totalMurid} terdaftar",
            'warna'   => 'sky',
            'icon'    => 'users',
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Tenaga Pendidik / Tutor',
            'nilai'   => $totalTutor,
            'subteks' => "{$totalRombel} Rombongan Belajar",
            'warna'   => 'indigo',
            'icon'    => 'academic',
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Kesiapan 8 Standar',
            'nilai'   => "{$persentaseAkreditasi}%",
            'subteks' => "{$butirTerpenuhi} dari 72 butir siap",
            'warna'   => 'emerald',
            'icon'    => 'badge-check',
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Kas Lembaga Berjalan',
            'nilai'   => 'Rp ' . number_format($saldoKas, 0, ',', '.'),
            'subteks' => 'Total Kas & Bank',
            'warna'   => 'amber',
            'icon'    => 'wallet',
        ])
    </div>

    {{-- Konten 2 Kolom: Ringkasan Akreditasi & Keuangan / BOSP --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Kartu Progres Kesiapan Akreditasi BAN-PDM --}}
        <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-ink-900 flex items-center gap-2">
                        <x-komponen.ikon nama="chart" kelas="w-5 h-5 text-gold-600" />
                        Kesiapan 8 Standar Akreditasi
                    </h3>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $persentaseAkreditasi >= 80 ? 'bg-emerald-100 text-emerald-800' : 'bg-gold-100 text-gold-800' }}">
                        {{ $persentaseAkreditasi }}% Terpenuhi
                    </span>
                </div>
                <p class="text-xs text-muted-600 mb-4 font-medium">
                    Status kepatuhan digital 72 butir instrumen BAN-PDM yang terintegrasi langsung dengan data operasional harian PKBM.
                </p>

                {{-- Progress Bar --}}
                <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden mb-5">
                    <div class="h-full rounded-full transition-all duration-500 {{ $persentaseAkreditasi >= 75 ? 'bg-emerald-500' : 'bg-amber-500' }}" style="width: {{ $persentaseAkreditasi }}%"></div>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs mb-4">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-muted-500 block font-semibold">Butir Terpenuhi</span>
                        <span class="text-lg font-bold text-ink-900 font-mono mt-1 text-emerald-700">{{ $butirTerpenuhi }} Butir</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-muted-500 block font-semibold">Butir Belum Lengkap</span>
                        <span class="text-lg font-bold font-mono mt-1 {{ count($butirBelumLengkap) > 0 ? 'text-rose-700' : 'text-slate-900' }}">
                            {{ count($butirBelumLengkap) }} Butir
                        </span>
                    </div>
                </div>

                @if(count($butirBelumLengkap) > 0)
                    <div class="p-3 bg-rose-50/70 border border-rose-200 rounded-xl text-xs text-rose-800 mb-2">
                        <div class="font-bold flex items-center gap-1.5 mb-1">
                            <x-komponen.ikon nama="information-circle" kelas="w-3.5 h-3.5 text-rose-600" />
                            <span>Perlu Pemantauan Pimpinan:</span>
                        </div>
                        <ul class="space-y-0.5 text-[11px] list-disc list-inside">
                            @foreach(array_slice($butirBelumLengkap, 0, 3) as $itemB)
                                <li><strong>Butir {{ $itemB['butir'] }}:</strong> {{ $itemB['judul'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-surface-border flex items-center justify-between">
                <a href="{{ route('kepala_sekolah.akreditasi') }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-900 flex items-center gap-1.5">
                    Lihat Rincian Akreditasi
                    <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4" />
                </a>
                <a href="{{ route('admin.akreditasi.cetak_audit') }}" target="_blank" class="text-xs font-bold text-slate-700 hover:text-black flex items-center gap-1">
                    <x-komponen.ikon nama="printer" kelas="w-3.5 h-3.5" />
                    <span>Cetak Gap Analysis</span>
                </a>
            </div>
        </div>

        {{-- Kartu Kearsipan Bundel LPJ & Keuangan --}}
        <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-ink-900 flex items-center gap-2">
                        <x-komponen.ikon nama="bosp" kelas="w-5 h-5 text-emerald-600" />
                        Kearsipan & Bundel LPJ Resmi
                    </h3>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                        {{ $bundelBosp->count() }} Bundel Terbit
                    </span>
                </div>
                <p class="text-xs text-muted-600 mb-4 font-medium">
                    Kompilasi dokumen pertanggungjawaban LPJ kesetaraan berformat PDF lengkap ber-cover standar A4.
                </p>

                @if($bundelBosp->isNotEmpty())
                    <div class="space-y-2.5 mb-4">
                        @foreach($bundelBosp as $bundel)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <div>
                                    <span class="text-xs font-bold text-ink-900 block">LPJ Tahun {{ $bundel->tahun_anggaran }}</span>
                                    <span class="text-[11px] text-muted-500">{{ $bundel->total_halaman }} Halaman - {{ number_format($bundel->ukuran_file_bytes / 1024, 0) }} KB</span>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-1 rounded bg-emerald-100 text-emerald-700">Siap Cetak</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-6 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200 mb-4">
                        <p class="text-xs text-muted-500">Belum ada kompilasi bundel LPJ yang diterbitkan.</p>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-surface-border">
                <a href="{{ route('kepala_sekolah.keuangan') }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-900 flex items-center gap-1.5">
                    Buka Laporan Keuangan & LPJ
                    <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4" />
                </a>
            </div>
        </div>
    </div>
@endsection
