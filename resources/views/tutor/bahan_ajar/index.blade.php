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
    @php
        $daftarJenis = $daftarJenis ?? \App\Http\Controllers\Tutor\BahanAjarTutorController::DAFTAR_JENIS;
        $opsiMapelFilter = ['' => 'Semua Mata Pelajaran'];
        $opsiMapelForm = [];
        foreach ($daftarMapel as $mp) {
            $labelMp = $mp->nama_mapel.' ('.$mp->kode_mapel.')';
            $opsiMapelFilter[(string) $mp->id] = $labelMp;
            $opsiMapelForm[(string) $mp->id] = $labelMp;
        }
        $opsiJenisFilter = array_merge(['' => 'Semua Format'], $daftarJenis);
        $namaUserAktif = mb_strtolower(trim((string) (Auth::user()->nama ?? '')));
        $mapelDiampuArray = $mapelDiampuIds->map(fn ($id) => (int) $id)->all();
    @endphp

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
        <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full md:w-auto">
            <x-komponen.ui.tombol
                tipe="button"
                varian="primary"
                ukuran="md"
                ikon="plus"
                onclick="document.getElementById('modal-unggah-modul').showModal()"
                kelas="w-full sm:w-auto justify-center min-h-[44px]"
            >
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
                    placeholder="Cari judul modul atau penyusun..."
                    class="w-full pl-9 pr-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400 min-h-[42px]"
                />
            </div>

            {{-- Filter Mata Pelajaran (Dropdown Searchable) --}}
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="mapel_id"
                    :opsi="$opsiMapelFilter"
                    :value="request('mapel_id', '')"
                    placeholder="Semua Mata Pelajaran"
                />
            </div>

            {{-- Filter Jenis Modul (Dropdown Searchable) --}}
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="jenis"
                    :opsi="$opsiJenisFilter"
                    :value="request('jenis', '')"
                    placeholder="Semua Format"
                />
            </div>

            {{-- Tombol Filter --}}
            <div class="flex flex-col sm:flex-row items-center gap-2">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="search" kelas="w-full sm:flex-1 justify-center min-h-[44px]">
                    Terapkan Filter
                </x-komponen.ui.tombol>
                @if(request()->hasAny(['q', 'mapel_id', 'jenis']))
                    <x-komponen.ui.tombol tautan="{{ route('tutor.bahan_ajar.index') }}" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Reset
                    </x-komponen.ui.tombol>
                @endif
            </div>
        </form>
    </div>

    {{-- Grid Kartu Modul & Bahan Ajar --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        @forelse($daftarBahanAjar as $item)
            @php
                $isMapelDiampu = in_array((int) $item->mata_pelajaran_id, $mapelDiampuArray, true);
                $isPenyusun = ! empty($item->pengarang) && mb_strtolower(trim((string) $item->pengarang)) === $namaUserAktif;
                $bolehKelola = $isMapelDiampu || $isPenyusun;
                $labelJenis = $daftarJenis[$item->jenis] ?? ucfirst((string) ($item->jenis ?? 'Modul'));
            @endphp
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs hover:shadow-sm transition-all flex flex-col justify-between group">
                <div>
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase font-mono {{ $isMapelDiampu ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                            {{ $item->mataPelajaran ? $item->mataPelajaran->nama_mapel : 'Umum' }}
                        </span>
                        <span class="text-[11px] text-muted-400 font-medium font-mono">
                            {{ $item->tahun_terbit ?? date('Y') }}
                        </span>
                    </div>

                    {{-- Judul Modul --}}
                    <h3 class="text-base font-bold text-ink-900 group-hover:text-[#1B3A78] transition-colors leading-snug line-clamp-2 mb-2">
                        {{ $item->judul }}
                    </h3>

                    {{-- Penulis & Penerbit --}}
                    <p class="text-xs text-muted-500 line-clamp-1 mb-3">
                        Oleh: <span class="text-slate-700 font-medium">{{ $item->pengarang ?? setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</span>
                    </p>

                    {{-- Format / Jenis --}}
                    <div class="flex flex-wrap items-center gap-2 text-[11px] text-muted-500 font-medium mb-4">
                        <span class="px-2 py-0.5 rounded bg-surface-base border border-surface-border">
                            {{ $labelJenis }}
                        </span>
                        @if($isMapelDiampu)
                            <span class="text-emerald-700 font-bold flex items-center gap-1">
                                <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                                <span>Mapel Anda</span>
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Footer Tombol Unduh, Edit, & Hapus --}}
                <div class="pt-3 border-t border-surface-border flex flex-col gap-2">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2">
                        @if($item->dokumen_url)
                            <x-komponen.ui.tombol tautan="{{ route('tutor.bahan_ajar.unduh', $item->id) }}" varian="primary" ukuran="xs" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-[36px]">
                                Unduh Modul
                            </x-komponen.ui.tombol>
                        @else
                            <span class="text-xs text-muted-400 italic py-1.5">Tanpa Berkas</span>
                        @endif

                        @if($bolehKelola)
                            <div class="flex items-center gap-1.5 w-full sm:w-auto">
                                <x-komponen.ui.tombol
                                    tipe="button"
                                    varian="secondary"
                                    ukuran="xs"
                                    ikon="pencil"
                                    onclick="document.getElementById('modal-edit-modul-{{ $item->id }}').showModal()"
                                    kelas="flex-1 sm:flex-initial justify-center min-h-[44px] sm:min-h-[36px]"
                                >
                                    Edit
                                </x-komponen.ui.tombol>
                                @php
                                    $payloadHapusModul = json_encode([
                                        'id' => 'hapus-bahan-ajar-tutor',
                                        'judul' => 'Hapus Bahan Ajar?',
                                        'pesan' => 'Anda yakin ingin menghapus modul "'.$item->judul.'"? Berkas yang dihapus tidak dapat dikembalikan.',
                                        'url' => route('tutor.bahan_ajar.hapus', $item->id),
                                        'method' => 'DELETE',
                                        'tipe' => 'bahaya',
                                        'teksKonfirm' => 'Ya, Hapus Modul',
                                    ], JSON_UNESCAPED_UNICODE);
                                @endphp
                                <x-komponen.ui.tombol
                                    tipe="button"
                                    varian="danger"
                                    ukuran="xs"
                                    ikon="trash"
                                    data-konfirmasi="{{ $payloadHapusModul }}"
                                    onclick="window.bukaKonfirmasiGlobal(JSON.parse(this.dataset.konfirmasi))"
                                    kelas="flex-1 sm:flex-initial justify-center min-h-[44px] sm:min-h-[36px]"
                                >
                                    Hapus
                                </x-komponen.ui.tombol>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Modal Operasional Edit Bahan Ajar --}}
            @if($bolehKelola)
                <x-komponen.ui.modal-operasional
                    id="modal-edit-modul-{{ $item->id }}"
                    judul="Perbarui Bahan & Modul Ajar"
                    subjudul="Perbarui metadata atau ganti berkas dokumen modul ajar."
                    ikon="pencil"
                    warnaIkon="navy"
                    formAction="{{ route('tutor.bahan_ajar.perbarui', $item->id) }}"
                    formMethod="PUT"
                    enctype="multipart/form-data"
                    teksSubmit="Simpan Perubahan"
                    lebar="xl"
                >
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-ink-900 mb-1">
                                Mata Pelajaran Terkait <span class="text-rose-500">*</span>
                            </label>
                            <x-komponen.ui.dropdown-searchable
                                name="mata_pelajaran_id"
                                :opsi="$opsiMapelForm"
                                :value="(string) $item->mata_pelajaran_id"
                                placeholder="Pilih mata pelajaran..."
                                :required="true"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ink-900 mb-1">
                                Judul Modul / Bahan Ajar <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="judul"
                                value="{{ $item->judul }}"
                                required
                                class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
                            />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-ink-900 mb-1">
                                    Format Modul <span class="text-rose-500">*</span>
                                </label>
                                <x-komponen.ui.dropdown-searchable
                                    name="jenis"
                                    :opsi="$daftarJenis"
                                    :value="(string) ($item->jenis ?? 'modul')"
                                    placeholder="Pilih format modul..."
                                    :required="true"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-ink-900 mb-1">Tahun Terbit</label>
                                <input
                                    type="number"
                                    name="tahun_terbit"
                                    value="{{ $item->tahun_terbit ?? date('Y') }}"
                                    min="2000"
                                    max="{{ date('Y') + 1 }}"
                                    class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-ink-900 mb-1">Penyusun / Pengarang</label>
                                <input
                                    type="text"
                                    name="pengarang"
                                    value="{{ $item->pengarang }}"
                                    class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-ink-900 mb-1">Penerbit</label>
                                <input
                                    type="text"
                                    name="penerbit"
                                    value="{{ $item->penerbit }}"
                                    class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ink-900 mb-1">
                                Ganti Berkas Modul (Opsional, PDF / DOC / DOCX)
                            </label>
                            <x-komponen.ui.drag-drop-upload
                                id="berkas_edit_modul_{{ $item->id }}"
                                name="berkas"
                                accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                hint="Biarkan kosong jika tidak mengganti berkas. Format: PDF, DOC, DOCX (Maks. 20MB)"
                                :maxSize="20"
                                :required="false"
                                :crop="false"
                                :compress="false"
                                height="h-24"
                            />
                        </div>
                    </div>
                </x-komponen.ui.modal-operasional>
            @endif
        @empty
            <div class="col-span-full p-12 text-center text-muted-400 bg-white rounded-2xl border border-surface-border">
                <x-komponen.ikon nama="book" kelas="w-12 h-12 mx-auto mb-3 opacity-40" />
                <h4 class="text-base font-semibold text-slate-700">Belum Ada Modul Ajar</h4>
                <p class="text-xs text-muted-500 mt-1 max-w-sm mx-auto">
                    Belum ada bahan ajar yang terdaftar untuk filter ini. Silakan unggah modul kurikulum baru.
                </p>
                <div class="mt-4 flex justify-center">
                    <x-komponen.ui.tombol
                        tipe="button"
                        varian="primary"
                        ukuran="sm"
                        ikon="plus"
                        onclick="document.getElementById('modal-unggah-modul').showModal()"
                        kelas="w-full sm:w-auto justify-center min-h-[44px]"
                    >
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

    {{-- Modal Operasional: Unggah Modul Ajar Baru --}}
    <x-komponen.ui.modal-operasional
        id="modal-unggah-modul"
        judul="Unggah Bahan & Modul Ajar Baru"
        subjudul="Simpan lembar modul digital Kurikulum Merdeka untuk akses pembelajaran tutor dan murid."
        ikon="upload"
        warnaIkon="navy"
        formAction="{{ route('tutor.bahan_ajar.simpan') }}"
        formMethod="POST"
        enctype="multipart/form-data"
        teksSubmit="Simpan Modul"
        lebar="xl"
    >
        <div class="space-y-4">
            {{-- Pilihan Mata Pelajaran --}}
            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">
                    Mata Pelajaran Terkait <span class="text-rose-500">*</span>
                </label>
                <x-komponen.ui.dropdown-searchable
                    name="mata_pelajaran_id"
                    :opsi="$opsiMapelForm"
                    :value="old('mata_pelajaran_id', '')"
                    placeholder="Pilih mata pelajaran..."
                    :required="true"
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
                    value="{{ old('judul') }}"
                    required
                    placeholder="Contoh: Modul Bahasa Indonesia Fase E - Menulis Teks Negosiasi"
                    class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
                />
            </div>

            {{-- Format / Jenis & Tahun --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Format Modul <span class="text-rose-500">*</span>
                    </label>
                    <x-komponen.ui.dropdown-searchable
                        name="jenis"
                        :opsi="$daftarJenis"
                        :value="old('jenis', 'modul')"
                        placeholder="Pilih format modul..."
                        :required="true"
                    />
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Tahun Terbit</label>
                    <input
                        type="number"
                        name="tahun_terbit"
                        value="{{ old('tahun_terbit', date('Y')) }}"
                        min="2000"
                        max="{{ date('Y') + 1 }}"
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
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
                        value="{{ old('pengarang', Auth::user()->nama) }}"
                        placeholder="Nama penyusun modul"
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
                    />
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">Penerbit</label>
                    <input
                        type="text"
                        name="penerbit"
                        value="{{ old('penerbit', setting('nama_lembaga', 'PKBM Pintar Berbakat')) }}"
                        placeholder="Penerbit lembaga"
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 min-h-[42px]"
                    />
                </div>
            </div>

            {{-- Berkas Upload --}}
            <div>
                <label class="block text-xs font-bold text-ink-900 mb-1">
                    Unggah Berkas Modul (PDF / DOC / DOCX) <span class="text-rose-500">*</span>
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
        </div>
    </x-komponen.ui.modal-operasional>

    {{-- Modal Konfirmasi Hapus Standar --}}
    <x-komponen.ui.modal-konfirmasi id="hapus-bahan-ajar-tutor" />
@endsection
