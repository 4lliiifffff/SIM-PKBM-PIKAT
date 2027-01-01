@extends('layouts.admin')

@section('judul_halaman', 'Rincian Honorarium Tutor - ' . $penggajian->tutor->nama)

@section('konten')
<div class="space-y-6">

    {{-- Breadcrumb Navigation --}}
    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-navy-700 transition-colors">Dashboard</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <a href="{{ route('admin.penggajian.index', ['bulan' => $penggajian->periode_bulan, 'tahun' => $penggajian->periode_tahun]) }}" class="hover:text-navy-700 transition-colors">Penggajian Tutor</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <span class="text-slate-900 font-bold">{{ $penggajian->tutor->nama }}</span>
    </nav>

    {{-- Profil Banner & Ringkasan Penggajian --}}
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-navy-950 text-white font-black flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                {{ substr($penggajian->tutor->nama, 0, 2) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $penggajian->tutor->nama }}</h1>
                    @if($penggajian->is_perlu_revisi_kepsek)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                            Perlu Revisi Kepsek
                        </span>
                    @elseif($penggajian->status === 'draf')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            Menunggu Persetujuan Kepsek
                        </span>
                    @elseif($penggajian->status === 'disetujui')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                            <x-komponen.ikon nama="check-circle" kelas="w-3.5 h-3.5 text-emerald-600" />
                            Disetujui & Dibukukan
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 flex items-center gap-1">
                            <x-komponen.ikon nama="check-circle" kelas="w-3.5 h-3.5 text-blue-600" />
                            Telah Dibayarkan
                        </span>
                    @endif
                </div>
                <div class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>Periode: <strong>{{ \Carbon\Carbon::create(2024, $penggajian->periode_bulan, 1)->translatedFormat('F') }} {{ $penggajian->periode_tahun }}</strong></span>
                    <span>•</span>
                    <span>Dasar Tarif: <strong>{{ $penggajian->sk->nomor_sk ?? 'SK Standar' }}</strong></span>
                    @if($penggajian->disetujui_pada)
                        <span>•</span>
                        <span>Disetujui oleh: <strong>{{ $penggajian->approver->nama ?? 'Admin' }}</strong> ({{ $penggajian->disetujui_pada->format('d/m/Y H:i') }})</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap items-center gap-2.5">
            <x-komponen.ui.tombol 
                tipe="link" 
                href="{{ route('admin.penggajian.cetak_slip', $penggajian->id) }}" 
                target="_blank" 
                varian="secondary" 
                ukuran="sm" 
                ikon="printer" 
                kelas="w-full sm:w-auto"
            >
                Cetak Slip Gaji
            </x-komponen.ui.tombol>

            @if($penggajian->status === 'draf')
                <x-komponen.ui.tombol 
                    tipe="button" 
                    onclick="document.getElementById('modal-import-presensi').showModal()" 
                    varian="secondary" 
                    ukuran="sm" 
                    ikon="arrow-down-tray" 
                    kelas="w-full sm:w-auto text-navy-800 bg-navy-50 hover:bg-navy-100 border-navy-200"
                >
                    Impor Presensi Pikat
                </x-komponen.ui.tombol>

                <x-komponen.ui.tombol 
                    tipe="button" 
                    onclick="document.getElementById('modal-tambah-item').showModal()" 
                    varian="secondary" 
                    ukuran="sm" 
                    ikon="plus" 
                    kelas="w-full sm:w-auto"
                >
                    Tambah Komponen
                </x-komponen.ui.tombol>

                <x-komponen.ui.tombol 
                    tipe="button" 
                    onclick="document.getElementById('modal-setujui-payroll').showModal()" 
                    varian="emerald" 
                    ukuran="sm" 
                    ikon="check" 
                    kelas="w-full sm:w-auto"
                >
                    Finalisasi & Buku Kas
                </x-komponen.ui.tombol>

                @if($penggajian->is_perlu_revisi_kepsek)
                    <form method="POST" action="{{ route('admin.penggajian.ajukan_ulang', $penggajian->id) }}" class="w-full sm:w-auto">
                        @csrf
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto">
                            Ajukan Ulang ke Kepsek
                        </x-komponen.ui.tombol>
                    </form>
                @endif
            @else
                <form method="POST" action="{{ route('admin.penggajian.buka_kunci', $penggajian->id) }}" onsubmit="return confirm('Kembalikan status penggajian ini ke Draf kerja untuk mengedit atau mengimpor ulang data?')">
                    @csrf
                    <x-komponen.ui.tombol 
                        tipe="submit" 
                        varian="amber" 
                        ukuran="sm" 
                        ikon="pencil-square" 
                        kelas="w-full sm:w-auto"
                    >
                        Buka Kunci / Koreksi Draf
                    </x-komponen.ui.tombol>
                </form>
            @endif
        </div>
    </div>

    {{-- Banner Catatan Revisi Kepala Sekolah (Jika Dikembalikan untuk Perbaikan) --}}
    @if($penggajian->is_perlu_revisi_kepsek)
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                <div>
                    <div class="font-bold text-rose-900">Catatan Revisi dari Kepala Sekolah:</div>
                    <p class="text-rose-800 mt-0.5">{{ $penggajian->catatan_revisi_kepsek }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.penggajian.ajukan_ulang', $penggajian->id) }}" class="w-full sm:w-auto shrink-0">
                @csrf
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto">
                    Selesai Revisi & Ajukan Ulang
                </x-komponen.ui.tombol>
            </form>
        </div>
    @endif

    {{-- Ringkasan 4 Kartu Bento --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4.5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Jam Mengajar</span>
            <div class="text-xl font-black text-slate-900 mt-1">
                {{ round($penggajian->total_menit_mengajar / 60, 1) }} Jam
                <span class="text-xs font-semibold text-slate-400">({{ $penggajian->total_menit_mengajar }} Menit)</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Komunitas & Distance Learning</p>
        </div>

        <div class="bg-white p-4.5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Honor Durasi Mengajar</span>
            <div class="text-xl font-black text-slate-900 mt-1">
                Rp {{ number_format($penggajian->total_honor_mengajar, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Sesuai tarif SK Poin 1 & 2</p>
        </div>

        <div class="bg-white p-4.5 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Honor Tugas & Lainnya</span>
            <div class="text-xl font-black text-slate-900 mt-1">
                Rp {{ number_format($penggajian->total_tugas_tambahan, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Asesmen, Rapor, Rapat & Outing</p>
        </div>

        <div class="bg-navy-950 text-white p-4.5 rounded-2xl shadow-sm flex flex-col justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Grand Total Bersih</span>
            <div>
                <div class="text-2xl font-black text-amber-400">
                    Rp {{ number_format($penggajian->grand_total_diterima, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-slate-300 mt-0.5">Total dibayarkan ke pendidik</p>
            </div>
        </div>
    </div>

    {{-- BAGIAN 1: Rincian Sesi Mengajar (Poin 1 Komunitas & Poin 2 Distance Learning) --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/60">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-navy-100 text-navy-800 font-bold text-xs flex items-center justify-center">1-2</span>
                    <h2 class="text-sm font-bold text-slate-900">Honor Durasi Mengajar (Presensi Pikat)</h2>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Rekonsiliasi sesi Tutorial Komunitas & Distance Learning.</p>
            </div>
            @if($penggajian->status === 'draf')
                <button type="button" onclick="document.getElementById('modal-import-presensi').showModal()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-navy-800 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-colors shadow-xs">
                    <x-komponen.ikon nama="arrow-down-tray" kelas="w-3.5 h-3.5" />
                    <span>Upload CSV / JSON Presensi</span>
                </button>
            @endif
        </div>

        @php
            $itemMengajar = $penggajian->details->filter(fn($d) => in_array($d->jenis_kegiatan, ['komunitas', 'distance_learning', 'tutorial']));
        @endphp

        @if($itemMengajar->count() > 0)
            {{-- Tabel Desktop --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">Tanggal / Sesi</th>
                            <th class="px-4 py-3">Jenis Kegiatan</th>
                            <th class="px-4 py-3">Durasi</th>
                            <th class="px-4 py-3">Karakteristik Kelas</th>
                            <th class="px-4 py-3 text-right">Tarif Satuan (SK)</th>
                            <th class="px-4 py-3 text-right">Jumlah Honor</th>
                            @if($penggajian->status === 'draf')
                                <th class="px-5 py-3 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($itemMengajar as $item)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-5 py-3.5 font-semibold text-slate-800">
                                    {{ $item->tanggal_kegiatan ? $item->tanggal_kegiatan->format('d/m/Y') : 'Sesi Terjadwal' }}
                                    @if($item->deskripsi)
                                        <div class="text-[11px] text-slate-400 font-normal">{{ $item->deskripsi }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($item->is_dl)
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                            Distance Learning (Online)
                                        </span>
                                    @elseif(str_contains($item->moda_label, 'Gabungan'))
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            Gabungan Komunitas
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            Komunitas (Tatap Muka)
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-medium text-slate-700">
                                    {{ $item->durasi_menit ?? 0 }} Menit
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($item->is_abk)
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            Kelas ABK (Khusus)
                                        </span>
                                    @else
                                        <span class="text-slate-500 text-[11px]">Kelas Reguler</span>
                                    @endif
                                    @if($item->jumlah_rombel > 1)
                                        <span class="ml-1 text-[10px] text-slate-400">({{ $item->jumlah_rombel }} Rombel Gabungan)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold text-slate-700">
                                    Rp {{ number_format($item->tarif_satuan, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-black text-slate-900">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                                @if($penggajian->status === 'draf')
                                    <td class="px-5 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.penggajian.hapus_item', $item->id) }}" onsubmit="return confirm('Hapus sesi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 p-1 rounded-lg hover:bg-rose-50 transition-colors">
                                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Kartu Mobile (Table-to-Card Pattern) --}}
            <div class="block md:hidden divide-y divide-slate-100">
                @foreach($itemMengajar as $item)
                    <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-bold {{ $item->is_dl ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                        {{ $item->moda_label }}
                                    </span>
                                    @if($item->is_abk)
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            ABK
                                        </span>
                                    @endif
                                </div>
                                <div class="font-bold text-slate-900 text-sm">
                                    {{ $item->tanggal_kegiatan ? $item->tanggal_kegiatan->format('d M Y') : 'Sesi Terjadwal' }}
                                </div>
                                @if($item->deskripsi)
                                    <div class="text-[11px] text-slate-500">{{ $item->deskripsi }}</div>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-black text-slate-900 font-mono">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                                <span class="text-[10px] text-slate-400 block font-normal">Subtotal</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-slate-50 rounded-xl border border-slate-100">
                            <div>
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Durasi</span>
                                <span class="font-semibold text-slate-700">{{ $item->durasi_menit ?? 0 }} Menit</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Tarif SK</span>
                                <span class="font-semibold text-slate-700">Rp {{ number_format($item->tarif_satuan, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @if($penggajian->status === 'draf')
                            <div class="pt-1 flex justify-end">
                                <form method="POST" action="{{ route('admin.penggajian.hapus_item', $item->id) }}" onsubmit="return confirm('Hapus sesi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-[44px] px-3.5 inline-flex items-center gap-1.5 text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                        <span>Hapus Sesi</span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                    <x-komponen.ikon nama="clock" kelas="w-6 h-6" />
                </div>
                <h3 class="text-xs font-bold text-slate-700">Belum Ada Rekapitulasi Sesi Mengajar</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    Impor rekonsiliasi durasi mengajar dari file CSV/JSON presensi-pikat-v2 atau tambahkan komponen manual.
                </p>
                @if($penggajian->status === 'draf')
                    <div class="mt-4">
                        <button type="button" onclick="document.getElementById('modal-import-presensi').showModal()" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl transition-colors">
                            <x-komponen.ikon nama="arrow-down-tray" kelas="w-4 h-4" />
                            <span>Unggah Berkas Presensi Pikat</span>
                        </button>
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- BAGIAN 2: Komponen Tugas Tambahan, Asesmen, e-Rapor, & Honor Lainnya (Poin 3 s.d. 9) --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/60">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center">3-9</span>
                    <h2 class="text-sm font-bold text-slate-900">Tugas Tambahan, Asesmen, e-Rapor & Komponen Lainnya</h2>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Matrikulasi, Kasus Khusus, Soal/Periksa STS/SAS/SAT, e-Rapor, Rapat, Outing, dan Tugas Lembaga.</p>
            </div>
            @if($penggajian->status === 'draf')
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('admin.penggajian.sync_rapor', $penggajian->id) }}" onsubmit="return confirm('Tarik dan sinkronkan data honor e-Rapor resmi yang sudah diterbitkan?')">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-navy-800 bg-navy-50 hover:bg-navy-100 border border-navy-200 rounded-xl transition-colors shadow-xs cursor-pointer">
                            <x-komponen.ikon nama="arrow-path" kelas="w-3.5 h-3.5" />
                            <span>Sinkronkan e-Rapor Terbit</span>
                        </button>
                    </form>
                    <button type="button" onclick="document.getElementById('modal-tambah-item').showModal()" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-emerald-800 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-colors shadow-xs cursor-pointer">
                        <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" />
                        <span>Tambah Komponen Poin 3-9</span>
                    </button>
                </div>
            @endif
        </div>

        @php
            $itemLain = $penggajian->details->filter(fn($d) => !in_array($d->jenis_kegiatan, ['komunitas', 'distance_learning', 'tutorial']));
        @endphp

        @if($itemLain->count() > 0)
            {{-- Tampilan Desktop --}}
            <div class="hidden md:block divide-y divide-slate-100">
                @foreach($itemLain as $item)
                    <div class="p-4 sm:p-5 flex items-center justify-between gap-4 hover:bg-slate-50/50 transition-colors">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $item->tipe_nilai === 'pengurang' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                    {{ $item->jenis_kegiatan }}
                                </span>
                                <span class="text-xs font-bold text-slate-900">{{ $item->deskripsi }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 flex items-center gap-2">
                                <span>Volume: <strong>{{ $item->volume }}</strong></span>
                                <span>×</span>
                                <span>Tarif: <strong>Rp {{ number_format($item->tarif_satuan, 0, ',', '.') }}</strong></span>
                                @if($item->tanggal_kegiatan)
                                    <span>•</span>
                                    <span>Tgl: {{ $item->tanggal_kegiatan->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <div class="text-sm font-black {{ $item->tipe_nilai === 'pengurang' ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $item->tipe_nilai === 'pengurang' ? '-' : '' }}Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                                <span class="text-[10px] text-slate-400">{{ $item->tipe_nilai === 'pengurang' ? 'Potongan' : 'Penambah' }}</span>
                            </div>
                            @if($penggajian->status === 'draf')
                                <form method="POST" action="{{ route('admin.penggajian.hapus_item', $item->id) }}" onsubmit="return confirm('Hapus komponen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 p-2 rounded-xl hover:bg-rose-50 transition-colors cursor-pointer" title="Hapus Komponen">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tampilan Mobile (Table-to-Card Pattern) --}}
            <div class="block md:hidden divide-y divide-slate-100">
                @foreach($itemLain as $item)
                    <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-1">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $item->tipe_nilai === 'pengurang' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                    {{ $item->jenis_kegiatan }}
                                </span>
                                <h4 class="font-bold text-slate-900 text-sm leading-snug">{{ $item->deskripsi }}</h4>
                                @if($item->tanggal_kegiatan)
                                    <div class="text-[11px] text-slate-400">Tgl: {{ $item->tanggal_kegiatan->format('d/m/Y') }}</div>
                                @endif
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-black {{ $item->tipe_nilai === 'pengurang' ? 'text-rose-600' : 'text-slate-900' }} font-mono">
                                    {{ $item->tipe_nilai === 'pengurang' ? '-' : '' }}Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                                <span class="text-[10px] text-slate-400 block">{{ $item->tipe_nilai === 'pengurang' ? 'Potongan' : 'Penambah' }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-slate-50 rounded-xl border border-slate-100">
                            <div>
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Volume</span>
                                <span class="font-semibold text-slate-700">{{ $item->volume }} Satuan</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Tarif Satuan</span>
                                <span class="font-semibold text-slate-700">Rp {{ number_format($item->tarif_satuan, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @if($penggajian->status === 'draf')
                            <div class="pt-1 flex justify-end">
                                <form method="POST" action="{{ route('admin.penggajian.hapus_item', $item->id) }}" onsubmit="return confirm('Hapus komponen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-[44px] px-3.5 inline-flex items-center gap-1.5 text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                        <span>Hapus Komponen</span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center text-xs text-slate-400">
                Belum ada rincian tugas tambahan atau asesmen. Klik <strong>Tambah Komponen</strong> untuk menambahkan.
            </div>
        @endif
    </div>

</div>

{{-- MODAL 1: Impor Berkas Presensi Pikat --}}
<x-komponen.ui.modal-operasional
    id="modal-import-presensi"
    judul="Impor Data Presensi Mengajar & Lembur (Poin 1, 2, & 7)"
    subjudul="Integrasi durasi mengajar riil dan sesi rapat/lembur dari presensi-pikat-v2"
    ikon="arrow-down-tray"
    warnaIkon="navy"
    lebar="lg"
    :formAction="route('admin.penggajian.import_presensi', $penggajian->id)"
    formMethod="POST"
    enctype="multipart/form-data"
    teksSubmit="Mulai Impor & Kalkulasi SK"
    varianSubmit="primary">

    <div class="text-xs text-slate-600 bg-slate-50 p-3.5 rounded-xl border border-slate-200 leading-relaxed">
        <div class="font-bold text-slate-800 mb-1">Format Berkas yang Didukung:</div>
        <p>1. <strong>JSON File</strong>: Ekspor data sesi mengajar &amp; lembur tutor dari <code>presensi-pikat-v2</code>.</p>
        <p>2. <strong>CSV File</strong>: Format kolom: <code>tanggal, jenis (komunitas/dl/rapat/lembur), durasi_menit, is_abk, jumlah_rombel, keterangan, nominal_honor, kategori_nama</code></p>
        <p class="mt-1 text-[11px] text-slate-500">Sesi tutorial mengajar otomatis masuk ke Poin 1 &amp; 2, sedangkan sesi rapat dinas/lembur otomatis tercatat ke Tugas Tambahan / Poin 7 SK.</p>
    </div>

    <div>
        <x-komponen.ui.drag-drop-upload 
            name="file_presensi" 
            label="Unggah Berkas Presensi Pikat" 
            accept=".csv,.json,.txt" 
            :required="true" 
            hint="Mendukung berkas CSV atau JSON hasil ekspor (Maks. 5MB)" 
            height="h-32" 
            :crop="false" 
        />
    </div>
</x-komponen.ui.modal-operasional>

{{-- MODAL 2: Tambah Komponen Upah Manual (Poin 3-9 / Custom) --}}
<x-komponen.ui.modal-operasional
    id="modal-tambah-item"
    judul="Tambah Komponen Upah / Tugas Tambahan"
    subjudul="Pilih butir SK Kepala Sekolah atau input tugas tambahan khusus"
    ikon="plus-circle"
    warnaIkon="emerald"
    lebar="lg"
    :formAction="route('admin.penggajian.tambah_item', $penggajian->id)"
    formMethod="POST"
    teksSubmit="Simpan Komponen"
    varianSubmit="primary">

    {{-- Pilih Template dari Butir SK --}}
    @php
        $opsiTemplateSk = [];
        foreach ($skItems as $item) {
            $opsiTemplateSk[] = [
                'value' => (string) $item->id,
                'label' => '[' . $item->kode_item . '] ' . $item->nama_layanan,
                'subtext' => 'Rp ' . number_format($item->nominal_tarif, 0, ',', '.') . ' / ' . $item->satuan,
            ];
        }
    @endphp

    <div>
        <x-komponen.ui.dropdown-searchable 
            name="template_sk_selector" 
            id="select-sk-template"
            label="Pilih dari Butir SK Kepala Sekolah (Opsional)" 
            :opsi="$opsiTemplateSk" 
            placeholder="-- Input Bebas / Kustom --"
            searchPlaceholder="Ketik butir SK..."
        />
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <x-komponen.ui.dropdown-searchable 
                name="jenis_kegiatan" 
                id="input-jenis-kegiatan"
                label="Jenis Kegiatan *" 
                :opsi="[
                    'asesmen' => 'Asesmen (STS / SAS / SAT)',
                    'matrikulasi' => 'Matrikulasi',
                    'kasus_khusus' => 'Kasus Khusus',
                    'rapor' => 'Penyusunan e-Rapor',
                    'rapat' => 'Rapat Kerja Tutor',
                    'outing' => 'Outing / Kunjungan Belajar',
                    'tugas_tambahan' => 'Tugas Tambahan / Akreditasi',
                    'potongan' => 'Potongan / Penyesuaian',
                ]" 
                value="asesmen" 
                :required="true" 
                placeholder="Pilih Jenis"
            />
        </div>
        <div>
            <x-komponen.ui.dropdown-searchable 
                name="tipe_nilai" 
                id="input-tipe-nilai"
                label="Sifat Nilai *" 
                :opsi="[
                    'penambah' => 'Penambah Honor (+)',
                    'pengurang' => 'Pengurang / Potongan (-)',
                ]" 
                value="penambah" 
                :required="true" 
                placeholder="Pilih Sifat"
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Keterangan Tugas *</label>
        <input type="text" name="deskripsi" id="input-deskripsi" required placeholder="Contoh: Pembuatan Soal & Pemeriksaan SAS Genap Paket C" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Volume (Frekuensi / Jumlah) *</label>
            <input type="number" name="volume" id="input-volume" value="1" min="1" required class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tarif Satuan (Rp) *</label>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="tarif_satuan" id="input-tarif" value="50.000" required class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>
    </div>

    <input type="hidden" name="sk_penggajian_item_id" id="input-sk-item-id">
</x-komponen.ui.modal-operasional>

{{-- MODAL 3: Finalisasi & Persetujuan Payroll --}}
<x-komponen.ui.modal-operasional
    id="modal-setujui-payroll"
    judul="Finalisasi & Persetujuan Penggajian"
    subjudul="Penguncian data dan pembukuan pengeluaran kas otomatis"
    ikon="check-circle"
    warnaIkon="emerald"
    lebar="md"
    :formAction="route('admin.penggajian.setujui', $penggajian->id)"
    formMethod="POST"
    teksSubmit="Setujui & Terbitkan Pengeluaran Kas"
    varianSubmit="emerald">

    <div class="bg-emerald-50 text-emerald-900 p-3.5 rounded-xl border border-emerald-200 text-xs leading-relaxed">
        <div class="font-bold mb-1">Otomasi Pembukuan Kas:</div>
        <p>Setelah disetujui, sistem akan secara otomatis:</p>
        <ul class="list-disc ml-4 mt-1 space-y-0.5">
            <li>Mengunci rincian honor tutor periode ini (Integrity Locking).</li>
            <li>Membukukan pengeluaran kas sebesar <strong>Rp {{ number_format($penggajian->grand_total_diterima, 0, ',', '.') }}</strong> dengan label <em>"Honorarium Tutor"</em> pada sumber dana terpilih.</li>
        </ul>
    </div>

    @if(isset($daftarKantongKas) && $daftarKantongKas->isNotEmpty())
        @php
            $opsiKantongPayroll = $daftarKantongKas->mapWithKeys(fn($k) => [(string) $k->id => $k->nama_lengkap])->all();
            $defaultKantongPayroll = (string) ($daftarKantongKas->firstWhere('kode', 'bank_bni')?->id ?? $daftarKantongKas->first()?->id ?? '');
        @endphp
        <div>
            <x-komponen.ui.dropdown-searchable
                name="kantong_kas_id"
                id="payroll-kantong-kas"
                label="Sumber Dana Pembayaran (Cash / Bank)"
                :opsi="$opsiKantongPayroll"
                :value="$defaultKantongPayroll"
                ukuran="md"
            />
        </div>
    @endif

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Administrator / Pimpinan</label>
        <textarea name="catatan_admin" rows="2" placeholder="Catatan opsional persetujuan payroll..." class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl p-3 focus:ring-1 focus:ring-navy-600 focus:border-navy-600"></textarea>
    </div>
</x-komponen.ui.modal-operasional>

<script>
const dataSkItems = @json($skItems->keyBy('id'));

document.addEventListener('DOMContentLoaded', () => {
    const templateInput = document.querySelector('input[name="template_sk_selector"]');
    if (templateInput) {
        // Observer untuk mendeteksi perubahan nilai pada input tersembunyi
        const observer = new MutationObserver(() => handleTemplateChange(templateInput.value));
        observer.observe(templateInput, { attributes: true, attributeFilter: ['value'] });

        // Fallback event listener change/input
        templateInput.addEventListener('change', () => handleTemplateChange(templateInput.value));
        templateInput.addEventListener('input', () => handleTemplateChange(templateInput.value));
    }
});

function handleTemplateChange(itemId) {
    if (!itemId || !dataSkItems[itemId]) {
        document.getElementById('input-sk-item-id').value = '';
        return;
    }

    const item = dataSkItems[itemId];
    document.getElementById('input-sk-item-id').value = item.id;
    document.getElementById('input-deskripsi').value = item.nama_layanan;
    document.getElementById('input-tarif').value = window.formatAngkaId(item.nominal_tarif);

    const jenisInput = document.querySelector('input[name="jenis_kegiatan"]');
    if (jenisInput) {
        let val = 'tugas_tambahan';
        if (item.kategori === 'asesmen') val = 'asesmen';
        else if (item.kategori === 'rapor') val = 'rapor';
        else if (item.kategori === 'matrikulasi') val = 'matrikulasi';
        else if (item.kategori === 'rapat') val = 'rapat';
        else if (item.kategori === 'outing') val = 'outing';
        
        jenisInput.value = val;
        jenisInput.dispatchEvent(new Event('change', { bubbles: true }));
    }
}
</script>
@endsection
