@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Eksekutif Kepala Sekolah')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Eksekutif Kepala Sekolah</span>
    </nav>
@endsection

@section('konten')
@php
    $totalAntrean = (int) ($badgePersetujuan['total'] ?? 0);
    $jumlahRaporMenunggu = (int) ($badgePersetujuan['rapor'] ?? 0);
    $jumlahGajiMenunggu = (int) ($badgePersetujuan['penggajian'] ?? 0);
    $jumlahBospMenunggu = (int) ($badgePersetujuan['bosp'] ?? 0);
    $saldoKasTunai = (float) ($ringkasanKeuangan['saldo_kas_tunai'] ?? 0);
    $saldoBank = (float) ($ringkasanKeuangan['saldo_bank'] ?? 0);
    $surplusDefisit = (float) ($ringkasanKeuangan['surplus_defisit'] ?? ($totalPenerimaan - $totalPengeluaran));
    $totalPiutangSpp = (float) ($ringkasanKeuangan['tagihan']['total_piutang'] ?? 0);
    $muridBelumRombel = (int) ($ringkasanMurid['murid_belum_rombel'] ?? 0);
    $pmbMenunggu = (int) ($ringkasanPmbDapodik['pmb_menunggu'] ?? 0);
    $dapodikMenunggu = (int) ($ringkasanPmbDapodik['dapodik_menunggu'] ?? 0);
    $uploadTerunggah = (int) ($statusAkreditasi['totalButirUploadTerunggah'] ?? 0);
    $uploadTotal = (int) ($statusAkreditasi['totalButirUpload'] ?? 40);
    $otomatisTerpenuhi = (int) ($statusAkreditasi['totalButirOtomatisTerpenuhi'] ?? 0);
    $otomatisTotal = (int) ($statusAkreditasi['totalButirOtomatis'] ?? 32);
