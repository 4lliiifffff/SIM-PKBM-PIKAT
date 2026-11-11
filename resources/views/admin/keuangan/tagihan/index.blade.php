@extends('layouts.admin')

@section('judul_halaman', 'Tagihan Murid & Verifikasi Pembayaran')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.keuangan.index') }}" class="hover:text-ink-900 transition-colors">Keuangan</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Tagihan Murid</span>
    </nav>
@endsection

@section('konten')
<div x-data="{
    tagihanDipilih: null,
    cicilanDipilih: null,
    modePaket: 'murid',
    entitasEdit: null,
    bukaModalBuat() {
        document.getElementById('modal-buat-tagihan').showModal();
    },
    bukaModalPaketTahunan() {
        document.getElementById('modal-buat-paket-tahunan').showModal();
    },
    bukaModalVerifikasi(item) {
        this.tagihanDipilih = item;
        document.getElementById('modal-verifikasi-pembayaran').showModal();
    },
    bukaModalVerifikasiCicilan(item) {
        this.cicilanDipilih = item;
        document.getElementById('modal-verifikasi-cicilan').showModal();
    },
    bukaModalEdit(item) {
        this.tagihanDipilih = item;
        document.getElementById('modal-edit-tagihan').showModal();
    },
    bukaModalKelolaEntitas() {
        document.getElementById('modal-kelola-entitas-tujuan').showModal();
    },
    bukaModalTambahEntitas() {
        this.entitasEdit = null;
        document.getElementById('modal-form-entitas-tujuan').showModal();
    },
    bukaModalEditEntitas(item) {
        this.entitasEdit = item;
        document.getElementById('modal-form-entitas-tujuan').showModal();
    },
    tutupModal(id) {
        document.getElementById(id).close();
    }
}" class="space-y-6">

    {{-- Header Judul & Tombol Aksi Utama --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-ink-900 tracking-tight flex items-center gap-2.5">
                <span class="p-2 rounded-xl bg-navy-50 text-navy-800 border border-navy-100">
                    <x-komponen.ikon nama="receipt" kelas="w-6 h-6" />
                </span>
                Tagihan Murid & Administrasi
            </h1>
            <p class="text-sm text-muted-600 mt-1">
                Kelola paket kewajiban tahunan resmi, pemisahan rekening Sekolah & Yayasan, cicilan SPP, serta pengingat WhatsApp.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:flex-wrap gap-2.5 w-full sm:w-auto">
            <x-komponen.ui.tombol
                tipe="button"
                varian="sekunder"
                ikon="card"
                ukuran="md"
                kelas="w-full sm:w-auto justify-center min-h-[44px]"
                onclick="document.getElementById('modal-kelola-entitas-tujuan').showModal()"
            >
                Kelola Rekening
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol
                tipe="button"
                varian="sekunder"
                ikon="plus"
                ukuran="md"
                kelas="w-full sm:w-auto justify-center min-h-[44px]"
                onclick="document.getElementById('modal-buat-tagihan').showModal()"
            >
                Tagihan Personal
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol
                tipe="button"
                varian="primer"
                ikon="document-text"
                ukuran="md"
                kelas="shadow-xs w-full sm:w-auto justify-center min-h-[44px]"
                onclick="document.getElementById('modal-buat-paket-tahunan').showModal()"
            >
                Terbitkan Paket Tahunan & Rekap Keluarga
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Bento Grid Statistik Ringkas --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-komponen.ui.kartu-statistik
            label="Total Diterbitkan ({{ $tahun }})"
            nilai="{{ number_format($totalDiterbitkan, 0, ',', '.') }}"
            ikon="receipt"
            varian="neutral"
            keterangan="Pos tagihan pendidikan tercatat"
        />
        <x-komponen.ui.kartu-statistik
            label="Menunggu Verifikasi"
            nilai="{{ number_format($totalMenungguVerifikasi, 0, ',', '.') }}"
            ikon="arrow-path"
            varian="{{ $totalMenungguVerifikasi > 0 ? 'warning' : 'neutral' }}"
            keterangan="Bukti transfer masuk butuh verifikasi"
        />
        <x-komponen.ui.kartu-statistik
            label="Tercatat Lunas"
            nilai="{{ number_format($totalLunas, 0, ',', '.') }}"
            ikon="check-circle"
            varian="success"
            keterangan="Pos tagihan telah dilunasi"
        />
        <x-komponen.ui.kartu-statistik
            label="Total Terbayar / Kas"
            nilai="Rp {{ number_format($nominalTerbayar, 0, ',', '.') }}"
            ikon="banknotes"
            varian="primary"
            keterangan="Akumulasi pelunasan & cicilan masuk"
        />
    </div>

    {{-- Antrean Tagihan Jatuh Tempo & Pengingat WhatsApp (REC-10) --}}
    @if(isset($tagihanJatuhTempo) && $tagihanJatuhTempo->isNotEmpty())
        <div class="p-4 bg-red-50/70 border border-red-200 rounded-2xl shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
                    <h3 class="font-bold text-xs uppercase tracking-wider text-red-900">
                        Antrean Tagihan Jatuh Tempo / Lewat Waktu ({{ $tagihanJatuhTempo->count() }})
                    </h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($tagihanJatuhTempo as $jt)
                    <div class="p-3 bg-white rounded-xl border border-red-100 flex flex-col justify-between gap-2.5">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-mono text-[11px] font-bold text-ink-900">{{ $jt->nomor_tagihan }}</span>
                                <span class="text-[10px] font-bold text-red-700 bg-red-100 px-2 py-0.5 rounded-full">
                                    {{ $jt->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($jt->tanggal_jatuh_tempo)->translatedFormat('d M Y') : 'Tanpa Tempo' }}
                                </span>
                            </div>
                            <p class="text-xs font-bold text-ink-900 mt-1">{{ $jt->murid?->nama_lengkap ?? '-' }}</p>
                            <p class="text-[11px] text-muted-600 truncate">{{ $jt->judul_tagihan }}</p>
                            <p class="text-xs font-black text-red-600 mt-1 font-mono">
                                Sisa: Rp {{ number_format((float) $jt->sisa_tagihan, 0, ',', '.') }}
                            </p>
                            @if($jt->jumlah_pengingat_wa)
                                <p class="text-[10px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                                    <x-komponen.ikon nama="whatsapp" kelas="w-3 h-3 text-emerald-600" />
                                    Diingatkan {{ $jt->jumlah_pengingat_wa }}x ({{ \Carbon\Carbon::parse($jt->terakhir_diingatkan_wa_pada)->diffForHumans() }})
                                </p>
                            @endif
                        </div>
                        <a href="{{ route('admin.keuangan.tagihan.wa_pengingat', $jt->id) }}"
                           target="_blank"
                           class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-[#25D366] hover:bg-[#20bd5a] text-white text-xs font-bold transition min-h-[38px]">
                            <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4 text-white" />
                            Kirim Pengingat WA
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Antrean Verifikasi Cicilan yang Masuk --}}
    @if($antreanCicilan->isNotEmpty())
        <div class="p-4 bg-amber-50/80 border border-amber-200 rounded-2xl shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <h3 class="font-bold text-xs uppercase tracking-wider text-amber-900">
                        Antrean Verifikasi Pembayaran Masuk ({{ $antreanCicilan->count() }})
                    </h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($antreanCicilan as $c)
                    @php
                        $t = $c->tagihan;
                        $s = $t?->murid;
                    @endphp
                    <div class="bg-white p-3.5 rounded-xl border border-amber-200 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-mono font-bold text-navy-950">#{{ $c->nomor_transaksi_bayar }}</span>
                            <span class="text-muted-500">{{ $c->tanggal_bayar ? $c->tanggal_bayar->translatedFormat('d M Y') : '-' }}</span>
                        </div>
                        <div>
                            <p class="font-bold text-xs text-ink-900">{{ $s?->nama_lengkap }}</p>
                            <p class="text-[11px] text-muted-600 font-medium">{{ $t?->judul_tagihan }} (Angsuran ke-{{ $c->cicilan_ke }})</p>
                        </div>
                        <div class="flex items-center justify-between pt-1 border-t border-slate-100">
                            <div>
                                <span class="text-[10px] text-muted-500 block">Nominal Ditransfer:</span>
                                <span class="font-mono text-xs font-bold text-emerald-700">Rp{{ number_format((float) $c->nominal_bayar, 0, ',', '.') }}</span>
                            </div>
                            <button
                                type="button"
                                @click="bukaModalVerifikasiCicilan(@js($c))"
                                class="px-3 py-1.5 text-xs font-bold rounded-lg bg-amber-500 hover:bg-amber-600 text-white shadow-xs transition-all flex items-center gap-1"
                            >
                                <x-komponen.ikon nama="clipboard-check" kelas="w-3.5 h-3.5" />
                                Periksa
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter, Pencarian, & Tab Status --}}
    <div class="bg-white border border-surface-border rounded-2xl p-4 shadow-xs space-y-4">
        {{-- Tab Navigasi Status --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none border-b border-surface-border">
            @php
                $tabStatus = [
                    'semua'               => 'Semua Tagihan',
                    'menunggu_konfirmasi' => 'Menunggu Verifikasi (' . $totalMenungguVerifikasi . ')',
                    'belum_dibayar'       => 'Belum Dibayar',
                    'dicicil'             => 'Sedang Dicicil',
                    'lunas'               => 'Lunas',
                    'ditolak'             => 'Bukti Ditolak',
                ];
            @endphp
            @foreach($tabStatus as $k => $v)
                <a href="{{ request()->fullUrlWithQuery(['status' => $k, 'page' => 1]) }}"
                   @class([
                       'px-3.5 py-2 text-xs font-bold rounded-xl transition-all duration-150 whitespace-nowrap flex items-center gap-1.5',
                       'bg-navy-950 text-white shadow-xs' => $status === $k,
                       'text-muted-600 hover:text-ink-900 hover:bg-surface-muted' => $status !== $k,
                   ])>
                    @if($k === 'menunggu_konfirmasi' && $totalMenungguVerifikasi > 0)
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    @endif
                    {{ $v }}
                </a>
            @endforeach
        </div>

        {{-- Form Pencarian & Filter Entitas --}}
        <form method="GET" action="{{ route('admin.keuangan.tagihan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <input type="hidden" name="status" value="{{ $status }}">
            
            <div class="relative">
                <input
                    type="text"
                    name="q"
                    value="{{ $cari }}"
                    placeholder="Cari nomor tagihan, judul, nama murid..."
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-muted-400">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                </div>
            </div>

            <div>
                <select name="entitas" class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white">
                    <option value="">Semua Rekening Entitas</option>
                    @foreach($daftarEntitas as $e)
                        <option value="{{ $e->id }}" @selected($entitasFilter == $e->id)>
                            {{ $e->nama_bank }} - {{ $e->nama_entitas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="bulan" class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white">
                    <option value="">Semua Bulan</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" @selected($bulan === $m)>
                            {{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <x-komponen.ui.tombol tipe="submit" varian="primer" ikon="filter" ukuran="md" kelas="w-full">
                    Terapkan Filter
                </x-komponen.ui.tombol>

                @if($cari || $bulan || $entitasFilter || $status !== 'semua')
                    <a href="{{ route('admin.keuangan.tagihan.index') }}" class="p-2 text-xs font-bold text-muted-500 hover:text-ink-900 bg-surface-muted rounded-xl transition-all" title="Reset Filter">
                        <x-komponen.ikon nama="x-mark" kelas="w-4 h-4" />
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Daftar Data Tagihan (Dual Presentation: Desktop Table & Mobile Cards) --}}
    <div class="bg-white border border-surface-border rounded-2xl shadow-xs overflow-hidden">
        
        {{-- 1. Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-surface-muted border-b border-surface-border text-muted-600 font-bold uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4">Nomor & Tanggal</th>
                        <th class="py-3.5 px-4">Murid (Murid)</th>
                        <th class="py-3.5 px-4">Pos Tagihan</th>
                        <th class="py-3.5 px-4">Rekening Tujuan</th>
                        <th class="py-3.5 px-4 text-right">Rincian Nominal</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi & Pengingat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border text-ink-900">
                    @forelse($daftarTagihan as $item)
                        @php
                            $murid = $item->murid;
                            $wali = $murid ? $murid->wali : null;
                            $entitas = $item->entitasTujuan;
                            $isSekolah = $entitas ? $entitas->masuk_kas_sekolah : true;
                            $isLewat = in_array($item->status, ['belum_dibayar', 'dicicil']) && $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->isPast();
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-mono font-bold text-navy-950">{{ $item->nomor_tagihan }}</span>
                                <div class="text-[11px] text-muted-500 mt-0.5">
                                    {{ $item->tanggal_tagihan ? $item->tanggal_tagihan->translatedFormat('d M Y') : '-' }}
                                </div>
                                @if($item->paketTahunan)
                                    <a href="{{ route('admin.keuangan.tagihan.paket_tahunan.cetak_surat', $item->paketTahunan) }}" target="_blank" class="text-[10px] font-mono text-navy-600 hover:underline flex items-center gap-1 mt-0.5" title="Lihat Surat Resmi 14 Baris">
                                        <x-komponen.ikon nama="document-text" kelas="w-3 h-3" />
                                        Surat #{{ $item->paketTahunan->nomor_surat }}
                                    </a>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-ink-900">{{ $murid ? $murid->nama_lengkap : 'Murid Tidak Ditemukan' }}</div>
                                <div class="text-[11px] text-muted-500 mt-0.5">
                                    NISN: {{ $murid->nisn ?? '-' }} &bull; Kelas {{ $murid->tingkat_kelas ?? '-' }}
                                </div>
                                @if($wali)
                                    <div class="text-[11px] text-slate-700 mt-0.5 flex items-center gap-1">
                                        <span>Wali: {{ $wali->nama }}</span>
                                        @if($wali->anakWali->count() > 1)
                                            <a href="{{ route('admin.keuangan.tagihan.keluarga.cetak_rekap', $wali) }}" target="_blank" class="px-1.5 py-0.5 bg-navy-50 text-navy-800 rounded text-[10px] font-bold hover:underline" title="Cetak Rekap Keluarga">
                                                Multi-Anak ({{ $wali->anakWali->count() }})
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-ink-900">{{ $item->judul_tagihan }}</div>
                                @if($item->uraian)
                                    <div class="text-[11px] text-muted-600 italic mt-0.5">{{ $item->uraian }}</div>
                                @endif
                                <div class="text-[10px] text-muted-500 mt-0.5">
                                    Tempo: {{ $item->tanggal_jatuh_tempo ? $item->tanggal_jatuh_tempo->translatedFormat('d M Y') : '-' }}
                                    @if($isLewat)
                                        <span class="text-rose-600 font-bold ml-1 uppercase">Terlewat</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($isSekolah)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        BNI - PKBM (Kas BKU)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                        Mandiri - Yayasan (Arsip)
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="font-mono font-bold text-ink-900">
                                    Rp {{ number_format((float) $item->nominal_tagihan, 0, ',', '.') }}
                                </div>
                                @if($item->total_terbayar > 0)
                                    <div class="text-[11px] font-mono text-emerald-700">
                                        Terbayar: Rp{{ number_format((float) $item->total_terbayar, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[11px] font-mono font-bold text-rose-700">
                                        Sisa: Rp{{ number_format((float) $item->sisa_tagihan, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <x-komponen.ui.badge-status
                                    tipe="{{ $item->warna_badge }}"
                                    teks="{{ $item->label_status }}"
                                />
                                @if($item->status === 'lunas' && $item->transaksiKas)
                                    <div class="text-[10px] font-mono text-emerald-700 mt-1">
                                        Kas #{{ $item->transaksiKas->nomor_transaksi }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    {{-- Tombol 1-Klik WhatsApp Pengingat Tagihan --}}
                                    @if(in_array($item->status, ['belum_dibayar', 'dicicil', 'ditolak']))
                                        <a
                                            href="{{ route('admin.keuangan.tagihan.wa_pengingat', $item) }}"
                                            target="_blank"
                                            class="p-2 text-emerald-700 hover:text-emerald-800 hover:bg-emerald-50 rounded-xl transition-all"
                                            title="Kirim Pengingat WhatsApp ke Wali"
                                        >
                                            <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                                        </a>
                                    @endif

                                    @if($item->status === 'menunggu_konfirmasi')
                                        <button
                                            type="button"
                                            @click="bukaModalVerifikasi(@js($item))"
                                            class="px-2.5 py-1.5 text-xs font-bold rounded-xl bg-amber-500 hover:bg-amber-600 text-white shadow-xs transition-all flex items-center gap-1"
                                        >
                                            <x-komponen.ikon nama="clipboard-check" kelas="w-3.5 h-3.5" />
                                            Verifikasi
                                        </button>
                                    @endif

                                    @if($item->status !== 'lunas')
                                        <button
                                            type="button"
                                            @click="bukaModalEdit(@js($item))"
                                            class="p-2 text-muted-600 hover:text-ink-900 hover:bg-surface-muted rounded-xl transition-all"
                                            title="Ubah Rincian Tagihan"
                                        >
                                            <x-komponen.ikon nama="pencil" kelas="w-4 h-4" />
                                        </button>
                                    @endif

                                    @if($item->status === 'lunas')
                                        <form method="POST" action="{{ route('admin.keuangan.tagihan.batalkan_pelunasan', $item) }}" onsubmit="return confirm('Batalkan pelunasan tagihan {{ $item->nomor_tagihan }}?');">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="px-2 py-1 text-[11px] font-bold text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-all"
                                                title="Batalkan Pelunasan"
                                            >
                                                Batalkan Lunas
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-muted-500">
                                <div class="max-w-xs mx-auto text-center space-y-2">
                                    <x-komponen.ikon nama="receipt" kelas="w-8 h-8 mx-auto text-muted-400" />
                                    <p class="font-bold text-ink-900 text-sm">Belum Ada Data Tagihan</p>
                                    <p class="text-xs text-muted-500">Gunakan tombol "Terbitkan Paket Tahunan & Rekap Keluarga" di atas untuk membuat rincian resmi bagi murid.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 2. Smartphone Mobile Card View (Mandatory Table-to-Card Pattern) --}}
        <div class="block md:hidden p-4 space-y-3.5">
            @forelse($daftarTagihan as $item)
                @php
                    $murid = $item->murid;
                    $entitas = $item->entitasTujuan;
                    $isSekolah = $entitas ? $entitas->masuk_kas_sekolah : true;
                    $isLewat = in_array($item->status, ['belum_dibayar', 'dicicil']) && $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->isPast();
                @endphp
                <div class="border border-surface-border rounded-2xl p-4 bg-white shadow-2xs space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="font-mono text-xs font-bold text-navy-950">{{ $item->nomor_tagihan }}</span>
                            <div class="text-[11px] text-muted-500">
                                {{ $item->tanggal_tagihan ? $item->tanggal_tagihan->translatedFormat('d M Y') : '-' }}
                            </div>
                        </div>
                        <x-komponen.ui.badge-status
                            tipe="{{ $item->warna_badge }}"
                            teks="{{ $item->label_status }}"
                        />
                    </div>

                    <div class="space-y-1">
                        <div class="font-bold text-sm text-ink-900">{{ $murid ? $murid->nama_lengkap : 'Murid' }}</div>
                        <div class="text-xs font-semibold text-muted-700">{{ $item->judul_tagihan }}</div>
                        @if($item->uraian)
                            <div class="text-[11px] text-muted-500 italic">{{ $item->uraian }}</div>
                        @endif
                    </div>

                    <div class="pt-2 border-t border-surface-border flex items-center justify-between text-xs">
                        <div>
                            <span class="text-[10px] text-muted-500 block">Rekening Tujuan:</span>
                            <span @class([
                                'font-bold text-[11px]',
                                'text-emerald-800' => $isSekolah,
                                'text-purple-800' => !$isSekolah,
                            ])>
                                {{ $isSekolah ? 'Bank BNI (PKBM)' : 'Bank Mandiri (Yayasan)' }}
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-muted-500 block">Nominal:</span>
                            <span class="font-mono font-bold text-ink-900">Rp{{ number_format((float) $item->nominal_tagihan, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($item->total_terbayar > 0)
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-[10px] text-muted-500 block">Sudah Dicicil:</span>
                                <span class="font-mono font-bold text-emerald-700">Rp{{ number_format((float) $item->total_terbayar, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] text-muted-500 block">Sisa Kewajiban:</span>
                                <span class="font-mono font-bold text-rose-700">Rp{{ number_format((float) $item->sisa_tagihan, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol Aksi Mobile Touch-Friendly (min 44px) --}}
                    <div class="pt-2 border-t border-surface-border flex items-center gap-2">
                        @if(in_array($item->status, ['belum_dibayar', 'dicicil', 'ditolak']))
                            <a
                                href="{{ route('admin.keuangan.tagihan.wa_pengingat', $item) }}"
                                target="_blank"
                                class="min-h-[44px] px-3 py-2 text-xs font-bold rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-300 flex items-center justify-center gap-1.5 flex-1"
                            >
                                <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                                Pengingat WA
                            </a>
                        @endif

                        @if($item->status === 'menunggu_konfirmasi')
                            <button
                                type="button"
                                @click="bukaModalVerifikasi(@js($item))"
                                class="flex-1 min-h-[44px] px-3 py-2 text-xs font-bold rounded-xl bg-amber-500 text-white flex items-center justify-center gap-1.5 shadow-xs"
                            >
                                <x-komponen.ikon nama="clipboard-check" kelas="w-4 h-4" />
                                Verifikasi
                            </button>
                        @endif

                        @if($item->paketTahunan)
                            <a
                                href="{{ route('admin.keuangan.tagihan.paket_tahunan.cetak_surat', $item->paketTahunan) }}"
                                target="_blank"
                                class="min-h-[44px] px-3 py-2 text-xs font-bold rounded-xl bg-surface-muted text-ink-900 flex items-center justify-center gap-1"
                            >
                                <x-komponen.ikon nama="document-text" kelas="w-4 h-4" />
                                Surat
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-muted-500">
                    <p class="font-bold text-sm">Belum ada tagihan.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($daftarTagihan->hasPages())
            <div class="p-4 border-t border-surface-border">
                {{ $daftarTagihan->links() }}
            </div>
        @endif
    </div>

    {{-- =========================================================================
         MODAL 1: TERBITKAN PAKET TAHUNAN & REKAP KELUARGA (FORMAT RESMI PKBM)
         ========================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-buat-paket-tahunan"
        judul="Penerbitan Rincian Kewajiban Pendidikan 1 Tahun Ajaran"
        subjudul="Generate 14 pos tagihan resmi standar PKBM Pintar Berbakat (Semester Yayasan & SPP Sekolah BNI)."
        ikon="document-text"
        warnaIkon="navy"
        lebar="xl"
    >
        <form method="POST" action="{{ route('admin.keuangan.tagihan.paket_tahunan.store') }}" class="space-y-4">
            @csrf

            {{-- Pilihan Mode: Murid Tunggal atau Berbasis Keluarga Wali Murid --}}
            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1.5">Pilih Sasaran Penerbitan</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <label class="flex items-center gap-2 p-3 rounded-xl border border-surface-border cursor-pointer hover:bg-slate-50 transition-colors" :class="modePaket === 'murid' ? 'bg-navy-50 border-navy-300 text-navy-950 font-bold' : 'text-muted-600'">
                        <input type="radio" name="mode_paket" value="murid" x-model="modePaket" class="text-navy-950 focus:ring-navy-600">
                        <span class="text-xs">Satu Murid (Perorangan)</span>
                    </label>

                    <label class="flex items-center gap-2 p-3 rounded-xl border border-surface-border cursor-pointer hover:bg-slate-50 transition-colors" :class="modePaket === 'keluarga' ? 'bg-navy-50 border-navy-300 text-navy-950 font-bold' : 'text-muted-600'">
                        <input type="radio" name="mode_paket" value="keluarga" x-model="modePaket" class="text-navy-950 focus:ring-navy-600">
                        <span class="text-xs">Terpadu Keluarga (Multi-Anak)</span>
                    </label>
                </div>
            </div>

            {{-- Jika Mode Murid Tunggal --}}
            <div x-show="modePaket === 'murid'" class="space-y-1">
                <label class="block text-xs font-bold text-ink-900 mb-1">Pilih Murid <span class="text-rose-500">*</span></label>
                <x-komponen.ui.dropdown-searchable
                    name="murid_id"
                    placeholder="Pilih nama murid..."
                    :opsi="$daftarMurid->map(fn($s) => [
                        'value' => $s->id,
                        'label' => $s->nama_lengkap . ' (' . ($s->program_pendidikan ?? 'Kesetaraan') . ' - Kelas ' . ($s->tingkat_kelas ?? '-') . ')',
                        'subtext' => 'NISN: ' . ($s->nisn ?? '-') . ' • Wali: ' . ($s->wali ? $s->wali->nama : 'Belum Ada'),
                    ])->toArray()"
                />
            </div>

            {{-- Jika Mode Terpadu Keluarga Wali --}}
            <div x-show="modePaket === 'keluarga'" class="space-y-1">
                <label class="block text-xs font-bold text-ink-900 mb-1">Pilih Orang Tua / Wali Murid <span class="text-rose-500">*</span></label>
                <x-komponen.ui.dropdown-searchable
                    name="wali_id"
                    placeholder="Pilih orang tua / wali murid..."
                    :opsi="$daftarWali->map(fn($w) => [
                        'value' => $w->id,
                        'label' => $w->nama . ' (WA: ' . ($w->nomor_wa ?? '-') . ')',
                        'subtext' => 'Jumlah Anak: ' . $w->anakWali->count() . ' anak (' . $w->anakWali->pluck('nama_lengkap')->implode(', ') . ')',
                    ])->toArray()"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Tahun Ajaran</label>
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranAktif?->id }}">
                    <input
                        type="text"
                        readonly
                        value="{{ $tahunAjaranAktif?->nama ?? '2026/2027' }}"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border bg-slate-100 font-bold text-ink-900 focus:outline-none"
                    >
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Tanggal Surat <span class="text-rose-500">*</span></label>
                    <input
                        type="date"
                        name="tanggal_surat"
                        value="{{ date('Y-m-d') }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">Program Layanan</label>
                <input
                    type="text"
                    name="program_layanan"
                    placeholder="Contoh: Intensif - Distance Learning"
                    value="Intensif - Distance Learning"
                    class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                >
            </div>

            {{-- Keterangan Rincian Otomatis --}}
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-1">
                <p class="font-bold text-ink-900">Format 14 Baris Resmi yang Dibuat Otomatis:</p>
                <p class="text-muted-600">• Pos Semester Ganjil & Genap (Total Rp6.000.000) dialokasikan ke <strong>Bank Mandiri Yayasan (Mitra Sauyunan)</strong>.</p>
                <p class="text-muted-600">• Pos SPP Bulanan Juli s.d. April dialokasikan ke <strong>Bank BNI Sekolah (PKBM Pintar Berbakat)</strong>.</p>
                <p class="text-muted-600">• Murid tingkat akhir (Kelas XII/IX/VI) otomatis menonaktifkan SPP bulan Mei & Juni.</p>
            </div>

            <div class="pt-3 border-t border-surface-border flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sticky bottom-0 bg-white/95 py-2">
                <x-komponen.ui.tombol tipe="button" varian="netral" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-buat-paket-tahunan').close()">
                    Batal
                </x-komponen.ui.tombol>

                <x-komponen.ui.tombol tipe="submit" varian="primer" ikon="check" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terbitkan Paket & Buka Surat
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- =========================================================================
         MODAL 2: TERBITKAN TAGIHAN PERSONAL BIASA
         ========================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-buat-tagihan"
        judul="Terbitkan Tagihan Personal"
        subjudul="Buat satu pos tagihan khusus untuk murid tertentu."
        ikon="plus"
        warnaIkon="navy"
        lebar="lg"
    >
        <form method="POST" action="{{ route('admin.keuangan.tagihan.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="tipe_target" value="single">

            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">Pilih Murid <span class="text-rose-500">*</span></label>
                <x-komponen.ui.dropdown-searchable
                    name="murid_id"
                    placeholder="Pilih nama murid..."
                    :opsi="$daftarMurid->map(fn($s) => [
                        'value' => $s->id,
                        'label' => $s->nama_lengkap . ' (' . ($s->program_pendidikan ?? '-') . ' - Kelas ' . ($s->tingkat_kelas ?? '-') . ')',
                        'subtext' => 'NISN: ' . ($s->nisn ?? '-'),
                    ])->toArray()"
                />
            </div>

            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">Rekening Entitas Tujuan <span class="text-rose-500">*</span></label>
                <x-komponen.ui.dropdown-searchable
                    name="entitas_tujuan_id"
                    placeholder="Pilih rekening tujuan..."
                    :nilaiAwal="$daftarEntitas->first()?->id"
                    :opsi="$daftarEntitas->map(fn($e) => [
                        'value' => $e->id,
                        'label' => $e->nama_bank . ' - ' . $e->nomor_rekening . ' (a.n. ' . $e->atas_nama . ')',
                        'subtext' => $e->nama_entitas . ' • ' . ($e->masuk_kas_sekolah ? 'Masuk Kas Sekolah (BKU)' : 'Arsip Non-Kas Yayasan'),
                    ])->toArray()"
                />
            </div>

            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">Judul / Uraian Tagihan <span class="text-rose-500">*</span></label>
                <input
                    type="text"
                    name="judul_tagihan"
                    required
                    placeholder="Contoh: SPP Bulan Oktober 2026, Uang Modul Pembelajaran"
                    class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">Uraian Tambahan (Opsional)</label>
                <input
                    type="text"
                    name="uraian"
                    placeholder="Contoh: 10 Pertemuan @Rp120.000"
                    class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input
                        type="text" inputmode="numeric" autocomplete="off" data-rupiah
                        name="nominal_tagihan"
                        required
                        placeholder="1.200.000"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border font-mono font-bold focus:ring-2 focus:ring-navy-600 focus:outline-none"
                    >
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Tenggat Pembayaran <span class="text-rose-500">*</span></label>
                    <input
                        type="date"
                        name="tanggal_jatuh_tempo"
                        value="{{ date('Y-m-10', strtotime('+1 month')) }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                    >
                </div>
            </div>

            <input type="hidden" name="tanggal_tagihan" value="{{ date('Y-m-d') }}">

            <div class="pt-3 border-t border-surface-border flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sticky bottom-0 bg-white/95 py-2">
                <x-komponen.ui.tombol tipe="button" varian="netral" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-buat-tagihan').close()">
                    Batal
                </x-komponen.ui.tombol>

                <x-komponen.ui.tombol tipe="submit" varian="primer" ikon="check" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terbitkan Tagihan
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

    {{-- =========================================================================
         MODAL 3: VERIFIKASI PEMBAYARAN CICILAN
         ========================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-verifikasi-cicilan"
        judul="Verifikasi Pembayaran Angsuran"
        subjudul="Periksa kecocokan bukti transfer mutasi sebelum menyetujui pelunasan."
        ikon="clipboard-check"
        warnaIkon="amber"
        lebar="lg"
    >
        <template x-if="cicilanDipilih">
            <div class="space-y-4">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-muted-500">Nomor Tanda Terima:</span>
                        <span class="font-mono font-bold text-navy-950" x-text="'#' + cicilanDipilih.nomor_transaksi_bayar"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-500">Nominal Transfer:</span>
                        <span class="font-mono font-bold text-emerald-700 text-sm" x-text="'Rp ' + Number(cicilanDipilih.nominal_bayar).toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-500">Bank Pengirim:</span>
                        <span class="font-semibold" x-text="(cicilanDipilih.bank_pengirim || '-') + ' (' + (cicilanDipilih.nama_pengirim || '-') + ')'"></span>
                    </div>
                </div>

                {{-- Preview Bukti Bayar --}}
                <div class="border border-slate-200 rounded-xl p-2 bg-slate-100 text-center">
                    <p class="text-xs font-bold text-muted-600 mb-2">Berkas Bukti Transfer</p>
                    <template x-if="cicilanDipilih.file_bukti_bayar">
                        <img :src="'/storage/' + cicilanDipilih.file_bukti_bayar" alt="Bukti Transfer" class="max-h-64 mx-auto rounded-lg shadow-xs object-contain">
                    </template>
                    <template x-if="!cicilanDipilih.file_bukti_bayar">
                        <p class="text-xs text-muted-500 py-4">Tidak ada lampiran bukti transfer.</p>
                    </template>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-2 pt-3 border-t border-slate-200 sticky bottom-0 bg-white/95 py-2">
                    {{-- Form Setujui --}}
                    <form method="POST" :action="'/admin/keuangan/tagihan/cicilan/' + cicilanDipilih.id + '/konfirmasi'" class="w-full sm:flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                            Setujui Sah
                        </button>
                    </form>

                    {{-- Form Tolak --}}
                    <form method="POST" :action="'/admin/keuangan/tagihan/cicilan/' + cicilanDipilih.id + '/tolak'" class="w-full sm:flex-1" onsubmit="var alasan = prompt('Alasan penolakan bukti:'); if(!alasan) return false; this.querySelector('input[name=alasan_penolakan]').value = alasan;">
                        @csrf
                        <input type="hidden" name="alasan_penolakan" value="">
                        <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <x-komponen.ikon nama="x-mark" kelas="w-4 h-4" />
                            Tolak Bukti
                        </button>
                    </form>

                    <button type="button" onclick="document.getElementById('modal-verifikasi-cicilan').close()" class="w-full sm:w-auto py-2.5 px-4 text-xs font-bold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition-all cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </template>
    </x-komponen.ui.modal-operasional>

    {{-- =========================================================================
         MODAL 4: VERIFIKASI PEMBAYARAN TAGIHAN LANGSUNG (LUNAS)
         ========================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-verifikasi-pembayaran"
        judul="Verifikasi Pembayaran Tagihan"
        subjudul="Periksa kecocokan bukti transfer sebelum menyetujui pelunasan tagihan."
        ikon="clipboard-check"
        warnaIkon="emerald"
        lebar="lg"
    >
        <template x-if="tagihanDipilih">
            <div class="space-y-4">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-muted-500">Nomor Tagihan:</span>
                        <span class="font-mono font-bold text-navy-950" x-text="'#' + tagihanDipilih.nomor_tagihan"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-500">Murid (Murid):</span>
                        <span class="font-bold text-ink-900" x-text="tagihanDipilih.murid ? tagihanDipilih.murid.nama_lengkap : '-'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-500">Pos Tagihan:</span>
                        <span class="font-semibold text-slate-800" x-text="tagihanDipilih.judul_tagihan"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-500">Nominal Kewajiban:</span>
                        <span class="font-mono font-bold text-emerald-700 text-sm" x-text="'Rp ' + Number(tagihanDipilih.nominal_tagihan).toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-500">Rekening Tujuan:</span>
                        <span class="font-semibold" x-text="tagihanDipilih.entitas_tujuan ? (tagihanDipilih.entitas_tujuan.nama_bank + ' (' + (tagihanDipilih.entitas_tujuan.masuk_kas_sekolah ? 'Masuk Kas Sekolah' : 'Arsip Yayasan') + ')') : 'Kas Sekolah'"></span>
                    </div>
                </div>

                {{-- Preview Bukti Bayar --}}
                <div class="border border-slate-200 rounded-xl p-2 bg-slate-100 text-center">
                    <p class="text-xs font-bold text-muted-600 mb-2">Berkas Bukti Transfer</p>
                    <template x-if="tagihanDipilih.file_bukti_bayar">
                        <img :src="'/storage/' + tagihanDipilih.file_bukti_bayar" alt="Bukti Transfer" class="max-h-64 mx-auto rounded-lg shadow-xs object-contain">
                    </template>
                    <template x-if="!tagihanDipilih.file_bukti_bayar">
                        <p class="text-xs text-muted-500 py-4">Tidak ada lampiran berkas bukti transfer.</p>
                    </template>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-2 pt-3 border-t border-slate-200 sticky bottom-0 bg-white/95 py-2">
                    {{-- Form Setujui --}}
                    <form method="POST" :action="'/admin/keuangan/tagihan/' + tagihanDipilih.id + '/konfirmasi'" class="w-full sm:flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                            Setujui Sah (Lunas)
                        </button>
                    </form>

                    {{-- Form Tolak --}}
                    <form method="POST" :action="'/admin/keuangan/tagihan/' + tagihanDipilih.id + '/tolak'" class="w-full sm:flex-1" onsubmit="var alasan = prompt('Alasan penolakan bukti:'); if(!alasan) return false; this.querySelector('input[name=alasan_penolakan]').value = alasan;">
                        @csrf
                        <input type="hidden" name="alasan_penolakan" value="">
                        <button type="submit" class="w-full py-2.5 px-4 text-xs font-bold rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <x-komponen.ikon nama="x-mark" kelas="w-4 h-4" />
                            Tolak Bukti
                        </button>
                    </form>

                    <button type="button" onclick="document.getElementById('modal-verifikasi-pembayaran').close()" class="w-full sm:w-auto py-2.5 px-4 text-xs font-bold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition-all cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </template>
    </x-komponen.ui.modal-operasional>

    {{-- =========================================================================
         MODAL 5: UBAH RINCIAN TAGIHAN
         ========================================================================= --}}
    <x-komponen.ui.modal-operasional
        id="modal-edit-tagihan"
        judul="Ubah Rincian Tagihan"
        subjudul="Perbarui data pos tagihan yang belum lunas."
        ikon="pencil"
        warnaIkon="navy"
        lebar="lg"
    >
        <template x-if="tagihanDipilih">
            <form method="POST" :action="'/admin/keuangan/tagihan/' + tagihanDipilih.id" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="tipe_target" value="single">
                <input type="hidden" name="murid_id" :value="tagihanDipilih.murid_id">
                <input type="hidden" name="tanggal_tagihan" :value="tagihanDipilih.tanggal_tagihan ? tagihanDipilih.tanggal_tagihan.substring(0, 10) : '{{ date('Y-m-d') }}'">

                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs flex items-center justify-between">
                    <div>
                        <span class="text-muted-500 block">Nomor Tagihan:</span>
                        <span class="font-mono font-bold text-navy-950" x-text="'#' + tagihanDipilih.nomor_tagihan"></span>
                    </div>
                    <div class="text-right">
                        <span class="text-muted-500 block">Murid:</span>
                        <span class="font-bold text-ink-900" x-text="tagihanDipilih.murid ? tagihanDipilih.murid.nama_lengkap : '-'"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Judul Pos Tagihan <span class="text-rose-500">*</span></label>
                    <input
                        type="text"
                        name="judul_tagihan"
                        x-model="tagihanDipilih.judul_tagihan"
                        required
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Rekening Entitas Tujuan</label>
                    <select name="entitas_tujuan_id" x-model="tagihanDipilih.entitas_tujuan_id" class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white">
                        @foreach($daftarEntitas as $e)
                            <option value="{{ $e->id }}">
                                {{ $e->nama_bank }} - {{ $e->nomor_rekening }} (a.n. {{ $e->atas_nama }}) • {{ $e->nama_entitas }} ({{ $e->masuk_kas_sekolah ? 'Kas Sekolah' : 'Arsip Yayasan' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Uraian / Keterangan</label>
                    <input
                        type="text"
                        name="uraian"
                        x-model="tagihanDipilih.uraian"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">Nominal (Rp) <span class="text-rose-500">*</span></label>
                        <input
                            type="text" inputmode="numeric" autocomplete="off" data-rupiah
                            name="nominal_tagihan"
                            x-model="tagihanDipilih.nominal_tagihan"
                            required
                            class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border font-mono font-bold focus:ring-2 focus:ring-navy-600 focus:outline-none"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">Tenggat Pembayaran <span class="text-rose-500">*</span></label>
                        <input
                            type="date"
                            name="tanggal_jatuh_tempo"
                            :value="tagihanDipilih.tanggal_jatuh_tempo ? tagihanDipilih.tanggal_jatuh_tempo.substring(0, 10) : ''"
                            required
                            class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="pt-3 border-t border-surface-border flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sticky bottom-0 bg-white/95 py-2">
                    <x-komponen.ui.tombol tipe="button" varian="netral" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]" onclick="document.getElementById('modal-edit-tagihan').close()">
                        Batal
                    </x-komponen.ui.tombol>

                    <x-komponen.ui.tombol tipe="submit" varian="primer" ikon="check" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Simpan Perubahan
                    </x-komponen.ui.tombol>
                </div>
            </form>
        </template>
    </x-komponen.ui.modal-operasional>

    {{-- Modal Kelola Rekening Entitas Tujuan --}}
    <x-komponen.ui.modal-operasional
        id="modal-kelola-entitas-tujuan"
        judul="Kelola Rekening Entitas Tujuan"
        subjudul="Pengaturan nomor rekening bank, peruntukan entitas, serta integrasi buku kas"
        ikon="card"
        warnaIkon="navy"
        lebar="3xl"
    >
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-3.5 bg-surface-muted rounded-2xl border border-surface-border">
                <div>
                    <h4 class="text-xs font-bold text-ink-900">Rekening Tujuan Pembayaran Resmi</h4>
                    <p class="text-[11px] text-muted-600 mt-0.5">
                        Rekening aktif akan muncul di formulir tagihan admin, lembar cetak rincian biaya, serta portal wali murid.
                    </p>
                </div>
                <x-komponen.ui.tombol
                    tipe="button"
                    varian="primer"
                    ikon="plus"
                    ukuran="sm"
                    kelas="w-full sm:w-auto justify-center min-h-[44px]"
                    onclick="document.getElementById('modal-form-entitas-tujuan').showModal()"
                    @click="entitasEdit = null"
                >
                    Tambah Rekening
                </x-komponen.ui.tombol>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                @forelse($semuaEntitas as $e)
                    <div class="p-4 rounded-2xl border transition-all {{ $e->is_aktif ? 'bg-white border-surface-border shadow-xs' : 'bg-slate-50 border-slate-200 opacity-70' }} flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="p-2 rounded-xl {{ $e->is_aktif ? 'bg-navy-50 text-navy-800' : 'bg-slate-200 text-slate-600' }}">
                                        <x-komponen.ikon nama="card" kelas="w-4 h-4" />
                                    </span>
                                    <div>
                                        <h4 class="text-xs font-black text-ink-900">{{ $e->nama_bank }}</h4>
                                        <p class="text-[10px] text-muted-600 uppercase font-bold tracking-wider">{{ $e->nama_entitas }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    @if($e->is_aktif)
                                        <x-komponen.ui.badge-status status="aktif" label="Aktif" ukuran="sm" />
                                    @else
                                        <x-komponen.ui.badge-status status="nonaktif" label="Nonaktif" ukuran="sm" />
                                    @endif
                                </div>
                            </div>

                            <div class="bg-surface-base rounded-xl p-2.5 border border-surface-border mb-3">
                                <div class="text-[10px] text-muted-500 font-medium">Nomor Rekening:</div>
                                <div class="text-sm font-mono font-black text-ink-900 tracking-wide">{{ $e->nomor_rekening }}</div>
                                <div class="text-[11px] text-muted-700 font-semibold mt-0.5">a.n. {{ $e->atas_nama }}</div>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 mb-3 text-[10px]">
                                @if($e->masuk_kas_sekolah)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
                                        <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                                        Masuk Kas BKU Sekolah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-semibold">
                                        <x-komponen.ikon nama="arsip" kelas="w-3 h-3" />
                                        Arsip Non-Kas Yayasan
                                    </span>
                                @endif
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-mono font-medium">
                                    Urutan: {{ $e->urutan }}
                                </span>
                            </div>

                            @if($e->instruksi_pembayaran)
                                <p class="text-[11px] text-muted-500 line-clamp-2 italic mb-3">
                                    "{{ $e->instruksi_pembayaran }}"
                                </p>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-surface-border flex items-center justify-between gap-2">
                            <button
                                type="button"
                                @click="bukaModalEditEntitas({{ json_encode($e) }})"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-navy-50 text-navy-800 hover:bg-navy-100 text-xs font-bold transition-colors min-h-[44px] flex-1 sm:flex-initial"
                            >
                                <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                Ubah Data
                            </button>

                            <form action="{{ route('admin.keuangan.tagihan.entitas.destroy', $e) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus atau menonaktifkan rekening {{ $e->nama_bank }} ini?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-xl text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors"
                                    title="Hapus atau Nonaktifkan Rekening"
                                >
                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 p-8 text-center bg-surface-muted rounded-2xl border border-surface-border">
                        <x-komponen.ikon nama="card" kelas="w-8 h-8 mx-auto text-muted-400 mb-2" />
                        <p class="text-xs font-bold text-ink-900">Belum Ada Rekening Entitas Tujuan</p>
                        <p class="text-[11px] text-muted-600 mt-1">Tambahkan rekening resmi PKBM agar orang tua dapat melakukan pembayaran.</p>
                    </div>
                @endforelse
            </div>

            <div class="pt-3 border-t border-surface-border flex justify-end">
                <x-komponen.ui.tombol
                    tipe="button"
                    varian="netral"
                    ukuran="md"
                    kelas="w-full sm:w-auto justify-center min-h-[44px]"
                    onclick="document.getElementById('modal-kelola-entitas-tujuan').close()"
                >
                    Tutup
                </x-komponen.ui.tombol>
            </div>
        </div>
    </x-komponen.ui.modal-operasional>

    {{-- Modal Tambah & Ubah Rekening Entitas Tujuan --}}
    <x-komponen.ui.modal-operasional
        id="modal-form-entitas-tujuan"
        judul="Formulir Rekening Entitas Tujuan"
        subjudul="Atur data rekening bank penerima serta aturan pembukuan kas sekolah"
        ikon="card"
        warnaIkon="navy"
        lebar="lg"
    >
        <form
            :action="entitasEdit ? '{{ url('admin/keuangan/tagihan/entitas-tujuan') }}/' + entitasEdit.id : '{{ route('admin.keuangan.tagihan.entitas.store') }}'"
            method="POST"
            class="space-y-4"
        >
            @csrf
            <template x-if="entitasEdit">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">
                    Nama Entitas / Peruntukan <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    name="nama_entitas"
                    :value="entitasEdit ? entitasEdit.nama_entitas : ''"
                    required
                    placeholder="Contoh: PKBM Pintar Berbakat (Operasional Sekolah)"
                    class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white"
                >
                <p class="text-[10px] text-muted-500 mt-0.5">Penjelasan kepemilikan atau jenis peruntukan dana.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Nama Bank <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nama_bank"
                        :value="entitasEdit ? entitasEdit.nama_bank : ''"
                        required
                        placeholder="Contoh: Bank BNI / Bank Mandiri / BCA"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white"
                    >
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Nomor Rekening <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nomor_rekening"
                        :value="entitasEdit ? entitasEdit.nomor_rekening : ''"
                        required
                        placeholder="Contoh: 8402584026"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border font-mono font-bold focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Atas Nama Rekening <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="atas_nama"
                        :value="entitasEdit ? entitasEdit.atas_nama : ''"
                        required
                        placeholder="Contoh: PKBM Pintar Berbakat"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white"
                    >
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Urutan Tampilan
                    </label>
                    <input
                        type="number"
                        name="urutan"
                        :value="entitasEdit ? entitasEdit.urutan : 1"
                        min="1"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border font-mono focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white"
                    >
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">
                    Instruksi Pembayaran (Opsional)
                </label>
                <textarea
                    name="instruksi_pembayaran"
                    rows="2"
                    placeholder="Contoh: Rekening resmi untuk pembayaran SPP bulanan, modul ajar, dan asesmen PKBM."
                    class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border focus:ring-2 focus:ring-navy-600 focus:outline-none bg-white"
                    :value="entitasEdit ? entitasEdit.instruksi_pembayaran : ''"
                ></textarea>
            </div>

            <div class="p-3.5 bg-surface-muted rounded-2xl border border-surface-border space-y-2.5">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input
                        type="checkbox"
                        name="masuk_kas_sekolah"
                        value="1"
                        :checked="entitasEdit ? Boolean(entitasEdit.masuk_kas_sekolah) : true"
                        class="mt-0.5 rounded text-navy-800 focus:ring-navy-600"
                    >
                    <div>
                        <span class="block text-xs font-bold text-ink-900">Integrasikan ke Buku Kas Sekolah (BKU)</span>
                        <span class="block text-[11px] text-muted-600">
                            Jika dicentang, pembayaran lunas ke rekening ini akan otomatis dibukukan sebagai Kas Masuk di Buku Kas Umum SIMPIKAT.
                        </span>
                    </div>
                </label>

                <label class="flex items-start gap-2.5 cursor-pointer pt-2 border-t border-surface-border">
                    <input
                        type="checkbox"
                        name="is_aktif"
                        value="1"
                        :checked="entitasEdit ? Boolean(entitasEdit.is_aktif) : true"
                        class="mt-0.5 rounded text-navy-800 focus:ring-navy-600"
                    >
                    <div>
                        <span class="block text-xs font-bold text-ink-900">Status Rekening Aktif</span>
                        <span class="block text-[11px] text-muted-600">
                            Rekening aktif akan ditampilkan pada pilihan formulir tagihan dan portal pembayaran orang tua.
                        </span>
                    </div>
                </label>
            </div>

            <div class="pt-3 border-t border-surface-border flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                <x-komponen.ui.tombol
                    tipe="button"
                    varian="netral"
                    ukuran="md"
                    kelas="w-full sm:w-auto justify-center min-h-[44px]"
                    onclick="document.getElementById('modal-form-entitas-tujuan').close()"
                >
                    Batal
                </x-komponen.ui.tombol>

                <x-komponen.ui.tombol
                    tipe="submit"
                    varian="primer"
                    ikon="check"
                    ukuran="md"
                    kelas="w-full sm:w-auto justify-center min-h-[44px]"
                >
                    Simpan Rekening
                </x-komponen.ui.tombol>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>

</div>
@endsection
