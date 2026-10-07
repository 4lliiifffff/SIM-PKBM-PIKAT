@extends('layouts.admin')

@section('judul_halaman', 'Buku Besar & Akuntansi Keuangan Lembaga')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-3">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Admin</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-bold">Keuangan & Buku Besar</span>
    </nav>
@endsection

@section('konten')
<div class="space-y-6">

    {{-- Header Modul --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Buku Besar & Akuntansi Lembaga</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Sistem pencatatan akuntansi institusi terpadu (*General Ledger*), jurnal umum berimbang, dan laporan keuangan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            {{-- Filter Tahun Pembukuan Searchable --}}
            @php
                $opsiTahunKeuangan = [];
                for ($y = date('Y') + 1; $y >= 2023; $y--) {
                    $opsiTahunKeuangan[(string)$y] = 'Tahun ' . $y;
                }
            @endphp
            <form method="GET" action="{{ route('admin.keuangan.index') }}" class="w-full sm:w-36">
                <input type="hidden" name="tab" value="{{ $tab }}">
                @if($akunTerpilih)
                    <input type="hidden" name="akun_id" value="{{ $akunTerpilih->id }}">
                @endif
                <x-komponen.ui.dropdown-searchable
                    name="tahun"
                    :value="$tahun"
                    :opsi="$opsiTahunKeuangan"
                    :autoSubmit="true"
                    searchPlaceholder="Cari tahun..."
                    ukuran="sm"
                />
            </form>

            {{-- Tombol Catat Jurnal Baru --}}
            <x-komponen.ui.tombol onclick="document.getElementById('modal-catat-jurnal').showModal()"
                                   varian="emerald" ukuran="sm" ikon="plus" kelas="flex-1 sm:flex-none">
                Catat Jurnal Umum
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Ringkasan Metrik Finansial Lembaga --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Aset & Kas/Bank',
            'nilai'   => 'Rp ' . number_format($ringkasan['total_aset'], 0, ',', '.'),
            'subteks' => 'Posisi Saldo Kas, Bank & Piutang',
            'warna'   => 'emerald',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Pendapatan Lembaga',
            'nilai'   => 'Rp ' . number_format($ringkasan['total_pendapatan'], 0, ',', '.'),
            'subteks' => 'SPP, BOSP, Hibah, Kursus Vokasi',
            'warna'   => 'sky',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Beban Operasional',
            'nilai'   => 'Rp ' . number_format($ringkasan['total_beban'], 0, ',', '.'),
            'subteks' => 'Honor Tutor, Modul, Listrik, ATK',
            'warna'   => 'rose',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Surplus / Defisit Berjalan',
            'nilai'   => ($ringkasan['surplus_defisit'] >= 0 ? '+Rp ' : '-Rp ') . number_format(abs($ringkasan['surplus_defisit']), 0, ',', '.'),
            'subteks' => $ringkasan['surplus_defisit'] >= 0 ? 'Surplus Operasional Sehat' : 'Defisit Operasional',
            'warna'   => $ringkasan['surplus_defisit'] >= 0 ? 'emerald' : 'amber',
        ])
    </div>

    {{-- Navigasi Tab Utama --}}
    <div x-data="{ tabAktif: '{{ $tab }}' }" class="space-y-6">
        <div class="flex border-b border-slate-200 gap-2 overflow-x-auto pb-px">
            <button @click="tabAktif = 'kas_harian'"
                    :class="tabAktif === 'kas_harian' ? 'border-navy-800 text-navy-900 font-bold bg-navy-50/50' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 rounded-t-lg transition-colors whitespace-nowrap flex items-center gap-2">
                <x-komponen.ikon nama="cash" kelas="w-4 h-4 text-navy-800" />
                <span class="font-bold text-navy-900">Kas Harian Sederhana (Label & Nilai)</span>
            </button>
            <button @click="tabAktif = 'buku_besar'"
                    :class="tabAktif === 'buku_besar' ? 'border-emerald-600 text-emerald-700 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 transition-colors whitespace-nowrap flex items-center gap-2">
                <x-komponen.ikon nama="book" kelas="w-4 h-4" />
                <span>Buku Besar Akuntansi (General Ledger)</span>
            </button>
            <button @click="tabAktif = 'jurnal_umum'"
                    :class="tabAktif === 'jurnal_umum' ? 'border-emerald-600 text-emerald-700 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 transition-colors whitespace-nowrap flex items-center gap-2">
                <x-komponen.ikon nama="newspaper" kelas="w-4 h-4" />
                <span>Jurnal Umum Transaksi</span>
            </button>
            <button @click="tabAktif = 'coa'"
                    :class="tabAktif === 'coa' ? 'border-emerald-600 text-emerald-700 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 transition-colors whitespace-nowrap flex items-center gap-2">
                <x-komponen.ikon nama="grid" kelas="w-4 h-4" />
                <span>Bagan Akun (Chart of Accounts)</span>
            </button>
            <button @click="tabAktif = 'laporan'"
                    :class="tabAktif === 'laporan' ? 'border-emerald-600 text-emerald-700 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="px-4 py-3 text-xs sm:text-sm border-b-2 transition-colors whitespace-nowrap flex items-center gap-2">
                <x-komponen.ikon nama="wallet" kelas="w-4 h-4" />
                <span>Laporan Keuangan Resmi</span>
            </button>
        </div>

        {{-- ========================================================
             TAB 0: KAS HARIAN SEDERHANA (LABEL & NILAI)
             ======================================================== --}}
        <div x-show="tabAktif === 'kas_harian'" class="space-y-6">
            
            {{-- Toolbar Kas Harian Sederhana --}}
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base sm:text-lg font-black text-slate-900 flex items-center gap-2">
                        <x-komponen.ikon nama="cash" kelas="w-5 h-5 text-navy-800" />
                        <span>Pencatatan Kas Masuk & Kas Keluar</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Catat uang masuk atau keluar dengan mudah cukup memilih label kategori dan nominal tanpa rumus akuntansi rumit.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="bukaModalKas('masuk')"
                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <x-komponen.ikon nama="plus-circle" kelas="w-4 h-4 text-white" />
                        <span>+ Catat Uang Masuk</span>
                    </button>
                    <button type="button" onclick="bukaModalKas('keluar')"
                            class="px-3.5 py-2 rounded-xl bg-merah-600 hover:bg-merah-700 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <x-komponen.ikon nama="arrow-up-right" kelas="w-4 h-4 text-white" />
                        <span>- Catat Uang Keluar</span>
                    </button>
                    <a href="{{ route('admin.penggajian.index') }}"
                       class="px-3.5 py-2 rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                        <x-komponen.ikon nama="wallet" kelas="w-4 h-4 text-white" />
                        <span>Penggajian Tutor</span>
                    </a>
                </div>
            </div>

            {{-- Ringkasan 3 Metrik Kas Sederhana --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-emerald-200/80 rounded-2xl p-4 shadow-xs flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="arrow-down-left" kelas="w-6 h-6" />
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Kas Masuk ({{ $tahun }})</span>
                        <div class="text-lg sm:text-xl font-black text-emerald-600 font-mono mt-0.5">Rp {{ number_format($totalKasMasuk, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="bg-white border border-merah-200/80 rounded-2xl p-4 shadow-xs flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-merah-50 text-merah-600 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="arrow-up-right" kelas="w-6 h-6" />
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Kas Keluar ({{ $tahun }})</span>
                        <div class="text-lg sm:text-xl font-black text-merah-600 font-mono mt-0.5">Rp {{ number_format($totalKasKeluar, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="bg-white border border-navy-200/80 rounded-2xl p-4 shadow-xs flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-navy-50 text-navy-800 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="cash" kelas="w-6 h-6" />
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Saldo Kas Bersih</span>
                        <div class="text-lg sm:text-xl font-black font-mono mt-0.5 {{ $saldoKasHarian >= 0 ? 'text-navy-900' : 'text-merah-600' }}">
                            {{ $saldoKasHarian >= 0 ? 'Rp ' : '-Rp ' }}{{ number_format(abs($saldoKasHarian), 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Mutasi Kas Sederhana (Dual Desktop/Mobile View) --}}
            <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                    <h4 class="text-sm sm:text-base font-bold text-slate-900">Riwayat Mutasi Kas Harian</h4>
                    <span class="text-xs text-slate-400 font-medium">Total {{ $daftarKasHarian->total() }} transaksi tercatat</span>
                </div>

                {{-- Tampilan Desktop --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                        <thead class="bg-slate-50 text-slate-600 text-xs uppercase font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">No. Transaksi / Tgl</th>
                                <th class="py-3 px-4">Jenis</th>
                                <th class="py-3 px-4">Kategori / Label</th>
                                <th class="py-3 px-4">Pihak / Keterangan</th>
                                <th class="py-3 px-4 text-right">Nominal (Rp)</th>
                                <th class="py-3 px-4 text-center">Bukti</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($daftarKasHarian as $kas)
                                <tr class="hover:bg-slate-50/75 transition-colors">
                                    <td class="py-3 px-4">
                                        <span class="font-mono font-bold text-navy-900">{{ $kas->nomor_transaksi }}</span>
                                        <div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($kas->tanggal)->translatedFormat('d M Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($kas->jenis === 'masuk')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-merah-50 text-merah-700 border border-merah-200">
                                                Keluar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="font-bold text-slate-800">{{ $kas->label_kategori }}</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($kas->nama_pihak)
                                            <div class="font-semibold text-slate-700">{{ $kas->nama_pihak }}</div>
                                        @endif
                                        <div class="text-xs text-slate-500">{{ $kas->keterangan ?? '-' }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-sm {{ $kas->jenis === 'masuk' ? 'text-emerald-600' : 'text-merah-600' }}">
                                        {{ $kas->jenis === 'masuk' ? '+' : '-' }}Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($kas->file_bukti)
                                            <a href="{{ asset('storage/' . $kas->file_bukti) }}" target="_blank"
                                               class="inline-flex items-center gap-1 text-xs text-navy-800 hover:text-navy-900 font-bold underline">
                                                <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5" />
                                                <span>Lihat</span>
                                            </a>
                                        @else
                                            <span class="text-slate-300 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <form method="POST" action="{{ route('admin.keuangan.kas_sederhana.hapus', $kas->id) }}"
                                              onsubmit="return confirm('Hapus catatan transaksi kas {{ $kas->nomor_transaksi }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-merah-600 hover:bg-merah-50 rounded-lg transition-colors cursor-pointer" title="Hapus">
                                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400 text-sm">
                                        Belum ada riwayat transaksi kas tercatat untuk tahun {{ $tahun }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tampilan Mobile (Stacked Card View) --}}
                <div class="block md:hidden divide-y divide-slate-100 p-3 space-y-3">
                    @forelse($daftarKasHarian as $kas)
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-white shadow-xs space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-navy-900">{{ $kas->nomor_transaksi }}</span>
                                @if($kas->jenis === 'masuk')
                                    <span class="px-2 py-0.5 rounded-full text-2xs font-bold bg-emerald-50 text-emerald-700">Masuk</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-2xs font-bold bg-merah-50 text-merah-700">Keluar</span>
                                @endif
                            </div>
                            <div class="text-sm font-bold text-slate-900">{{ $kas->label_kategori }}</div>
                            <div class="text-xs text-slate-500">{{ $kas->keterangan ?? '-' }}</div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                <span class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($kas->tanggal)->translatedFormat('d M Y') }}</span>
                                <span class="font-mono font-black text-sm {{ $kas->jenis === 'masuk' ? 'text-emerald-600' : 'text-merah-600' }}">
                                    {{ $kas->jenis === 'masuk' ? '+' : '-' }}Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">Belum ada transaksi kas tahun {{ $tahun }}.</div>
                    @endforelse
                </div>

                @if($daftarKasHarian->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $daftarKasHarian->links() }}
                    </div>
                @endif
            </div>

        </div>

        {{-- ========================================================
             TAB 1: BUKU BESAR AKUNTANSI (GENERAL LEDGER)
             ======================================================== --}}
        <div x-show="tabAktif === 'buku_besar'" class="space-y-4">
            @php
                $opsiAkunBukuBesar = [];
                foreach($daftarAkun as $ak) {
                    $opsiAkunBukuBesar[$ak->id] = '[' . $ak->kode_akun . '] ' . $ak->nama_akun . ' (' . ucfirst($ak->kategori) . ')';
                }
            @endphp
            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <form method="GET" action="{{ route('admin.keuangan.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3 w-full sm:w-auto">
                    <input type="hidden" name="tab" value="buku_besar">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wider whitespace-nowrap">Pilih Akun Buku Besar:</span>
                    <div class="w-full sm:w-80">
                        <x-komponen.ui.dropdown-searchable
                            name="akun_id"
                            :value="$akunTerpilih ? $akunTerpilih->id : ''"
                            :opsi="$opsiAkunBukuBesar"
                            :autoSubmit="true"
                            searchPlaceholder="Cari kode atau nama akun..."
                            ukuran="sm"
                        />
                    </div>
                </form>

                @if($akunTerpilih)
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500 font-medium">Saldo Normal:</span>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase {{ $akunTerpilih->saldo_normal === 'debit' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-sky-50 text-sky-700 border border-sky-200' }}">
                            {{ strtoupper($akunTerpilih->saldo_normal) }}
                        </span>
                    </div>
                @endif
            </div>

            {{-- Kartu Ringkasan Akun Terpilih --}}
            @if($akunTerpilih)
                <div class="bg-slate-900 text-white rounded-3xl p-6 shadow-xl relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400 bg-emerald-500/20 px-2.5 py-1 rounded-full">
                                {{ $akunTerpilih->label_kategori }}
                            </span>
                            <h2 class="text-xl sm:text-2xl font-bold mt-2 text-white">
                                [{{ $akunTerpilih->kode_akun }}] {{ $akunTerpilih->nama_akun }}
                            </h2>
                            <p class="text-xs text-slate-400 mt-1">{{ $akunTerpilih->deskripsi ?? 'Buku besar transaksi resmi PKBM Pintar Berbakat.' }}</p>
                        </div>
                        <div class="text-right sm:border-l sm:border-slate-800 sm:pl-6">
                            <span class="text-xs text-slate-400 uppercase font-semibold">Posisi Saldo Akhir ({{ $tahun }})</span>
                            <div class="text-2xl sm:text-3xl font-black font-mono text-emerald-400 mt-1">
                                Rp {{ number_format($saldoAkhirBuku, 0, ',', '.') }}
                            </div>
                            <span class="text-[11px] text-slate-400 block mt-1">
                                Saldo Awal: Rp {{ number_format($saldoAwal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Tabel & Kartu Mobile Buku Besar Mutasi --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                    {{-- Tampilan Desktop (Tabel Standar) --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-3 text-left w-24">Tanggal</th>
                                    <th class="px-4 py-3 text-left w-36">No. Transaksi</th>
                                    <th class="px-4 py-3 text-left w-28">No. Ref</th>
                                    <th class="px-4 py-3 text-left">Uraian / Keterangan Mutasi</th>
                                    <th class="px-4 py-3 text-right w-32">Debit (Rp)</th>
                                    <th class="px-4 py-3 text-right w-32">Kredit (Rp)</th>
                                    <th class="px-4 py-3 text-right w-36">Saldo Berjalan (Rp)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                {{-- Baris Saldo Awal --}}
                                <tr class="bg-slate-50/50 font-bold">
                                    <td class="px-4 py-3 text-slate-500">01-01-{{ $tahun }}</td>
                                    <td class="px-4 py-3 font-mono text-slate-400">-</td>
                                    <td class="px-4 py-3 text-slate-400">-</td>
                                    <td class="px-4 py-3 text-slate-800">Saldo Awal Tahun Buku {{ $tahun }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-slate-400">-</td>
                                    <td class="px-4 py-3 text-right font-mono text-slate-400">-</td>
                                    <td class="px-4 py-3 text-right font-mono text-slate-900 font-bold">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td>
                                </tr>

                                @php
                                    $runningBalance = $saldoAwal;
                                @endphp

                                @forelse($mutasiBukuBesar as $mutasi)
                                    @php
                                        if ($akunTerpilih->saldo_normal === 'debit') {
                                            $runningBalance += ((float) $mutasi->debit - (float) $mutasi->kredit);
                                        } else {
                                            $runningBalance += ((float) $mutasi->kredit - (float) $mutasi->debit);
                                        }
                                    @endphp
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($mutasi->transaksi->tanggal)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 font-mono font-bold text-slate-900">{{ $mutasi->transaksi->nomor_transaksi }}</td>
                                        <td class="px-4 py-3 font-mono text-slate-500">{{ $mutasi->transaksi->nomor_referensi ?? '-' }}</td>
                                        <td class="px-4 py-3">
                                            <p class="font-bold text-slate-900">{{ $mutasi->transaksi->uraian }}</p>
                                            @if($mutasi->keterangan && $mutasi->keterangan !== $mutasi->transaksi->uraian)
                                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $mutasi->keterangan }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono font-bold {{ $mutasi->debit > 0 ? 'text-emerald-700' : 'text-slate-400' }}">
                                            {{ $mutasi->debit > 0 ? number_format((float) $mutasi->debit, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono font-bold {{ $mutasi->kredit > 0 ? 'text-rose-700' : 'text-slate-400' }}">
                                            {{ $mutasi->kredit > 0 ? number_format((float) $mutasi->kredit, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono font-bold text-slate-900">
                                            Rp {{ number_format($runningBalance, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">
                                            Belum ada mutasi transaksi untuk akun perkiraan ini pada tahun {{ $tahun }}.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-slate-100 border-t-2 border-slate-300 font-bold text-xs text-slate-900">
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-right uppercase">Total Mutasi & Saldo Akhir:</td>
                                    <td class="px-4 py-3 text-right font-mono text-emerald-800 font-black">
                                        Rp {{ number_format($totalDebitBuku, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono text-rose-800 font-black">
                                        Rp {{ number_format($totalKreditBuku, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono text-emerald-900 font-black bg-emerald-50">
                                        Rp {{ number_format($saldoAkhirBuku, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Tampilan Mobile (Kartu Mutasi Stacked) --}}
                    <div class="block md:hidden divide-y divide-slate-100">
                        {{-- Kartu Saldo Awal Mobile --}}
                        <div class="p-4 bg-slate-50 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-500 block">Saldo Awal (01/01/{{ $tahun }})</span>
                                <span class="text-xs font-bold text-slate-800">Saldo Awal Tahun Buku</span>
                            </div>
                            <span class="font-mono text-xs font-bold text-slate-900">
                                Rp {{ number_format($saldoAwal, 0, ',', '.') }}
                            </span>
                        </div>

                        @php
                            $mobileRunningBalance = $saldoAwal;
                        @endphp

                        @forelse($mutasiBukuBesar as $mutasi)
                            @php
                                if ($akunTerpilih->saldo_normal === 'debit') {
                                    $mobileRunningBalance += ((float) $mutasi->debit - (float) $mutasi->kredit);
                                } else {
                                    $mobileRunningBalance += ((float) $mutasi->kredit - (float) $mutasi->debit);
                                }
                            @endphp
                            <div class="p-4 flex flex-col gap-2.5 hover:bg-slate-50/80 transition-colors">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="px-2 py-0.5 rounded bg-slate-900 text-white font-mono text-[10px] font-bold">
                                            {{ $mutasi->transaksi->nomor_transaksi }}
                                        </span>
                                        <h4 class="text-xs font-bold text-slate-900 mt-1">
                                            {{ $mutasi->transaksi->uraian }}
                                        </h4>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($mutasi->transaksi->tanggal)->format('d/m/Y') }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                                    <div>
                                        <span class="text-[9px] uppercase font-bold text-slate-500 block">Mutasi</span>
                                        @if($mutasi->debit > 0)
                                            <span class="font-mono font-bold text-emerald-700 text-xs">
                                                + Debit: Rp {{ number_format((float) $mutasi->debit, 0, ',', '.') }}
                                            </span>
                                        @elseif($mutasi->kredit > 0)
                                            <span class="font-mono font-bold text-rose-700 text-xs">
                                                - Kredit: Rp {{ number_format((float) $mutasi->kredit, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="font-mono text-slate-400 text-xs">-</span>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[9px] uppercase font-bold text-slate-500 block">Saldo Berjalan</span>
                                        <span class="font-mono font-bold text-slate-900 text-xs">
                                            Rp {{ number_format($mobileRunningBalance, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-slate-400 text-xs">
                                Belum ada mutasi transaksi untuk akun perkiraan ini pada tahun {{ $tahun }}.
                            </div>
                        @endforelse

                        {{-- Total Footer Mobile --}}
                        <div class="p-4 bg-emerald-50 border-t border-emerald-200 flex items-center justify-between">
                            <span class="text-xs font-bold text-emerald-900 uppercase">Posisi Saldo Akhir:</span>
                            <span class="font-mono text-sm font-black text-emerald-900">
                                Rp {{ number_format($saldoAkhirBuku, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ========================================================
             TAB 2: JURNAL UMUM TRANSAKSI
             ======================================================== --}}
        <div x-show="tabAktif === 'jurnal_umum'" class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Jurnal Umum Transaksi (Tahun {{ $tahun }})</h3>
                    <p class="text-xs text-slate-500">Seluruh pencatatan transaksi keuangan berimbang (Double-Entry Bookkeeping).</p>
                </div>
                <button onclick="document.getElementById('modal-catat-jurnal').showModal()"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all flex items-center gap-1.5">
                    + Input Jurnal Baru
                </button>
            </div>

            <div class="space-y-4">
                @forelse($daftarJurnal as $jurnal)
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-900 text-white font-mono text-xs font-bold">
                                    {{ $jurnal->nomor_transaksi }}
                                </span>
                                <span class="text-xs text-slate-500 font-medium">
                                    {{ \Carbon\Carbon::parse($jurnal->tanggal)->translatedFormat('d F Y') }}
                                </span>
                                @if($jurnal->nomor_referensi)
                                    <span class="text-xs text-slate-400">Ref: <strong class="text-slate-700">{{ $jurnal->nomor_referensi }}</strong></span>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-slate-900">
                                    Total: <strong class="text-emerald-700 font-mono text-sm">Rp {{ number_format((float) $jurnal->total_nominal, 0, ',', '.') }}</strong>
                                </span>
                                @if($jurnal->dokumen_bukti_url)
                                    <a href="{{ asset('storage/' . $jurnal->dokumen_bukti_url) }}" target="_blank"
                                       class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 text-xs font-semibold hover:bg-sky-100 flex items-center gap-1">
                                        <x-komponen.ikon nama="download" kelas="w-3.5 h-3.5" />
                                        Bukti
                                    </a>
                                @endif
                                <form action="{{ route('admin.keuangan.jurnal.hapus', $jurnal) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus jurnal transaksi {{ $jurnal->nomor_transaksi }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 hover:text-rose-700" title="Hapus Jurnal">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm font-semibold text-slate-800">{{ $jurnal->uraian }}</p>

                        {{-- Tabel Baris Debit & Kredit Jurnal --}}
                        <div class="rounded-xl border border-slate-100 overflow-hidden">
                            <table class="w-full text-xs">
                                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                                    <tr>
                                        <th class="px-3 py-2 text-left">Kode & Nama Akun Perkiraan</th>
                                        <th class="px-3 py-2 text-left">Keterangan Baris</th>
                                        <th class="px-3 py-2 text-right w-28">Debit (Rp)</th>
                                        <th class="px-3 py-2 text-right w-28">Kredit (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @foreach($jurnal->detail as $dt)
                                        <tr>
                                            <td class="px-3 py-2 font-medium {{ $dt->kredit > 0 ? 'pl-8' : '' }}">
                                                <span class="font-mono text-slate-500 font-bold">[{{ $dt->akun->kode_akun }}]</span>
                                                <span class="font-bold text-slate-800">{{ $dt->akun->nama_akun }}</span>
                                            </td>
                                            <td class="px-3 py-2 text-slate-500">{{ $dt->keterangan ?? '-' }}</td>
                                            <td class="px-3 py-2 text-right font-mono font-bold {{ $dt->debit > 0 ? 'text-emerald-700' : 'text-slate-300' }}">
                                                {{ $dt->debit > 0 ? number_format((float) $dt->debit, 0, ',', '.') : '-' }}
                                            </td>
                                            <td class="px-3 py-2 text-right font-mono font-bold {{ $dt->kredit > 0 ? 'text-rose-700' : 'text-slate-300' }}">
                                                {{ $dt->kredit > 0 ? number_format((float) $dt->kredit, 0, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-400">
                        Belum ada transaksi jurnal umum yang dibukukan untuk tahun {{ $tahun }}.
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $daftarJurnal->appends(['tab' => 'jurnal_umum', 'tahun' => $tahun])->links() }}
                </div>
            </div>
        </div>

        {{-- ========================================================
             TAB 3: BAGAN AKUN (CHART OF ACCOUNTS - COA)
             ======================================================== --}}
        <div x-show="tabAktif === 'coa'" class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Bagan Akun Perkiraan (Chart of Accounts)</h3>
                    <p class="text-xs text-slate-500">Master akun klasifikasi 1-Aset, 2-Kewajiban, 3-Ekuitas, 4-Pendapatan, 5-Beban.</p>
                </div>
                <button onclick="document.getElementById('modal-tambah-akun').showModal()"
                        class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow-sm transition-all flex items-center gap-1.5">
                    + Tambah Akun Baru
                </button>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left w-24">Kode</th>
                                <th class="px-4 py-3 text-left">Nama Akun Perkiraan</th>
                                <th class="px-4 py-3 text-left w-36">Klasifikasi</th>
                                <th class="px-4 py-3 text-center w-28">Saldo Normal</th>
                                <th class="px-4 py-3 text-right w-32">Saldo Awal (Rp)</th>
                                <th class="px-4 py-3 text-right w-36">Saldo Berjalan (Rp)</th>
                                <th class="px-4 py-3 text-center w-20">Status</th>
                                <th class="px-4 py-3 text-center w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @foreach($daftarAkun as $ak)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 font-mono font-black text-slate-900">{{ $ak->kode_akun }}</td>
                                    <td class="px-4 py-3">
                                        <p class="font-bold text-slate-900">{{ $ak->nama_akun }}</p>
                                        @if($ak->deskripsi)
                                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $ak->deskripsi }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-700">
                                            {{ ucfirst($ak->kategori) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-[11px] font-bold uppercase px-2 py-0.5 rounded-full {{ $ak->saldo_normal === 'debit' ? 'bg-emerald-50 text-emerald-700' : 'bg-sky-50 text-sky-700' }}">
                                            {{ $ak->saldo_normal }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-medium">
                                        Rp {{ number_format((float) $ak->saldo_awal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-slate-900">
                                        Rp {{ number_format($ak->saldo_akhir, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @include('komponen.ui.badge-status', ['status' => $ak->is_aktif ? 'aktif' : 'nonaktif'])
                                    </td>
                                     <td class="px-4 py-3 text-center">
                                        <form action="{{ route('admin.keuangan.akun.hapus', $ak) }}" method="POST"
                                              onsubmit="return confirm('Hapus akun perkiraan {{ $ak->kode_akun }} - {{ $ak->nama_akun }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 rounded text-rose-500 hover:text-rose-700 hover:bg-rose-50" title="Hapus Akun">
                                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ========================================================
             TAB 4: LAPORAN KEUANGAN RESMI
             ======================================================== --}}
        <div x-show="tabAktif === 'laporan'" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Laporan Laba Rugi / Surplus Defisit --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <x-komponen.ikon nama="chart" kelas="w-3.5 h-3.5" />
                                <span>Laba Rugi</span>
                            </span>
                            <span class="text-[11px] font-bold text-slate-500 font-mono">Tahun {{ $tahun }}</span>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">Laporan Laba Rugi / Surplus Defisit</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Perhitungan pendapatan lembaga dikurangi beban operasional untuk melihat surplus/defisit bersih.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-slate-500">Format Cetak</span>
                        <x-komponen.ui.tombol
                            tautan="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'laba_rugi']) }}"
                            target="_blank"
                            varian="emerald"
                            ukuran="xs"
                            ikon="printer"
                            label="Cetak Format A4"
                        />
                    </div>
                </div>

                {{-- Neraca Saldo --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                <x-komponen.ikon nama="wallet" kelas="w-3.5 h-3.5" />
                                <span>Neraca Saldo</span>
                            </span>
                            <span class="text-[11px] font-bold text-slate-500 font-mono">Tahun {{ $tahun }}</span>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">Neraca Saldo (Trial Balance)</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Daftar seluruh saldo debit dan kredit dari setiap akun perkiraan untuk memverifikasi keseimbangan buku besar.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-slate-500">Format Cetak</span>
                        <x-komponen.ui.tombol
                            tautan="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'neraca_saldo']) }}"
                            target="_blank"
                            varian="primary"
                            ukuran="xs"
                            ikon="printer"
                            label="Cetak Format A4"
                        />
                    </div>
                </div>

                {{-- Laporan Arus Kas --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <x-komponen.ikon nama="cash" kelas="w-3.5 h-3.5" />
                                <span>Arus Kas</span>
                            </span>
                            <span class="text-[11px] font-bold text-slate-500 font-mono">Tahun {{ $tahun }}</span>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">Laporan Arus Kas (Cash Flow)</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Rincian mutasi penerimaan dan pengeluaran kas tunai & bank institusi secara periodik.</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-slate-500">Format Cetak</span>
                        <x-komponen.ui.tombol
                            tautan="{{ route('admin.keuangan.cetak_laporan', ['tahun' => $tahun, 'jenis' => 'arus_kas']) }}"
                            target="_blank"
                            varian="secondary"
                            ukuran="xs"
                            ikon="printer"
                            label="Cetak Format A4"
                        />
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- =========================================================================
     MODAL CATAT JURNAL UMUM (INTERAKTIF DOUBLE-ENTRY BALANCING)
     ========================================================================= --}}
<dialog id="modal-catat-jurnal" class="modal rounded-2xl sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border border-slate-200 max-w-4xl w-[95vw] sm:w-full max-h-[92vh] overflow-y-auto m-auto">
    <div x-data="{
        baris: [
            { akun_id: '{{ $daftarAkun->where('kategori', 'aset')->first()->id ?? '' }}', debit: '', kredit: '', keterangan: '' },
            { akun_id: '{{ $daftarAkun->where('kategori', 'pendapatan')->first()->id ?? '' }}', debit: '', kredit: '', keterangan: '' }
        ],
        tambahBaris() {
            this.baris.push({ akun_id: '', debit: '', kredit: '', keterangan: '' });
        },
        hapusBaris(index) {
            if (this.baris.length > 2) {
                this.baris.splice(index, 1);
            }
        },
        get totalDebit() {
            return this.baris.reduce((sum, item) => sum + (parseFloat(item.debit) || 0), 0);
        },
        get totalKredit() {
            return this.baris.reduce((sum, item) => sum + (parseFloat(item.kredit) || 0), 0);
        },
        get isBalance() {
            return this.totalDebit > 0 && Math.abs(this.totalDebit - this.totalKredit) < 0.01;
        },
        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);
        }
    }" class="bg-white p-4 sm:p-6 sm:p-8 space-y-5 sm:space-y-6">

        <div class="flex items-center justify-between border-b border-slate-100 pb-3 sm:pb-4">
            <div class="min-w-0 flex-1 pr-2">
                <h3 class="text-base sm:text-lg font-black text-slate-900 truncate">Catat Jurnal Umum Transaksi (Double-Entry)</h3>
                <p class="text-[11px] sm:text-xs text-slate-500">Pastikan total Debit dan Kredit bernilai sama / berimbang sebelum menyimpan.</p>
            </div>
            <button onclick="document.getElementById('modal-catat-jurnal').close()" class="p-1.5 sm:p-2 rounded-xl text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4 sm:w-5 sm:h-5" />
            </button>
        </div>

        <form action="{{ route('admin.keuangan.jurnal.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Header Form --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">No. Referensi / Bukti</label>
                    <input type="text" name="nomor_referensi" placeholder="e.g. KW/2026/001, INV-88"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="sm:col-span-3">
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen_bukti',
                        'label' => 'Unggah Nota / Bukti Pembayaran (Opsional)',
                        'accept' => 'application/pdf,image/*',
                        'height' => 'h-28'
                    ])
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Uraian Transaksi Utama <span class="text-rose-500">*</span></label>
                <input type="text" name="uraian" placeholder="e.g. Pembayaran Honor Tutor Bulan September, Pembelian Kertas & Tinta" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>

            {{-- Tabel Multi-Baris Jurnal --}}
            <div class="border border-slate-200 rounded-2xl overflow-hidden">
                <div class="bg-slate-50 px-4 py-2.5 border-b border-slate-200 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Rincian Akun Perkiraan (Debit & Kredit)</span>
                    <button type="button" @click="tambahBaris()" class="px-3 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-bold">
                        + Tambah Baris
                    </button>
                </div>

                <div class="p-4 space-y-3">
                    <template x-for="(item, index) in baris" :key="index">
                        <div class="flex flex-col sm:flex-row items-center gap-2 bg-slate-50/70 p-3 rounded-xl border border-slate-200/80">
                            {{-- Pilih Akun --}}
                            <div class="flex-1 w-full sm:w-auto">
                                <select :name="'akun_id[' + index + ']'" x-model="item.akun_id" required
                                        class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Pilih Akun --</option>
                                    @foreach($daftarAkun as $ak)
                                        <option value="{{ $ak->id }}">[{{ $ak->kode_akun }}] {{ $ak->nama_akun }} ({{ ucfirst($ak->kategori) }})</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Keterangan Baris --}}
                            <div class="w-full sm:w-44">
                                <input type="text" :name="'keterangan_baris[' + index + ']'" x-model="item.keterangan" placeholder="Keterangan baris"
                                       class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                            </div>

                            {{-- Input Debit --}}
                            <div class="w-full sm:w-32">
                                <input type="number" step="any" min="0" :name="'debit[' + index + ']'" x-model="item.debit" placeholder="Debit (Rp)"
                                       class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-mono font-bold text-emerald-700 focus:ring-2 focus:ring-emerald-500 text-right">
                            </div>

                            {{-- Input Kredit --}}
                            <div class="w-full sm:w-32">
                                <input type="number" step="any" min="0" :name="'kredit[' + index + ']'" x-model="item.kredit" placeholder="Kredit (Rp)"
                                       class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-mono font-bold text-rose-700 focus:ring-2 focus:ring-emerald-500 text-right">
                            </div>

                            {{-- Hapus Baris --}}
                            <button type="button" @click="hapusBaris(index)" :disabled="baris.length <= 2"
                                    class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-100 disabled:opacity-30 disabled:pointer-events-none">
                                ✕
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Status Balancing Real-Time --}}
                <div class="bg-slate-100 px-4 py-3 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-slate-700">Status Keseimbangan:</span>
                        <template x-if="isBalance">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center gap-1">
                                ✓ BERIMBANG (BALANCE)
                            </span>
                        </template>
                        <template x-if="!isBalance">
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold flex items-center gap-1">
                                ✕ TIDAK BERIMBANG (Selisih: <span x-text="formatRupiah(Math.abs(totalDebit - totalKredit))"></span>)
                            </span>
                        </template>
                    </div>

                    <div class="flex items-center gap-4 font-mono font-bold">
                        <div>Debit: <strong class="text-emerald-700 font-black" x-text="formatRupiah(totalDebit)"></strong></div>
                        <div>Kredit: <strong class="text-rose-700 font-black" x-text="formatRupiah(totalKredit)"></strong></div>
                    </div>
                </div>
            {{-- Footer Aksi Modal --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-catat-jurnal').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" ::disabled="!isBalance" varian="emerald" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    Simpan Jurnal Umum
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

{{-- =========================================================================
     MODAL TAMBAH AKUN PERKIRAAN (CHART OF ACCOUNTS)
     ========================================================================= --}}
<dialog id="modal-tambah-akun" class="modal rounded-2xl sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border border-slate-200 max-w-lg w-[95vw] sm:w-full max-h-[90vh] overflow-y-auto m-auto">
    <div class="bg-white p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm sm:text-base font-black text-slate-900">Tambah Akun Perkiraan Baru</h3>
            <button onclick="document.getElementById('modal-tambah-akun').close()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        <form action="{{ route('admin.keuangan.akun.simpan') }}" method="POST" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Akun <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode_akun" placeholder="e.g. 1105, 5108" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Klasifikasi Akun <span class="text-rose-500">*</span></label>
                    <select name="kategori" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-slate-900">
                        <option value="aset">1 - Aset & Kas</option>
                        <option value="kewajiban">2 - Kewajiban / Utang</option>
                        <option value="ekuitas">3 - Ekuitas & Modal</option>
                        <option value="pendapatan">4 - Pendapatan</option>
                        <option value="beban">5 - Beban Operasional</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Akun Perkiraan <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_akun" placeholder="e.g. Bank BSI Operasional, Beban Konsumsi Rapat" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Saldo Normal <span class="text-rose-500">*</span></label>
                    <select name="saldo_normal" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-slate-900">
                        <option value="debit">Debit</option>
                        <option value="kredit">Kredit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Saldo Awal (Rp)</label>
                    <input type="number" step="any" min="0" name="saldo_awal" value="0"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:ring-2 focus:ring-slate-900 text-right">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi / Peruntukan Akun</label>
                <textarea name="deskripsi" rows="2" placeholder="Penjelasan singkat fungsi akun ini..."
                          class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-slate-900"></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-tambah-akun').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    Simpan Akun
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

{{-- ========================================================
     MODAL DIALOG: CATAT TRANSAKSI KAS SEDERHANA (NO-ACCOUNTING)
     ======================================================== --}}
<dialog id="modal-catat-kas" class="p-0 rounded-2xl bg-white shadow-2xl backdrop:bg-black/60 max-w-lg w-full m-auto overflow-hidden">
    <div class="p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <div id="modal-kas-icon-bg" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <x-komponen.ikon nama="cash" kelas="w-4 h-4" />
                </div>
                <div>
                    <h3 id="modal-kas-title" class="text-base font-black text-slate-900">Catat Transaksi Kas</h3>
                    <p class="text-xs text-slate-500">Pilih label kategori dan masukkan nominal uang.</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-catat-kas').close()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                <x-komponen.ikon nama="x-mark" kelas="w-5 h-5" />
            </button>
        </div>

        <form method="POST" action="{{ route('admin.keuangan.kas_sederhana.simpan') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            {{-- Pilihan Jenis Kas: Masuk vs Keluar --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Jenis Transaksi Kas <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 cursor-pointer has-checked:border-emerald-600 has-checked:bg-emerald-50/60 transition-all">
                        <input type="radio" name="jenis" id="radio-kas-masuk" value="masuk" onchange="updateOpsiKategori('masuk')" class="text-emerald-600 focus:ring-emerald-500">
                        <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Uang Masuk (Pemasukan)</span>
                        </span>
                    </label>
                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 cursor-pointer has-checked:border-merah-600 has-checked:bg-merah-50/60 transition-all">
                        <input type="radio" name="jenis" id="radio-kas-keluar" value="keluar" onchange="updateOpsiKategori('keluar')" class="text-merah-600 focus:ring-merah-500">
                        <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-merah-500"></span>
                            <span>Uang Keluar (Pengeluaran)</span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-navy-800">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" min="1" step="any" name="nominal" placeholder="e.g. 500000" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold text-slate-900 focus:ring-2 focus:ring-navy-800 text-right">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori / Label Transaksi <span class="text-rose-500">*</span></label>
                <select name="kategori_label_id" id="select-kategori-kas" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-navy-800 bg-white">
                    <option value="">-- Pilih Label Kategori --</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Pihak (Pembayar/Penerima)</label>
                    <input type="text" name="nama_pihak" placeholder="e.g. Wali Santoso, Budi Santoso, Toko ATK"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-navy-800">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Unggah Foto Kwitansi / Nota</label>
                    <input type="file" name="file_bukti" accept="image/*,application/pdf"
                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Keterangan / Catatan Transaksi</label>
                <textarea name="keterangan" rows="2" placeholder="Uraian ringkas tujuan pembayaran atau penerimaan..."
                          class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-navy-800"></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-catat-kas').close()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition-all">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-xs font-bold transition-all shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                    <x-komponen.ikon nama="check" kelas="w-4 h-4 text-white" />
                    <span>Simpan Transaksi Kas</span>
                </button>
            </div>
        </form>
    </div>
</dialog>

<script>
    const kategoriMasukList = @json($kategoriMasuk);
    const kategoriKeluarList = @json($kategoriKeluar);

    function updateOpsiKategori(jenis) {
        const select = document.getElementById('select-kategori-kas');
        select.innerHTML = '<option value="">-- Pilih Label Kategori --</option>';
        const list = (jenis === 'masuk') ? kategoriMasukList : kategoriKeluarList;

        list.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.nama_label + (item.kategori_bosp ? ` (${item.kategori_bosp})` : '');
            select.appendChild(opt);
        });
    }

    function bukaModalKas(jenis = 'masuk') {
        const modal = document.getElementById('modal-catat-kas');
        const radioMasuk = document.getElementById('radio-kas-masuk');
        const radioKeluar = document.getElementById('radio-kas-keluar');
        const title = document.getElementById('modal-kas-title');
        const iconBg = document.getElementById('modal-kas-icon-bg');

        if (jenis === 'masuk') {
            radioMasuk.checked = true;
            title.textContent = 'Catat Uang Masuk (Pemasukan)';
            iconBg.className = 'w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold';
            updateOpsiKategori('masuk');
        } else {
            radioKeluar.checked = true;
            title.textContent = 'Catat Uang Keluar (Pengeluaran)';
            iconBg.className = 'w-8 h-8 rounded-lg bg-merah-50 text-merah-600 flex items-center justify-center font-bold';
            updateOpsiKategori('keluar');
        }

        modal.showModal();
    }
</script>

@endsection

