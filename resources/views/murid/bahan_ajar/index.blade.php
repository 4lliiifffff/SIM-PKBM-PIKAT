@extends('layouts.admin')

@section('judul_halaman', 'Bank Bahan & Modul Ajar')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('murid.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Bahan & Modul Ajar</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Bank Bahan & Modul Ajar
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Koleksi modul belajar, buku teks elektronik, dan bahan ajar Kurikulum Merdeka untuk menunjang kegiatan belajar mandiri Anda.
            </p>
        </div>
        @if($rombelAktif)
            <div class="inline-flex flex-wrap items-center gap-2">
                <div class="inline-flex items-center gap-2 px-3.5 py-2 bg-indigo-50 border border-indigo-200 rounded-2xl text-xs font-semibold text-indigo-900">
                    <x-komponen.ikon nama="academic" kelas="w-4 h-4 text-indigo-700" />
                    <span>Rombel: {{ $rombelAktif->nama_rombel }}</span>
                </div>
                <span class="inline-flex items-center px-3 py-2 bg-surface-muted border border-surface-border rounded-2xl text-xs font-bold font-mono text-ink-900">
                    {{ $daftarBahanAjar->total() }} Modul
                </span>
            </div>
        @endif
    </div>

    {{-- Filter Pencarian & Kategori --}}
    <div class="bg-white rounded-3xl border border-surface-border p-5 sm:p-6 shadow-xs mb-8">
        <form method="GET" action="{{ route('murid.bahan_ajar.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Input Pencarian Teks --}}
            <div>
                <label for="pencarian_q" class="block text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1.5">
                    Pencarian Kata Kunci
                </label>
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        id="pencarian_q"
                        value="{{ request('q') }}"
                        placeholder="Ketik judul, pengarang, materi..."
                        class="w-full text-xs font-medium rounded-xl border border-surface-border pl-9 pr-3.5 py-2.5 bg-white text-ink-900 focus:outline-none focus:ring-2 focus:ring-navy-950 min-h-[44px]"
                    >
                    <div class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-400 pointer-events-none">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </div>
                </div>
            </div>

            {{-- Filter Mata Pelajaran --}}
            <div>
                @php
                    $opsiMapel = ['' => 'Semua Mata Pelajaran'];
                    foreach ($daftarMapel as $m) {
                        $opsiMapel[$m->id] = $m->nama_mapel;
                    }
                @endphp
                <x-komponen.ui.dropdown-searchable
                    name="mapel_id"
                    label="Mata Pelajaran"
                    :opsi="$opsiMapel"
                    :value="request('mapel_id')"
                    placeholder="Semua Mata Pelajaran"
                    searchPlaceholder="Cari mapel..."
                    ukuran="md"
                />
            </div>

            {{-- Filter Jenis Bahan Ajar --}}
            <div>
                @php
                    $opsiJenis = [
                        '' => 'Semua Format',
                        'modul' => 'Modul Ajar',
                        'buku' => 'Buku Murid / Teks',
                        'digital' => 'Digital / E-Book',
                    ];
                @endphp
                <x-komponen.ui.dropdown-searchable
                    name="jenis"
                    label="Jenis Materi"
                    :opsi="$opsiJenis"
                    :value="request('jenis')"
                    placeholder="Semua Jenis Format"
                    ukuran="md"
                />
            </div>

            {{-- Tombol Terapkan & Reset --}}
            <div class="flex items-end gap-2">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="search" kelas="flex-1 justify-center min-h-[44px]">
                    Cari Modul
                </x-komponen.ui.tombol>
                @if(request()->anyFilled(['q', 'mapel_id', 'jenis']))
                    <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.index') }}" varian="secondary" ukuran="md" ikon="refresh" kelas="min-h-[44px] px-3.5" title="Reset Filter">
                    </x-komponen.ui.tombol>
                @endif
            </div>
        </form>
    </div>

    {{-- Daftar Bahan Ajar --}}
    @if($daftarBahanAjar->isEmpty())
        <div class="bg-white rounded-3xl border border-surface-border p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-4 text-muted-400">
                <x-komponen.ikon nama="book" kelas="w-8 h-8" />
            </div>
            <h2 class="text-lg font-bold text-ink-900 mb-2">Bahan Ajar Belum Ditemukan</h2>
            <p class="text-xs text-muted-600 leading-relaxed mb-6">
                Tidak ada materi belajar yang cocok dengan kriteria pencarian Anda. Coba ubah kata kunci atau pilih semua mata pelajaran.
            </p>
            <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.index') }}" varian="secondary" ukuran="md" kelas="w-full justify-center min-h-[44px]">
                Tampilkan Semua Bahan Ajar
            </x-komponen.ui.tombol>
        </div>
    @else
        {{-- Tampilan Desktop: Tabel Tabular (hidden di mobile) --}}
        <div class="hidden md:block bg-white rounded-3xl border border-surface-border shadow-xs overflow-hidden mb-8">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-surface-border bg-surface-muted/50 text-[10px] font-bold text-muted-400 uppercase tracking-wider">
                        <th class="py-4 px-6">Mata Pelajaran</th>
                        <th class="py-4 px-6">Judul Modul / Bahan Ajar</th>
                        <th class="py-4 px-6">Format</th>
                        <th class="py-4 px-6">Penyusun / Penerbit</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border text-xs">
                    @foreach($daftarBahanAjar as $bahan)
                        <tr class="hover:bg-surface-muted/30 transition-colors">
                            <td class="py-4 px-6">
                                <span class="font-bold text-navy-950 block">
                                    {{ $bahan->mataPelajaran ? $bahan->mataPelajaran->nama_mapel : 'Umum / Terbuka' }}
                                </span>
                                @if($bahan->mataPelajaran && $bahan->mataPelajaran->program)
                                    <span class="text-[10px] text-muted-500 font-mono block mt-0.5">
                                        {{ $bahan->mataPelajaran->program }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-ink-900 text-sm block">
                                    {{ $bahan->judul }}
                                </span>
                                @if($bahan->isbn)
                                    <span class="text-[10px] text-muted-500 font-mono block mt-0.5">
                                        ISBN: {{ $bahan->isbn }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $warnaBadge = match(strtolower((string)$bahan->jenis)) {
                                        'modul' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'buku' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'digital' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        default => 'bg-slate-50 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $warnaBadge }}">
                                    {{ ucfirst($bahan->jenis) }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-ink-900 block">
                                    {{ $bahan->pengarang ?: 'Tim PKBM' }}
                                </span>
                                <span class="text-[10px] text-muted-500 block mt-0.5">
                                    {{ $bahan->penerbit ?: 'PKBM Pintar Berbakat' }} {{ $bahan->tahun_terbit ? '(' . $bahan->tahun_terbit . ')' : '' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($bahan->dokumen_url)
                                    <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.unduh', $bahan->id) }}" varian="primary" ukuran="sm" ikon="download">
                                        Unduh Materi
                                    </x-komponen.ui.tombol>
                                @else
                                    <span class="text-[11px] text-muted-400 italic">Tersedia di Perpustakaan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile: Kartu Vertikal Adaptif (Mandatory Table-to-Card) --}}
        <div class="block md:hidden flex flex-col gap-4 mb-8">
            @foreach($daftarBahanAjar as $bahan)
                <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-navy-50 text-navy-950 border border-navy-100">
                                {{ $bahan->mataPelajaran ? $bahan->mataPelajaran->nama_mapel : 'Umum' }}
                            </span>
                            @php
                                $warnaBadge = match(strtolower((string)$bahan->jenis)) {
                                    'modul' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'buku' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'digital' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-slate-50 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $warnaBadge }}">
                                {{ ucfirst($bahan->jenis) }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-ink-900 leading-snug mb-2">
                            {{ $bahan->judul }}
                        </h3>
                        <div class="text-xs text-muted-600 space-y-1 mb-4">
                            <div class="flex items-center gap-1.5">
                                <span class="text-muted-400">Penyusun:</span>
                                <span class="font-semibold text-ink-900">{{ $bahan->pengarang ?: 'Tim PKBM' }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-muted-400">Penerbit:</span>
                                <span>{{ $bahan->penerbit ?: 'PKBM Pintar Berbakat' }} {{ $bahan->tahun_terbit ? '(' . $bahan->tahun_terbit . ')' : '' }}</span>
                            </div>
                            @if($bahan->isbn)
                                <div class="flex items-center gap-1.5">
                                    <span class="text-muted-400">ISBN:</span>
                                    <span class="font-mono text-[11px]">{{ $bahan->isbn }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="pt-3 border-t border-surface-border">
                        @if($bahan->dokumen_url)
                            <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.unduh', $bahan->id) }}" varian="primary" ukuran="md" ikon="download" kelas="w-full justify-center min-h-[44px]">
                                Unduh Modul Belajar
                            </x-komponen.ui.tombol>
                        @else
                            <div class="text-center py-2 text-xs text-muted-500 italic bg-surface-muted rounded-xl">
                                Modul cetak tersedia di ruang perpustakaan PKBM
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Navigasi Paginasi --}}
        <div class="mt-6">
            {{ $daftarBahanAjar->links() }}
        </div>
    @endif
@endsection
