@extends('layouts.admin')

@section('judul_halaman', 'Kearsipan & Penggabung Bundel LPJ')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-3">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Admin</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-bold">Kearsipan & Bundel LPJ</span>
    </nav>
@endsection

@section('konten')
<div class="space-y-6">

    {{-- Header Modul & Toolbar Aksi Responsif --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Kearsipan & Penggabung Bundel LPJ</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pusat kearsipan bukti fisik digital dokumen pertanggungjawaban kesetaraan dan kompilasi otomatis satu berkas bundel LPJ tahunan resmi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Filter Tahun Anggaran Searchable --}}
            @php
                $opsiTahunBosp = [];
                for ($y = date('Y') + 1; $y >= 2023; $y--) {
                    $opsiTahunBosp[(string)$y] = 'Tahun ' . $y;
                }
            @endphp

            <form method="GET" action="{{ route('admin.bosp.index') }}" class="w-full sm:w-auto">
                <div class="w-full sm:w-44">
                    <x-komponen.ui.dropdown-searchable
                        name="tahun"
                        :value="$tahun"
                        :opsi="$opsiTahunBosp"
                        :autoSubmit="true"
                        searchPlaceholder="Pilih Tahun Anggaran..."
                        ukuran="sm"
                    />
                </div>
            </form>

            <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:w-auto">
                {{-- Tombol Scan Dokumen Fisik Otomatis Jadi PDF --}}
                <x-komponen.ui.tombol onclick="bukaModalScannerDokumen()" varian="emerald" ukuran="sm" ikon="camera" kelas="w-full sm:w-auto">
                    Scan Kamera
                </x-komponen.ui.tombol>

                {{-- Tombol Tambah Lampiran File PDF Baru --}}
                <x-komponen.ui.tombol onclick="bukaModalUploadBaru()" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto">
                    Unggah PDF
                </x-komponen.ui.tombol>

                {{-- Tombol Unduh Seluruh Lampiran format ZIP --}}
                @if($totalBerkas > 0)
                    <x-komponen.ui.tombol tipe="link" href="{{ route('admin.bosp.download_zip', ['tahun' => $tahun]) }}"
                                           varian="secondary" ukuran="sm" ikon="file-zip" title="Unduh semua berkas dalam format ZIP" kelas="w-full sm:w-auto">
                        Unduh ZIP
                    </x-komponen.ui.tombol>
                @endif

                {{-- Tombol Sesuaikan Cover & Kompilasi Bundel LPJ --}}
                <div class="{{ $totalBerkas > 0 ? 'w-full sm:w-auto' : 'col-span-2 sm:w-auto' }}">
                    <x-komponen.ui.tombol onclick="bukaModalSesuaikanCover()" varian="secondary" ukuran="sm" ikon="file-pdf" :disabled="$totalBerkas === 0" kelas="w-full">
                        Gabung LPJ
                    </x-komponen.ui.tombol>
                </div>
            </div>
        </div>
    </div>

    {{-- Banner Hasil Bundel Kompilasi PDF Resmi --}}
    @if($bundelAktif && $bundelAktif->file_bundel_pdf_path)
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-3xl p-5 sm:p-6 shadow-xl border border-slate-700 relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="check" kelas="w-5 h-5" />
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider bg-emerald-500 text-slate-900 px-2 py-0.5 rounded-full">
                                Bundel PDF Resmi Siap
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ $bundelAktif->status_pengesahan_normal === 'disahkan' ? 'bg-emerald-400/20 text-emerald-200 border border-emerald-400/40' : ($bundelAktif->status_pengesahan_normal === 'revisi' ? 'bg-rose-500/20 text-rose-200 border border-rose-400/40' : 'bg-amber-400/20 text-amber-200 border border-amber-400/40') }}">
                                {{ $bundelAktif->label_pengesahan_kepsek }}
                            </span>
                            <span class="text-xs text-slate-400 font-medium">Tahun Anggaran {{ $tahun }} (Kompilasi Tahunan)</span>
                        </div>
                        @if($bundelAktif->status_pengesahan_normal === 'revisi' && $bundelAktif->catatan_kepsek)
                            <div class="mt-2 p-2.5 rounded-xl bg-rose-950/60 border border-rose-500/40 text-xs text-rose-100">
                                <strong class="text-rose-200">Catatan Revisi Kepala Sekolah:</strong> {{ $bundelAktif->catatan_kepsek }}
                            </div>
                        @endif
                        <h3 class="text-base sm:text-lg font-bold text-white mt-1">{{ $bundelAktif->nama_bundel }}</h3>
                        <p class="text-xs text-slate-300 mt-1 flex flex-wrap items-center gap-2.5">
                            <span>Total: <strong class="text-white">{{ $bundelAktif->total_halaman }} Halaman</strong></span>
                            <span>•</span>
                            <span>Terdiri dari: <strong class="text-white">{{ $bundelAktif->total_lampiran_digabung }} Berkas PDF</strong></span>
                            <span>•</span>
                            <span>Ukuran: <strong class="text-white">{{ $bundelAktif->ukuran_formatted }}</strong></span>
                            <span>•</span>
                            <span>Waktu Kompilasi: <strong class="text-white">{{ \Carbon\Carbon::parse($bundelAktif->tanggal_kompilasi)->translatedFormat('d M Y H:i') }}</strong></span>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0 w-full sm:w-auto">
                    <x-komponen.ui.tombol onclick="bukaModalSesuaikanCover()" varian="secondary" ukuran="sm" ikon="edit" kelas="flex-1 sm:flex-none">
                        Edit Cover & Gabung Ulang
                    </x-komponen.ui.tombol>
                    <x-komponen.ui.tombol tipe="link" href="{{ asset('storage/' . $bundelAktif->file_bundel_pdf_path) }}" target="_blank"
                                           varian="secondary" ukuran="sm" ikon="eye" kelas="flex-1 sm:flex-none">
                        Pratinjau PDF
                    </x-komponen.ui.tombol>
                    <x-komponen.ui.tombol tipe="link" href="{{ route('admin.bosp.unduh_bundel', $bundelAktif) }}"
                                           varian="emerald" ukuran="sm" ikon="download" kelas="flex-1 sm:flex-none">
                        Unduh Bundel Utuh
                    </x-komponen.ui.tombol>
                </div>
            </div>
        </div>
    @endif

    {{-- Grid Statistik & Kepatuhan Kategori Wajib --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        {{-- Total Berkas --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
            <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Berkas</p>
            <p class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{{ $totalBerkas }} <span class="text-xs font-medium text-slate-500">PDF</span></p>
            <p class="text-[10px] text-slate-500 mt-0.5">Tahun {{ $tahun }}</p>
        </div>

        {{-- Total Halaman --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
            <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Halaman</p>
            <p class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{{ $totalHalaman }} <span class="text-xs font-medium text-slate-500">Hlm</span></p>
            <p class="text-[10px] text-slate-500 mt-0.5">Terkurasi urut</p>
        </div>

        {{-- Kapasitas Penyimpanan --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
            <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-400">Ukuran Berkas</p>
            @php
                $kb = $totalUkuranByte / 1024;
                $ukuranRingkas = $kb > 1024 ? round($kb / 1024, 2) . ' MB' : round($kb, 2) . ' KB';
            @endphp
            <p class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">{{ $ukuranRingkas }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Total byte tersimpan</p>
        </div>

        {{-- Kepatuhan Kategori Wajib --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-400">Kepatuhan Wajib</p>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $persenKelengkapan === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $persenKelengkapan }}%
                </span>
            </div>
            <div class="mt-2">
                <div class="flex items-baseline justify-between text-xs font-bold text-slate-800 mb-1">
                    <span>{{ $terisiWajib }}/{{ $totalWajib }} Wajib</span>
                    <span class="text-[10px] text-slate-400 font-normal">BAN-PDM</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-emerald-500 h-1.5 rounded-full transition-all duration-500" style="width: {{ $persenKelengkapan }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pengalih Tab Tampilan: Urutan Kompilasi vs Grid Kategori --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs" x-data="{ 
        tabAktif: (new URLSearchParams(window.location.search)).get('tab') || '{{ request('tab', 'urutan') }}',
        pilihTab(namaTab) {
            this.tabAktif = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        }
    }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-1.5 w-full sm:w-auto">
                <button type="button" @click="pilihTab('urutan')"
                        :class="tabAktif === 'urutan' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 flex-1 sm:flex-none justify-center">
                    <x-komponen.ikon nama="clipboard-check" kelas="w-3.5 h-3.5" />
                    <span>Urutan Kompilasi ({{ $daftarLampiran->count() }})</span>
                </button>
                <button type="button" @click="pilihTab('kategori')"
                        :class="tabAktif === 'kategori' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 flex-1 sm:flex-none justify-center">
                    <x-komponen.ikon nama="grid" kelas="w-3.5 h-3.5" />
                    <span>Kelompok Kategori ({{ count($kategoriList) }})</span>
                </button>
            </div>

            <div class="text-[11px] text-slate-500">
                <span>Tahun Anggaran: <strong>{{ $tahun }}</strong> (Kompilasi Tahunan)</span>
            </div>
        </div>

        {{-- =========================================================================
             TAB 1: DAFTAR & URUTAN KOMPILASI (DYNAMIC SEQUENCE VIEW)
             ========================================================================= --}}
        <div x-show="tabAktif === 'urutan'" class="mt-3.5 space-y-3">
            @if($daftarLampiran->count() > 0)
                {{-- Mode Tampilan Desktop (Tabel Terstruktur Rapi) --}}
                <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-2.5 px-3 w-16 text-center">Urutan</th>
                                <th class="py-2.5 px-4">Judul Dokumen & Kategori</th>
                                <th class="py-2.5 px-3">Nomor Surat</th>
                                <th class="py-2.5 px-3">Tanggal</th>
                                <th class="py-2.5 px-3 text-center">Halaman</th>
                                <th class="py-2.5 px-3 text-center">Ukuran</th>
                                <th class="py-2.5 px-3 text-right w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach($daftarLampiran as $index => $item)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    {{-- Kolom Urutan & Tombol Reorder --}}
                                    <td class="py-2.5 px-3 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <span class="w-5 h-5 rounded-md bg-slate-900 text-white font-bold text-[11px] flex items-center justify-center shrink-0">
                                                {{ $item->urutan }}
                                            </span>
                                            <div class="flex flex-col gap-0.5">
                                                {{-- Tombol Geser Naik --}}
                                                <form action="{{ route('admin.bosp.lampiran.urutan', $item) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="arah" value="naik">
                                                    <button type="submit" class="p-0.5 rounded text-slate-400 hover:text-slate-900 hover:bg-slate-200 transition-colors" title="Geser Urutan Naik">
                                                        <x-komponen.ikon nama="chevron-up" kelas="w-3 h-3" />
                                                    </button>
                                                </form>
                                                {{-- Tombol Geser Turun --}}
                                                <form action="{{ route('admin.bosp.lampiran.urutan', $item) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="arah" value="turun">
                                                    <button type="submit" class="p-0.5 rounded text-slate-400 hover:text-slate-900 hover:bg-slate-200 transition-colors" title="Geser Urutan Turun">
                                                        <x-komponen.ikon nama="chevron-down" kelas="w-3 h-3" />
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom Judul & Kategori --}}
                                    <td class="py-2.5 px-4">
                                        <p class="font-bold text-slate-900">{{ $item->judul_dokumen }}</p>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $item->label_kategori }}
                                            </span>
                                            @if($item->is_wajib)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                                    Wajib
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Kolom Nomor Surat --}}
                                    <td class="py-2.5 px-3 text-slate-600">
                                        {{ $item->nomor_surat_berkas ?: '-' }}
                                    </td>

                                    {{-- Kolom Tanggal --}}
                                    <td class="py-2.5 px-3 text-slate-600 whitespace-nowrap">
                                        {{ $item->tanggal_berkas ? \Carbon\Carbon::parse($item->tanggal_berkas)->format('d/m/Y') : '-' }}
                                    </td>

                                    {{-- Kolom Halaman --}}
                                    <td class="py-2.5 px-3 text-center">
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-800 font-bold text-[11px] border border-emerald-200">
                                            {{ $item->jumlah_halaman }} Hlm
                                        </span>
                                    </td>

                                    {{-- Kolom Ukuran --}}
                                    <td class="py-2.5 px-3 text-center text-slate-500 whitespace-nowrap text-[11px]">
                                        {{ $item->ukuran_formatted }}
                                    </td>

                                    {{-- Kolom Aksi Terstandarisasi Ringkas --}}
                                    <td class="py-2.5 px-3 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <x-komponen.ui.tombol tipe="link" href="{{ $item->url_download }}" target="_blank"
                                                                   varian="action-view" ukuran="xs" ikon="eye" hanyaIkon title="Pratinjau PDF" />
                                            <x-komponen.ui.tombol onclick="bukaModalEdit({{ json_encode($item) }})"
                                                                   varian="action-edit" ukuran="xs" ikon="edit" hanyaIkon title="Edit Metadata & File" />
                                            <form action="{{ route('admin.bosp.lampiran.hapus', $item) }}" method="POST"
                                                  onsubmit="return confirm('Hapus lampiran PDF {{ addslashes($item->judul_dokumen) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" hanyaIkon title="Hapus Berkas" />
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mode Tampilan Mobile (Stacked Cards - Responsif Ringkas) --}}
                <div class="block md:hidden space-y-2.5">
                    @foreach($daftarLampiran as $item)
                        <div class="bg-white border border-slate-200 rounded-xl p-3 shadow-2xs flex flex-col gap-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-5 h-5 rounded-md bg-slate-900 text-white font-bold text-[11px] flex items-center justify-center shrink-0">
                                        {{ $item->urutan }}
                                    </span>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-slate-900 text-xs truncate">{{ $item->judul_dokumen }}</h4>
                                        <div class="flex items-center gap-1 mt-0.5">
                                            <span class="text-[10px] font-bold text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded">
                                                {{ $item->label_kategori }}
                                            </span>
                                            @if($item->is_wajib)
                                                <span class="text-[9px] font-extrabold text-rose-700 bg-rose-50 px-1 py-0.5 rounded border border-rose-200 uppercase">
                                                    Wajib
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Tombol Reorder Mobile --}}
                                <div class="flex items-center gap-1 shrink-0">
                                    <form action="{{ route('admin.bosp.lampiran.urutan', $item) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="arah" value="naik">
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition-colors" title="Naik">
                                            <x-komponen.ikon nama="chevron-up" kelas="w-3.5 h-3.5" />
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.bosp.lampiran.urutan', $item) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="arah" value="turun">
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition-colors" title="Turun">
                                            <x-komponen.ikon nama="chevron-down" kelas="w-3.5 h-3.5" />
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-600 bg-slate-50 p-2 rounded-lg">
                                <div>
                                    <span class="text-slate-400 block text-[9px] uppercase font-bold">Nomor Surat</span>
                                    <span class="font-medium truncate block">{{ $item->nomor_surat_berkas ?: '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[9px] uppercase font-bold">Tanggal & Hlm</span>
                                    <span class="font-medium truncate block">{{ $item->tanggal_berkas ? \Carbon\Carbon::parse($item->tanggal_berkas)->format('d/m/Y') : '-' }} ({{ $item->jumlah_halaman }} Hlm)</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-1.5 pt-1.5 border-t border-slate-100">
                                <x-komponen.ui.tombol tipe="link" href="{{ $item->url_download }}" target="_blank"
                                                       varian="action-view" ukuran="xs" ikon="eye" kelas="flex-1">
                                    Pratinjau
                                </x-komponen.ui.tombol>
                                <x-komponen.ui.tombol onclick="bukaModalEdit({{ json_encode($item) }})"
                                                       varian="action-edit" ukuran="xs" ikon="edit" kelas="flex-1">
                                    Edit
                                </x-komponen.ui.tombol>
                                <form action="{{ route('admin.bosp.lampiran.hapus', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus lampiran PDF {{ addslashes($item->judul_dokumen) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" hanyaIkon title="Hapus Berkas" />
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-10 text-center text-slate-400 text-xs">
                    <p class="font-bold text-slate-600 text-sm">Belum ada lampiran PDF yang diunggah.</p>
                    <p class="mt-1">Silakan klik tombol "Unggah PDF" atau "Scan Kamera" untuk mengarsipkan bukti fisik LPJ.</p>
                </div>
            @endif
        </div>

        {{-- =========================================================================
             TAB 2: KELOMPOK KATEGORI DINAMIS (GRID & MANAGEMENT VIEW)
             ========================================================================= --}}
        <div x-show="tabAktif === 'kategori'" class="mt-3.5 space-y-4">
            
            {{-- Toolbar Kelola Kategori Dinamis --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 bg-slate-50 border border-slate-200 rounded-xl">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Master Kelompok Kategori Bukti Fisik LPJ</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Ubah label, deskripsi, urutan, atau tambahkan kategori baru sesuai kebutuhan pelaporan.</p>
                </div>
                <x-komponen.ui.tombol onclick="bukaModalTambahKategori()" varian="primary" ukuran="xs" ikon="plus" kelas="shrink-0">
                    Tambah Kategori Baru
                </x-komponen.ui.tombol>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($kategoriList as $key => $config)
                    @php
                        $berkasKategori = $lampiranPerKategori[$key] ?? collect();
                        $sudahAda = $berkasKategori->count() > 0;
                        $kategoriPayload = array_merge(['kode' => $key], $config);
                    @endphp
                    <div class="bg-white border {{ $sudahAda ? 'border-slate-200' : 'border-dashed border-slate-300' }} rounded-xl p-3.5 shadow-2xs flex flex-col justify-between">
                        <div>
                            {{-- Header Kategori & Tombol Aksi Kategori --}}
                            <div class="flex items-start justify-between gap-2.5 pb-2.5 border-b border-slate-100">
                                <div>
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">{{ $config['label'] }}</h3>
                                        @if(!empty($config['wajib']))
                                            <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 text-[9px] font-extrabold uppercase border border-rose-200">
                                                Wajib BAN-PDM
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[9px] font-bold uppercase border border-slate-200">
                                                Opsional
                                            </span>
                                        @endif
                                        <span class="text-[9px] font-mono text-slate-400 bg-slate-50 px-1 py-0.5 rounded">
                                            Urut #{{ $config['urutan'] }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">{{ $config['deskripsi'] }}</p>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    {{-- Tombol Edit Kategori --}}
                                    <x-komponen.ui.tombol onclick="bukaModalEditKategori({{ json_encode($kategoriPayload) }})"
                                                           varian="action-edit" ukuran="xs" ikon="edit" hanyaIkon title="Edit Kategori Ini" />

                                    {{-- Tombol Hapus Kategori Kustom (jika tidak ada file) --}}
                                    @if(!empty($config['id']) && empty($config['is_bawaan']) && $berkasKategori->isEmpty())
                                        <form action="{{ route('admin.bosp.kategori.hapus', $config['id']) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori kustom {{ addslashes($config['label']) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" hanyaIkon title="Hapus Kategori" />
                                        </form>
                                    @endif

                                    <x-komponen.ui.tombol onclick="bukaModalScannerDokumen('{{ $key }}', '{{ addslashes($config['label']) }}')"
                                                           varian="emerald" ukuran="xs" ikon="camera" hanyaIkon title="Scan dokumen kamera langsung ke kategori ini" />
                                    <x-komponen.ui.tombol onclick="bukaModalUploadDenganKategori('{{ $key }}', '{{ addslashes($config['label']) }}')"
                                                           varian="primary" ukuran="xs" ikon="plus" hanyaIkon title="Unggah PDF ke kategori ini" />
                                </div>
                            </div>

                            {{-- Daftar Berkas PDF di Kategori Ini --}}
                            <div class="mt-2.5 space-y-1.5">
                                @forelse($berkasKategori as $item)
                                    <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-slate-50 border border-slate-200/80 text-xs">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800 truncate" title="{{ $item->judul_dokumen }}">
                                                #{{ $item->urutan }} {{ $item->judul_dokumen }}
                                            </p>
                                            <p class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-1.5">
                                                <span>{{ $item->jumlah_halaman }} Halaman</span>
                                                <span>•</span>
                                                <span>{{ $item->ukuran_formatted }}</span>
                                                @if($item->tanggal_berkas)
                                                    <span>•</span>
                                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_berkas)->format('d/m/Y') }}</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-1 shrink-0">
                                            <x-komponen.ui.tombol tipe="link" href="{{ $item->url_download }}" target="_blank"
                                                                   varian="action-view" ukuran="xs" ikon="eye" hanyaIkon title="Pratinjau PDF" />
                                            <x-komponen.ui.tombol onclick="bukaModalEdit({{ json_encode($item) }})"
                                                                   varian="action-edit" ukuran="xs" ikon="edit" hanyaIkon title="Edit Metadata & File" />
                                            <form action="{{ route('admin.bosp.lampiran.hapus', $item) }}" method="POST"
                                                  onsubmit="return confirm('Hapus lampiran PDF {{ addslashes($item->judul_dokumen) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" hanyaIkon title="Hapus Berkas" />
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-3 text-center text-slate-400 text-xs italic">
                                        Belum ada berkas PDF pada slot kategori ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400">
                            <span>Jumlah: <strong class="text-slate-700">{{ $berkasKategori->count() }} PDF</strong></span>
                            <span>Total: <strong class="text-slate-700">{{ $berkasKategori->sum('jumlah_halaman') }} Hlm</strong></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

{{-- =========================================================================
     MODAL SESUAIKAN COVER & GABUNGKAN BUNDEL LPJ BOSP RESMI
     ========================================================================= --}}
@php
    $coverData = $bundelAktif?->metadata_cover ?? [];
    $defaultJudulCover = $coverData['judul_cover'] ?? 'BUNDEL LAPORAN PERTANGGUNGJAWABAN (LPJ)';
    $defaultSubjudulCover = $coverData['subjudul_cover'] ?? 'PENDIDIKAN NON-FORMAL KESETARAAN';
    $defaultLembaga = $coverData['nama_lembaga'] ?? setting('nama_lembaga', 'PKBM Pintar Berbakat');
    $defaultSubteksLembaga = $coverData['subteks_lembaga'] ?? 'Pendidikan Non-Formal Kesetaraan Paket A, Paket B, dan Paket C';
    $defaultSptjm = $coverData['nomor_sptjm'] ?? ('SPTJM-LPJ/' . $tahun . '/TAHUNAN');
    $defaultTempatTgl = $coverData['tempat_tanggal_pengesahan'] ?? ('Bekasi, ' . now()->translatedFormat('d F Y'));
    $defaultKepala = $coverData['nama_kepala'] ?? nama_kepala_sekolah();
    $defaultNip = $coverData['nip_nik_kepala'] ?? '';
    $defaultCatatanCover = $coverData['catatan_kaki_cover'] ?? 'Disusun dan Disahkan untuk Keperluan Audit Dinas Pendidikan & Visitasi Tim Akreditasi BAN-PDM';
    $defaultDaftarIsi = isset($coverData['tampilkan_daftar_isi']) ? (bool)$coverData['tampilkan_daftar_isi'] : true;
@endphp

<dialog id="modal-sesuaikan-cover" class="modal modal-sheet-mobile rounded-t-[28px] sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 max-w-2xl w-full max-h-[92vh] sm:max-h-[90vh] overflow-y-auto m-0 mt-auto sm:m-auto">
    {{-- Handle Bar Grabber khusus mode Mobile --}}
    <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]">
        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
    </div>

    <div class="bg-white p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="min-w-0 flex-1 pr-2">
                <h3 class="text-sm sm:text-base font-black text-slate-900 truncate">Sesuaikan Cover & Gabungkan Bundel LPJ</h3>
                <p class="text-[11px] text-slate-500 font-medium">Atur judul sampul, kop lembaga, nomor SPTJM, dan lembar pengesahan A4.</p>
            </div>
            <button onclick="document.getElementById('modal-sesuaikan-cover').close()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        <form action="{{ route('admin.bosp.gabungkan_pdf', ['tahun' => $tahun]) }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                {{-- Judul Utama Cover --}}
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul Utama Halaman Sampul <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul_cover" value="{{ $defaultJudulCover }}" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Subjudul Cover --}}
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Subjudul Sampul <span class="text-rose-500">*</span></label>
                    <input type="text" name="subjudul_cover" value="{{ $defaultSubjudulCover }}" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Nama Lembaga --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Lembaga PKBM</label>
                    <input type="text" name="nama_lembaga" value="{{ $defaultLembaga }}" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Subteks Lembaga --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Keterangan Program Lembaga</label>
                    <input type="text" name="subteks_lembaga" value="{{ $defaultSubteksLembaga }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Nomor SPTJM --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Registrasi SPTJM</label>
                    <input type="text" name="nomor_sptjm" value="{{ $defaultSptjm }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Tempat & Tanggal Pengesahan --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tempat & Tanggal Pengesahan</label>
                    <input type="text" name="tempat_tanggal_pengesahan" value="{{ $defaultTempatTgl }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Nama Kepala PKBM --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kepala Lembaga</label>
                    <input type="text" name="nama_kepala" value="{{ $defaultKepala }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- NIP / NIK Kepala --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">NIP / NIK Kepala (Opsional)</label>
                    <input type="text" name="nip_nik_kepala" value="{{ $defaultNip }}" placeholder="e.g. 19780512 200501 1 003"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Catatan Kaki Cover --}}
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Catatan Kaki Legalitas Sampul</label>
                    <input type="text" name="catatan_kaki_cover" value="{{ $defaultCatatanCover }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>

                {{-- Opsi Tampilkan Daftar Isi --}}
                <div class="sm:col-span-2 flex items-center gap-2 p-3 bg-slate-50 border border-slate-200 rounded-xl">
                    <input type="checkbox" name="tampilkan_daftar_isi" id="cover-tampilkan-daftar-isi" value="1" {{ $defaultDaftarIsi ? 'checked' : '' }}
                           class="rounded text-slate-900 focus:ring-slate-900">
                    <label for="cover-tampilkan-daftar-isi" class="text-xs font-medium text-slate-800 cursor-pointer">
                        Sematkan Ringkasan Daftar Berkas & Lampiran (Table of Contents) pada Halaman Sampul A4
                    </label>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-sesuaikan-cover').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="file-pdf" kelas="w-full sm:w-auto">
                    Kompilasi & Gabungkan PDF
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

