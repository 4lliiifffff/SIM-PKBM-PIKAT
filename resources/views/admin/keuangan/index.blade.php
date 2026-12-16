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

            {{-- Tombol Kelola Kategori Kas --}}
            <x-komponen.ui.tombol
                onclick="document.getElementById('modal-kelola-kategori').showModal()"
                varian="secondary"
                ukuran="sm"
                ikon="adjustments-horizontal"
                kelas="w-full sm:w-auto shadow-xs text-slate-700 bg-white border-slate-200 hover:bg-slate-50">
                Kelola Kategori Kas
            </x-komponen.ui.tombol>

            {{-- Tombol Impor Kas Pegawai Presensi Pikat --}}
            <x-komponen.ui.tombol
                onclick="document.getElementById('modal-impor-kas-pegawai').showModal()"
                varian="secondary"
                ukuran="sm"
                ikon="arrow-down-tray"
                kelas="w-full sm:w-auto shadow-xs text-indigo-700 bg-indigo-50/70 border-indigo-200 hover:bg-indigo-100">
                Impor Kas Pegawai Presensi
            </x-komponen.ui.tombol>

            {{-- Tombol Cetak BKU & Laporan Fleksibel --}}
            <x-komponen.ui.tombol
                onclick="document.getElementById('modal-cetak-keuangan').showModal()"
                varian="netral"
                ukuran="sm"
                ikon="printer"
                kelas="w-full sm:w-auto shadow-xs">
                Cetak Laporan / BKU
            </x-komponen.ui.tombol>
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
    <div x-data="{ 
        tabAktif: (new URLSearchParams(window.location.search)).get('tab') || '{{ $tab === 'laporan' ? 'laporan' : 'kas_harian' }}',
        pilihTab(namaTab) {
            this.tabAktif = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        }
    }" class="space-y-6">
        <div class="flex border-b border-slate-200 gap-2 overflow-x-auto pb-px">
            <button @click="pilihTab('kas_harian')"
                    :class="tabAktif === 'kas_harian' ? 'border-navy-800 text-navy-900 font-bold bg-navy-50/50' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 rounded-t-lg transition-colors whitespace-nowrap flex items-center gap-2 min-h-[44px]">
                <x-komponen.ikon nama="cash" kelas="w-4 h-4 text-navy-800" />
                <span>Buku Kas Harian (Pemasukan & Pengeluaran)</span>
                <span class="px-2 py-0.5 text-xs rounded-full bg-navy-100 text-navy-800 font-bold">{{ $daftarKasHarian->total() }}</span>
            </button>

            <button @click="pilihTab('laporan')"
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
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-slate-900">Bagan Akun Perkiraan (Chart of Accounts)</h2>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-navy-50 text-navy-800 border border-navy-200">
                                Standar BAN-PDM Standar 7
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">Pemetaan otomatis kategori transaksi ke akun akuntansi institusi PKBM. Akun inti institusi dilindungi dari penghapusan.</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="document.getElementById('modal-tambah-akun').showModal()"
                                class="px-3 py-2 text-xs font-bold rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition-colors flex items-center gap-1.5 shadow-xs">
                            <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5 text-navy-800" />
                            <span>Tambah Akun Baru</span>
                        </button>

                        <button type="button"
                                onclick="document.getElementById('modal-tambah-jurnal').showModal()"
                                class="px-3 py-2 text-xs font-bold rounded-xl bg-navy-800 hover:bg-navy-900 text-white transition-colors flex items-center gap-1.5 shadow-xs">
                            <x-komponen.ikon nama="document-plus" kelas="w-3.5 h-3.5 text-white" />
                            <span>Jurnal Penyesuaian</span>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-2.5 px-3 w-24">Kode Akun</th>
                                <th class="py-2.5 px-3">Nama Akun</th>
                                <th class="py-2.5 px-3 w-28">Kategori</th>
                                <th class="py-2.5 px-3 w-24 text-center">Saldo Normal</th>
                                <th class="py-2.5 px-3 w-36 text-right">Saldo Akhir</th>
                                <th class="py-2.5 px-3 w-32 text-center">Status Proteksi</th>
                                <th class="py-2.5 px-3 w-20 text-center">Aksi</th>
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
                                    <td class="py-2 px-3 text-center">
                                        @if($ak->is_system_core)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-navy-50 text-navy-800 border border-navy-200" title="Akun inti wajib akreditasi BAN-PDM">
                                                <x-komponen.ikon nama="lock-closed" kelas="w-2.5 h-2.5 text-navy-700" />
                                                <span>Inti BAN-PDM</span>
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600">
                                                Kustom
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        @if($ak->is_system_core)
                                            <span class="text-slate-300 cursor-not-allowed" title="Akun inti tidak dapat dihapus">-</span>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('admin.keuangan.akun.hapus', $ak->id) }}"
                                                  onsubmit="return confirm('Hapus akun perkiraan kustom {{ $ak->kode_akun }} - {{ $ak->nama_akun }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 text-[11px] font-bold">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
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
<x-komponen.ui.modal-operasional
    id="modal-catat-masuk"
    judul="Catat Uang Masuk"
    subjudul="Penerimaan kas harian (BOSP, SPP, pendaftaran, donasi sahabat PKBM)"
    ikon="plus"
    warnaIkon="emerald"
    lebar="lg"
    :formAction="route('admin.keuangan.kas_sederhana.simpan')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Simpan Pemasukan"
    varianSubmit="emerald">

    <input type="hidden" name="jenis" value="masuk">

    {{-- Tanggal --}}
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
    </div>

    {{-- Kategori Label Pemasukan --}}
    @php
        $opsiKatMasuk = [];
        foreach($kategoriMasuk as $km) {
            $opsiKatMasuk[$km->id] = $km->nama_label;
        }
    @endphp
    <div>
        <x-komponen.ui.dropdown-searchable
            name="kategori_label_id"
            id="pilih-kategori-masuk"
            label="Kategori Pemasukan *"
            :opsi="$opsiKatMasuk"
            :required="true"
            placeholder="Pilih Kategori Pemasukan..."
            searchPlaceholder="Ketik nama kategori..."
        />
    </div>

    {{-- Nominal --}}
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Penerimaan (Rp) <span class="text-rose-500">*</span></label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal" placeholder="0" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-10 pr-3 py-2.5 focus:border-emerald-600 focus:ring-emerald-600 min-h-[44px]">
        </div>
    </div>

    {{-- Diterima Dari --}}
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Diterima Dari (Pihak Pembayar / Instansi)</label>
        <input type="text" name="nama_pihak" placeholder="Contoh: Orang Tua Murid / Kemendikbudristek" class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 py-2.5 min-h-[44px]">
    </div>

    {{-- Keterangan / Uraian --}}
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Uraian Singkat</label>
        <textarea name="keterangan" rows="2" placeholder="Catatan transaksi..." class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-600 focus:ring-emerald-600 p-2.5"></textarea>
    </div>

    {{-- Unggah Bukti Transaksi --}}
    <div>
        <x-komponen.ui.drag-drop-upload
            name="file_bukti"
            label="Unggah Bukti Kuitansi / Transfer (Opsional)"
            accept="image/jpeg,image/png,application/pdf"
            :required="false"
            hint="Format: JPG, PNG, PDF (Maksimal 3MB)"
            height="h-28"
            :crop="false"
        />
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 2: CATAT PENGELUARAN KAS --}}
<x-komponen.ui.modal-operasional
    id="modal-catat-keluar"
    judul="Catat Uang Keluar"
    subjudul="Pengeluaran operasional (Honor tutor, ATK, modul, wifi, perawatan sarpras)"
    ikon="minus"
    warnaIkon="rose"
    lebar="lg"
    :formAction="route('admin.keuangan.kas_sederhana.simpan')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Simpan Pengeluaran"
    varianSubmit="danger">

    <input type="hidden" name="jenis" value="keluar">

    {{-- Tanggal --}}
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-600 focus:ring-rose-600 py-2.5 min-h-[44px]">
    </div>

    {{-- Kategori Label Pengeluaran --}}
    @php
        $opsiKatKeluar = [];
        foreach($kategoriKeluar as $kk) {
            $opsiKatKeluar[$kk->id] = $kk->nama_label;
        }
    @endphp
    <div>
        <x-komponen.ui.dropdown-searchable
            name="kategori_label_id"
            id="pilih-kategori-keluar"
            label="Kategori Pengeluaran *"
            :opsi="$opsiKatKeluar"
            :required="true"
            placeholder="Pilih Kategori Pengeluaran..."
            searchPlaceholder="Ketik nama kategori..."
        />
    </div>

    {{-- Nominal --}}
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Belanja / Biaya (Rp) <span class="text-rose-500">*</span></label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal" placeholder="0" required class="w-full text-sm font-mono font-bold rounded-xl border-slate-200 pl-10 pr-3 py-2.5 focus:border-rose-600 focus:ring-rose-600 min-h-[44px]">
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
        <x-komponen.ui.drag-drop-upload
            name="file_bukti"
            label="Unggah Bukti Struk / Nota / Faktur (Opsional)"
            accept="image/jpeg,image/png,application/pdf"
            :required="false"
            hint="Format: JPG, PNG, PDF (Maksimal 3MB)"
            height="h-28"
            :crop="false"
        />
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 3: CETAK LAPORAN KEUANGAN MULTI-PERIODE --}}
<x-komponen.ui.modal-operasional
    id="modal-cetak-keuangan"
    judul="Cetak Laporan Keuangan"
    subjudul="Pilih format laporan dan fleksibilitas periode (setengah bulan, rentang hari, bulanan, atau tahunan)"
    ikon="dokumen"
    warnaIkon="navy"
    lebar="xl"
    :formAction="route('admin.keuangan.cetak_laporan')"
    formMethod="GET"
    target="_blank"
    teksSubmit="Buka & Cetak Laporan (A4)"
    varianSubmit="primary">

    <div x-data="{ modeCetak: 'setengah_bulan' }" class="space-y-4">
        {{-- Pilihan Format Dokumen Laporan --}}
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                Jenis Laporan Keuangan <span class="text-rose-500">*</span>
            </label>
            <select name="jenis" required class="w-full text-xs font-medium rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                <option value="bku" selected>Buku Kas Umum (BKU) Operasional - Pemasukan, Pengeluaran & Saldo Berjalan</option>
                <option value="masuk">Rekap Penerimaan Kas Masuk Saja</option>
                <option value="keluar">Rekap Pengeluaran Kas Keluar Saja</option>
                <option value="arus_kas">Laporan Arus Kas (Cash Flow)</option>
                <option value="laba_rugi">Laporan Laba Rugi / Surplus-Defisit Operasional</option>
                <option value="neraca_saldo">Neraca Saldo (Trial Balance)</option>
            </select>
            <p class="text-[11px] text-slate-500 mt-1">Pilihan BKU mencantumkan saldo awal kumulatif per tanggal yang dipilih.</p>
        </div>

        {{-- Pemilihan Mode Periode --}}
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-2">
                Pilih Periode Waktu Cetak <span class="text-rose-500">*</span>
            </label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <label :class="modeCetak === 'setengah_bulan' ? 'border-navy-600 bg-navy-50/50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center min-h-[56px]">
                    <input type="radio" name="mode" value="setengah_bulan" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">Setengah Bulan</span>
                    <span class="text-[10px] text-slate-500 mt-0.5">Tgl 1-15 / 16-akhir</span>
                </label>

                <label :class="modeCetak === 'rentang_hari' ? 'border-navy-600 bg-navy-50/50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center min-h-[56px]">
                    <input type="radio" name="mode" value="rentang_hari" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">Rentang Hari</span>
                    <span class="text-[10px] text-slate-500 mt-0.5">Tgl awal s.d. akhir</span>
                </label>

                <label :class="modeCetak === 'bulan' ? 'border-navy-600 bg-navy-50/50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center min-h-[56px]">
                    <input type="radio" name="mode" value="bulan" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">1 Bulan Penuh</span>
                    <span class="text-[10px] text-slate-500 mt-0.5">Pilihan bulan & tahun</span>
                </label>

                <label :class="modeCetak === 'tahun' ? 'border-navy-600 bg-navy-50/50 text-navy-900 ring-1 ring-navy-600' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                       class="flex flex-col items-center justify-center p-3 rounded-xl border cursor-pointer transition-all text-center min-h-[56px]">
                    <input type="radio" name="mode" value="tahun" x-model="modeCetak" class="sr-only">
                    <span class="text-xs font-bold">1 Tahun Penuh</span>
                    <span class="text-[10px] text-slate-500 mt-0.5">Tahun anggaran</span>
                </label>
            </div>
        </div>

        {{-- Kontainer Parameter Periode Terpilih --}}
        {{-- Opsi 1: Rentang Hari Kustom --}}
        <div x-show="modeCetak === 'rentang_hari'" x-cloak class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_awal" :disabled="modeCetak !== 'rentang_hari'" value="{{ date('Y-m-01') }}" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_akhir" :disabled="modeCetak !== 'rentang_hari'" value="{{ date('Y-m-d') }}" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                </div>
            </div>
            <p class="text-[11px] text-slate-500">
                Pilih rentang hari bebas (misalnya 7 hari atau 2 pekan). Saldo awal dihitung otomatis dari mutasi sebelum tanggal mulai.
            </p>
        </div>

        {{-- Opsi 2: Setengah Bulan, Bulanan, atau Tahunan --}}
        <div x-show="modeCetak !== 'rentang_hari'" class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 space-y-3">
            <div class="grid grid-cols-1 gap-3"
                 :class="{
                     'sm:grid-cols-3': modeCetak === 'setengah_bulan',
                     'sm:grid-cols-2': modeCetak === 'bulan',
                     'sm:grid-cols-1': modeCetak === 'tahun'
                 }">
                {{-- Input Bulan --}}
                <div x-show="modeCetak === 'setengah_bulan' || modeCetak === 'bulan'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bulan</label>
                    <select name="bulan" :disabled="modeCetak === 'tahun' || modeCetak === 'rentang_hari'" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                        @php
                            $namaBulan = [1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'];
                        @endphp
                        @foreach($namaBulan as $blnAngka => $blnNama)
                            <option value="{{ $blnAngka }}" {{ (int)date('n') === $blnAngka ? 'selected' : '' }}>
                                {{ $blnNama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Input Paruh Waktu --}}
                <div x-show="modeCetak === 'setengah_bulan'">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Paruh Waktu</label>
                    <select name="paruh" :disabled="modeCetak !== 'setengah_bulan'" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                        <option value="1" {{ (int)date('j') <= 15 ? 'selected' : '' }}>Paruh Pertama (Tgl 01 s.d. 15)</option>
                        <option value="2" {{ (int)date('j') > 15 ? 'selected' : '' }}>Paruh Kedua (Tgl 16 s.d. Akhir Bulan)</option>
                    </select>
                </div>

                {{-- Input Tahun --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Anggaran</label>
                    <select name="tahun" :disabled="modeCetak === 'rentang_hari'" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                        @for($th = (int)date('Y') + 1; $th >= (int)date('Y') - 3; $th--)
                            <option value="{{ $th }}" {{ (int)date('Y') === $th ? 'selected' : '' }}>{{ $th }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <p x-show="modeCetak === 'setengah_bulan'" class="text-[11px] text-slate-500">
                Pencetakan setengah bulan menghitung saldo awal kumulatif sebelum tanggal 01 (paruh pertama) atau sebelum tanggal 16 (paruh kedua).
            </p>
            <p x-show="modeCetak === 'bulan'" class="text-[11px] text-slate-500">
                Mencetak rekap pembukuan satu bulan penuh (01 s.d. akhir bulan) dengan saldo awal per awal bulan.
            </p>
            <p x-show="modeCetak === 'tahun'" class="text-[11px] text-slate-500">
                Mencetak rekap pembukuan satu tahun anggaran penuh (01 Januari s.d. 31 Desember).
            </p>
        </div>

        {{-- Filter Kategori Kas (Opsional) --}}
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Filter Kategori Kas (Opsional)</label>
            <select name="kategori_id" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                <option value="">Semua Kategori Kas (Buku Kas Lengkap)</option>
                <optgroup label="Kategori Penerimaan / Pemasukan">
                    @foreach($kategoriMasuk as $km)
                        <option value="{{ $km->id }}">{{ $km->nama_label }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="Kategori Pengeluaran / Belanja">
                    @foreach($kategoriKeluar as $kk)
                        <option value="{{ $kk->id }}">{{ $kk->nama_label }}</option>
                    @endforeach
                </optgroup>
            </select>
        </div>

        {{-- Info Standar Dokumen Cetak --}}
        <div class="p-3 rounded-xl bg-navy-50/60 border border-navy-100 flex items-start gap-2.5 text-navy-800">
            <x-komponen.ikon nama="informasi" kelas="w-4 h-4 shrink-0 text-navy-600 mt-0.5" />
            <p class="text-[11px] leading-relaxed">
                Format laporan telah disesuaikan dengan lembar kerja A4 resmi PKBM Pintar Berbakat, lengkap dengan perhitungan saldo berjalan per transaksi, terbilang nominal, dan kolom pengesahan pimpinan.
            </p>
        </div>
    </div>
</x-komponen.ui.modal-operasional>

{{-- =========================================================================
     MODAL 4: KELOLA KATEGORI KAS DINAMIS (ADMIN & DUKUNGAN MASA DEPAN)
     ========================================================================= --}}
<x-komponen.ui.modal-operasional
    id="modal-kelola-kategori"
    judul="Kelola Master Kategori Kas"
    subjudul="Atur kategori pemasukan & pengeluaran operasional serta pemetaan akunnya"
    ikon="adjustments-horizontal"
    warnaIkon="navy"
    lebar="3xl">

    <div x-data="{
        tabKategori: 'daftar',
        searchKategori: '',
        filterJenis: 'semua',
        formEdit: {
            id: null,
            nama_label: '',
            jenis: 'keluar',
            kode_akun_pemetaan: '',
            deskripsi: '',
            is_aktif: true,
            urutan: 1
        },
        bukaEdit(kat) {
            this.formEdit = {
                id: kat.id,
                nama_label: kat.nama_label,
                jenis: kat.jenis,
                kode_akun_pemetaan: kat.kode_akun_pemetaan || '',
                deskripsi: kat.deskripsi || '',
                is_aktif: kat.is_aktif ? true : false,
                urutan: kat.urutan || 1
            };
            this.tabKategori = 'edit';
        }
    }" class="space-y-4">

        {{-- Navigasi Tab Mini Modal --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 border-b border-slate-200 pb-2.5">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="tabKategori = 'daftar'"
                        :class="tabKategori === 'daftar' ? 'bg-navy-900 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs transition-all flex items-center gap-2">
                    <x-komponen.ikon nama="list-bullet" kelas="w-4 h-4 shrink-0" />
                    <span>Daftar Kategori</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                          :class="tabKategori === 'daftar' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">{{ count($daftarSemuaKategori) }}</span>
                </button>
                <button type="button"
                        @click="tabKategori = 'tambah'"
                        :class="tabKategori === 'tambah' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs transition-all flex items-center gap-2">
                    <x-komponen.ikon nama="plus" kelas="w-4 h-4 shrink-0" />
                    <span>Tambah Kategori</span>
                </button>
                <button type="button"
                        x-show="tabKategori === 'edit'"
                        x-cloak
                        class="px-3.5 py-2 min-h-[40px] rounded-xl text-xs transition-all flex items-center gap-2 bg-amber-600 text-white font-bold shadow-xs">
                    <x-komponen.ikon nama="pencil-square" kelas="w-4 h-4 shrink-0" />
                    <span>Edit Kategori</span>
                </button>
            </div>
            <div class="text-[11px] font-medium text-slate-500 hidden sm:block">
                Total: <strong class="text-slate-800">{{ count($daftarSemuaKategori) }}</strong> Label Terdaftar
            </div>
        </div>

        {{-- SUB-TAB 1: DAFTAR KATEGORI KAS --}}
        <div x-show="tabKategori === 'daftar'" class="space-y-3.5">
            {{-- Toolbar Filter & Pencarian Cepat --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                {{-- Input Pencarian Real-Time --}}
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="magnifying-glass" kelas="w-4 h-4" />
                    </span>
                    <input type="text"
                           x-model="searchKategori"
                           placeholder="Cari nama kategori atau kode akun..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 bg-white focus:border-navy-800 focus:ring-1 focus:ring-navy-800 min-h-[40px]">
                </div>

                {{-- Filter Jenis Kas --}}
                <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-xl shrink-0">
                    <button type="button"
                            @click="filterJenis = 'semua'"
                            :class="filterJenis === 'semua' ? 'bg-white text-navy-950 font-bold shadow-2xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3 py-1.5 rounded-lg text-xs transition-all">
                        Semua
                    </button>
                    <button type="button"
                            @click="filterJenis = 'masuk'"
                            :class="filterJenis === 'masuk' ? 'bg-emerald-600 text-white font-bold shadow-2xs' : 'text-slate-600 hover:text-emerald-700'"
                            class="px-3 py-1.5 rounded-lg text-xs transition-all">
                        Masuk (+)
                    </button>
                    <button type="button"
                            @click="filterJenis = 'keluar'"
                            :class="filterJenis === 'keluar' ? 'bg-rose-600 text-white font-bold shadow-2xs' : 'text-slate-600 hover:text-rose-700'"
                            class="px-3 py-1.5 rounded-lg text-xs transition-all">
                        Keluar (-)
                    </button>
                </div>
            </div>

            {{-- TAMPILAN DESKTOP: TABEL RELASIONAL (hidden md:block) --}}
            <div class="hidden md:block max-h-[380px] overflow-y-auto border border-slate-200 rounded-xl shadow-2xs">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="sticky top-0 bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px] z-10">
                        <tr>
                            <th class="py-2.5 px-3">Nama Label Kategori</th>
                            <th class="py-2.5 px-3 w-28 text-center">Jenis</th>
                            <th class="py-2.5 px-3">Pemetaan Akun Akuntansi (COA)</th>
                            <th class="py-2.5 px-3 w-20 text-center">Status</th>
                            <th class="py-2.5 px-3 w-24 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($daftarSemuaKategori as $kat)
                            <tr x-show="(filterJenis === 'semua' || filterJenis === '{{ $kat->jenis }}') && ('{{ strtolower(addslashes($kat->nama_label . ' ' . $kat->kode_akun_pemetaan . ' ' . ($kat->akunPemetaan->nama_akun ?? ''))) }}'.includes(searchKategori.toLowerCase().trim()))"
                                class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-2.5 px-3">
                                    <div class="font-bold text-slate-900">{{ $kat->nama_label }}</div>
                                    @if($kat->deskripsi)
                                        <div class="text-[10px] text-slate-500 font-normal mt-0.5">{{ $kat->deskripsi }}</div>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    @if($kat->jenis === 'masuk')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Masuk (+)</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            <span>Keluar (-)</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3">
                                    @if($kat->akunPemetaan)
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-mono font-bold text-navy-900 bg-navy-50 border border-navy-100 px-1.5 py-0.5 rounded text-[11px]">{{ $kat->akunPemetaan->kode_akun }}</span>
                                            <span class="text-slate-700 text-[11px] font-medium">{{ $kat->akunPemetaan->nama_akun }}</span>
                                            <span class="text-[10px] text-slate-400 font-mono">({{ $kat->akunPemetaan->kategori }})</span>
                                        </div>
                                    @elseif($kat->kode_akun_pemetaan)
                                        <span class="font-mono text-slate-600 text-[11px]">{{ $kat->kode_akun_pemetaan }}</span>
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">Otomatis (Akun Lain-Lain)</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    @if($kat->is_aktif)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Aktif</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Nonaktif</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        {{-- Tombol Edit --}}
                                        <button type="button"
                                                @click="bukaEdit({{ json_encode($kat) }})"
                                                class="p-1.5 text-slate-600 hover:text-navy-900 hover:bg-slate-100 rounded-lg transition-colors"
                                                title="Edit Kategori">
                                            <x-komponen.ikon nama="pencil-square" kelas="w-4 h-4" />
                                        </button>

                                        {{-- Tombol Hapus / Nonaktifkan --}}
                                        <form method="POST"
                                              action="{{ route('admin.keuangan.kategori.hapus', $kat->id) }}"
                                              onsubmit="return confirm('Hapus atau nonaktifkan kategori kas {{ $kat->nama_label }}?');"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                                    title="Hapus / Nonaktifkan">
                                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">Belum ada kategori kas yang terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- TAMPILAN MOBILE: KARTU-KARTU RESPONSIF (block md:hidden) --}}
            <div class="block md:hidden space-y-3 max-h-[420px] overflow-y-auto pr-1">
                @forelse($daftarSemuaKategori as $kat)
                    <div x-show="(filterJenis === 'semua' || filterJenis === '{{ $kat->jenis }}') && ('{{ strtolower(addslashes($kat->nama_label . ' ' . $kat->kode_akun_pemetaan . ' ' . ($kat->akunPemetaan->nama_akun ?? ''))) }}'.includes(searchKategori.toLowerCase().trim()))"
                         class="bg-white border border-slate-200 rounded-2xl p-3.5 shadow-2xs flex flex-col gap-3 transition-all">
                        
                        {{-- Baris 1: Nama Kategori, Badge Jenis & Status --}}
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-snug">
                                    {{ $kat->nama_label }}
                                </h4>
                                @if($kat->deskripsi)
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        {{ $kat->deskripsi }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-col items-end gap-1 shrink-0">
                                @if($kat->jenis === 'masuk')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Masuk (+)</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <span>Keluar (-)</span>
                                    </span>
                                @endif

                                @if($kat->is_aktif)
                                    <span class="text-[10px] font-bold text-emerald-700 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold text-slate-400 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Baris 2: Pemetaan Akun Akuntansi (COA) --}}
                        <div class="p-2.5 bg-slate-50 border border-slate-200/80 rounded-xl flex items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-6 h-6 rounded-lg bg-navy-50 text-navy-800 flex items-center justify-center shrink-0">
                                    <x-komponen.ikon nama="building-library" kelas="w-3.5 h-3.5 text-navy-800" />
                                </span>
                                <div class="min-w-0 truncate">
                                    @if($kat->akunPemetaan)
                                        <span class="font-mono font-bold text-navy-950 text-xs">{{ $kat->akunPemetaan->kode_akun }}</span>
                                        <span class="text-slate-600 text-xs truncate"> - {{ $kat->akunPemetaan->nama_akun }}</span>
                                    @elseif($kat->kode_akun_pemetaan)
                                        <span class="font-mono text-slate-700 font-bold text-xs">{{ $kat->kode_akun_pemetaan }}</span>
                                    @else
                                        <span class="text-slate-400 italic text-xs">Otomatis (Akun Lain-Lain)</span>
                                    @endif
                                </div>
                            </div>
                            @if($kat->akunPemetaan)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-200/70 text-slate-700 shrink-0">
                                    {{ $kat->akunPemetaan->kategori }}
                                </span>
                            @endif
                        </div>

                        {{-- Baris 3: Tombol Aksi Sentuh Jempol Ergonomis (Touch Target >= 44x44px) --}}
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                            <button type="button"
                                    @click="bukaEdit({{ json_encode($kat) }})"
                                    class="min-h-[44px] flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-800 rounded-xl font-bold text-xs active:scale-95 transition-all">
                                <x-komponen.ikon nama="pencil-square" kelas="w-4 h-4 text-slate-600" />
                                <span>Edit Kategori</span>
                            </button>

                            <form method="POST"
                                  action="{{ route('admin.keuangan.kategori.hapus', $kat->id) }}"
                                  onsubmit="return confirm('Hapus atau nonaktifkan kategori kas {{ $kat->nama_label }}?');"
                                  class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="min-h-[44px] w-full flex items-center justify-center gap-1.5 px-3 py-2 bg-rose-50 hover:bg-rose-100 active:bg-rose-200 text-rose-700 border border-rose-200 rounded-xl font-bold text-xs active:scale-95 transition-all">
                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4 text-rose-600" />
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center bg-slate-50 border border-slate-200 rounded-2xl">
                        <x-komponen.ikon nama="inbox" kelas="w-8 h-8 text-slate-300 mx-auto mb-2" />
                        <p class="text-xs text-slate-500 font-medium">Belum ada kategori kas yang terdaftar.</p>
                    </div>
                @endforelse
            </div>

            {{-- Informasi Integritas Data --}}
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-[11px] text-slate-600 flex items-start gap-2.5">
                <x-komponen.ikon nama="information-circle" kelas="w-4 h-4 text-navy-600 shrink-0 mt-0.5" />
                <p class="leading-relaxed">Kategori yang sudah memiliki riwayat transaksi akan otomatis dinonaktifkan (tidak dihapus fisik) untuk menjaga integritas pembukuan masa lalu.</p>
            </div>
        </div>

        {{-- SUB-TAB 2: FORM TAMBAH KATEGORI BARU --}}
        <div x-show="tabKategori === 'tambah'" class="space-y-4">
            <form method="POST" action="{{ route('admin.keuangan.kategori.simpan') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    {{-- Nama Kategori --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nama Label Kategori Kas <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               name="nama_label"
                               required
                               placeholder="Contoh: Biaya Wisuda & Pelepasan Murid"
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-1 focus:ring-navy-800 py-2.5 min-h-[44px]">
                    </div>

                    {{-- Jenis Kas (Toggle Segmented Ramah Jempol) --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Jenis Aliran Kas <span class="text-rose-500">*</span>
                        </label>
                        <div x-data="{ selectedJenis: 'keluar' }" class="grid grid-cols-2 gap-2">
                            <label class="relative flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] transition-all"
                                   :class="selectedJenis === 'masuk' ? 'bg-emerald-50 border-emerald-500 text-emerald-800 font-bold ring-2 ring-emerald-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                <input type="radio" name="jenis" value="masuk" x-model="selectedJenis" class="sr-only">
                                <span class="text-xs">Uang Masuk (+)</span>
                            </label>
                            <label class="relative flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] transition-all"
                                   :class="selectedJenis === 'keluar' ? 'bg-rose-50 border-rose-500 text-rose-800 font-bold ring-2 ring-rose-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                <input type="radio" name="jenis" value="keluar" x-model="selectedJenis" class="sr-only">
                                <span class="text-xs">Uang Keluar (-)</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Akun Induk Pemetaan --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Pemetaan Akun Akuntansi / COA (Opsional)
                    </label>
                    <select name="kode_akun_pemetaan" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-1 focus:ring-navy-800 py-2.5 min-h-[44px]">
                        <option value="">Otomatis Dipetakan ke Akun Lain-Lain (Default Aman)</option>
                        <optgroup label="Akun Pendapatan (Kode 4xxx)">
                            @foreach($daftarAkun->where('kategori', 'pendapatan') as $ak)
                                <option value="{{ $ak->kode_akun }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Akun Beban Operasional (Kode 5xxx)">
                            @foreach($daftarAkun->where('kategori', 'beban') as $ak)
                                <option value="{{ $ak->kode_akun }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Akun Aset & Kas (Kode 1xxx)">
                            @foreach($daftarAkun->where('kategori', 'aset') as $ak)
                                <option value="{{ $ak->kode_akun }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1">Jika dikosongkan, sistem secara otomatis mengaitkan uang masuk ke Akun 4199 dan uang keluar ke Akun 5299.</p>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Deskripsi Kategori</label>
                    <textarea name="deskripsi" rows="2" placeholder="Keterangan singkat penggunaan kategori kas ini..." class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-1 focus:ring-navy-800 p-2.5"></textarea>
                </div>

                {{-- Tombol Aksi Formulir --}}
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button"
                            @click="tabKategori = 'daftar'"
                            class="min-h-[44px] w-full sm:w-auto px-4 py-2.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="min-h-[44px] w-full sm:w-auto px-5 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:scale-95 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2">
                        <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                        <span>Simpan Kategori Baru</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- SUB-TAB 3: FORM EDIT KATEGORI --}}
        <div x-show="tabKategori === 'edit'" class="space-y-4">
            <form method="POST" :action="'/admin/keuangan/kategori/' + formEdit.id" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    {{-- Nama Kategori --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nama Label Kategori Kas <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               name="nama_label"
                               x-model="formEdit.nama_label"
                               required
                               placeholder="Nama kategori..."
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-1 focus:ring-navy-800 py-2.5 min-h-[44px]">
                    </div>

                    {{-- Jenis Kas (Toggle Segmented) --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Jenis Aliran Kas <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="relative flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] transition-all"
                                   :class="formEdit.jenis === 'masuk' ? 'bg-emerald-50 border-emerald-500 text-emerald-800 font-bold ring-2 ring-emerald-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                <input type="radio" name="jenis" value="masuk" x-model="formEdit.jenis" class="sr-only">
                                <span class="text-xs">Uang Masuk (+)</span>
                            </label>
                            <label class="relative flex items-center justify-center p-2.5 rounded-xl border cursor-pointer min-h-[44px] transition-all"
                                   :class="formEdit.jenis === 'keluar' ? 'bg-rose-50 border-rose-500 text-rose-800 font-bold ring-2 ring-rose-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'">
                                <input type="radio" name="jenis" value="keluar" x-model="formEdit.jenis" class="sr-only">
                                <span class="text-xs">Uang Keluar (-)</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Akun Induk Pemetaan --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Pemetaan Akun Akuntansi / COA (Opsional)
                    </label>
                    <select name="kode_akun_pemetaan" x-model="formEdit.kode_akun_pemetaan" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-1 focus:ring-navy-800 py-2.5 min-h-[44px]">
                        <option value="">Otomatis Dipetakan ke Akun Lain-Lain (Default Aman)</option>
                        <optgroup label="Akun Pendapatan (Kode 4xxx)">
                            @foreach($daftarAkun->where('kategori', 'pendapatan') as $ak)
                                <option value="{{ $ak->kode_akun }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Akun Beban Operasional (Kode 5xxx)">
                            @foreach($daftarAkun->where('kategori', 'beban') as $ak)
                                <option value="{{ $ak->kode_akun }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Akun Aset & Kas (Kode 1xxx)">
                            @foreach($daftarAkun->where('kategori', 'aset') as $ak)
                                <option value="{{ $ak->kode_akun }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Deskripsi Kategori</label>
                    <textarea name="deskripsi" x-model="formEdit.deskripsi" rows="2" placeholder="Keterangan singkat..." class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-800 focus:ring-1 focus:ring-navy-800 p-2.5"></textarea>
                </div>

                {{-- Status Aktif Toggle --}}
                <div class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-xl">
                    <input type="checkbox"
                           id="edit-is-aktif"
                           name="is_aktif"
                           value="1"
                           x-model="formEdit.is_aktif"
                           class="w-4 h-4 rounded text-navy-800 focus:ring-navy-800 border-slate-300">
                    <label for="edit-is-aktif" class="text-xs font-semibold text-slate-700 cursor-pointer">
                        Aktifkan Kategori (Kategori yang aktif akan muncul di formulir pencatatan kas harian)
                    </label>
                </div>

                {{-- Tombol Aksi Formulir Edit --}}
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button"
                            @click="tabKategori = 'daftar'"
                            class="min-h-[44px] w-full sm:w-auto px-4 py-2.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="min-h-[44px] w-full sm:w-auto px-5 py-2.5 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 active:scale-95 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2">
                        <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-komponen.ui.modal-operasional>

{{-- =========================================================================
     MODAL 5: TAMBAH BAGAN AKUN PERKIRAAN BARU (AKUNTAN / ADVANCED MODE)
     ========================================================================= --}}
<x-komponen.ui.modal-operasional
    id="modal-tambah-akun"
    judul="Tambah Bagan Akun Perkiraan (COA)"
    subjudul="Tambah akun buku besar baru untuk perluasan klasifikasi akuntansi"
    ikon="plus"
    warnaIkon="navy"
    lebar="lg"
    :formAction="route('admin.keuangan.akun.simpan')"
    formMethod="POST"
    teksSubmit="Simpan Akun Perkiraan"
    varianSubmit="primary">

    <div class="space-y-3">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Akun <span class="text-rose-500">*</span></label>
                <input type="text"
                       name="kode_akun"
                       required
                       placeholder="Misal: 1105 / 5208"
                       class="w-full text-xs font-mono rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Akun <span class="text-rose-500">*</span></label>
                <select name="kategori" required class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                    <option value="aset">Aset / Harta (1xxx)</option>
                    <option value="kewajiban">Kewajiban / Utang (2xxx)</option>
                    <option value="ekuitas">Ekuitas / Modal (3xxx)</option>
                    <option value="pendapatan">Pendapatan (4xxx)</option>
                    <option value="beban" selected>Beban Operasional (5xxx)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Akun Perkiraan <span class="text-rose-500">*</span></label>
            <input type="text"
                   name="nama_akun"
                   required
                   placeholder="Misal: Bank BJB Operasional PKBM"
                   class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Saldo Normal <span class="text-rose-500">*</span></label>
                <select name="saldo_normal" required class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
                    <option value="debit" selected>Debit (Bertambah di Debit)</option>
                    <option value="kredit">Kredit (Bertambah di Kredit)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Saldo Awal (Rp)</label>
                <input type="text" inputmode="numeric" autocomplete="off" data-rupiah
                       name="saldo_awal"
                       value="0"
                       class="w-full text-xs font-mono rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2.5 min-h-[44px]">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Peruntukan Akun</label>
            <textarea name="deskripsi" rows="2" placeholder="Catatan peruntukan akun buku besar ini..." class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 p-2.5"></textarea>
        </div>

        <input type="hidden" name="is_aktif" value="1">
    </div>
</x-komponen.ui.modal-operasional>

{{-- =========================================================================
     MODAL 6: JURNAL PENYESUAIAN MANUAL (MULTI-ROW BALANCED DEBIT/CREDIT)
     ========================================================================= --}}
<x-komponen.ui.modal-operasional
    id="modal-tambah-jurnal"
    judul="Jurnal Penyesuaian & Umum Manual"
    subjudul="Pencatatan penyesuaian akuntansi berimbang (Debit & Kredit Seimbang)"
    ikon="document-plus"
    warnaIkon="navy"
    lebar="3xl"
    :formAction="route('admin.keuangan.jurnal.simpan')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Posting Jurnal Umum"
    varianSubmit="primary">

    <div x-data="{
        rows: [
            { akun_id: '', debit: 0, kredit: 0, keterangan_baris: '' },
            { akun_id: '', debit: 0, kredit: 0, keterangan_baris: '' }
        ],
        tambahBaris() {
            this.rows.push({ akun_id: '', debit: 0, kredit: 0, keterangan_baris: '' });
        },
        hapusBaris(index) {
            if (this.rows.length > 2) {
                this.rows.splice(index, 1);
            }
        },
        get totalDebit() {
            return this.rows.reduce((sum, r) => sum + (parseFloat(r.debit) || 0), 0);
        },
        get totalKredit() {
            return this.rows.reduce((sum, r) => sum + (parseFloat(r.kredit) || 0), 0);
        },
        get selisih() {
            return Math.abs(this.totalDebit - this.totalKredit);
        },
        get isBalanced() {
            return this.totalDebit > 0 && Math.abs(this.totalDebit - this.totalKredit) < 0.01;
        }
    }" class="space-y-4">

        {{-- Header Transaksi Jurnal --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2 min-h-[44px]">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Referensi (Opsional)</label>
                <input type="text" name="nomor_referensi" placeholder="Misal: ADJ-2026/10-01" class="w-full text-xs font-mono rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2 min-h-[44px]">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Uraian / Keterangan Jurnal <span class="text-rose-500">*</span></label>
            <input type="text" name="uraian" required placeholder="Contoh: Penyusutan Inventaris Komputer Lab Pembelajaran Bulan Oktober 2026" class="w-full text-xs rounded-xl border-slate-200 focus:border-navy-600 focus:ring-navy-600 py-2 min-h-[44px]">
        </div>

        {{-- Unggah Bukti Lampiran Jurnal --}}
        <div>
            <x-komponen.ui.drag-drop-upload
                name="dokumen_bukti"
                label="Dokumen Lampiran Bukti (Opsional)"
                accept="image/jpeg,image/png,application/pdf"
                :required="false"
                hint="Format: JPG, PNG, PDF (Maksimal 5MB)"
                height="h-28"
                :crop="false"
            />
        </div>

        {{-- Tabel Multi-Baris Debit & Kredit --}}
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <div class="p-2.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-700">Rincian Akun & Mutasi Berimbang</span>
                <button type="button" @click="tambahBaris()" class="text-xs font-bold text-navy-800 hover:text-navy-950 flex items-center gap-1">
                    <x-komponen.ikon nama="plus-circle" kelas="w-3.5 h-3.5" />
                    <span>Tambah Baris Akun</span>
                </button>
            </div>

            <div class="p-3 space-y-2.5 max-h-[300px] overflow-y-auto">
                <template x-for="(row, idx) in rows" :key="idx">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center p-2 rounded-lg bg-slate-50/50 border border-slate-100">
                        {{-- Pilih Akun --}}
                        <div class="sm:col-span-5">
                            <select :name="'akun_id[' + idx + ']'" x-model="row.akun_id" required class="w-full text-xs rounded-lg border-slate-200 py-1.5 focus:border-navy-600 focus:ring-navy-600">
                                <option value="">-- Pilih Akun Perkiraan --</option>
                                @foreach($daftarAkun as $ak)
                                    <option value="{{ $ak->id }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }} ({{ $ak->kategori }})</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Debit --}}
                        <div class="sm:col-span-3">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-[10px] text-slate-500 font-mono font-bold">Rp</span>
                                <input type="hidden" :name="'debit[' + idx + ']'" :value="row.debit">
                                <input type="text" inputmode="numeric" autocomplete="off"
                                       :value="row.debit ? Number(row.debit).toLocaleString('id-ID') : ''"
                                       @input="row.debit = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(row.debit)"
                                       placeholder="Debit (0)" class="w-full text-xs font-mono rounded-lg border-slate-200 pl-7 pr-2 py-1.5 focus:border-navy-600 focus:ring-navy-600">
                            </div>
                        </div>

                        {{-- Kredit --}}
                        <div class="sm:col-span-3">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-2 flex items-center text-[10px] text-slate-500 font-mono font-bold">Rp</span>
                                <input type="hidden" :name="'kredit[' + idx + ']'" :value="row.kredit">
                                <input type="text" inputmode="numeric" autocomplete="off"
                                       :value="row.kredit ? Number(row.kredit).toLocaleString('id-ID') : ''"
                                       @input="row.kredit = window.parseAngkaId($event.target.value); $event.target.value = window.formatAngkaId(row.kredit)"
                                       placeholder="Kredit (0)" class="w-full text-xs font-mono rounded-lg border-slate-200 pl-7 pr-2 py-1.5 focus:border-navy-600 focus:ring-navy-600">
                            </div>
                        </div>

                        {{-- Tombol Hapus Baris --}}
                        <div class="sm:col-span-1 text-center">
                            <button type="button" @click="hapusBaris(idx)" x-show="rows.length > 2" class="text-rose-500 hover:text-rose-700 p-1" title="Hapus Baris">
                                <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Kalkulator Live Keseimbangan (Balance Box) --}}
            <div class="p-3 bg-slate-100/70 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-4">
                    <div>
                        <span class="text-slate-500">Total Debit:</span>
                        <strong class="font-mono text-slate-800 ml-1">Rp <span x-text="new Intl.NumberFormat('id-ID').format(totalDebit)"></span></strong>
                    </div>
                    <div>
                        <span class="text-slate-500">Total Kredit:</span>
                        <strong class="font-mono text-slate-800 ml-1">Rp <span x-text="new Intl.NumberFormat('id-ID').format(totalKredit)"></span></strong>
                    </div>
                </div>

                <div>
                    <span x-show="isBalanced" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        <x-komponen.ikon nama="check-circle" kelas="w-3.5 h-3.5 text-emerald-700" />
                        <span>SEIMBANG (Balanced)</span>
                    </span>
                    <span x-show="!isBalanced" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                        <x-komponen.ikon nama="exclamation-circle" kelas="w-3.5 h-3.5 text-rose-700" />
                        <span>TIDAK SEIMBANG (Selisih: Rp <span x-text="new Intl.NumberFormat('id-ID').format(selisih)"></span>)</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 7: IMPOR KAS HONOR PEGAWAI DARI PRESENSI PIKAT --}}
<x-komponen.ui.modal-operasional
    id="modal-impor-kas-pegawai"
    judul="Impor Rekap Kas Honor Pegawai"
    subjudul="Integrasi otomatis pembukuan honor kehadiran & lembur pegawai dari Presensi Pikat"
    ikon="arrow-down-tray"
    warnaIkon="indigo"
    lebar="lg"
    :formAction="route('admin.keuangan.kas_pegawai_presensi.import')"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Proses & Catat ke Buku Kas"
    varianSubmit="primary">

    <div class="space-y-4">
        {{-- Banner Edukasi Integrasi --}}
        <div class="p-3.5 rounded-xl bg-indigo-50/80 border border-indigo-200 text-xs text-indigo-900 flex items-start gap-3">
            <x-komponen.ikon nama="information-circle" kelas="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" />
            <div class="space-y-1">
                <p class="font-bold">Integrasi Ekosistem Presensi Pikat</p>
                <p class="text-slate-600 leading-relaxed">
                    Unggah berkas rekapitulasi honor pegawai (JSON atau CSV) dari Presensi Pikat (Menu Payroll &gt; Tab Honor Pegawai). Pengeluaran honor kehadiran harian dan lembur/rapat akan dicatat otomatis ke Buku Kas Umum sesuai tarif masing-masing peran (<strong>Administrator</strong> &amp; <strong>Kepala Sekolah</strong>).
                </p>
            </div>
        </div>

        {{-- Mode Pembukuan Kas --}}
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Mode Pembukuan Buku Kas Umum <span class="text-rose-500">*</span></label>
            <select name="mode_pembukuan" class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 py-2.5 min-h-[44px]">
                <option value="per_role" selected>Terpisah per Peran — Administrator &amp; Kepala Sekolah (Direkomendasikan)</option>
                <option value="per_pegawai">Terpisah per Pegawai (1 Transaksi Kas per Akun)</option>
                <option value="gabungan">Gabungan (1 Transaksi Kas Total)</option>
            </select>
        </div>

        {{-- Tanggal Pembukuan Transaksi Kas --}}
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pembukuan Kas <span class="text-rose-500">*</span></label>
            <input type="date" name="tanggal_pembukuan" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-600 focus:ring-indigo-600 py-2.5 min-h-[44px]">
        </div>

        {{-- Unggah File JSON/CSV Rekapitulasi Pegawai --}}
        <div>
            <x-komponen.ui.drag-drop-upload
                name="file_rekap_pegawai"
                label="Berkas Rekapitulasi Pegawai (JSON / CSV)"
                accept=".json,.csv,text/csv,application/json"
                :required="true"
                hint="Format: JSON atau CSV hasil ekspor Presensi Pikat (Maks. 5MB)"
                height="h-28"
                :crop="false"
            />
        </div>
    </div>
</x-komponen.ui.modal-operasional>
@endsection
