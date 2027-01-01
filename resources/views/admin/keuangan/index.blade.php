@extends('layouts.admin')

@section('judul_halaman', 'Buku Kas & Keuangan Lembaga')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-3">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Admin</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-bold">Buku Kas &amp; Keuangan</span>
    </nav>
@endsection

@section('konten')
@php
    $opsiTahun = [];
    for ($y = date('Y') + 1; $y >= 2023; $y--) {
        $opsiTahun[(string) $y] = 'Tahun ' . $y;
    }

    $opsiBulan = ['' => 'Semua Bulan'];
    foreach ([
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ] as $noB => $nmB) {
        $opsiBulan[(string) $noB] = $nmB;
    }

    $opsiFilterKantong = ['' => 'Semua Sumber Dana'];
    foreach ($semuaKantongKas as $ktg) {
        $opsiFilterKantong[(string) $ktg->id] = $ktg->nama;
    }

    $opsiFilterJenis = [
        'semua' => 'Semua Jenis',
        'masuk' => 'Uang Masuk (Pemasukan)',
        'keluar' => 'Uang Keluar (Pengeluaran)',
    ];

    $opsiFilterKategori = [['value' => '', 'label' => 'Semua Kategori', 'subtext' => null]];
    foreach ($kategoriMasuk as $km) {
        $opsiFilterKategori[] = ['value' => (string) $km->id, 'label' => $km->nama_label, 'subtext' => 'Pemasukan'];
    }
    foreach ($kategoriKeluar as $kk) {
        $opsiFilterKategori[] = ['value' => (string) $kk->id, 'label' => $kk->nama_label, 'subtext' => 'Pengeluaran'];
    }

    $queryEksporSaatIni = array_filter([
        'mode' => $bulan ? 'bulan' : 'tahun',
        'tahun' => $tahun,
        'bulan' => $bulan,
        'jenis' => in_array($jenis, ['masuk', 'keluar'], true) ? $jenis : 'bku',
        'kategori_id' => $kategoriId,
        'kantong_kas_id' => $kantongId,
    ], fn ($v) => $v !== null && $v !== '');
@endphp

