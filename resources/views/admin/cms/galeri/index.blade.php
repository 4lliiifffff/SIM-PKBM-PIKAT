@extends('layouts.admin')

@section('judul_halaman', 'Galeri Foto Kegiatan CMS')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.cms.index') }}" class="hover:text-ink-900 transition-colors">CMS</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Galeri Foto Kegiatan</span>
    </nav>
@endsection

@section('konten')
    <div x-data="{ 
        modalTambah: false,
        modalEdit: false,
        editItem: { id: null, judul: '', tipe: 'foto_galeri', deskripsi: '', kategori: '', urutan: 0 }
    }">

        {{-- Header Halaman --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                    Galeri Foto Dokumentasi Kegiatan
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Kelola foto dokumentasi kegiatan pembelajaran, event, dan aktivitas PKBM Pintar Berbakat.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button @click="modalTambah = true"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-navy-950 hover:bg-black text-white rounded-xl text-xs font-bold transition-all duration-200 shadow-sm cursor-pointer">
                    <x-komponen.ikon nama="plus" kelas="w-4 h-4" />
                    Unggah Foto Galeri
                </button>
            </div>
        </div>



        {{-- Filter & Form Cari --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 bg-white p-4 rounded-2xl border border-surface-border shadow-xs">
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.cms.galeri.index') }}" 
                   @class([
                       'px-3 py-1.5 text-xs rounded-xl font-bold transition-all',
                       'bg-navy-950 text-white' => empty($kategori),
                       'bg-surface-muted text-muted-600 hover:text-ink-900 font-semibold' => !empty($kategori),
                   ])>
                    Semua Foto ({{ $fotoGaleri->total() }})
                </a>
                @if(isset($kategoriList) && $kategoriList->isNotEmpty())
                    @foreach($kategoriList as $kat)
                        <a href="{{ route('admin.cms.galeri.index', ['kategori' => $kat, 'cari' => $cari]) }}" 
                           @class([
                               'px-3 py-1.5 text-xs rounded-xl font-bold transition-all',
                               'bg-navy-950 text-white' => $kategori === $kat,
                               'bg-surface-muted text-muted-600 hover:text-ink-900 font-semibold' => $kategori !== $kat,
                           ])>
                            {{ $kat }}
                        </a>
                    @endforeach
                @endif
            </div>

            {{-- Form Cari --}}
            <form method="GET" action="{{ route('admin.cms.galeri.index') }}" class="flex items-center gap-2">
                @if($kategori)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul/kategori..." class="px-3 py-1.5 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                <button type="submit" class="px-3 py-1.5 text-xs font-semibold bg-surface-muted hover:bg-surface-border text-ink-900 rounded-lg transition-colors cursor-pointer">Cari</button>
                @if($cari || $kategori)
                    <a href="{{ route('admin.cms.galeri.index') }}" class="px-2 py-1.5 text-xs text-rose-600 font-bold hover:underline">Reset</a>
                @endif
            </form>
        </div>

        {{-- GRID FOTO GALERI KEGIATAN --}}
        <div>
            @if($fotoGaleri->isEmpty())
                <div class="bg-white rounded-2xl border border-surface-border p-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-surface-muted text-muted-400 mx-auto flex items-center justify-center mb-3">
                        <x-komponen.ikon nama="photo" kelas="w-8 h-8" />
                    </div>
                    <h3 class="text-base font-bold text-ink-900">Belum Ada Foto Galeri</h3>
                    <p class="text-xs text-muted-500 max-w-sm mx-auto mt-1 mb-4">Unggah foto dokumentasi kegiatan PKBM Pintar Berbakat untuk dipublikasikan.</p>
                    <x-komponen.ui.tombol tipe="button" @click="modalTambah = true" varian="primary" ukuran="sm" ikon="plus" label="Unggah Foto Galeri" />
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 mb-6">
                    @foreach($fotoGaleri as $foto)
                        <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="relative h-40 bg-surface-muted overflow-hidden">
                                    <img src="{{ $foto->gambar_url }}" alt="{{ $foto->judul }}" class="w-full h-full object-cover">
                                    <span class="absolute top-2 left-2 bg-black/80 text-white text-[9px] font-bold px-2 py-0.5 rounded-md uppercase tracking-wider">
                                        {{ $foto->kategori ?: 'Kegiatan' }}
                                    </span>
                                    <span class="absolute top-2 right-2 bg-black/80 text-white text-[9px] font-bold px-2 py-0.5 rounded-md border border-white/20">
                                        Urutan: #{{ $foto->urutan }}
                                    </span>
                                </div>
                                <div class="p-3.5">
                                    <h4 class="font-bold text-ink-900 text-xs line-clamp-1 mb-1">{{ $foto->judul }}</h4>
                                    <p class="text-[11px] text-muted-500 line-clamp-2 leading-relaxed">{{ $foto->deskripsi ?: 'Dokumentasi kegiatan PKBM Pintar Berbakat.' }}</p>
                                </div>
                            </div>
                            <div class="px-3.5 py-2.5 border-t border-surface-border bg-surface-base/50 flex items-center justify-between text-[11px]">
                                <button type="button" 
                                        @click="editItem = { id: {{ $foto->id }}, judul: '{{ addslashes($foto->judul) }}', tipe: 'foto_galeri', deskripsi: '{{ addslashes($foto->deskripsi ?? '') }}', kategori: '{{ addslashes($foto->kategori ?? '') }}', urutan: {{ $foto->urutan }} }; modalEdit = true"
                                        class="font-semibold text-navy-950 hover:underline cursor-pointer">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.cms.galeri.hapus', $foto) }}" onsubmit="return confirm('Hapus foto galeri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-status-crimson hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $fotoGaleri->links() }}
                </div>
            @endif
        </div>

        {{-- MODAL TAMBAH FOTO GALERI --}}
        <div x-show="modalTambah" x-cloak class="fixed inset-0 z-[500] overflow-y-auto bg-black/75 flex items-center justify-center p-4">
            <div @click.outside="modalTambah = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Tambah Foto Galeri Kegiatan</h3>
                    <button type="button" @click="modalTambah = false" class="text-muted-400 hover:text-ink-900 p-1 rounded-lg hover:bg-surface-subtle transition-colors"><x-komponen.ikon nama="silang" kelas="w-5 h-5" /></button>
                </div>

                <form method="POST" action="{{ route('admin.cms.galeri.simpan') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tipe" value="foto_galeri">

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Foto Kegiatan</label>
                        <input type="text" name="judul" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="Misal: Foto Kegiatan Outbound Murid Kesetaraan" required>
                    </div>

                    <div>
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Berkas Gambar (WebP Otomatis)',
                            'required' => true,
                            'height' => 'h-36',
                            'hint' => 'Tarik & lepas foto kegiatan di sini'
                        ])
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Kategori / Nama Event</label>
                        <input type="text" name="kategori" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="Misal: Pembelajaran, Ekstrakulikuler, Kelulusan">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="Keterangan singkat mengenai dokumentasi foto..."></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Urutan Tampil (Angka)</label>
                        <input type="number" name="urutan" min="1" value="{{ old('urutan', $urutanGaleriBerikutnya ?? 1) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" required>
                        <p class="text-[11px] text-muted-500 mt-1">
                            Urutan berikutnya yang tersedia: <span class="font-bold text-ink-900">#{{ $urutanGaleriBerikutnya ?? 1 }}</span>. Nomor yang sudah dipakai akan menggeser urutan foto lainnya secara otomatis.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <x-komponen.ui.tombol tipe="button" @click="modalTambah = false" varian="ghost" ukuran="sm" label="Batal" />
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan Foto Galeri" />
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL EDIT FOTO GALERI --}}
        <div x-show="modalEdit" x-cloak class="fixed inset-0 z-[500] overflow-y-auto bg-black/75 flex items-center justify-center p-4">
            <div @click.outside="modalEdit = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Edit Foto Galeri</h3>
                    <button type="button" @click="modalEdit = false" class="text-muted-400 hover:text-ink-900 p-1 rounded-lg hover:bg-surface-subtle transition-colors"><x-komponen.ikon nama="silang" kelas="w-5 h-5" /></button>
                </div>

                <form method="POST" :action="'/admin/cms/galeri/' + editItem.id" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="tipe" value="foto_galeri">

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Foto Kegiatan</label>
                        <input type="text" name="judul" x-model="editItem.judul" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" required>
                    </div>

                    <div>
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Ganti Gambar (Opsional - WebP)',
                            'required' => false,
                            'height' => 'h-36',
                            'hint' => 'Tarik & lepas foto baru jika ingin mengganti'
                        ])
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Kategori / Nama Event</label>
                        <input type="text" name="kategori" x-model="editItem.kategori" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" x-model="editItem.deskripsi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900"></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Urutan Tampil (Angka)</label>
                        <input type="number" name="urutan" min="1" x-model="editItem.urutan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <x-komponen.ui.tombol tipe="button" @click="modalEdit = false" varian="ghost" ukuran="sm" label="Batal" />
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui Foto" />
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