@endphp

    {{-- Banner Sambutan Eksekutif Pimpinan PKBM --}}
    <div class="kartu-shell mb-6 sm:mb-8">
        <div class="kartu bg-white border border-surface-border p-5 sm:p-8 rounded-3xl shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-50 text-amber-900 text-[11px] font-bold rounded-full mb-3 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    <span>Panel Manajerial &amp; Otoritas Pengesahan Pimpinan</span>
                </div>
                <h2 class="text-2xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}
                </h2>
                <p class="text-muted-600 text-sm leading-relaxed max-w-2xl font-medium">
                    Pantau seluruh data operasional PKBM Pintar Berbakat berbasis sumber data tunggal (SSOT): kesiswaan Paket A, B, dan C, progres 72 butir akreditasi BAN-PDM, kas dan keuangan lembaga, serta pengesahan digital dokumen resmi.
                </p>
                <div class="flex flex-wrap items-center gap-2 mt-3 text-[11px] font-semibold text-slate-600">
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200">
                        Tahun Ajaran Aktif: <strong class="text-ink-900">{{ $tahunAjaranAktif?->nama ?? 'Belum Ditentukan' }}</strong>
                    </span>
                    @if($totalAntrean > 0)
                        <a href="{{ route('kepala_sekolah.persetujuan.index') }}" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 hover:bg-rose-100 transition-colors">
                            <strong>{{ $totalAntrean }} Dokumen</strong> Menunggu Pengesahan Pimpinan
                        </a>
                    @else
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200">
                            Seluruh Antrean Pengesahan Tuntas
                        </span>
                    @endif
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 w-full lg:w-auto">
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.index') }}" varian="primary" ukuran="md" ikon="badge-check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Pusat Persetujuan ({{ $totalAntrean }})
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.akreditasi.cetak_audit') }}" target="_blank" varian="secondary" ukuran="md" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Cetak Audit Akreditasi
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.keuangan.cetak_laporan') }}" target="_blank" varian="secondary" ukuran="md" ikon="wallet" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Cetak Laporan Keuangan
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    {{-- Grid KPI Eksekutif Utama (Identik SSOT dengan Admin) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-6 sm:mb-8">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Murid Aktif',
            'nilai'   => number_format($muridAktif, 0, ',', '.'),
            'subteks' => "Total {$totalMurid} murid ({$muridLulus} lulus)",
            'warna'   => 'sky',
            'icon'    => 'users',
            'url'     => route('kepala_sekolah.kesiswaan.index'),
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Tenaga Pendidik / Tutor',
            'nilai'   => number_format($totalTutor, 0, ',', '.'),
            'subteks' => "{$totalRombel} Rombel aktif | " . ($ringkasanPtk['tutor_s1_keatas'] ?? 0) . ' S1+',
            'warna'   => 'indigo',
            'icon'    => 'academic',
            'url'     => route('kepala_sekolah.akademik'),
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Kesiapan 8 Standar',
            'nilai'   => "{$persentaseAkreditasi}%",
            'subteks' => "{$butirTerpenuhi} dari {$totalButir} butir siap",
            'warna'   => 'emerald',
            'icon'    => 'badge-check',
            'url'     => route('kepala_sekolah.akreditasi'),
        ])

        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Saldo Kas & Bank Likuid',
            'nilai'   => 'Rp ' . number_format($saldoKas, 0, ',', '.'),
            'subteks' => 'Tunai Rp ' . number_format($saldoKasTunai, 0, ',', '.') . ' | Bank Rp ' . number_format($saldoBank, 0, ',', '.'),
            'warna'   => 'amber',
            'icon'    => 'wallet',
            'url'     => route('kepala_sekolah.keuangan'),
        ])
    </div>

    {{-- Pita Indikator Operasional Cepat (Kesiswaan, PMB, Dapodik, e-Rapor, Piutang) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-6 sm:mb-8">
        <a href="{{ route('kepala_sekolah.kesiswaan.index', ['tab' => 'pmb']) }}" class="p-3.5 bg-white border border-surface-border hover:border-slate-300 rounded-2xl transition-colors">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">PMB Menunggu</div>
            <div class="text-lg font-bold font-mono text-ink-900 mt-0.5">{{ $pmbMenunggu }}</div>
            <div class="text-[10px] text-slate-500 mt-0.5">Total {{ $ringkasanPmbDapodik['pmb_total'] ?? 0 }} pendaftar</div>
        </a>
        <a href="{{ route('kepala_sekolah.kesiswaan.index', ['tab' => 'dapodik']) }}" class="p-3.5 bg-white border border-surface-border hover:border-slate-300 rounded-2xl transition-colors">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Verifikasi Dapodik</div>
            <div class="text-lg font-bold font-mono {{ $dapodikMenunggu > 0 ? 'text-amber-700' : 'text-emerald-700' }} mt-0.5">{{ $dapodikMenunggu }}</div>
            <div class="text-[10px] text-slate-500 mt-0.5">Belum dikonfirmasi</div>
        </a>
        <a href="{{ route('kepala_sekolah.akademik') }}" class="p-3.5 bg-white border border-surface-border hover:border-slate-300 rounded-2xl transition-colors">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Belum Masuk Rombel</div>
            <div class="text-lg font-bold font-mono {{ $muridBelumRombel > 0 ? 'text-rose-700' : 'text-emerald-700' }} mt-0.5">{{ $muridBelumRombel }}</div>
            <div class="text-[10px] text-slate-500 mt-0.5">Murid aktif tanpa rombel</div>
        </a>
        <a href="{{ route('kepala_sekolah.akademik', ['tab' => 'rapor']) }}" class="p-3.5 bg-white border border-surface-border hover:border-slate-300 rounded-2xl transition-colors">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">e-Rapor Disahkan</div>
            <div class="text-lg font-bold font-mono text-emerald-700 mt-0.5">{{ $ringkasanRapor['disahkan'] ?? 0 }}<span class="text-xs text-slate-400 font-normal">/{{ $ringkasanRapor['total'] ?? 0 }}</span></div>
            <div class="text-[10px] text-slate-500 mt-0.5">{{ $ringkasanRapor['menunggu_kepsek'] ?? 0 }} menunggu kepsek</div>
        </a>
        <a href="{{ route('kepala_sekolah.keuangan', ['tab' => 'tagihan']) }}" class="p-3.5 bg-white border border-surface-border hover:border-slate-300 rounded-2xl transition-colors col-span-2 sm:col-span-1">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Piutang Tagihan SPP</div>
            <div class="text-base sm:text-lg font-bold font-mono text-ink-900 mt-0.5 truncate">Rp {{ number_format($totalPiutangSpp, 0, ',', '.') }}</div>
            <div class="text-[10px] text-slate-500 mt-0.5">{{ $ringkasanKeuangan['tagihan']['belum_lunas'] ?? 0 }} tagihan belum lunas</div>
        </a>
    </div>

    {{-- Konten 2 Kolom: Ringkasan Akreditasi 8 Standar & Keuangan / Bundel BOSP --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6 sm:mb-8">
        {{-- Kartu Progres Kesiapan Akreditasi BAN-PDM --}}
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h3 class="text-base font-bold text-ink-900 flex items-center gap-2">
                        <x-komponen.ikon nama="chart" kelas="w-5 h-5 text-gold-600" />
                        <span>Kesiapan 8 Standar Akreditasi</span>
                    </h3>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $persentaseAkreditasi >= 80 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $persentaseAkreditasi }}% Terpenuhi
                    </span>
                </div>
                <p class="text-xs text-muted-600 mb-4 font-medium">
                    Status kepatuhan digital 72 butir instrumen BAN-PDM (terdiri dari {{ $uploadTotal }} butir upload berkas fisik dan {{ $otomatisTotal }} butir otomatis data sistem).
                </p>

                <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden mb-4">
                    <div class="h-full rounded-full transition-all duration-500 {{ $persentaseAkreditasi >= 75 ? 'bg-emerald-500' : 'bg-amber-500' }}" style="width: {{ $persentaseAkreditasi }}%"></div>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs mb-4">
                    <div class="p-3 bg-sky-50/70 rounded-xl border border-sky-200/80">
                        <span class="text-sky-800 block font-semibold">Upload Bukti Fisik</span>
                        <span class="text-base font-bold text-ink-900 font-mono mt-0.5 block">{{ $uploadTerunggah }} / {{ $uploadTotal }} Berkas</span>
                    </div>
                    <div class="p-3 bg-emerald-50/70 rounded-xl border border-emerald-200/80">
                        <span class="text-emerald-800 block font-semibold">Otomatis Data Sistem</span>
                        <span class="text-base font-bold text-ink-900 font-mono mt-0.5 block">{{ $otomatisTerpenuhi }} / {{ $otomatisTotal }} Butir</span>
                    </div>
                </div>

                {{-- Ringkasan Mini 8 Standar --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                    @foreach($progressStandar as $noSt => $st)
                        <div class="p-2 rounded-xl bg-slate-50 border border-slate-200 text-center">
                            <div class="text-[10px] font-bold text-slate-500">Std {{ $noSt }}</div>
                            <div class="text-xs font-mono font-bold {{ $st['persen'] >= 75 ? 'text-emerald-700' : ($st['persen'] >= 40 ? 'text-amber-700' : 'text-rose-700') }}">
                                {{ $st['persen'] }}%
                            </div>
                            <div class="text-[10px] text-slate-500 font-mono">{{ $st['terpenuhi'] }}/{{ $st['total'] }}</div>
                        </div>
                    @endforeach
                </div>

                @if(count($butirBelumLengkap) > 0)
                    <div class="p-3 bg-rose-50/70 border border-rose-200 rounded-xl text-xs text-rose-800 mb-2">
                        <div class="font-bold flex items-center gap-1.5 mb-1">
                            <x-komponen.ikon nama="alert" kelas="w-3.5 h-3.5 text-rose-600" />
                            <span>Prioritas Pemantauan ({{ count($butirBelumLengkap) }} butir belum lengkap):</span>
                        </div>
                        <ul class="space-y-0.5 text-[11px] list-disc list-inside">
                            @foreach(array_slice($butirBelumLengkap, 0, 3) as $itemB)
                                <li><strong>Butir {{ $itemB['butir'] }}:</strong> {{ $itemB['judul'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="pt-4 mt-4 border-t border-surface-border flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <a href="{{ route('kepala_sekolah.akreditasi') }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-900 inline-flex items-center gap-1.5 min-h-[36px]">
                    <span>Lihat Rincian 72 Butir Akreditasi</span>
                    <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4" />
                </a>
                <a href="{{ route('kepala_sekolah.akreditasi.cetak_audit') }}" target="_blank" class="text-xs font-bold text-slate-700 hover:text-black inline-flex items-center gap-1.5 min-h-[36px]">
                    <x-komponen.ikon nama="printer" kelas="w-3.5 h-3.5" />
                    <span>Cetak Gap Analysis A4</span>
                </a>
            </div>
        </div>

        {{-- Kartu Keuangan & Kearsipan Bundel LPJ BOSP --}}
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h3 class="text-base font-bold text-ink-900 flex items-center gap-2">
                        <x-komponen.ikon nama="bosp" kelas="w-5 h-5 text-emerald-600" />
                        <span>Ringkasan Keuangan &amp; LPJ BOSP</span>
                    </h3>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                        {{ $bundelBosp->count() }} Bundel LPJ
                    </span>
                </div>

                {{-- 3 Metrik Akuntansi COA --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs mb-4">
                    <div class="p-3 bg-emerald-50/60 border border-emerald-200/80 rounded-xl">
                        <span class="text-[10px] font-bold uppercase text-emerald-800 block">Pendapatan (COA)</span>
                        <span class="text-sm font-bold font-mono text-emerald-900 mt-0.5 block">Rp {{ number_format($totalPenerimaan, 0, ',', '.') }}</span>
                    </div>
                    <div class="p-3 bg-rose-50/60 border border-rose-200/80 rounded-xl">
                        <span class="text-[10px] font-bold uppercase text-rose-800 block">Beban (COA)</span>
                        <span class="text-sm font-bold font-mono text-rose-900 mt-0.5 block">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
                    </div>
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                        <span class="text-[10px] font-bold uppercase text-slate-600 block">Surplus / Defisit</span>
                        <span class="text-sm font-bold font-mono {{ $surplusDefisit >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mt-0.5 block">
                            Rp {{ number_format($surplusDefisit, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Bundel LPJ BOSP Tahunan Terbaru</h4>
                @if($bundelBosp->isNotEmpty())
                    <div class="space-y-2.5 mb-4">
                        @foreach($bundelBosp as $bundel)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <div class="min-w-0">
                                    <span class="text-xs font-bold text-ink-900 block truncate">{{ $bundel->nama_bundel ?: ('LPJ BOSP Tahun ' . $bundel->tahun_anggaran) }}</span>
                                    <span class="text-[11px] text-muted-500 font-mono">
                                        Tahun {{ $bundel->tahun_anggaran }} | {{ $bundel->total_halaman }} Hal | {{ $bundel->ukuran_formatted }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $bundel->badge_class_pengesahan }}">
                                        {{ $bundel->label_pengesahan_kepsek }}
                                    </span>
                                    @if(!empty($bundel->file_bundel_pdf_path))
                                        <a href="{{ $bundel->url_download }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-slate-400 text-[11px] font-bold text-slate-700">
                                            <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                            <span>PDF</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-6 text-center bg-slate-50 rounded-2xl border border-dashed border-slate-200 mb-4">
                        <p class="text-xs text-muted-500">Belum ada kompilasi bundel LPJ BOSP yang diterbitkan.</p>
                    </div>
                @endif
            </div>

            <div class="pt-4 mt-4 border-t border-surface-border flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <a href="{{ route('kepala_sekolah.keuangan') }}" class="text-xs font-bold text-indigo-700 hover:text-indigo-900 inline-flex items-center gap-1.5 min-h-[36px]">
                    <span>Buka Laporan Keuangan Lengkap</span>
                    <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4" />
                </a>
                <a href="{{ route('kepala_sekolah.keuangan', ['tab' => 'bosp']) }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 inline-flex items-center gap-1.5 min-h-[36px]">
                    <span>Kelola Pengesahan BOSP</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Pusat Pengesahan & Persetujuan Digital Pimpinan (Ringkasan Cepat + Pratinjau + Revisi) --}}
    <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h3 class="text-base font-bold text-ink-900 flex items-center gap-2">
                    <x-komponen.ikon nama="badge-check" kelas="w-5 h-5 text-navy-700" />
                    <span>Antrean Pengesahan Digital Pimpinan</span>
                </h3>
                <p class="text-xs text-muted-600 mt-1">
                    Pratinjau isi dokumen secara lengkap sebelum memberikan pengesahan resmi atau mengirim catatan revisi ke Admin dan Wali Kelas.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full sm:w-auto">
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.index') }}" varian="secondary" ukuran="sm" ikon="arrow-right" posisiIkon="kanan" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Buka Pusat Persetujuan Lengkap
                </x-komponen.ui.tombol>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            {{-- Kolom 1: Pengesahan e-Rapor --}}
            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Pengesahan e-Rapor</h4>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                            {{ $jumlahRaporMenunggu }} Antrean
                        </span>
                    </div>
                    @if($raporMenungguPengesahan->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($raporMenungguPengesahan->take(4) as $raporItem)
                                <div class="p-3 bg-white rounded-xl border border-slate-200 flex flex-col gap-2.5">
                                    <div>
                                        <span class="text-xs font-bold text-ink-900 block">{{ $raporItem->murid?->nama_lengkap ?? 'Murid' }}</span>
                                        <span class="text-[11px] text-muted-500">
                                            {{ $raporItem->rombel?->nama_rombel ?? '-' }} | {{ $raporItem->tahunAjaran?->nama ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <a href="{{ route('kepala_sekolah.persetujuan.rapor.pratinjau', $raporItem->id) }}"
                                           class="w-full sm:w-auto flex-1 inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                                            <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                            <span>Pratinjau</span>
                                        </a>
                                        <form action="{{ route('kepala_sekolah.persetujuan.rapor.sahkan', $raporItem->id) }}" method="POST" class="w-full sm:w-auto flex-1">
                                            @csrf
                                            <button type="submit" class="w-full min-h-[44px] px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                                Sahkan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted-500 py-6 text-center">Seluruh e-Rapor terbit telah disahkan.</p>
                    @endif
                </div>
                @if($jumlahRaporMenunggu > 4)
                    <a href="{{ route('kepala_sekolah.persetujuan.index', ['tab' => 'rapor']) }}" class="mt-3 text-center text-xs font-bold text-indigo-700 hover:text-indigo-900 block py-2">
                        Lihat semua {{ $jumlahRaporMenunggu }} e-Rapor &rarr;
                    </a>
                @endif
            </div>

            {{-- Kolom 2: Persetujuan Slip Gaji Tutor --}}
            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Honorarium Tutor</h4>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-900 border border-amber-200">
                            {{ $jumlahGajiMenunggu }} Antrean
                        </span>
                    </div>
                    @if($gajiMenungguPersetujuan->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($gajiMenungguPersetujuan->take(4) as $gajiItem)
                                <div class="p-3 bg-white rounded-xl border border-slate-200 flex flex-col gap-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-ink-900 truncate">{{ $gajiItem->tutor?->nama ?? 'Tutor' }}</span>
                                        <span class="text-xs font-mono font-bold text-emerald-700 shrink-0">Rp {{ number_format((float) $gajiItem->total_diterima, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="text-[11px] text-muted-500 font-mono">{{ $gajiItem->nomor_slip }} | {{ $gajiItem->nama_periode }}</span>
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <a href="{{ route('kepala_sekolah.persetujuan.penggajian.pratinjau', $gajiItem->id) }}" target="_blank"
                                           class="w-full sm:w-auto flex-1 inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                                            <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                            <span>Slip</span>
                                        </a>
                                        <form action="{{ route('kepala_sekolah.persetujuan.penggajian.setujui', $gajiItem->id) }}" method="POST" class="w-full sm:w-auto flex-1">
                                            @csrf
                                            <button type="submit" class="w-full min-h-[44px] px-3 py-2 rounded-xl bg-slate-900 hover:bg-black text-white text-xs font-bold transition">
                                                Setujui
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted-500 py-6 text-center">Tidak ada draf slip gaji yang menunggu persetujuan.</p>
                    @endif
                </div>
                @if($jumlahGajiMenunggu > 0)
                    <a href="{{ route('kepala_sekolah.persetujuan.index', ['tab' => 'penggajian']) }}" class="mt-3 text-center text-xs font-bold text-indigo-700 hover:text-indigo-900 block py-2">
                        Buka tab persetujuan &amp; revisi gaji &rarr;
                    </a>
                @endif
            </div>

            {{-- Kolom 3: Pengesahan Bundel LPJ BOSP --}}
            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/50 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Bundel LPJ BOSP</h4>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            {{ $jumlahBospMenunggu }} Antrean
                        </span>
                    </div>
                    @if($bospMenungguPengesahan->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($bospMenungguPengesahan->take(4) as $bospItem)
                                <div class="p-3 bg-white rounded-xl border border-slate-200 flex flex-col gap-2.5">
                                    <div>
                                        <span class="text-xs font-bold text-ink-900 block">{{ $bospItem->nama_bundel ?: ('LPJ BOSP ' . $bospItem->tahun_anggaran) }}</span>
                                        <span class="text-[11px] text-muted-500 font-mono">
                                            Tahun {{ $bospItem->tahun_anggaran }} | {{ $bospItem->total_halaman }} Hal | {{ $bospItem->ukuran_formatted }}
                                        </span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        @if(!empty($bospItem->file_bundel_pdf_path))
                                            <a href="{{ $bospItem->url_download }}" target="_blank"
                                               class="w-full sm:w-auto flex-1 inline-flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                                                <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                                <span>Pratinjau</span>
                                            </a>
                                        @endif
                                        <form action="{{ route('kepala_sekolah.persetujuan.bosp.sahkan', $bospItem->id) }}" method="POST" class="w-full sm:w-auto flex-1">
                                            @csrf
                                            <button type="submit" class="w-full min-h-[44px] px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                                Sahkan LPJ
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-muted-500 py-6 text-center">Seluruh bundel LPJ BOSP telah disahkan.</p>
                    @endif
                </div>
                @if($jumlahBospMenunggu > 0)
                    <a href="{{ route('kepala_sekolah.persetujuan.index', ['tab' => 'bosp']) }}" class="mt-3 text-center text-xs font-bold text-indigo-700 hover:text-indigo-900 block py-2">
                        Buka tab pengesahan &amp; revisi BOSP &rarr;
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
