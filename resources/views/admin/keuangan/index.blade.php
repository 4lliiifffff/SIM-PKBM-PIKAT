@extends('layouts.admin')

@section('judul_halaman', 'Buku Kas & Keuangan Lembaga')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-3">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Admin</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-bold">Buku Kas & Keuangan</span>
    </nav>
@endsection

@section('konten')
<div class="space-y-6">

    {{-- Header Modul & Tombol Aksi Utama --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-navy-50 text-navy-800">
                    <x-komponen.ikon nama="cash" kelas="w-5 h-5 text-navy-800" />
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Buku Kas & Keuangan</h1>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pencatatan kas masuk dan kas keluar harian PKBM Pintar Berbakat yang praktis, transparan, dan ramah non-akuntan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            {{-- Tombol Catat Pemasukan --}}
            <x-komponen.ui.tombol
                onclick="document.getElementById('modal-catat-masuk').showModal()"
                varian="emerald"
                ukuran="sm"
                ikon="plus"
                kelas="w-full sm:w-auto shadow-sm">
                Catat Uang Masuk
            </x-komponen.ui.tombol>

            {{-- Tombol Catat Pengeluaran --}}
            <x-komponen.ui.tombol
                onclick="document.getElementById('modal-catat-keluar').showModal()"
                varian="merah"
                ukuran="sm"
                ikon="minus"
                kelas="w-full sm:w-auto shadow-sm">
                Catat Uang Keluar
            </x-komponen.ui.tombol>

            {{-- Tombol Cetak BKU --}}
            <a href="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'bku']) }}"
               target="_blank"
               class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors shadow-sm w-full sm:w-auto min-h-[44px] sm:min-h-0">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4 text-slate-600" />
                <span>Cetak BKU A4</span>
            </a>
        </div>
    </div>

    {{-- Ringkasan Bento Metrik Finansial Sederhana --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Saldo Kas Saat Ini --}}
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Saldo Kas Bersih</span>
                <span class="w-8 h-8 rounded-xl bg-navy-50 text-navy-800 flex items-center justify-center">
                    <x-komponen.ikon nama="wallet" kelas="w-4 h-4 text-navy-800" />
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl sm:text-2xl font-black text-slate-900 font-mono tracking-tight">
                    Rp {{ number_format($saldoKasHarian, 0, ',', '.') }}
                </div>
                <div class="flex items-center gap-1.5 mt-1">
                    <span class="inline-block w-2 h-2 rounded-full {{ $saldoKasHarian >= 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    <span class="text-xs text-slate-500 font-medium">
                        {{ $saldoKasHarian >= 0 ? 'Kas operasional surplus' : 'Kas operasional defisit' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Total Pemasukan --}}
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Total Pemasukan</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <x-komponen.ikon nama="arrow-down-left" kelas="w-4 h-4 text-emerald-600" />
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl sm:text-2xl font-black text-emerald-700 font-mono tracking-tight">
                    Rp {{ number_format($totalKasMasuk, 0, ',', '.') }}
                </div>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-xs text-slate-500">{{ $jumlahTransaksiMasuk }} transaksi kas masuk</span>
                </div>
            </div>
        </div>

        {{-- Total Pengeluaran --}}
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-600">Total Pengeluaran</span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <x-komponen.ikon nama="arrow-up-right" kelas="w-4 h-4 text-rose-600" />
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl sm:text-2xl font-black text-rose-700 font-mono tracking-tight">
                    Rp {{ number_format($totalKasKeluar, 0, ',', '.') }}
                </div>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-xs text-slate-500">{{ $jumlahTransaksiKeluar }} transaksi belanja/honor</span>
                </div>
            </div>
        </div>

        {{-- Arus Kas Bersih --}}
        <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Arus Kas Bersih (Net)</span>
                <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <x-komponen.ikon nama="trending-up" kelas="w-4 h-4 text-slate-700" />
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl sm:text-2xl font-black {{ $saldoKasHarian >= 0 ? 'text-emerald-700' : 'text-rose-700' }} font-mono tracking-tight">
                    {{ $saldoKasHarian >= 0 ? '+' : '-' }}Rp {{ number_format(abs($saldoKasHarian), 0, ',', '.') }}
                </div>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-xs text-slate-500">Tahun Anggaran {{ $tahun }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Tab Sederhana: Buku Kas Utama vs Laporan Akuntansi --}}
    <div x-data="{ tabAktif: '{{ $tab === 'laporan' ? 'laporan' : 'kas_harian' }}' }" class="space-y-6">
        <div class="flex border-b border-slate-200 gap-2 overflow-x-auto pb-px">
            <button @click="tabAktif = 'kas_harian'"
                    :class="tabAktif === 'kas_harian' ? 'border-navy-800 text-navy-900 font-bold bg-navy-50/50' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 rounded-t-lg transition-colors whitespace-nowrap flex items-center gap-2 min-h-[44px]">
                <x-komponen.ikon nama="cash" kelas="w-4 h-4 text-navy-800" />
                <span>Buku Kas Harian (Pemasukan & Pengeluaran)</span>
                <span class="px-2 py-0.5 text-xs rounded-full bg-navy-100 text-navy-800 font-bold">{{ $daftarKasHarian->total() }}</span>
            </button>

            <button @click="tabAktif = 'laporan'"
                    :class="tabAktif === 'laporan' ? 'border-navy-800 text-navy-900 font-bold bg-navy-50/50' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 rounded-t-lg transition-colors whitespace-nowrap flex items-center gap-2 min-h-[44px]">
                <x-komponen.ikon nama="book" kelas="w-4 h-4 text-slate-600" />
                <span>Laporan Akuntansi & BKU Resmi (Standar 7 BAN-PDM)</span>
            </button>
        </div>

        {{-- TAB 1: PENCATATAN BUKU KAS HARIAN --}}
        <div x-show="tabAktif === 'kas_harian'" class="space-y-4">
            {{-- Toolbar Filter Kas --}}
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm space-y-3">
                <form method="GET" action="{{ route('admin.keuangan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <input type="hidden" name="tab" value="kas_harian">

                    {{-- Filter Tahun --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Anggaran</label>
                        <select name="tahun" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2 min-h-[44px]">
                            @for ($y = date('Y') + 1; $y >= 2023; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    {{-- Filter Bulan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bulan</label>
                        @php
                            $namaBulanList = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                        @endphp
                        <select name="bulan" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2 min-h-[44px]">
                            <option value="">Semua Bulan</option>
                            @foreach ($namaBulanList as $noBulan => $nmBulan)
                                <option value="{{ $noBulan }}" {{ $bulan == $noBulan ? 'selected' : '' }}>{{ $nmBulan }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Jenis Kas --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Transaksi</label>
                        <select name="jenis" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2 min-h-[44px]">
                            <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Semua Jenis</option>
                            <option value="masuk" {{ $jenis === 'masuk' ? 'selected' : '' }}>Uang Masuk (Pemasukan)</option>
                            <option value="keluar" {{ $jenis === 'keluar' ? 'selected' : '' }}>Uang Keluar (Pengeluaran)</option>
                        </select>
                    </div>

                    {{-- Filter Kategori --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Transaksi</label>
                        <select name="kategori_id" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-navy-800 py-2 min-h-[44px]">
                            <option value="">Semua Kategori</option>
                            <optgroup label="Pemasukan">
                                @foreach($kategoriMasuk as $km)
                                    <option value="{{ $km->id }}" {{ $kategoriId == $km->id ? 'selected' : '' }}>{{ $km->nama_label }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Pengeluaran">
                                @foreach($kategoriKeluar as $kk)
                                    <option value="{{ $kk->id }}" {{ $kategoriId == $kk->id ? 'selected' : '' }}>{{ $kk->nama_label }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    {{-- Pencarian Kata Kunci --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pencarian</label>
                        <div class="relative">
                            <input type="text"
                                   name="q"
                                   value="{{ $cari }}"
                                   placeholder="Cari uraian / pihak..."
                                   class="w-full text-xs rounded-xl border-slate-200 pl-8 pr-3 py-2 focus:border-navy-800 focus:ring-navy-800 min-h-[44px]">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5 text-slate-400" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Dual Presentation: Desktop Table & Mobile Cards --}}
            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                {{-- Desktop Table View --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-3.5 px-4 w-32">Tanggal</th>
                                <th class="py-3.5 px-4 w-36">No. Transaksi</th>
                                <th class="py-3.5 px-4 w-28">Jenis</th>
                                <th class="py-3.5 px-4">Kategori & Keterangan</th>
                                <th class="py-3.5 px-4 w-36 text-right">Nominal (Rp)</th>
                                <th class="py-3.5 px-4 w-28 text-center">Bukti</th>
                                <th class="py-3.5 px-4 w-20 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($daftarKasHarian as $kas)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    {{-- Tanggal --}}
                                    <td class="py-3 px-4 text-slate-700 whitespace-nowrap">
                                        <div class="font-bold text-slate-900">{{ $kas->tanggal ? $kas->tanggal->format('d/m/Y') : '-' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $kas->tanggal ? $kas->tanggal->diffForHumans() : '' }}</div>
                                    </td>

                                    {{-- No Transaksi --}}
                                    <td class="py-3 px-4 font-mono font-medium text-slate-600 whitespace-nowrap">
                                        {{ $kas->nomor_transaksi }}
                                    </td>

                                    {{-- Jenis --}}
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if($kas->jenis === 'masuk')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Keluar
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kategori & Keterangan --}}
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $kas->label_kategori }}</div>
                                        <div class="text-slate-600 line-clamp-1 mt-0.5">{{ $kas->keterangan ?? 'Tanpa uraian khusus' }}</div>
                                        @if($kas->nama_pihak)
                                            <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1">
                                                <span>Pihak:</span>
                                                <span class="font-medium text-slate-600">{{ $kas->nama_pihak }}</span>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Nominal --}}
                                    <td class="py-3 px-4 text-right whitespace-nowrap font-mono font-bold">
                                        @if($kas->jenis === 'masuk')
                                            <span class="text-emerald-700">+Rp {{ number_format($kas->nominal, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-rose-700">-Rp {{ number_format($kas->nominal, 0, ',', '.') }}</span>
                                        @endif
                                    </td>

                                    {{-- Bukti --}}
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        @if($kas->file_bukti)
                                            <a href="{{ asset('storage/' . $kas->file_bukti) }}"
                                               target="_blank"
                                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-medium transition-colors">
                                                <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5 text-slate-600" />
                                                <span>Lihat</span>
                                            </a>
                                        @else
                                            <span class="text-slate-300 text-xs">Tidak ada</span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <form method="POST"
                                              action="{{ route('admin.keuangan.kas_sederhana.hapus', $kas->id) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan transaksi {{ $kas->nomor_transaksi }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors"
                                                    title="Hapus Transaksi">
                                                <x-komponen.ikon nama="trash" kelas="w-4 h-4 text-rose-500" />
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3">
                                            <x-komponen.ikon nama="cash" kelas="w-6 h-6 text-slate-400" />
                                        </div>
                                        <p class="font-bold text-slate-700 text-sm">Belum Ada Transaksi Kas</p>
                                        <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Catat Uang Masuk" atau "Catat Uang Keluar" di atas untuk memulai pencatatan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Stacked Cards View --}}
                <div class="block md:hidden divide-y divide-slate-100">
                    @forelse($daftarKasHarian as $kas)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-slate-500">{{ $kas->nomor_transaksi }}</span>
                                @if($kas->jenis === 'masuk')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Keluar
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-sm font-bold text-slate-900">{{ $kas->label_kategori }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $kas->tanggal ? $kas->tanggal->format('d M Y') : '-' }}</div>
                                </div>
                                <div class="font-mono font-black text-sm text-right {{ $kas->jenis === 'masuk' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $kas->jenis === 'masuk' ? '+' : '-' }}Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                                </div>
                            </div>

                            @if($kas->keterangan)
                                <p class="text-xs text-slate-600 bg-slate-50 p-2 rounded-lg">{{ $kas->keterangan }}</p>
                            @endif

                            <div class="flex items-center justify-between pt-1 text-xs">
                                <span class="text-slate-400">Pihak: <strong class="text-slate-700">{{ $kas->nama_pihak ?? '-' }}</strong></span>
                                <div class="flex items-center gap-2">
                                    @if($kas->file_bukti)
                                        <a href="{{ asset('storage/' . $kas->file_bukti) }}" target="_blank" class="text-navy-800 font-bold hover:underline">
                                            Bukti
                                        </a>
                                    @endif
                                    <form method="POST"
                                          action="{{ route('admin.keuangan.kas_sederhana.hapus', $kas->id) }}"
                                          onsubmit="return confirm('Hapus transaksi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 font-bold hover:underline p-1 min-h-[44px] flex items-center">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400">
                            <p class="font-bold text-slate-700 text-sm">Belum Ada Transaksi Kas</p>
                            <p class="text-xs text-slate-400 mt-1">Silakan tambahkan transaksi pemasukan atau pengeluaran.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination Kas --}}
                @if($daftarKasHarian->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $daftarKasHarian->links() }}
                    </div>
                @endif
            </div>
        </div>

        {{-- TAB 2: LAPORAN AKUNTANSI & BKU RESMI --}}
        <div x-show="tabAktif === 'laporan'" class="space-y-6">
            {{-- Kartu Akses Cepat Cetak Dokumen Resmi --}}
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Pusat Cetak Laporan Keuangan Resmi (A4)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Dokumen cetak resmi untuk akreditasi BAN-PDM Standar 7 (Pembiayaan) dan laporan yayasan.</p>
                    </div>
                    <span class="text-xs font-mono font-bold text-navy-800 bg-navy-50 px-2.5 py-1 rounded-lg">
                        Tahun {{ $tahun }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-4">
                    {{-- Cetak BKU --}}
                    <a href="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'bku']) }}"
                       target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-navy-800 hover:bg-navy-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900 group-hover:text-navy-900">Buku Kas Umum (BKU)</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Format standar mutasi kas</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-navy-800" />
                    </a>

                    {{-- Cetak Laba Rugi --}}
                    <a href="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'laba_rugi']) }}"
                       target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-emerald-600 hover:bg-emerald-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900 group-hover:text-emerald-900">Laporan Laba Rugi</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Surplus & defisit operasional</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-emerald-600" />
                    </a>

                    {{-- Cetak Neraca Saldo --}}
                    <a href="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'neraca_saldo']) }}"
                       target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-sky-600 hover:bg-sky-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900 group-hover:text-sky-900">Neraca Saldo</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Posisi debit & kredit berimbang</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-sky-600" />
                    </a>

                    {{-- Cetak Arus Kas --}}
                    <a href="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'arus_kas']) }}"
                       target="_blank"
                       class="p-4 rounded-xl border border-slate-200 hover:border-amber-600 hover:bg-amber-50/30 transition-all flex items-center justify-between group">
                        <div>
                            <div class="text-xs font-bold text-slate-900 group-hover:text-amber-900">Laporan Arus Kas</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Arus kas masuk & keluar bank</div>
                        </div>
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 text-slate-400 group-hover:text-amber-600" />
                    </a>
                </div>
            </div>

            {{-- Ringkasan Neraca Akuntansi (Double-Entry Overview) --}}
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Bagan Akun Perkiraan (Chart of Accounts)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pemetaan otomatis kategori transaksi ke 21 akun akuntansi standar PKBM.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-2.5 px-3 w-24">Kode Akun</th>
                                <th class="py-2.5 px-3">Nama Akun</th>
                                <th class="py-2.5 px-3 w-28">Kategori</th>
                                <th class="py-2.5 px-3 w-28 text-center">Saldo Normal</th>
                                <th class="py-2.5 px-3 w-36 text-right">Saldo Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($daftarAkun as $ak)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-2 px-3 font-mono font-bold text-navy-800">{{ $ak->kode_akun }}</td>
                                    <td class="py-2 px-3 font-medium text-slate-900">{{ $ak->nama_akun }}</td>
                                    <td class="py-2 px-3 text-slate-600 uppercase text-[10px] font-bold tracking-wider">{{ $ak->kategori }}</td>
                                    <td class="py-2 px-3 text-center text-slate-500 uppercase text-[10px]">{{ $ak->saldo_normal }}</td>
                                    <td class="py-2 px-3 text-right font-mono font-bold text-slate-800">Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- MODAL 1: CATAT PEMASUKAN KAS --}}
<dialog id="modal-catat-masuk" class="rounded-2xl p-0 w-full max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border border-slate-200">
    <div class="p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <x-komponen.ikon nama="plus" kelas="w-5 h-5 text-emerald-600" />
                </span>
                <div>
                    <h2 class="text-lg font-black text-slate-900">Catat Uang Masuk</h2>
                    <p class="text-xs text-slate-500">Penerimaan kas harian (BOSP, SPP, pendaftaran, donasi).</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-catat-masuk').close()" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg min-h-[44px] flex items-center">
                <x-komponen.ikon nama="x" kelas="w-5 h-5 text-slate-400" />
            </button>
        </div>

        <form method="POST" action="{{ route('admin.keuangan.kas_sederhana.simpan') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="jenis" value="masuk">

            {{-- Tanggal --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
            </div>

            {{-- Kategori Label Pemasukan --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Pemasukan <span class="text-rose-500">*</span></label>
                <select name="kategori_label_id" required class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
                    <option value="">Pilih Kategori Pemasukan...</option>
                    @foreach($kategoriMasuk as $km)
                        <option value="{{ $km->id }}">{{ $km->nama_label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Nominal --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Penerimaan (Rp) <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                    <input type="number" name="nominal" min="1" step="1000" placeholder="0" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-9 pr-3 py-2.5 focus:border-emerald-600 focus:ring-emerald-600 min-h-[44px]">
                </div>
            </div>

            {{-- Diterima Dari --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Diterima Dari (Pihak Pembayar / Instansi)</label>
                <input type="text" name="nama_pihak" placeholder="Contoh: Orang Tua Warga Belajar / Kemendikbudristek" class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
            </div>

            {{-- Keterangan / Uraian --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Uraian Singkat</label>
                <textarea name="keterangan" rows="2" placeholder="Catatan transaksi..." class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 p-2.5"></textarea>
            </div>

            {{-- Unggah Bukti Transaksi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Bukti Kuitansi / Transfer (Opsional)</label>
                <input type="file" name="file_bukti" accept="image/jpeg,image/png,application/pdf" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, PDF. Maksimal 3MB.</p>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-catat-masuk').close()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:text-slate-800 rounded-xl min-h-[44px]">
                    Batal
                </button>
                <x-komponen.ui.tombol type="submit" varian="emerald" ukuran="sm" ikon="check">
                    Simpan Pemasukan
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

{{-- MODAL 2: CATAT PENGELUARAN KAS --}}
<dialog id="modal-catat-keluar" class="rounded-2xl p-0 w-full max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border border-slate-200">
    <div class="p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <x-komponen.ikon nama="minus" kelas="w-5 h-5 text-rose-600" />
                </span>
                <div>
                    <h2 class="text-lg font-black text-slate-900">Catat Uang Keluar</h2>
                    <p class="text-xs text-slate-500">Pengeluaran kas operasional (Honor tutor, ATK, modul, utilitas).</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-catat-keluar').close()" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg min-h-[44px] flex items-center">
                <x-komponen.ikon nama="x" kelas="w-5 h-5 text-slate-400" />
            </button>
        </div>

        <form method="POST" action="{{ route('admin.keuangan.kas_sederhana.simpan') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="jenis" value="keluar">

            {{-- Tanggal --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 py-2.5 min-h-[44px]">
            </div>

            {{-- Kategori Label Pengeluaran --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Pengeluaran <span class="text-rose-500">*</span></label>
                <select name="kategori_label_id" required class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 py-2.5 min-h-[44px]">
                    <option value="">Pilih Kategori Pengeluaran...</option>
                    @foreach($kategoriKeluar as $kk)
                        <option value="{{ $kk->id }}">{{ $kk->nama_label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Nominal --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Belanja / Biaya (Rp) <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                    <input type="number" name="nominal" min="1" step="1000" placeholder="0" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-9 pr-3 py-2.5 focus:border-rose-600 focus:ring-rose-600 min-h-[44px]">
                </div>
            </div>

            {{-- Diserahkan Kepada --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Diserahkan Kepada (Penerima / Nama Toko / Vendor)</label>
                <input type="text" name="nama_pihak" placeholder="Contoh: Toko ATK Sinar Jaya / PLN / Nama Tutor" class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 py-2.5 min-h-[44px]">
            </div>

            {{-- Keterangan / Uraian --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Uraian Belanja</label>
                <textarea name="keterangan" rows="2" placeholder="Rincian belanja barang atau jasa..." class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 p-2.5"></textarea>
            </div>

            {{-- Unggah Bukti Transaksi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Unggah Bukti Struk / Nota / Faktur (Opsional)</label>
                <input type="file" name="file_bukti" accept="image/jpeg,image/png,application/pdf" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, PDF. Maksimal 3MB.</p>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-catat-keluar').close()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:text-slate-800 rounded-xl min-h-[44px]">
                    Batal
                </button>
                <x-komponen.ui.tombol type="submit" varian="merah" ukuran="sm" ikon="check">
                    Simpan Pengeluaran
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>
@endsection