{{-- =========================================================================
     MODAL TAMBAH KATEGORI LAMPIRAN BOSP BARU
     ========================================================================= --}}
<dialog id="modal-tambah-kategori" class="modal modal-sheet-mobile rounded-t-[28px] sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 max-w-md w-full max-h-[92vh] sm:max-h-[90vh] overflow-y-auto m-0 mt-auto sm:m-auto">
    <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]">
        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
    </div>

    <div class="bg-white p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="min-w-0 flex-1 pr-2">
                <h3 class="text-sm sm:text-base font-black text-slate-900 truncate">Tambah Kategori Lampiran BOSP</h3>
                <p class="text-[11px] text-slate-500 font-medium">Buat kelompok kategori baru untuk bukti fisik LPJ.</p>
            </div>
            <button onclick="document.getElementById('modal-tambah-kategori').close()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        <form action="{{ route('admin.bosp.kategori.simpan') }}" method="POST" class="space-y-3.5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama / Label Kategori <span class="text-rose-500">*</span></label>
                <input type="text" name="label" placeholder="e.g. 9. Berita Acara Rekonsiliasi Bank" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Slug Unik (Opsional)</label>
                <input type="text" name="kode" placeholder="e.g. rekonsiliasi_bank (otomatis jika dikosongkan)"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono text-slate-800 focus:ring-2 focus:ring-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Kategori</label>
                <textarea name="deskripsi" rows="2" placeholder="Jelaskan jenis dokumen yang harus diunggah pada kelompok ini..."
                          class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Urutan</label>
                    <input type="number" name="urutan" min="1" max="999" value="{{ count($semuaKategori) + 1 }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Ikon Tampilan</label>
                    <select name="icon" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                        <option value="folder">Folder</option>
                        <option value="document">Dokumen</option>
                        <option value="receipt">Kuitansi / Nota</option>
                        <option value="currency">Pajak / Uang</option>
                        <option value="credit-card">Bank / Rekening</option>
                        <option value="shield">Legalitas / SPTJM</option>
                        <option value="users">Tim / SK</option>
                        <option value="camera">Foto / Dokumentasi</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2 p-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                <input type="checkbox" name="wajib" id="tambah-kategori-wajib" value="1" class="rounded text-slate-900 focus:ring-slate-900">
                <label for="tambah-kategori-wajib" class="text-xs font-medium text-slate-800 cursor-pointer">
                    Wajib Ada untuk Akreditasi BAN-PDM & Kelengkapan LPJ
                </label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-tambah-kategori').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    Simpan Kategori
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

