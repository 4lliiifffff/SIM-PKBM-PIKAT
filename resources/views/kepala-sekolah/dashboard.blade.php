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
                    Pantau kinerja menyeluruh operasional PKBM Pintar Berbakat, meliputi progress kesiapan 8 standar akreditasi, rekapitulasi data akademik murid, kearsipan dana BOSP, dan pembukuan keuangan lembaga.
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
            'judul'   => 'Murid Aktif',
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

    {{-- Pusat Pengesahan & Persetujuan Digital Kepala Sekolah (REC-07 Executive Approval Workflow) --}}
    <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h3 class="text-base font-bold text-ink-900 flex items-center gap-2">
                    <x-komponen.ikon nama="badge-check" kelas="w-5 h-5 text-navy-700" />
                    Pusat Pengesahan Digital Pimpinan
                </h3>
                <p class="text-xs text-muted-600 mt-1">
                    Verifikasi dan sahkan penerbitan e-Rapor murid, pencairan slip honorarium tutor, serta kompilasi bundel LPJ BOSP.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-800 border border-indigo-200">
                    {{ isset($raporMenungguPengesahan) ? $raporMenungguPengesahan->count() : 0 }} e-Rapor Menunggu
                </span>
                <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-900 border border-amber-200">
                    {{ isset($gajiMenungguPersetujuan) ? $gajiMenungguPersetujuan->count() : 0 }} Slip Gaji Draft
                </span>
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                    {{ isset($bospMenungguPengesahan) ? $bospMenungguPengesahan->count() : 0 }} LPJ BOSP
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Kolom 1: Pengesahan e-Rapor --}}
            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">Antrean Pengesahan e-Rapor</h4>
                    @if(isset($raporMenungguPengesahan) && $raporMenungguPengesahan->isNotEmpty())
                        <div class="space-y-2.5">
                            @foreach($raporMenungguPengesahan as $raporItem)
                                <div class="p-3 bg-white rounded-xl border border-slate-200 flex flex-col gap-2">
                                    <div>
                                        <span class="text-xs font-bold text-ink-900 block">{{ $raporItem->murid?->nama_lengkap ?? 'Murid' }}</span>
                                        <span class="text-[11px] text-muted-500">{{ $raporItem->rombel?->nama_rombel ?? '-' }} • {{ $raporItem->tahunAjaran?->nama_tahun ?? '-' }}</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                        <form action="{{ route('kepala_sekolah.persetujuan.rapor.sahkan', $raporItem->id) }}" method="POST" class="w-full sm:w-auto">
                                            @csrf
                                            <button type="submit" class="w-full sm:w-auto min-h-[44px] px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                                Sahkan Rapor
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted-500 py-4 text-center">Seluruh e-Rapor terbit telah disahkan.</p>
                    @endif
                </div>
            </div>

            {{-- Kolom 2: Persetujuan Slip Gaji Tutor --}}
            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">Persetujuan Honorarium Tutor</h4>
                    @if(isset($gajiMenungguPersetujuan) && $gajiMenungguPersetujuan->isNotEmpty())
                        <div class="space-y-2.5">
                            @foreach($gajiMenungguPersetujuan as $gajiItem)
                                <div class="p-3 bg-white rounded-xl border border-slate-200 flex flex-col gap-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-ink-900">{{ $gajiItem->tutor?->nama ?? 'Tutor' }}</span>
                                        <span class="text-xs font-mono font-bold text-emerald-700">Rp {{ number_format((float) $gajiItem->total_diterima, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="text-[11px] text-muted-500 font-mono">{{ $gajiItem->nomor_slip }}</span>
                                    <form action="{{ route('kepala_sekolah.persetujuan.penggajian.setujui', $gajiItem->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full min-h-[44px] px-3 py-2 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-xs font-bold transition">
                                            Setujui & Catat Kas
                                        </button>
                                    </form>
                                    <form action="{{ route('kepala_sekolah.persetujuan.penggajian.revisi', $gajiItem->id) }}" method="POST" class="w-full flex flex-col gap-1.5 pt-1 border-t border-slate-100">
                                        @csrf
                                        <input type="text"
                                               name="catatan_kepsek"
                                               required
                                               placeholder="Catatan koreksi / revisi untuk Admin..."
                                               class="w-full px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 bg-slate-50 text-slate-800">
                                        <button type="submit" class="w-full min-h-[44px] px-3 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 text-xs font-bold transition">
                                            Minta Revisi Slip
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted-500 py-4 text-center">Tidak ada draft slip gaji yang menunggu persetujuan.</p>
                    @endif
                </div>
            </div>

            {{-- Kolom 3: Pengesahan Bundel LPJ BOSP --}}
            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">Pengesahan Bundel LPJ BOSP</h4>
                    @if(isset($bospMenungguPengesahan) && $bospMenungguPengesahan->isNotEmpty())
                        <div class="space-y-2.5">
                            @foreach($bospMenungguPengesahan as $bospItem)
                                <div class="p-3 bg-white rounded-xl border border-slate-200 flex flex-col gap-2">
                                    <div>
                                        <span class="text-xs font-bold text-ink-900 block">{{ $bospItem->nama_bundel ?? ('LPJ BOSP ' . $bospItem->tahun_anggaran) }}</span>
                                        <span class="text-[11px] text-muted-500">Tahun {{ $bospItem->tahun_anggaran }} • {{ $bospItem->total_halaman }} Halaman</span>
                                    </div>
                                    <form action="{{ route('kepala_sekolah.persetujuan.bosp.sahkan', $bospItem->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full min-h-[44px] px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                            Sahkan LPJ BOSP
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted-500 py-4 text-center">Seluruh bundel LPJ BOSP telah disahkan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
