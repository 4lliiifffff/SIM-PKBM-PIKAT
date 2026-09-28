@extends('layouts.admin')

@section('judul_halaman', 'Kearsipan & Penggabung Lampiran PDF BOSP')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-3">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Admin</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-900 font-bold">BOSP & LPJ Kesetaraan</span>
    </nav>
@endsection

@section('konten')
<div class="space-y-6">

    {{-- Header Modul & Toolbar Aksi --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Kearsipan & Penggabung Lampiran BOSP</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pusat kearsipan bukti fisik digital BOSP kesetaraan dan kompilasi otomatis satu berkas bundel LPJ resmi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Filter Tahun & Tahap Anggaran --}}
            <form method="GET" action="{{ route('admin.bosp.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="tahun" onchange="this.form.submit()"
                        class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 shadow-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    @for($y = date('Y') + 1; $y >= 2023; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                    @endfor
                </select>
                <select name="tahap" onchange="this.form.submit()"
                        class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-800 shadow-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="tahunan" {{ $tahap == 'tahunan' ? 'selected' : '' }}>Tahunan (1 Tahun Penuh)</option>
                    <option value="tahap_1" {{ $tahap == 'tahap_1' ? 'selected' : '' }}>Tahap I (Januari - Juni)</option>
                    <option value="tahap_2" {{ $tahap == 'tahap_2' ? 'selected' : '' }}>Tahap II (Juli - Desember)</option>
                </select>
            </form>

            {{-- Tombol Tambah Lampiran Baru --}}
            <button type="button" onclick="bukaModalUploadBaru()"
                    class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                <x-komponen.ikon nama="plus" kelas="w-4 h-4" />
                <span>Tambah Lampiran</span>
            </button>

            {{-- Tombol Unduh Seluruh Lampiran format ZIP --}}
            @if($totalBerkas > 0)
                <a href="{{ route('admin.bosp.download_zip', ['tahun' => $tahun, 'tahap' => $tahap]) }}"
                   class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors flex items-center gap-1.5"
                   title="Unduh semua berkas dalam format ZIP">
                    <x-komponen.ikon nama="file-zip" kelas="w-4 h-4" />
                    <span>Unduh ZIP</span>
                </a>
            @endif

            {{-- Tombol Kompilasi / Penggabungan PDF --}}
            <form action="{{ route('admin.bosp.gabungkan_pdf', ['tahun' => $tahun, 'tahap' => $tahap]) }}" method="POST"
                  onsubmit="return confirm('Gabungkan seluruh {{ $totalBerkas }} lampiran PDF menjadi 1 File Bundel LPJ BOSP {{ $tahun }}?')">
                @csrf
                <button type="submit" {{ $totalBerkas === 0 ? 'disabled' : '' }}
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-emerald-600/20 transition-all flex items-center gap-2 disabled:opacity-50 disabled:pointer-events-none">
                    <x-komponen.ikon nama="file-pdf" kelas="w-4 h-4" />
                    <span>Gabungkan PDF LPJ</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Banner Hasil Bundel Kompilasi PDF Resmi --}}
    @if($bundelAktif && $bundelAktif->file_bundel_pdf_path)
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-3xl p-6 shadow-xl border border-slate-700 relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="check" kelas="w-6 h-6" />
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider bg-emerald-500 text-slate-900 px-2 py-0.5 rounded-full">
                                Bundel PDF Resmi Siap
                            </span>
                            <span class="text-xs text-slate-400 font-medium">Tahun Anggaran {{ $tahun }} ({{ strtoupper(str_replace('_', ' ', $tahap)) }})</span>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-white mt-1.5">{{ $bundelAktif->nama_bundel }}</h3>
                        <p class="text-xs text-slate-300 mt-1 flex flex-wrap items-center gap-3">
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

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ asset('storage/' . $bundelAktif->file_bundel_pdf_path) }}" target="_blank"
                       class="px-4 py-2.5 bg-slate-700 hover:bg-slate-600 text-white text-xs font-bold rounded-xl transition-all flex items-center gap-1.5">
                        <x-komponen.ikon nama="eye" kelas="w-4 h-4" />
                        <span>Pratinjau PDF</span>
                    </a>
                    <a href="{{ route('admin.bosp.unduh_bundel', $bundelAktif) }}"
                       class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold rounded-xl shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                        <x-komponen.ikon nama="download" kelas="w-4 h-4" />
                        <span>Unduh Bundel Utuh</span>
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Grid Statistik & Kepatuhan Kategori Wajib --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Berkas --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Berkas Lampiran</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalBerkas }} <span class="text-xs font-medium text-slate-500">Dokumen</span></p>
            <p class="text-[11px] text-slate-500 mt-0.5">Tersimpan pada Tahun {{ $tahun }}</p>
        </div>

        {{-- Total Halaman --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Akumulasi Halaman</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalHalaman }} <span class="text-xs font-medium text-slate-500">Halaman PDF</span></p>
            <p class="text-[11px] text-slate-500 mt-0.5">Siap dikompilasi berurutan</p>
        </div>

        {{-- Kapasitas Penyimpanan --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ukuran Penyimpanan</p>
            @php
                $kb = $totalUkuranByte / 1024;
                $ukuranRingkas = $kb > 1024 ? round($kb / 1024, 2) . ' MB' : round($kb, 2) . ' KB';
            @endphp
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $ukuranRingkas }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Total byte berkas lampiran</p>
        </div>

        {{-- Kepatuhan Kategori Wajib --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kepatuhan Wajib</p>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $persenKelengkapan === 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $persenKelengkapan }}%
                </span>
            </div>
            <div class="mt-2">
                <div class="flex items-baseline justify-between text-xs font-bold text-slate-800 mb-1.5">
                    <span>{{ $terisiWajib }} dari {{ $totalWajib }} Kategori</span>
                    <span class="text-[10px] text-slate-400 font-normal">Standar BAN-PDM</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: {{ $persenKelengkapan }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pengalih Tab Tampilan: Urutan Kompilasi vs Grid Kategori --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm" x-data="{ tabAktif: 'urutan' }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <button type="button" @click="tabAktif = 'urutan'"
                        :class="tabAktif === 'urutan' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                    <x-komponen.ikon nama="clipboard-check" kelas="w-4 h-4" />
                    <span>Daftar & Urutan Kompilasi (Dinamis)</span>
                </button>
                <button type="button" @click="tabAktif = 'kategori'"
                        :class="tabAktif === 'kategori' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                    <x-komponen.ikon nama="grid" kelas="w-4 h-4" />
                    <span>Kelompok Kategori ({{ count($kategoriList) }})</span>
                </button>
            </div>

            <div class="text-xs text-slate-500">
                <span>Tahap Aktif: <strong>{{ strtoupper(str_replace('_', ' ', $tahap)) }}</strong> (Tahun {{ $tahun }})</span>
            </div>
        </div>

        {{-- =========================================================================
             TAB 1: DAFTAR & URUTAN KOMPILASI (DYNAMIC SEQUENCE VIEW)
             ========================================================================= --}}
        <div x-show="tabAktif === 'urutan'" class="mt-4 space-y-3">
            @if($daftarLampiran->count() > 0)
                {{-- Mode Tampilan Desktop (Tabel Terstruktur) --}}
                <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-3 w-16 text-center">Urutan</th>
                                <th class="py-3 px-4">Judul Dokumen & Kategori</th>
                                <th class="py-3 px-3">Nomor Surat</th>
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3 text-center">Halaman</th>
                                <th class="py-3 px-3 text-center">Ukuran</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach($daftarLampiran as $index => $item)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    {{-- Kolom Urutan & Tombol Reorder --}}
                                    <td class="py-3 px-3 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <span class="w-6 h-6 rounded-lg bg-slate-900 text-white font-bold text-xs flex items-center justify-center">
                                                {{ $item->urutan }}
                                            </span>
                                            <div class="flex flex-col gap-0.5">
                                                {{-- Tombol Geser Naik --}}
                                                <form action="{{ route('admin.bosp.lampiran.urutan', $item) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="arah" value="naik">
                                                    <button type="submit" class="p-0.5 rounded text-slate-500 hover:text-slate-900 hover:bg-slate-200" title="Geser Urutan Naik">
                                                        <x-komponen.ikon nama="chevron-up" kelas="w-3.5 h-3.5" />
                                                    </button>
                                                </form>
                                                {{-- Tombol Geser Turun --}}
                                                <form action="{{ route('admin.bosp.lampiran.urutan', $item) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="arah" value="turun">
                                                    <button type="submit" class="p-0.5 rounded text-slate-500 hover:text-slate-900 hover:bg-slate-200" title="Geser Urutan Turun">
                                                        <x-komponen.ikon nama="chevron-down" kelas="w-3.5 h-3.5" />
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom Judul & Kategori --}}
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-slate-900">{{ $item->judul_dokumen }}</p>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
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
                                    <td class="py-3 px-3 text-slate-600">
                                        {{ $item->nomor_surat_berkas ?: '-' }}
                                    </td>

                                    {{-- Kolom Tanggal --}}
                                    <td class="py-3 px-3 text-slate-600 whitespace-nowrap">
                                        {{ $item->tanggal_berkas ? \Carbon\Carbon::parse($item->tanggal_berkas)->format('d/m/Y') : '-' }}
                                    </td>

                                    {{-- Kolom Halaman --}}
                                    <td class="py-3 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 font-bold text-xs border border-emerald-200">
                                            {{ $item->jumlah_halaman }} Hlm
                                        </span>
                                    </td>

                                    {{-- Kolom Ukuran --}}
                                    <td class="py-3 px-3 text-center text-slate-500 whitespace-nowrap">
                                        {{ $item->ukuran_formatted }}
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="py-3 px-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ $item->url_download }}" target="_blank"
                                               class="p-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-emerald-700 hover:border-emerald-300 transition-colors"
                                               title="Pratinjau Berkas PDF">
                                                <x-komponen.ikon nama="eye" kelas="w-4 h-4" />
                                            </a>
                                            <button type="button"
                                                    onclick="bukaModalEdit({{ json_encode($item) }})"
                                                    class="p-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-blue-700 hover:border-blue-300 transition-colors"
                                                    title="Edit Metadata & Urutan">
                                                <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                            </button>
                                            <form action="{{ route('admin.bosp.lampiran.hapus', $item) }}" method="POST"
                                                  onsubmit="return confirm('Hapus lampiran PDF {{ addslashes($item->judul_dokumen) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 rounded-lg text-rose-500 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors" title="Hapus Berkas">
                                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mode Tampilan Mobile (Stacked Cards - Table-to-Card Pattern) --}}
                <div class="block md:hidden space-y-3">
                    @foreach($daftarLampiran as $item)
                        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col gap-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-slate-900 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $item->urutan }}
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-slate-900 text-xs">{{ $item->judul_dokumen }}</h4>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[10px] font-bold text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded">
                                                {{ $item->label_kategori }}
                                            </span>
                                            @if($item->is_wajib)
                                                <span class="text-[9px] font-extrabold text-rose-700 bg-rose-50 px-1.5 py-0.5 rounded border border-rose-200 uppercase">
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
                                        <button type="submit" class="p-2 min-h-[44px] min-w-[44px] rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                                            <x-komponen.ikon nama="chevron-up" kelas="w-4 h-4" />
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.bosp.lampiran.urutan', $item) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="arah" value="turun">
                                        <button type="submit" class="p-2 min-h-[44px] min-w-[44px] rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                                            <x-komponen.ikon nama="chevron-down" kelas="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-[11px] text-slate-600 bg-slate-50 p-2.5 rounded-xl">
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Nomor Surat:</span>
                                    <span class="font-medium truncate block">{{ $item->nomor_surat_berkas ?: '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Tanggal / Hal:</span>
                                    <span class="font-medium">{{ $item->tanggal_berkas ? \Carbon\Carbon::parse($item->tanggal_berkas)->format('d/m/Y') : '-' }} ({{ $item->jumlah_halaman }} Hlm)</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-1 border-t border-slate-100">
                                <a href="{{ $item->url_download }}" target="_blank"
                                   class="px-3 py-2 min-h-[44px] rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5">
                                    <x-komponen.ikon nama="eye" kelas="w-4 h-4" />
                                    <span>Pratinjau</span>
                                </a>
                                <button type="button" onclick="bukaModalEdit({{ json_encode($item) }})"
                                        class="px-3 py-2 min-h-[44px] rounded-xl bg-slate-100 text-slate-800 text-xs font-bold flex items-center gap-1.5">
                                    <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.bosp.lampiran.hapus', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus lampiran PDF {{ addslashes($item->judul_dokumen) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 min-h-[44px] min-w-[44px] rounded-xl text-rose-500 bg-rose-50 flex items-center justify-center">
                                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center text-slate-400 text-xs">
                    <p class="font-bold text-slate-600 text-sm">Belum ada lampiran PDF yang diunggah.</p>
                    <p class="mt-1">Silakan klik tombol "Tambah Lampiran" untuk mengunggah bukti fisik LPJ.</p>
                </div>
            @endif
        </div>

        {{-- =========================================================================
             TAB 2: KELOMPOK KATEGORI (GRID VIEW)
             ========================================================================= --}}
        <div x-show="tabAktif === 'kategori'" class="mt-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($kategoriList as $key => $config)
                    @php
                        $berkasKategori = $lampiranPerKategori[$key] ?? collect();
                        $sudahAda = $berkasKategori->count() > 0;
                    @endphp
                    <div class="bg-white border {{ $sudahAda ? 'border-slate-200' : 'border-dashed border-slate-300' }} rounded-2xl p-4 shadow-sm flex flex-col justify-between">
                        <div>
                            {{-- Header Kategori --}}
                            <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-bold text-slate-900">{{ $config['label'] }}</h3>
                                        @if($config['wajib'])
                                            <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 text-[9px] font-extrabold uppercase border border-rose-200">
                                                Wajib
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $config['deskripsi'] }}</p>
                                </div>

                                <button type="button"
                                        onclick="bukaModalUploadDenganKategori('{{ $key }}', '{{ addslashes($config['label']) }}')"
                                        class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shrink-0 flex items-center gap-1">
                                    <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" />
                                    <span>Unggah</span>
                                </button>
                            </div>

                            {{-- Daftar Berkas PDF di Kategori Ini --}}
                            <div class="mt-3 space-y-2">
                                @forelse($berkasKategori as $item)
                                    <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800 truncate" title="{{ $item->judul_dokumen }}">
                                                #{{ $item->urutan }} {{ $item->judul_dokumen }}
                                            </p>
                                            <p class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-2">
                                                <span>{{ $item->jumlah_halaman }} Halaman</span>
                                                <span>•</span>
                                                <span>{{ $item->ukuran_formatted }}</span>
                                                @if($item->tanggal_berkas)
                                                    <span>•</span>
                                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_berkas)->format('d/m/Y') }}</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <a href="{{ $item->url_download }}" target="_blank"
                                               class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-emerald-700" title="Pratinjau PDF">
                                                <x-komponen.ikon nama="eye" kelas="w-4 h-4" />
                                            </a>
                                            <button type="button" onclick="bukaModalEdit({{ json_encode($item) }})"
                                                    class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-blue-700" title="Edit Metadata">
                                                <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                            </button>
                                            <form action="{{ route('admin.bosp.lampiran.hapus', $item) }}" method="POST"
                                                  onsubmit="return confirm('Hapus lampiran PDF {{ addslashes($item->judul_dokumen) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50" title="Hapus Lampiran">
                                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-4 text-center text-slate-400 text-xs italic">
                                        Belum ada berkas PDF pada slot kategori ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span>Jumlah Berkas: <strong class="text-slate-700">{{ $berkasKategori->count() }} PDF</strong></span>
                            <span>Total: <strong class="text-slate-700">{{ $berkasKategori->sum('jumlah_halaman') }} Halaman</strong></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