{{-- =========================================================================
     MODAL EDIT KATEGORI LAMPIRAN BOSP (LABEL, DESKRIPSI, WAJIB, URUTAN)
     ========================================================================= --}}
<dialog id="modal-edit-kategori" class="modal modal-sheet-mobile rounded-t-[28px] sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 max-w-md w-full max-h-[92vh] sm:max-h-[90vh] overflow-y-auto m-0 mt-auto sm:m-auto">
    <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]">
        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
    </div>

    <div class="bg-white p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="min-w-0 flex-1 pr-2">
                <h3 class="text-sm sm:text-base font-black text-slate-900 truncate">Edit Kategori Lampiran BOSP</h3>
                <p class="text-[11px] text-slate-500 font-medium">Ubah label, deskripsi, urutan, atau ketentuan wajib kategori ini.</p>
            </div>
            <button onclick="document.getElementById('modal-edit-kategori').close()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        <form id="form-edit-kategori" method="POST" class="space-y-3.5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama / Label Kategori <span class="text-rose-500">*</span></label>
                <input type="text" name="label" id="edit-kat-label" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Kategori</label>
                <textarea name="deskripsi" id="edit-kat-deskripsi" rows="2"
                          class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Urutan <span class="text-rose-500">*</span></label>
                    <input type="number" name="urutan" id="edit-kat-urutan" min="1" max="999" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Ikon Tampilan</label>
                    <select name="icon" id="edit-kat-icon" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                        <option value="folder">Folder</option>
                        <option value="document">Dokumen</option>
                        <option value="receipt">Kuitansi / Nota</option>
                        <option value="currency">Pajak / Uang</option>
                        <option value="credit-card">Bank / Rekening</option>
                        <option value="shield">Legalitas / SPTJM</option>
                        <option value="users">Tim / SK</option>
                        <option value="camera">Foto / Dokumentasi</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2 p-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                <input type="checkbox" name="wajib" id="edit-kat-wajib" value="1" class="rounded text-slate-900 focus:ring-slate-900">
                <label for="edit-kat-wajib" class="text-xs font-medium text-slate-800 cursor-pointer">
                    Wajib Ada untuk Akreditasi BAN-PDM & Kelengkapan LPJ
                </label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-edit-kategori').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    Perbarui Kategori
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

