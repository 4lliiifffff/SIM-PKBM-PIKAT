@extends('layouts.admin')

@section('judul_halaman', 'Laporan Keuangan, Tagihan, Penggajian & BOSP')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Laporan Keuangan &amp; LPJ</span>
    </nav>
@endsection

@section('konten')
@php
    $saldoKasBank = (float) ($ringkasanKeuangan['saldo_kas_bank'] ?? 0);
    $saldoKasTunai = (float) ($ringkasanKeuangan['saldo_kas_tunai'] ?? 0);
    $saldoBank = (float) ($ringkasanKeuangan['saldo_bank'] ?? 0);
    $totalPendapatan = (float) ($ringkasanKeuangan['total_pendapatan'] ?? 0);
    $totalBeban = (float) ($ringkasanKeuangan['total_beban'] ?? 0);
    $surplusDefisit = (float) ($ringkasanKeuangan['surplus_defisit'] ?? 0);
    $totalPiutang = (float) ($ringkasanKeuangan['tagihan']['total_piutang'] ?? 0);

    $tahunSekarang = (int) date('Y');
    $opsiTahun = [];
    for ($t = $tahunSekarang + 1; $t >= $tahunSekarang - 4; $t--) {
        $opsiTahun[(string) $t] = "Tahun {$t}";
    }

    $opsiBulan = [
        '' => 'Semua Bulan (Tahunan)',
        '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
        '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
        '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];
@endphp

    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-ink-900">Laporan Keuangan Terpadu &amp; LPJ BOSP</h1>
            <p class="text-xs text-muted-600 mt-1">
                Sumber data tunggal (SSOT) keuangan lembaga: Kas Harian, COA dan Jurnal Umum, Tagihan SPP Murid, Honorarium Tutor, dan Bundel LPJ BOSP.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.keuangan.ekspor_excel', array_filter(['tahun' => $tahun, 'bulan' => $bulan, 'mode' => $bulan ? 'bulan' : 'tahun', 'jenis' => 'bku'])) }}" varian="emerald" ukuran="sm" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Ekspor Excel (.xlsx)
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.keuangan.cetak_laporan', array_filter(['tahun' => $tahun, 'bulan' => $bulan, 'mode' => $bulan ? 'bulan' : 'tahun', 'jenis' => 'bku'])) }}" target="_blank" varian="primary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Cetak BKU (A4)
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.keuangan.cetak_laporan', ['tahun' => $tahun, 'mode' => 'tahun', 'jenis' => 'laba_rugi']) }}" target="_blank" varian="secondary" ukuran="sm" ikon="document" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Cetak Surplus / Defisit
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Filter Periode Tahun & Bulan --}}
    <form action="{{ route('kepala_sekolah.keuangan') }}" method="GET" class="bg-white border border-surface-border rounded-2xl p-4 mb-6 shadow-xs">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="tahun"
                    label="Tahun Anggaran"
                    :opsi="$opsiTahun"
                    :value="(string) $tahun"
                    placeholder="Pilih Tahun"
                />
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="bulan"
                    label="Periode Bulan"
                    :opsi="$opsiBulan"
                    :value="$bulan ? (string) $bulan : ''"
                    placeholder="Semua Bulan"
                />
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="filter" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terapkan Periode
                </x-komponen.ui.tombol>
                @if($bulan)
                    <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.keuangan', ['tab' => $tab, 'tahun' => $tahun]) }}" varian="secondary" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Tahunan
                    </x-komponen.ui.tombol>
                @endif
            </div>
        </div>
    </form>

    {{-- 4 KPI SSOT Keuangan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-6">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Saldo Kas & Bank Likuid',
            'nilai'   => 'Rp ' . number_format($saldoKasBank, 0, ',', '.'),
            'subteks' => 'Tunai Rp ' . number_format($saldoKasTunai, 0, ',', '.') . ' | Bank Rp ' . number_format($saldoBank, 0, ',', '.'),
            'warna'   => 'amber',
            'icon'    => 'wallet',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Pendapatan (COA)',
            'nilai'   => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
            'subteks' => 'Kas harian masuk: Rp ' . number_format((float) ($ringkasanKeuangan['kas_harian_masuk'] ?? 0), 0, ',', '.'),
            'warna'   => 'emerald',
            'icon'    => 'cash',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Beban (COA)',
            'nilai'   => 'Rp ' . number_format($totalBeban, 0, ',', '.'),
            'subteks' => 'Surplus/Defisit: Rp ' . number_format($surplusDefisit, 0, ',', '.'),
            'warna'   => $surplusDefisit >= 0 ? 'indigo' : 'rose',
            'icon'    => 'chart',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Piutang Tagihan SPP',
            'nilai'   => 'Rp ' . number_format($totalPiutang, 0, ',', '.'),
            'subteks' => ($ringkasanKeuangan['tagihan']['belum_lunas'] ?? 0) . ' belum lunas | ' . ($ringkasanKeuangan['tagihan']['murid_ditangguhkan'] ?? 0) . ' murid ditangguhkan',
            'warna'   => ($ringkasanKeuangan['tagihan']['murid_ditangguhkan'] ?? 0) > 0 ? 'rose' : 'sky',
            'icon'    => 'document',
        ])
    </div>

    {{-- Posisi Saldo per Sumber Dana (Kas Kecil, Kas Besar, Bank BNI, Bank BJB) --}}
    @if(!empty($ringkasanKeuangan['ringkasan_kantong']['daftar']))
        <div class="bg-white border border-surface-border rounded-2xl p-4 sm:p-5 mb-6 shadow-xs space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-xs sm:text-sm font-bold text-ink-900">Posisi Saldo per Sumber Dana (Kas Kecil, Kas Besar &amp; Rekening Bank)</h2>
                <span class="text-[11px] font-mono font-bold text-slate-600">Total: Rp {{ number_format((float) ($ringkasanKeuangan['ringkasan_kantong']['grand_total']['saldo_akhir'] ?? 0), 0, ',', '.') }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($ringkasanKeuangan['ringkasan_kantong']['daftar'] as $ktg)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded {{ $ktg['kelompok'] === 'bank' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ $ktg['label_ringkas'] }}
                            </span>
                            <span class="text-[10px] font-mono text-slate-400">COA {{ $ktg['kode_akun'] }}</span>
                        </div>
                        <div class="text-xs font-bold text-slate-900 truncate">{{ $ktg['nama'] }}</div>
                        <div class="text-base font-black font-mono text-slate-900">Rp {{ number_format((float) $ktg['saldo_akhir'], 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(($ringkasanKeuangan['murid_ditangguhkan_tagihan'] ?? 0) > 0 || ($ringkasanKeuangan['tagihan_menunggu_verifikasi'] ?? 0) > 0)
        <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-amber-950">
            <div class="flex items-start gap-2.5">
                <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
                <div>
                    <div class="font-bold">Pantauan Status Tagihan Semester &amp; Akses Murid (SSOT)</div>
                    <p class="text-amber-900 mt-0.5">
                        Saat ini terdapat <strong>{{ $ringkasanKeuangan['murid_ditangguhkan_tagihan'] ?? 0 }} murid ditangguhkan</strong> akibat tunggakan 1 semester penuh, dan <strong>{{ $ringkasanKeuangan['tagihan_menunggu_verifikasi'] ?? 0 }} bukti transfer</strong> menunggu konfirmasi Tata Usaha.
                    </p>
                </div>
            </div>
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.keuangan', array_filter(['tab' => 'tagihan', 'tahun' => $tahun, 'bulan' => $bulan])) }}" varian="secondary" ukuran="xs" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[40px] shrink-0">
                Lihat Rincian Tagihan
            </x-komponen.ui.tombol>
        </div>
    @endif

    {{-- Navigasi 5 Tab Keuangan --}}
    <div class="bg-white border border-surface-border rounded-2xl p-2 mb-6 shadow-xs flex flex-wrap gap-1.5">
        @php
            $tabKeu = [
                'kas_harian' => ['label' => 'Kas Harian', 'ikon' => 'cash'],
                'coa_jurnal' => ['label' => 'COA & Jurnal', 'ikon' => 'wallet'],
                'tagihan'    => ['label' => 'Tagihan SPP', 'ikon' => 'document'],
                'penggajian' => ['label' => 'Penggajian Tutor', 'ikon' => 'users'],
                'bosp'       => ['label' => 'Bundel LPJ BOSP', 'ikon' => 'bosp'],
            ];
        @endphp
        @foreach($tabKeu as $kode => $info)
            <a href="{{ route('kepala_sekolah.keuangan', array_filter(['tab' => $kode, 'tahun' => $tahun, 'bulan' => $bulan])) }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === $kode ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                <x-komponen.ikon :nama="$info['ikon']" kelas="w-4 h-4 shrink-0" />
                <span>{{ $info['label'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- TAB 1: KAS HARIAN --}}
    @if($tab === 'kas_harian')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Mutasi Kas Harian Operasional (Tahun {{ $tahun }}{{ $bulan ? ' - ' . ($opsiBulan[(string) $bulan] ?? '') : '' }})</h2>
                    <p class="text-xs text-muted-500 mt-0.5">
                        Masuk: <strong class="text-emerald-700 font-mono">Rp {{ number_format((float) ($ringkasanKeuangan['kas_harian_masuk'] ?? 0), 0, ',', '.') }}</strong> |
                        Keluar: <strong class="text-rose-700 font-mono">Rp {{ number_format((float) ($ringkasanKeuangan['kas_harian_keluar'] ?? 0), 0, ',', '.') }}</strong>
                    </p>
                </div>
                <span class="text-xs font-mono font-bold text-slate-500">{{ $kasHarianList->total() }} Transaksi</span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Tanggal &amp; Nomor</th>
                            <th class="py-3 px-4">Sumber Dana</th>
                            <th class="py-3 px-4">Kategori &amp; Uraian</th>
                            <th class="py-3 px-4">Pihak / Pencatat</th>
                            <th class="py-3 px-4 text-center">Jenis</th>
                            <th class="py-3 px-4 text-right">Nominal</th>
                            <th class="py-3 px-4 text-center">Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($kasHarianList as $trx)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4 font-mono">
                                    <div class="font-bold text-ink-900">{{ $trx->tanggal ? $trx->tanggal->format('d/m/Y') : '-' }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $trx->nomor_transaksi }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-navy-50 text-navy-800 border border-navy-100">{{ $trx->label_kantong }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-ink-900">{{ $trx->kategoriLabel?->nama_label ?? ($trx->label_kategori ?: '-') }}</div>
                                    <div class="text-[11px] text-muted-600">{{ $trx->keterangan ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-4 text-slate-600">
                                    <div>{{ $trx->nama_pihak ?: '-' }}</div>
                                    <div class="text-[11px] text-muted-500">Oleh: {{ $trx->pembuat?->nama ?? 'Sistem' }}</div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $trx->jenis === 'masuk' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-800 border-rose-200' }}">
                                        {{ $trx->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-mono font-bold {{ $trx->jenis === 'masuk' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $trx->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format((float) $trx->nominal, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if(!empty($trx->file_bukti))
                                        <a href="{{ asset('storage/' . ltrim((string) $trx->file_bukti, '/')) }}" target="_blank" class="text-indigo-700 hover:underline font-bold">Lihat</a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-muted-500">Belum ada transaksi kas harian pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-2.5">
                @forelse($kasHarianList as $trx)
                    <div class="p-3.5 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-ink-900">{{ $trx->kategoriLabel?->nama_label ?? ($trx->label_kategori ?: '-') }}</div>
                                <div class="text-[11px] font-mono text-muted-500">{{ $trx->tanggal ? $trx->tanggal->format('d/m/Y') : '-' }} | {{ $trx->nomor_transaksi }}</div>
                            </div>
                            <span class="text-xs font-mono font-bold shrink-0 {{ $trx->jenis === 'masuk' ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $trx->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format((float) $trx->nominal, 0, ',', '.') }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600">{{ $trx->keterangan ?: '-' }}</p>
                        @if(!empty($trx->file_bukti))
                            <x-komponen.ui.tombol tautan="{{ asset('storage/' . ltrim((string) $trx->file_bukti, '/')) }}" target="_blank" varian="secondary" ukuran="xs" ikon="eye" kelas="w-full justify-center min-h-[40px]">
                                Lihat Bukti Transaksi
                            </x-komponen.ui.tombol>
                        @endif
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada transaksi kas harian pada periode ini.
                    </div>
                @endforelse
            </div>

            @if($kasHarianList->hasPages())
                <div class="mt-4">{{ $kasHarianList->links() }}</div>
            @endif
        </div>

    {{-- TAB 2: COA & JURNAL UMUM --}}
    @elseif($tab === 'coa_jurnal')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs mb-6">
            <h2 class="text-sm font-bold text-ink-900 mb-4 flex items-center gap-2">
                <x-komponen.ikon nama="wallet" kelas="w-4 h-4 text-amber-600" />
                <span>Bagan Akun Standar (Chart of Accounts - SSOT)</span>
            </h2>

            {{-- Desktop Table COA --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Kode Akun</th>
                            <th class="py-3 px-4">Nama Akun</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4 text-right">Saldo Berjalan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($daftarAkun as $akun)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4 font-mono font-bold text-ink-900">{{ $akun->kode_akun }}</td>
                                <td class="py-3 px-4 font-medium text-ink-900">{{ $akun->nama_akun }}</td>
                                <td class="py-3 px-4 text-muted-600 capitalize">{{ str_replace('_', ' ', (string) $akun->kategori) }}</td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-ink-900">
                                    Rp {{ number_format((float) $akun->saldo_akhir, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-muted-500">Belum ada data bagan akun.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards COA --}}
            <div class="block md:hidden space-y-2.5">
                @forelse($daftarAkun as $akun)
                    <div class="p-3.5 rounded-xl border border-surface-border bg-slate-50 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-mono font-bold text-ink-900 block truncate">{{ $akun->kode_akun }} - {{ $akun->nama_akun }}</span>
                            <span class="text-[10px] text-muted-500 capitalize">{{ str_replace('_', ' ', (string) $akun->kategori) }}</span>
                        </div>
                        <span class="text-xs font-mono font-bold text-ink-900 shrink-0">
                            Rp {{ number_format((float) $akun->saldo_akhir, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div class="p-4 text-center text-xs text-muted-500">Belum ada data bagan akun.</div>
                @endforelse
            </div>
        </div>

        {{-- Jurnal Umum Terbaru --}}
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4">Jurnal Umum Double-Entry Tahun {{ $tahun }}</h2>
            <div class="space-y-2.5">
                @forelse($jurnalTerbaru as $jurnal)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink-900">{{ $jurnal->uraian }}</div>
                            <div class="text-[11px] font-mono text-muted-500">
                                {{ $jurnal->tanggal ? \Illuminate\Support\Carbon::parse($jurnal->tanggal)->format('d/m/Y') : '-' }} | {{ $jurnal->nomor_transaksi }} | Ref: {{ $jurnal->nomor_referensi ?: '-' }}
                            </div>
                        </div>
                        <span class="text-xs font-mono font-bold text-ink-900 shrink-0">
                            Rp {{ number_format((float) $jurnal->total_nominal, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada jurnal transaksi pada tahun {{ $tahun }}.
                    </div>
                @endforelse
            </div>
            @if($jurnalTerbaru->hasPages())
                <div class="mt-4">{{ $jurnalTerbaru->links() }}</div>
            @endif
        </div>

    {{-- TAB 3: TAGIHAN SEMESTER & SPP PER MURID --}}
    @elseif($tab === 'tagihan')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Ringkasan Tagihan Semester (3 Bln) &amp; SPP (6 Bln) per Murid</h2>
                    <p class="text-xs text-muted-500 mt-0.5">Tampilan konsolidasi per murid agar lebih cepat dipindai tanpa deretan baris ganda.</p>
                </div>
                <span class="text-xs font-mono font-bold text-slate-500">{{ ($rekapTagihanMurid ?? collect())->count() }} Murid Tertagih</span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Murid &amp; Status Akun</th>
                            <th class="py-3 px-4">Semester (3 Bln: 50/25/25)</th>
                            <th class="py-3 px-4">SPP (6 Bln)</th>
                            <th class="py-3 px-4 text-right">Terbayar</th>
                            <th class="py-3 px-4 text-right">Sisa Piutang</th>
                            <th class="py-3 px-4 text-right">Tunggakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($rekapTagihanMurid ?? collect() as $row)
                            @php $m = $row['murid']; @endphp
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-ink-900">{{ $m->nama_lengkap }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $m->program_pendidikan }} (Kelas {{ $m->tingkat_kelas ?? '-' }})</div>
                                    <div class="mt-1">
                                        @if($row['ditangguhkan'])
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditangguhkan</span>
                                        @elseif($row['dispensasi'])
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Dispensasi</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    @if($row['rincian_semester'])
                                        <span class="font-bold text-slate-900">{{ $row['rincian_semester']['bulan_lunas'] }}/{{ $row['rincian_semester']['total_bulan_aktif'] }} Lunas</span>
                                        <div class="text-[11px] font-mono text-slate-500">Sisa Rp {{ number_format($row['rincian_semester']['sisa_semester'], 0, ',', '.') }}</div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if($row['rincian_spp'])
                                        <span class="font-bold text-slate-900">{{ $row['rincian_spp']['bulan_lunas'] }}/{{ $row['rincian_spp']['total_bulan_aktif'] }} Lunas</span>
                                        <div class="text-[11px] font-mono text-slate-500">Sisa Rp {{ number_format($row['rincian_spp']['sisa_semester'], 0, ',', '.') }}</div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right font-mono text-emerald-700 font-bold">Rp {{ number_format($row['total_terbayar'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right font-mono font-bold {{ $row['tunggakan'] > 0 ? 'text-rose-700' : 'text-slate-400' }}">Rp {{ number_format($row['tunggakan'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-muted-500">Belum ada tagihan pendidikan aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-2.5">
                @forelse($rekapTagihanMurid ?? collect() as $row)
                    @php $m = $row['murid']; @endphp
                    <div class="p-3.5 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-ink-900">{{ $m->nama_lengkap }}</div>
                                <div class="text-[11px] text-muted-500">{{ $m->program_pendidikan }} (Kelas {{ $m->tingkat_kelas ?? '-' }})</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $row['ditangguhkan'] ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                {{ $row['ditangguhkan'] ? 'Ditangguhkan' : 'Aktif' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-[11px] font-mono pt-1 border-t border-slate-200">
                            <div>Sem 3 Bln: <strong>{{ $row['rincian_semester'] ? $row['rincian_semester']['bulan_lunas'] . '/' . $row['rincian_semester']['total_bulan_aktif'] : '-' }}</strong></div>
                            <div>SPP 6 Bln: <strong>{{ $row['rincian_spp'] ? $row['rincian_spp']['bulan_lunas'] . '/' . $row['rincian_spp']['total_bulan_aktif'] : '-' }}</strong></div>
                            <div>Sisa: <strong>Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}</strong></div>
                            <div class="{{ $row['tunggakan'] > 0 ? 'text-rose-700 font-bold' : '' }}">Tunggakan: Rp {{ number_format($row['tunggakan'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada tagihan pendidikan aktif.
                    </div>
                @endforelse
            </div>
        </div>

    {{-- TAB 4: PENGGAJIAN TUTOR --}}
    @elseif($tab === 'penggajian')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Rekap Penggajian &amp; Honorarium Tutor (Tahun {{ $tahun }})</h2>
                    <p class="text-xs text-muted-500 mt-0.5">
                        Total disetujui tahun ini: <strong class="font-mono text-emerald-700">Rp {{ number_format((float) ($ringkasanKeuangan['penggajian']['nominal_tahun_ini'] ?? 0), 0, ',', '.') }}</strong>
                    </p>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.index', ['tab' => 'penggajian']) }}" varian="primary" ukuran="xs" ikon="badge-check" kelas="w-full sm:w-auto justify-center min-h-[40px]">
                    Antrean Persetujuan ({{ $ringkasanKeuangan['penggajian']['menunggu_kepsek'] ?? 0 }})
                </x-komponen.ui.tombol>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">No. Slip &amp; Periode</th>
                            <th class="py-3 px-4">Tutor</th>
                            <th class="py-3 px-4 text-right">Grand Total</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($penggajianList as $pg)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4 font-mono">
                                    <div class="font-bold text-ink-900">{{ $pg->nomor_slip }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $pg->nama_periode }}</div>
                                </td>
                                <td class="py-3 px-4 font-bold text-ink-900">{{ $pg->tutor?->nama ?? 'Tutor' }}</td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-emerald-700">
                                    Rp {{ number_format((float) $pg->grand_total_diterima, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $pg->is_perlu_revisi_kepsek ? 'bg-rose-50 text-rose-800 border-rose-200' : (in_array($pg->status, ['disetujui', 'dibayarkan'], true) ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200') }}">
                                        {{ $pg->label_status_lengkap }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.penggajian.pratinjau', $pg->id) }}" target="_blank" varian="action-view" ukuran="xs" ikon="eye">
                                        Pratinjau Slip
                                    </x-komponen.ui.tombol>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-muted-500">Belum ada data penggajian pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-2.5">
                @forelse($penggajianList as $pg)
                    <div class="p-3.5 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-ink-900">{{ $pg->tutor?->nama ?? 'Tutor' }}</div>
                                <div class="text-[11px] font-mono text-muted-500">{{ $pg->nomor_slip }} | {{ $pg->nama_periode }}</div>
                            </div>
                            <span class="text-xs font-mono font-bold text-emerald-700 shrink-0">Rp {{ number_format((float) $pg->grand_total_diterima, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $pg->is_perlu_revisi_kepsek ? 'bg-rose-50 text-rose-800 border-rose-200' : (in_array($pg->status, ['disetujui', 'dibayarkan'], true) ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200') }}">
                                {{ $pg->label_status_lengkap }}
                            </span>
                        </div>
                        <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.penggajian.pratinjau', $pg->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                            Pratinjau Slip Gaji
                        </x-komponen.ui.tombol>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada data penggajian pada periode ini.
                    </div>
                @endforelse
            </div>

            @if($penggajianList->hasPages())
                <div class="mt-4">{{ $penggajianList->links() }}</div>
            @endif
        </div>

    {{-- TAB 5: BUNDEL LPJ BOSP --}}
    @else
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Arsip &amp; Pengesahan Bundel LPJ BOSP Tahunan</h2>
                    <p class="text-xs text-muted-500 mt-0.5">Pratinjau PDF LPJ BOSP serta sahkan atau kembalikan untuk revisi.</p>
                </div>
                <span class="text-xs font-mono font-bold text-slate-500">{{ $bundelBosp->count() }} Bundel</span>
            </div>

            <div class="space-y-3">
                @forelse($bundelBosp as $bosp)
                    <div class="p-4 rounded-2xl border border-surface-border bg-slate-50/70 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-ink-900">{{ $bosp->nama_bundel ?: ('LPJ BOSP ' . $bosp->tahun_anggaran) }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $bosp->badge_class_pengesahan }}">
                                    {{ $bosp->label_pengesahan_kepsek }}
                                </span>
                            </div>
                            <div class="text-xs font-mono text-muted-500 mt-1">
                                Tahun {{ $bosp->tahun_anggaran }} ({{ strtoupper((string) $bosp->tahap) }}) | {{ $bosp->total_halaman }} Halaman | {{ $bosp->ukuran_formatted }}
                            </div>
                            @if($bosp->status_pengesahan_normal === 'revisi' && !empty($bosp->catatan_kepsek))
                                <div class="mt-2 p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-[11px] text-rose-900">
                                    <strong>Catatan Revisi Kepsek:</strong> {{ $bosp->catatan_kepsek }}
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 shrink-0 w-full lg:w-auto">
                            @if(!empty($bosp->file_bundel_pdf_path))
                                <x-komponen.ui.tombol tautan="{{ $bosp->url_download }}" target="_blank" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                    Pratinjau PDF
                                </x-komponen.ui.tombol>
                            @endif
                            @if($bosp->status_pengesahan_normal !== 'disahkan')
                                <form action="{{ route('kepala_sekolah.persetujuan.bosp.sahkan', $bosp->id) }}" method="POST" class="w-full sm:w-auto">
                                    @csrf
                                    <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="sm" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                        Sahkan LPJ
                                    </x-komponen.ui.tombol>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada bundel LPJ BOSP yang dikompilasi.
                    </div>
                @endforelse
            </div>
        </div>
    @endif
@endsection
