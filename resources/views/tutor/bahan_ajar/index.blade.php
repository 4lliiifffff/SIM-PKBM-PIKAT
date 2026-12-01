@extends('layouts.admin')

@section('judul_halaman', 'Modul & Bahan Ajar')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Modul & Bahan Ajar</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Bank Modul & Bahan Ajar
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Perangkat ajar digital Kurikulum Merdeka Fase A s.d. F untuk pembelajaran Pendidikan Kesetaraan.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-komponen.ui.tombol tipe="button" varian="primary" ukuran="md" ikon="plus" onclick="document.getElementById('modal-unggah-modul').showModal()" @click="$dispatch('buka-modal-unggah-modul')">
                Unggah Modul Baru
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-surface-border p-4 mb-6 shadow-xs">
        <form method="GET" action="{{ route('tutor.bahan_ajar.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            {{-- Pencarian Judul / Teks --}}
            <div class="relative">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                </span>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari judul modul atau materi..."
                    class="w-full pl-9 pr-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400"
                />
            </div>

            {{-- Filter Mata Pelajaran --}}
            <div>
                <select name="mapel_id" class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach($daftarMapel as $mapel)
                        <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Jenis Modul --}}
            <div>
                <select name="jenis" class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                    <option value="">Semua Format</option>
                    <option value="modul" {{ request('jenis') === 'modul' ? 'selected' : '' }}>Modul Kurikulum</option>
                    <option value="buku" {{ request('jenis') === 'buku' ? 'selected' : '' }}>Buku Teks Murid</option>
                    <option value="lks" {{ request('jenis') === 'lks' ? 'selected' : '' }}>Lembar Kerja (LKS)</option>
                    <option value="digital" {{ request('jenis') === 'digital' ? 'selected' : '' }}>Bahan Digital</option>
                    <option value="lainnya" {{ request('jenis') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            {{-- Tombol Filter --}}
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-4 rounded-xl text-xs font-semibold bg-[#1B3A78] hover:bg-navy-900 text-white transition-colors shadow-2xs flex items-center justify-center gap-1.5 min-h-[38px] sm:min-h-0">
                    <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5" />
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['q', 'mapel_id', 'jenis']))
                    <a href="{{ route('tutor.bahan_ajar.index') }}" class="py-2 px-3 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors flex items-center justify-center min-h-[38px] sm:min-h-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Grid Kartu Modul & Bahan Ajar --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        @forelse($daftarBahanAjar as $item)
            @php
                $isMapelDiampu = in_array($item->mata_pelajaran_id, $mapelDiampuIds->toArray());
            @endphp
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs hover:shadow-sm transition-all flex flex-col justify-between group">
                <div>
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase font-mono {{ $isMapelDiampu ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                            {{ $item->mataPelajaran ? $item->mataPelajaran->nama_mapel : 'Umum' }}
                        </span>
                        <span class="text-[11px] text-muted-400 font-medium">
                            {{ $item->tahun_terbit ?? date('Y') }}
                        </span>
                    </div>

                    {{-- Judul Modul --}}
                    <h3 class="text-base font-bold text-ink-900 group-hover:text-[#1B3A78] transition-colors leading-snug line-clamp-2 mb-2">
                        {{ $item->judul }}
                    </h3>

                    {{-- Penulis & Penerbit --}}
                    <p class="text-xs text-muted-500 line-clamp-1 mb-3">
                        Oleh: <span class="text-slate-700 font-medium">{{ $item->pengarang ?? 'PKBM Pintar Berbakat' }}</span>
                    </p>

                    {{-- Format / Jenis --}}
                    <div class="flex items-center gap-2 text-[11px] text-muted-400 font-medium mb-4">
                        <span class="px-2 py-0.5 rounded bg-surface-base border border-surface-border">
                            {{ $item->jenis ?? 'Modul' }}
                        </span>
                        @if($isMapelDiampu)
                            <span class="text-emerald-600 font-bold flex items-center gap-1">
                                <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                                <span>Mata Pelajaran Anda</span>
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Footer Tombol Unduh / Buka --}}
                <div class="pt-3 border-t border-surface-border flex items-center justify-between gap-2">
                    <span class="text-[11px] text-muted-400 font-mono">
                        {{ $item->dokumen_url ? 'PDF Digital' : 'Teks Kurikulum' }}
                    </span>
                    @if($item->dokumen_url)
                        <a href="{{ $item->dokumen_url }}"
                           target="_blank"
                           class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#1B3A78] hover:bg-navy-900 text-white shadow-2xs transition-colors min-h-[38px] sm:min-h-0">
                            <x-komponen.ikon nama="file-pdf" kelas="w-3.5 h-3.5" />
                            <span>Buka Modul</span>
                        </a>
                    @else
                        <span class="text-xs text-muted-400 italic">Tanpa Berkas</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full p-12 text-center text-muted-400 bg-white rounded-2xl border border-surface-border">
                <x-komponen.ikon nama="book" kelas="w-12 h-12 mx-auto mb-3 opacity-40" />
                <h4 class="text-base font-semibold text-slate-700">Belum Ada Modul Ajar</h4>
                <p class="text-xs text-muted-500 mt-1 max-w-sm mx-auto">
                    Belum ada bahan ajar yang terdaftar untuk filter ini. Silakan unggah modul kurikulum baru.
                </p>
                <div class="mt-4">
                    <x-komponen.ui.tombol tipe="button" varian="primary" ukuran="sm" ikon="plus" @click="$dispatch('buka-modal-unggah-modul')">
                        Unggah Modul Sekarang
                    </x-komponen.ui.tombol>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($daftarBahanAjar->hasPages())
        <div class="px-6 py-4 bg-white rounded-2xl border border-surface-border shadow-xs">
            {{ $daftarBahanAjar->links() }}
        </div>
    @endif

    {{-- Modal Operasional: Unggah Modul Ajar Baru (Standardized Bottom Sheet di Mobile) --}}
    <x-komponen.ui.modal-operasional
        id="modal-unggah-modul"
        eventTrigger="buka-modal-unggah-modul"
        judul="Unggah Bahan & Modul Ajar Baru"
        subjudul="Simpan lembar modul digital Kurikulum Merdeka untuk akses pembelajaran tutor dan murid."
    >
        <form method="POST" action="{{ route('tutor.bahan_ajar.simpan') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            {{-- Pilihan Mata Pelajaran (Searchable Dropdown) --}}
            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">
                    Mata Pelajaran Terkait <span class="text-rose-500">*</span>
                </label>
                @php
                    $opsiMapel = $daftarMapel->map(function($m) {
                        return ['nilai' => $m->id, 'label' => $m->nama_mapel . ' (' . $m->kode_mapel . ')'];
                    })->toArray();
                @endphp
                <x-komponen.ui.dropdown-searchable
                    nama="mata_pelajaran_id"
                    :opsi="$opsiMapel"
                    placeholder="Pilih mata pelajaran..."
                    :diperlukan="true"
                />
            </div>

            {{-- Judul Modul --}}
            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">
                    Judul Modul / Bahan Ajar <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    name="judul"
                    required
                    placeholder="Contoh: Modul Bahasa Indonesia Fase E - Menulis Teks Negosiasi"
                    class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900"
                />
            </div>

            {{-- Format / Jenis & Tahun --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Format Modul <span class="text-rose-500">*</span>
                    </label>
                    <x-komponen.ui.dropdown-searchable
                        nama="jenis"
                        :opsi="[
                            ['nilai' => 'modul', 'label' => 'Modul Kurikulum Merdeka'],
                            ['nilai' => 'buku', 'label' => 'Buku Teks Murid'],
                            ['nilai' => 'lks', 'label' => 'Lembar Kerja Murid (LKS)'],
                            ['nilai' => 'digital', 'label' => 'Bahan Ajar Digital'],
                            ['nilai' => 'lainnya', 'label' => 'Perangkat Ajar Lainnya'],
                        ]"
                        placeholder="Pilih format modul..."
                        :nilaiDipilih="old('jenis', 'modul')"
                        :diperlukan="true"
                    />
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Tahun Terbit</label>
                    <input
                        type="number"
                        name="tahun_terbit"
                        value="{{ date('Y') }}"
                        min="2000"
                        max="{{ date('Y') + 1 }}"
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900"
                    />
                </div>
            </div>

            {{-- Pengarang & Penerbit --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Penyusun / Pengarang</label>
                    <input
                        type="text"
                        name="pengarang"
                        value="{{ Auth::user()->nama }}"
                        placeholder="Nama penyusun modul"
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900"
                    />
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Penerbit</label>
                    <input
                        type="text"
                        name="penerbit"
                        value="PKBM Pintar Berbakat"
                        placeholder="Penerbit lembaga"
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900"
                    />
                </div>
            </div>

            {{-- Berkas Upload (Menggunakan Komponen Standar Drag-Drop Upload) --}}
            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">
                    Unggah Berkas Modul (PDF / DOCX) <span class="text-rose-500">*</span>
                </label>
                <x-komponen.ui.drag-drop-upload
                    id="berkas_modul_ajar_tutor"
                    name="berkas"
                    accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                    hint="Format: PDF, DOC, DOCX (Maks. 20MB)"
                    :maxSize="20"
                    :required="true"
                    :crop="false"
                    :compress="false"
                    height="h-28"
                />
                @error('berkas')
                    <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi Form --}}
            <div class="pt-3 border-t border-surface-border flex flex-col sm:flex-row items-center justify-end gap-2">
                <button type="button" @click="$dispatch('tutup-modal-unggah-modul')" class="w-full sm:w-auto px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors min-h-[44px] sm:min-h-0">
                    Batal
                </button>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 rounded-xl text-xs font-semibold bg-[#1B3A78] hover:bg-navy-900 text-white shadow-2xs transition-colors min-h-[44px] sm:min-h-0">
                    Simpan Modul
                </button>
            </div>
        </form>
    </x-komponen.ui.modal-operasional>
@endsection