{{-- =========================================================================
     MODAL UNGGAH LAMPIRAN PDF BARU (MENDUKUNG KATEGORI BEBAS & URUTAN DINAMIS)
     ========================================================================= --}}
<dialog id="modal-upload-lampiran" class="modal modal-sheet-mobile rounded-t-[28px] sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 max-w-lg w-full max-h-[92vh] sm:max-h-[90vh] overflow-y-auto m-0 mt-auto sm:m-auto">
    {{-- Handle Bar Grabber khusus mode Mobile --}}
    <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]">
        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
    </div>

    <div class="bg-white p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="min-w-0 flex-1 pr-2">
                <h3 class="text-sm sm:text-base font-black text-slate-900 truncate" id="modal-upload-judul">Tambah Lampiran PDF LPJ</h3>
                <p class="text-[11px] text-slate-500 font-medium">Tahun Anggaran {{ $tahun }} (Kompilasi Tahunan)</p>
            </div>
            <button onclick="document.getElementById('modal-upload-lampiran').close()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        <form action="{{ route('admin.bosp.lampiran.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <input type="hidden" name="tahun_anggaran" value="{{ $tahun }}">
            <input type="hidden" name="tahap" value="tahunan">

            {{-- Pilihan Kategori --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori Lampiran <span class="text-rose-500">*</span></label>
                <select name="kategori_lampiran" id="upload-kategori-select" onchange="toggleKategoriKustomUpload(this.value)" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
                    <optgroup label="Kategori Standar LPJ Resmi">
                        @foreach($semuaKategori as $katKey => $katItem)
                            <option value="{{ $katKey }}">{{ is_array($katItem) ? ($katItem['label'] ?? $katKey) : $katItem }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Kategori Bebas / Lainnya">
                        <option value="kustom_baru">+ Tambah Kategori Kustom Baru...</option>
                    </optgroup>
                </select>
            </div>

            {{-- Input Teks Kategori Kustom Baru (Muncul jika dipilih) --}}
            <div id="wrapper-kategori-kustom-upload" class="hidden">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kategori Baru <span class="text-rose-500">*</span></label>
                <input type="text" name="kategori_kustom" id="upload-kategori-kustom" placeholder="e.g. Berita Acara Rekonsiliasi Bank"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            {{-- Judul / Keterangan Dokumen --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul / Keterangan Dokumen <span class="text-rose-500">*</span></label>
                <input type="text" name="judul_dokumen" id="upload-judul-dokumen" placeholder="e.g. SK Kepala PKBM tentang Tim Manajemen BOSP 2026" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            {{-- Nomor Surat & Tanggal Berkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Surat / Berkas</label>
                    <input type="text" name="nomor_surat_berkas" placeholder="e.g. 421.9/SK-BOP/2026"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Berkas</label>
                    <input type="date" name="tanggal_berkas" value="{{ date('Y-m-d') }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>
            </div>

            {{-- Nomor Urut Kompilasi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Urut Kompilasi Bundel</label>
                <input type="number" name="urutan" min="1" max="999" value="{{ $totalBerkas + 1 }}"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900"
                       title="Menentukan posisi dokumen dalam penggabungan PDF resmi">
                <span class="text-[10px] text-slate-400 mt-1 block">Dokumen akan dikompilasi secara otomatis berdasarkan urutan nomor ini.</span>
            </div>

            {{-- File Upload --}}
            <div>
                @include('komponen.ui.drag-drop-upload', [
                    'name' => 'berkas_pdf',
                    'label' => 'Pilih Berkas PDF',
                    'accept' => 'application/pdf',
                    'required' => true,
                    'hint' => 'Format: Dokumen PDF resmi (Maks. 25MB)',
                    'height' => 'h-28'
                ])
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-upload-lampiran').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="sm" ikon="upload" kelas="w-full sm:w-auto">
                    Simpan Lampiran
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

{{-- =========================================================================
     MODAL EDIT METADATA & URUTAN LAMPIRAN PDF
     ========================================================================= --}}
<dialog id="modal-edit-lampiran" class="modal modal-sheet-mobile rounded-t-[28px] sm:rounded-3xl p-0 shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 max-w-lg w-full max-h-[92vh] sm:max-h-[90vh] overflow-y-auto m-0 mt-auto sm:m-auto">
    <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]">
        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
    </div>

    <div class="bg-white p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="min-w-0 flex-1 pr-2">
                <h3 class="text-sm sm:text-base font-black text-slate-900 truncate">Edit Metadata & Berkas Lampiran PDF</h3>
                <p class="text-[11px] text-slate-500 font-medium">Ubah judul, kategori, nomor urut, atau perbarui berkas PDF.</p>
            </div>
            <button onclick="document.getElementById('modal-edit-lampiran').close()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        <form id="form-edit-lampiran" method="POST" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            @method('PUT')

            {{-- Pilihan Kategori --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori Lampiran <span class="text-rose-500">*</span></label>
                <select name="kategori_lampiran" id="edit-kategori-select" onchange="toggleKategoriKustomEdit(this.value)" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
                    <optgroup label="Kategori Standar LPJ BOSP">
                        @foreach($semuaKategori as $katKey => $katItem)
                            <option value="{{ $katKey }}">{{ is_array($katItem) ? ($katItem['label'] ?? $katKey) : $katItem }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Kategori Bebas / Lainnya">
                        <option value="kustom_baru">+ Tambah Kategori Kustom Baru...</option>
                    </optgroup>
                </select>
            </div>

            {{-- Input Teks Kategori Kustom Edit --}}
            <div id="wrapper-kategori-kustom-edit" class="hidden">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kategori Kustom <span class="text-rose-500">*</span></label>
                <input type="text" name="kategori_kustom" id="edit-kategori-kustom" placeholder="e.g. Berita Acara Rekonsiliasi Bank"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            {{-- Judul Dokumen --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul / Keterangan Dokumen <span class="text-rose-500">*</span></label>
                <input type="text" name="judul_dokumen" id="edit-judul-dokumen" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            {{-- Nomor Surat & Tanggal Berkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Surat / Berkas</label>
                    <input type="text" name="nomor_surat_berkas" id="edit-nomor-surat"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Berkas</label>
                    <input type="date" name="tanggal_berkas" id="edit-tanggal-berkas"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
                </div>
            </div>

            {{-- Nomor Urut Kompilasi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Urut Kompilasi Bundel <span class="text-rose-500">*</span></label>
                <input type="number" name="urutan" id="edit-urutan" min="1" max="999" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900">
            </div>

            {{-- Ganti File PDF (Opsional) --}}
            <div>
                @include('komponen.ui.drag-drop-upload', [
                    'name' => 'berkas_pdf',
                    'label' => 'Ganti Berkas PDF (Opsional)',
                    'accept' => 'application/pdf',
                    'required' => false,
                    'hint' => 'Kosongkan jika tidak ingin mengganti berkas (Maks. 25MB)',
                    'height' => 'h-28'
                ])
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <x-komponen.ui.tombol onclick="document.getElementById('modal-edit-lampiran').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    Perbarui Lampiran
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
</dialog>

<script>
    function bukaModalSesuaikanCover() {
        document.getElementById('modal-sesuaikan-cover').showModal();
    }

    function bukaModalTambahKategori() {
        document.getElementById('modal-tambah-kategori').showModal();
    }

    function bukaModalEditKategori(kategori) {
        const form = document.getElementById('form-edit-kategori');
        if (kategori.id) {
            form.action = '/admin/bosp/kategori/' + kategori.id;
        } else {
            window.notifikasi.peringatan('Kategori kustom ini belum tersimpan di basis data.', 'Perhatian');
            return;
        }

        document.getElementById('edit-kat-label').value = kategori.label || '';
        document.getElementById('edit-kat-deskripsi').value = kategori.deskripsi || '';
        document.getElementById('edit-kat-urutan').value = kategori.urutan || 1;
        document.getElementById('edit-kat-wajib').checked = !!kategori.wajib;
        if (kategori.icon) {
            document.getElementById('edit-kat-icon').value = kategori.icon;
        }

        document.getElementById('modal-edit-kategori').showModal();
    }

    function bukaModalUploadBaru() {
        document.getElementById('upload-kategori-select').value = 'sk_tim';
        toggleKategoriKustomUpload('sk_tim');
        document.getElementById('upload-judul-dokumen').value = '';
        document.getElementById('modal-upload-judul').innerText = 'Tambah Lampiran PDF LPJ';
        document.getElementById('modal-upload-lampiran').showModal();
    }

    function bukaModalUploadDenganKategori(kategoriKey, kategoriLabel) {
        document.getElementById('upload-kategori-select').value = kategoriKey;
        toggleKategoriKustomUpload(kategoriKey);
        document.getElementById('modal-upload-judul').innerText = 'Unggah: ' + kategoriLabel;
        document.getElementById('upload-judul-dokumen').value = kategoriLabel;
        document.getElementById('modal-upload-lampiran').showModal();
    }

    function toggleKategoriKustomUpload(val) {
        const wrapper = document.getElementById('wrapper-kategori-kustom-upload');
        const input = document.getElementById('upload-kategori-kustom');
        if (val === 'kustom_baru') {
            wrapper.classList.remove('hidden');
            input.setAttribute('required', 'required');
            input.focus();
        } else {
            wrapper.classList.add('hidden');
            input.removeAttribute('required');
        }
    }

    function toggleKategoriKustomEdit(val) {
        const wrapper = document.getElementById('wrapper-kategori-kustom-edit');
        const input = document.getElementById('edit-kategori-kustom');
        if (val === 'kustom_baru') {
            wrapper.classList.remove('hidden');
            input.setAttribute('required', 'required');
            input.focus();
        } else {
            wrapper.classList.add('hidden');
            input.removeAttribute('required');
        }
    }

    function bukaModalEdit(item) {
        const form = document.getElementById('form-edit-lampiran');
        form.action = '/admin/bosp/lampiran/' + item.id;

        document.getElementById('edit-judul-dokumen').value = item.judul_dokumen || '';
        document.getElementById('edit-nomor-surat').value = item.nomor_surat_berkas || '';
        document.getElementById('edit-tanggal-berkas').value = item.tanggal_berkas ? item.tanggal_berkas.substring(0, 10) : '';
        document.getElementById('edit-urutan').value = item.urutan || 1;

        const selectKat = document.getElementById('edit-kategori-select');
        let optionExists = false;
        for (let i = 0; i < selectKat.options.length; i++) {
            if (selectKat.options[i].value === item.kategori_lampiran) {
                selectKat.selectedIndex = i;
                optionExists = true;
                break;
            }
        }

        if (!optionExists) {
            selectKat.value = 'kustom_baru';
            toggleKategoriKustomEdit('kustom_baru');
            document.getElementById('edit-kategori-kustom').value = item.kategori_lampiran;
        } else {
            toggleKategoriKustomEdit(item.kategori_lampiran);
        }

        document.getElementById('modal-edit-lampiran').showModal();
    }
</script>

{{-- Modal Scanner Dokumen Fisik Kamera BOSP --}}
@include('admin.bosp.partials.modal_scanner')

@endsection