{{-- =========================================================================
     MODAL UNGGAH LAMPIRAN PDF BARU (MENDUKUNG KATEGORI BEBAS & URUTAN DINAMIS)
     ========================================================================= --}}
<dialog id="modal-upload-lampiran" class="modal rounded-3xl p-0 shadow-2xl backdrop:bg-slate-900/70 border border-slate-200 max-w-lg w-full">
    <div class="bg-white p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-black text-slate-900" id="modal-upload-judul">Tambah Lampiran PDF BOSP</h3>
                <p class="text-xs text-slate-500">Tahun Anggaran {{ $tahun }} ({{ strtoupper(str_replace('_', ' ', $tahap)) }})</p>
            </div>
            <button onclick="document.getElementById('modal-upload-lampiran').close()" class="p-1 text-slate-400 hover:text-slate-800">✕</button>
        </div>

        <form action="{{ route('admin.bosp.lampiran.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="tahun_anggaran" value="{{ $tahun }}">
            <input type="hidden" name="tahap" value="{{ $tahap }}">

            {{-- Pilihan Kategori --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori Lampiran <span class="text-rose-500">*</span></label>
                <select name="kategori_lampiran" id="upload-kategori-select" onchange="toggleKategoriKustomUpload(this.value)" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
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

            {{-- Input Teks Kategori Kustom Baru (Muncul jika dipilih) --}}
            <div id="wrapper-kategori-kustom-upload" class="hidden">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kategori Baru <span class="text-rose-500">*</span></label>
                <input type="text" name="kategori_kustom" id="upload-kategori-kustom" placeholder="e.g. Berita Acara Rekonsiliasi Bank"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>

            {{-- Judul / Keterangan Dokumen --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul / Keterangan Dokumen <span class="text-rose-500">*</span></label>
                <input type="text" name="judul_dokumen" id="upload-judul-dokumen" placeholder="e.g. SK Kepala PKBM tentang Tim Manajemen BOSP 2026" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>

            {{-- Nomor Surat & Tanggal Berkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Surat / Berkas</label>
                    <input type="text" name="nomor_surat_berkas" placeholder="e.g. 421.9/SK-BOP/2026"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Berkas</label>
                    <input type="date" name="tanggal_berkas" value="{{ date('Y-m-d') }}"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            {{-- Nomor Urut Kompilasi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Urut Kompilasi Bundel</label>
                <input type="number" name="urutan" min="1" max="999" value="{{ $totalBerkas + 1 }}"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500"
                       title="Menentukan posisi dokumen dalam penggabungan PDF resmi">
                <span class="text-[10px] text-slate-400 mt-1 block">Dokumen akan dikompilasi secara otomatis berdasarkan urutan nomor ini.</span>
            </div>

            {{-- File Upload --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Pilih Berkas PDF <span class="text-rose-500">* (Maks 25MB)</span></label>
                <input type="file" name="berkas_pdf" accept="application/pdf" required
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-slate-800">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-upload-lampiran').close()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                    Simpan Lampiran
                </button>
            </div>
        </form>
    </div>
</dialog>

{{-- =========================================================================
     MODAL EDIT METADATA & URUTAN LAMPIRAN PDF
     ========================================================================= --}}
<dialog id="modal-edit-lampiran" class="modal rounded-3xl p-0 shadow-2xl backdrop:bg-slate-900/70 border border-slate-200 max-w-lg w-full">
    <div class="bg-white p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-black text-slate-900">Edit Metadata Lampiran PDF</h3>
                <p class="text-xs text-slate-500">Ubah judul, kategori, nomor urut, atau perbarui berkas PDF.</p>
            </div>
            <button onclick="document.getElementById('modal-edit-lampiran').close()" class="p-1 text-slate-400 hover:text-slate-800">✕</button>
        </div>

        <form id="form-edit-lampiran" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- Pilihan Kategori --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori Lampiran <span class="text-rose-500">*</span></label>
                <select name="kategori_lampiran" id="edit-kategori-select" onchange="toggleKategoriKustomEdit(this.value)" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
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
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>

            {{-- Judul Dokumen --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Judul / Keterangan Dokumen <span class="text-rose-500">*</span></label>
                <input type="text" name="judul_dokumen" id="edit-judul-dokumen" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>

            {{-- Nomor Surat & Tanggal Berkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Surat / Berkas</label>
                    <input type="text" name="nomor_surat_berkas" id="edit-nomor-surat"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Berkas</label>
                    <input type="date" name="tanggal_berkas" id="edit-tanggal-berkas"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            {{-- Nomor Urut Kompilasi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Urut Kompilasi Bundel <span class="text-rose-500">*</span></label>
                <input type="number" name="urutan" id="edit-urutan" min="1" max="999" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>

            {{-- Ganti File PDF (Opsional) --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Ganti Berkas PDF <span class="text-slate-400">(Opsional, biarkan kosong jika tidak diganti)</span></label>
                <input type="file" name="berkas_pdf" accept="application/pdf"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-slate-800">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-edit-lampiran').close()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm">
                    Perbarui Lampiran
                </button>
            </div>
        </form>
    </div>
</dialog>

<script>
    function bukaModalUploadBaru() {
        document.getElementById('upload-kategori-select').value = 'sk_tim';
        toggleKategoriKustomUpload('sk_tim');
        document.getElementById('upload-judul-dokumen').value = '';
        document.getElementById('modal-upload-judul').innerText = 'Tambah Lampiran PDF BOSP';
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

@endsection