<div class="space-y-6">

    {{-- Header Modul & Tombol Aksi Utama --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-navy-50 text-navy-800 border border-navy-100">
                    <x-komponen.ikon nama="cash" kelas="w-5 h-5 text-navy-800" />
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Buku Kas &amp; Keuangan</h1>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pencatatan kas masuk dan keluar lintas Cash (Kas Kecil/Besar) serta Rekening Bank (BNI, BJB) yang terintegrasi otomatis ke Laporan Keuangan.</p>
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2 w-full lg:w-auto">
            <x-komponen.ui.tombol onclick="document.getElementById('modal-catat-masuk').showModal()" varian="emerald" ukuran="md" ikon="plus" kelas="w-full sm:w-auto">
                Catat Uang Masuk
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol onclick="document.getElementById('modal-catat-keluar').showModal()" varian="danger" ukuran="md" ikon="cash" kelas="w-full sm:w-auto">
                Catat Uang Keluar
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol onclick="document.getElementById('modal-transfer-kantong').showModal()" varian="secondary" ukuran="md" ikon="refresh" kelas="w-full sm:w-auto">
                Transfer Kantong
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol onclick="document.getElementById('modal-cetak-keuangan').showModal()" varian="primary" ukuran="md" ikon="printer" kelas="w-full sm:w-auto">
                Cetak / Ekspor
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- 4 KPI Operasional Ringkas --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Likuiditas Kas &amp; Bank</span>
            <div class="text-lg sm:text-2xl font-black text-slate-900 font-mono tracking-tight mt-2">
                Rp {{ number_format($ringkasanKantong['grand_total']['saldo_akhir'] ?? 0, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-500 mt-1">Gabungan Kas Tunai &amp; Rekening Bank</p>
        </div>

        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Pemasukan Operasional</span>
            <div class="text-lg sm:text-2xl font-black text-emerald-700 font-mono tracking-tight mt-2">
                Rp {{ number_format($totalKasMasuk, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-500 mt-1">{{ $jumlahTransaksiMasuk }} transaksi masuk</p>
        </div>

        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Pengeluaran Operasional</span>
            <div class="text-lg sm:text-2xl font-black text-rose-700 font-mono tracking-tight mt-2">
                Rp {{ number_format($totalKasKeluar, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-500 mt-1">{{ $jumlahTransaksiKeluar }} transaksi keluar</p>
        </div>

        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Surplus / Defisit Periode</span>
            <div class="text-lg sm:text-2xl font-black font-mono tracking-tight mt-2 {{ $saldoKasHarian >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                {{ $saldoKasHarian >= 0 ? '+' : '-' }}Rp {{ number_format(abs($saldoKasHarian), 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-500 mt-1">Tahun Anggaran {{ $tahun }}</p>
        </div>
    </div>

    {{-- Strip Posisi Saldo per Sumber Dana (Kas Kecil, Kas Besar, Bank BNI, Bank BJB) --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-3.5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
            <div>
                <h2 class="text-sm font-black text-slate-900">Posisi Saldo per Sumber Dana (Cash &amp; Bank)</h2>
                <p class="text-[11px] text-slate-500">Klik kartu sumber dana untuk menyaring mutasi transaksi berdasarkan kantong kas atau rekening bank terkait.</p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-kelola-kantong').showModal()" varian="secondary" ukuran="sm" ikon="wallet" kelas="w-full sm:w-auto">
                    Kelola Sumber Dana
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol onclick="document.getElementById('modal-kelola-kategori').showModal()" varian="secondary" ukuran="sm" ikon="cog" kelas="w-full sm:w-auto">
                    Kelola Kategori
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol onclick="document.getElementById('modal-impor-kas-pegawai').showModal()" varian="secondary" ukuran="sm" ikon="download" kelas="w-full sm:w-auto">
                    Impor Kas Pegawai
                </x-komponen.ui.tombol>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
            @foreach($ringkasanKantong['daftar'] as $ktg)
                @php
                    $sedangDipilih = $kantongId && (int) $kantongId === (int) $ktg['id'];
                    $urlToggle = route('admin.keuangan.index', array_filter([
                        'tab' => 'kas_harian',
                        'tahun' => $tahun,
                        'bulan' => $bulan,
                        'kantong_kas_id' => $sedangDipilih ? null : ($ktg['id'] > 0 ? $ktg['id'] : null),
                    ], fn ($v) => $v !== null && $v !== ''));
                @endphp
                <a href="{{ $urlToggle }}"
                   class="p-3.5 rounded-xl border transition-all flex flex-col justify-between gap-2 {{ $sedangDipilih ? 'border-navy-800 bg-navy-50/50 ring-2 ring-navy-800/15' : 'border-slate-200 bg-slate-50/40 hover:border-slate-300 hover:bg-white' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $ktg['kelompok'] === 'bank' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ $ktg['label_ringkas'] }}
                            </span>
                            <div class="text-xs font-black text-slate-900 mt-1 truncate">{{ $ktg['nama'] }}</div>
                            @if(!empty($ktg['nomor_rekening']))
                                <div class="text-[10px] font-mono text-slate-500">{{ $ktg['nomor_rekening'] }}</div>
                            @endif
                        </div>
                        <span class="text-[10px] font-mono font-bold text-slate-400">COA {{ $ktg['kode_akun'] }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200/70">
                        <div class="text-base font-black font-mono {{ $ktg['saldo_akhir'] >= 0 ? 'text-slate-900' : 'text-rose-700' }}">
                            Rp {{ number_format($ktg['saldo_akhir'], 0, ',', '.') }}
                        </div>
                        <div class="flex items-center justify-between text-[10px] text-slate-500 mt-0.5 font-mono">
                            <span class="text-emerald-700">+{{ number_format($ktg['total_masuk'], 0, ',', '.') }}</span>
                            <span class="text-rose-700">-{{ number_format($ktg['total_keluar'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Navigasi Tab Utama --}}
    <div x-data="{
        tabAktif: (new URLSearchParams(window.location.search)).get('tab') || '{{ $tab === 'laporan' ? 'laporan' : 'kas_harian' }}',
        pilihTab(namaTab) {
            this.tabAktif = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        }
    }" class="space-y-5">
        <div class="flex border-b border-slate-200 gap-2 overflow-x-auto pb-px">
            <button @click="pilihTab('kas_harian')"
                    :class="tabAktif === 'kas_harian' ? 'border-navy-800 text-navy-900 font-bold bg-navy-50/50' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 rounded-t-lg transition-colors whitespace-nowrap flex items-center gap-2 min-h-[44px] cursor-pointer">
                <x-komponen.ikon nama="cash" kelas="w-4 h-4 text-navy-800" />
                <span>Buku Kas Harian</span>
                <span class="px-2 py-0.5 text-xs rounded-full bg-navy-100 text-navy-800 font-bold">{{ $daftarKasHarian->total() }}</span>
            </button>

            <button @click="pilihTab('laporan')"
                    :class="tabAktif === 'laporan' ? 'border-navy-800 text-navy-900 font-bold bg-navy-50/50' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 rounded-t-lg transition-colors whitespace-nowrap flex items-center gap-2 min-h-[44px] cursor-pointer">
                <x-komponen.ikon nama="book" kelas="w-4 h-4 text-slate-600" />
                <span>Laporan Resmi &amp; Bagan Akun (BAN-PDM)</span>
            </button>
        </div>

        {{-- TAB 1: BUKU KAS HARIAN --}}
        <div x-show="tabAktif === 'kas_harian'" class="space-y-4">
            {{-- Filter 100% Menggunakan dropdown-searchable --}}
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
                <form method="GET" action="{{ route('admin.keuangan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                    <input type="hidden" name="tab" value="kas_harian">

                    <x-komponen.ui.dropdown-searchable
                        name="tahun"
                        id="filter-kas-tahun"
                        label="Tahun"
                        :opsi="$opsiTahun"
                        :value="(string) $tahun"
                        :autoSubmit="true"
                        ukuran="md"
                    />

                    <x-komponen.ui.dropdown-searchable
                        name="bulan"
                        id="filter-kas-bulan"
                        label="Bulan"
                        :opsi="$opsiBulan"
                        :value="(string) ($bulan ?? '')"
                        :autoSubmit="true"
                        ukuran="md"
                    />

                    <x-komponen.ui.dropdown-searchable
                        name="kantong_kas_id"
                        id="filter-kas-kantong"
                        label="Sumber Dana"
                        :opsi="$opsiFilterKantong"
                        :value="(string) ($kantongId ?? '')"
                        :autoSubmit="true"
                        ukuran="md"
                    />

                    <x-komponen.ui.dropdown-searchable
                        name="jenis"
                        id="filter-kas-jenis"
                        label="Jenis"
                        :opsi="$opsiFilterJenis"
                        :value="$jenis"
                        :autoSubmit="true"
                        ukuran="md"
                    />

                    <x-komponen.ui.dropdown-searchable
                        name="kategori_id"
                        id="filter-kas-kategori"
                        label="Kategori"
                        :opsi="$opsiFilterKategori"
                        :value="(string) ($kategoriId ?? '')"
                        :autoSubmit="true"
                        ukuran="md"
                    />

                    <div>
                        <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Pencarian</label>
                        <div class="relative">
                            <input type="text" name="q" value="{{ $cari }}" placeholder="Cari uraian / pihak..." class="w-full text-xs rounded-xl border-slate-200 pl-8 pr-3 py-2.5 focus:border-navy-800 focus:ring-navy-800 min-h-[44px]">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Tabel Desktop & Kartu Mobile --}}
            <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-3.5 px-4 w-28">Tanggal</th>
                                <th class="py-3.5 px-4 w-36">No. Transaksi</th>
                                <th class="py-3.5 px-4 w-40">Sumber Dana</th>
                                <th class="py-3.5 px-4">Kategori &amp; Uraian</th>
                                <th class="py-3.5 px-4 w-36 text-right">Nominal (Rp)</th>
                                <th class="py-3.5 px-4 w-24 text-center">Bukti</th>
                                <th class="py-3.5 px-4 w-24 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($daftarKasHarian as $kas)
                                @php
                                    $isTransfer = $kas->jenis_mutasi === 'transfer_internal';
                                    $isSubLedger = $kas->sumberSubLedgerTerkait() !== null;
                                    $payloadEdit = [
                                        'id' => $kas->id,
                                        'nomor' => $kas->nomor_transaksi,
                                        'jenis' => $kas->jenis,
                                        'tanggal' => $kas->tanggal ? $kas->tanggal->toDateString() : date('Y-m-d'),
                                        'kantong_kas_id' => $kas->kantong_kas_id ?? ($kantongDefault?->id ?? ''),
                                        'kategori_label_id' => $kas->kategori_label_id ?? '',
                                        'nominal' => (float) $kas->nominal,
                                        'nama_pihak' => (string) ($kas->nama_pihak ?? ''),
                                        'keterangan' => (string) ($kas->keterangan ?? ''),
                                        'is_sub_ledger' => $isSubLedger,
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4 text-slate-700 whitespace-nowrap">
                                        <div class="font-bold text-slate-900">{{ $kas->tanggal ? $kas->tanggal->format('d/m/Y') : '-' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $kas->tanggal ? $kas->tanggal->diffForHumans() : '' }}</div>
                                    </td>

                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="font-mono font-semibold text-slate-700">{{ $kas->nomor_transaksi }}</div>
                                        <div class="mt-1">
                                            @if($isTransfer)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Transfer</span>
                                            @elseif($kas->jenis === 'masuk')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Masuk</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Keluar</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-navy-50 text-navy-800 border border-navy-100">
                                            {{ $kas->label_kantong }}
                                        </span>
                                    </td>

                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $kas->label_kategori }}</div>
                                        <div class="text-slate-600 line-clamp-1 mt-0.5">{{ $kas->keterangan ?? 'Tanpa uraian khusus' }}</div>
                                        @if($kas->nama_pihak)
                                            <div class="text-[11px] text-slate-400 mt-0.5">Pihak: <span class="text-slate-600 font-medium">{{ $kas->nama_pihak }}</span></div>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-right whitespace-nowrap font-mono font-bold">
                                        @if($kas->jenis === 'masuk')
                                            <span class="text-emerald-700">+Rp {{ number_format($kas->nominal, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-rose-700">-Rp {{ number_format($kas->nominal, 0, ',', '.') }}</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        @if($kas->file_bukti)
                                            <a href="{{ asset('storage/' . $kas->file_bukti) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold">
                                                <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5" />
                                                <span>Lihat</span>
                                            </a>
                                        @else
                                            <span class="text-slate-300">-</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            @if(!$isTransfer)
                                                <button type="button"
                                                        onclick="window.dispatchEvent(new CustomEvent('buka-edit-kas', { detail: {{ json_encode($payloadEdit) }} }))"
                                                        class="p-1.5 text-slate-500 hover:text-navy-800 rounded-lg hover:bg-navy-50 transition-colors cursor-pointer"
                                                        title="Edit Kategori / Sumber Dana">
                                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                                </button>
                                            @endif
                                            <form method="POST" action="{{ route('admin.keuangan.kas_sederhana.hapus', $kas->id) }}" onsubmit="return confirm('Hapus catatan transaksi {{ $kas->nomor_transaksi }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors cursor-pointer" title="Hapus Transaksi">
                                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        <p class="font-bold text-slate-700 text-sm">Belum Ada Transaksi Kas</p>
                                        <p class="text-xs text-slate-400 mt-1">Gunakan tombol Catat Uang Masuk atau Catat Uang Keluar di atas.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards (Mandatory Table-to-Card) --}}
                <div class="block md:hidden divide-y divide-slate-100">
                    @forelse($daftarKasHarian as $kas)
                        @php
                            $isTransfer = $kas->jenis_mutasi === 'transfer_internal';
                            $isSubLedger = $kas->sumberSubLedgerTerkait() !== null;
                            $payloadEdit = [
                                'id' => $kas->id,
                                'nomor' => $kas->nomor_transaksi,
                                'jenis' => $kas->jenis,
                                'tanggal' => $kas->tanggal ? $kas->tanggal->toDateString() : date('Y-m-d'),
                                'kantong_kas_id' => $kas->kantong_kas_id ?? ($kantongDefault?->id ?? ''),
                                'kategori_label_id' => $kas->kategori_label_id ?? '',
                                'nominal' => (float) $kas->nominal,
                                'nama_pihak' => (string) ($kas->nama_pihak ?? ''),
                                'keterangan' => (string) ($kas->keterangan ?? ''),
                                'is_sub_ledger' => $isSubLedger,
                            ];
                        @endphp
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-bold text-slate-500">{{ $kas->nomor_transaksi }}</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-navy-50 text-navy-800 border border-navy-100">{{ $kas->label_kantong }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $kas->jenis === 'masuk' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $isTransfer ? 'Transfer' : ($kas->jenis === 'masuk' ? 'Masuk' : 'Keluar') }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-baseline justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-slate-900">{{ $kas->label_kategori }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $kas->tanggal ? $kas->tanggal->format('d M Y') : '-' }}</div>
                                </div>
                                <div class="font-mono font-black text-sm shrink-0 {{ $kas->jenis === 'masuk' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $kas->jenis === 'masuk' ? '+' : '-' }}Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                                </div>
                            </div>

                            @if($kas->keterangan)
                                <p class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-xl">{{ $kas->keterangan }}</p>
                            @endif

                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                                @if(!$isTransfer)
                                    <button type="button"
                                            onclick="window.dispatchEvent(new CustomEvent('buka-edit-kas', { detail: {{ json_encode($payloadEdit) }} }))"
                                            class="min-h-[44px] px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">
                                        <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                        <span>Edit</span>
                                    </button>
                                @else
                                    <span class="min-h-[44px] px-3 py-2 rounded-xl bg-amber-50 text-amber-800 text-xs font-bold flex items-center justify-center">Transfer</span>
                                @endif
                                <form method="POST" action="{{ route('admin.keuangan.kas_sederhana.hapus', $kas->id) }}" onsubmit="return confirm('Hapus transaksi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full min-h-[44px] px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400">
                            <p class="font-bold text-slate-700 text-sm">Belum Ada Transaksi Kas</p>
                        </div>
                    @endforelse
                </div>

                @if($daftarKasHarian->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $daftarKasHarian->links() }}
                    </div>
                @endif
            </div>
        </div>

        {{-- TAB 2: LAPORAN RESMI & BAGAN AKUN --}}
        <div x-show="tabAktif === 'laporan'" x-cloak class="space-y-6">
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Pusat Cetak &amp; Ekspor Dokumen Keuangan Resmi</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Mencakup rangkuman Kas Kecil, Kas Besar, Bank BNI, Bank BJB, Rekap Kategori, BKU, Laba Rugi, dan Neraca Saldo.</p>
                    </div>
                    <x-komponen.ui.tombol tipe="link" :href="route('admin.keuangan.ekspor_excel', $queryEksporSaatIni)" varian="emerald" ukuran="md" ikon="download" kelas="w-full sm:w-auto">
                        Ekspor Excel Lengkap (.xlsx)
                    </x-komponen.ui.tombol>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <a href="{{ route('admin.keuangan.cetak_laporan', array_merge($queryEksporSaatIni, ['jenis' => 'bku'])) }}" target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-navy-800 hover:bg-navy-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900">BKU + Kas &amp; Bank</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Rangkuman kantong &amp; mutasi</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-navy-800" />
                    </a>

                    <a href="{{ route('admin.keuangan.cetak_laporan', array_merge($queryEksporSaatIni, ['jenis' => 'laba_rugi'])) }}" target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-emerald-600 hover:bg-emerald-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900">Laporan Laba Rugi</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Surplus &amp; defisit periode</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-emerald-600" />
                    </a>

                    <a href="{{ route('admin.keuangan.cetak_laporan', array_merge($queryEksporSaatIni, ['jenis' => 'neraca_saldo'])) }}" target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-sky-600 hover:bg-sky-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900">Neraca Saldo</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Posisi debit &amp; kredit COA</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-sky-600" />
                    </a>

                    <a href="{{ route('admin.keuangan.cetak_laporan', array_merge($queryEksporSaatIni, ['jenis' => 'arus_kas'])) }}" target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-amber-600 hover:bg-amber-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900">Laporan Arus Kas</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Likuiditas tunai &amp; bank</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-amber-600" />
                    </a>
                </div>
            </div>

            {{-- Bagan Akun Perkiraan (COA) --}}
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Bagan Akun Perkiraan (Chart of Accounts)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Tersinkronisasi otomatis dengan Sumber Dana (11xx), Kategori Kas, Tagihan, dan Penggajian.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <x-komponen.ui.tombol onclick="document.getElementById('modal-tambah-akun').showModal()" varian="secondary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto">
                            Tambah Akun
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol onclick="document.getElementById('modal-tambah-jurnal').showModal()" varian="primary" ukuran="sm" ikon="document" kelas="w-full sm:w-auto">
                            Jurnal Penyesuaian
                        </x-komponen.ui.tombol>
                    </div>
                </div>

                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-2.5 px-3 w-24">Kode</th>
                                <th class="py-2.5 px-3">Nama Akun</th>
                                <th class="py-2.5 px-3 w-28">Kategori</th>
                                <th class="py-2.5 px-3 w-24 text-center">Normal</th>
                                <th class="py-2.5 px-3 w-36 text-right">Saldo Akhir</th>
                                <th class="py-2.5 px-3 w-28 text-center">Proteksi</th>
                                <th class="py-2.5 px-3 w-20 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($daftarAkun as $ak)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-2.5 px-3 font-mono font-bold text-navy-800">{{ $ak->kode_akun }}</td>
                                    <td class="py-2.5 px-3 font-medium text-slate-900">{{ $ak->nama_akun }}</td>
                                    <td class="py-2.5 px-3 uppercase text-[10px] font-bold text-slate-500">{{ $ak->kategori }}</td>
                                    <td class="py-2.5 px-3 text-center uppercase text-[10px] text-slate-500">{{ $ak->saldo_normal }}</td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}</td>
                                    <td class="py-2.5 px-3 text-center">
                                        @if($ak->is_system_core)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-navy-50 text-navy-800 border border-navy-200">Inti BAN-PDM</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 text-slate-600">Kustom</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        @if($ak->is_system_core)
                                            <span class="text-slate-300">-</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.keuangan.akun.hapus', $ak->id) }}" onsubmit="return confirm('Hapus akun {{ $ak->kode_akun }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:underline font-bold cursor-pointer">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards COA --}}
                <div class="block md:hidden divide-y divide-slate-100 border border-slate-200 rounded-xl">
                    @foreach($daftarAkun as $ak)
                        <div class="p-3.5 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-mono text-xs font-bold text-navy-800">{{ $ak->kode_akun }}</span>
                                    <span class="text-[10px] uppercase font-bold text-slate-400">{{ $ak->kategori }}</span>
                                </div>
                                <div class="text-xs font-bold text-slate-900 truncate">{{ $ak->nama_akun }}</div>
                            </div>
                            <div class="text-right font-mono text-xs font-black text-slate-900 shrink-0">
                                Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.keuangan.partials._modals')
@endsection
