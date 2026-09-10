@extends('layouts.admin')

@section('judul_halaman', 'Galeri & Hero Slider CMS')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.cms.index') }}" class="hover:text-ink-900 transition-colors">CMS</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Galeri & Hero Slider</span>
    </nav>
@endsection

@section('konten')
    <div x-data="{ 
        tabAktif: 'hero', 
        modalTambah: false,
        modalEdit: false,
        editItem: { id: null, judul: '', tipe: 'hero_slide', deskripsi: '', link_url: '', kategori: '', urutan: 0 }
    }">

        {{-- Header Halaman --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                    Galeri Media & Slider Hero Landing Page
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Kelola foto banner slider utama beranda serta galeri foto kegiatan pembelajaran & event PKBM.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button @click="modalTambah = true"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-navy-950 hover:bg-black text-white rounded-xl text-xs font-bold transition-all duration-200 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    + Tambah Item Media
                </button>
            </div>
        </div>

        {{-- Alert Notifikasi --}}
        @if(session('sukses'))
            <div class="mb-6 p-4 rounded-xl bg-status-emerald-bg border border-status-emerald-border text-status-emerald flex items-center justify-between text-xs font-semibold">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('sukses') }}</span>
                </div>
            </div>
        @endif

        {{-- Tab Navigasi & Search --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 border-b border-surface-border pb-4">
            <div class="flex items-center gap-2">
                <button @click="tabAktif = 'hero'"
                        :class="tabAktif === 'hero' ? 'bg-navy-950 text-white font-bold' : 'bg-surface-muted text-muted-600 hover:text-ink-900 font-semibold'"
                        class="px-4 py-2 text-xs rounded-xl transition-all duration-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Slider Hero Beranda ({{ $heroSlides->count() }})</span>
                </button>

                <button @click="tabAktif = 'galeri'"
                        :class="tabAktif === 'galeri' ? 'bg-navy-950 text-white font-bold' : 'bg-surface-muted text-muted-600 hover:text-ink-900 font-semibold'"
                        class="px-4 py-2 text-xs rounded-xl transition-all duration-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Foto Galeri Kegiatan ({{ $fotoGaleri->total() }})</span>
                </button>
            </div>

            {{-- Form Cari --}}
            <form method="GET" action="{{ route('admin.cms.galeri.index') }}" class="flex items-center gap-2">
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul/kategori..." class="px-3 py-1.5 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                <button type="submit" class="px-3 py-1.5 text-xs font-semibold bg-surface-muted hover:bg-surface-border rounded-lg transition-colors">Cari</button>
            </form>
        </div>

        {{-- TAB 1: SLIDER HERO LANDING PAGE --}}
        <div x-show="tabAktif === 'hero'">
            @if($heroSlides->isEmpty())
                <div class="bg-white rounded-2xl border border-surface-border p-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-surface-muted text-muted-400 mx-auto flex items-center justify-center mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink-900">Belum Ada Slider Hero</h3>
                    <p class="text-xs text-muted-500 max-w-sm mx-auto mt-1 mb-4">Tambahkan banner slider hero untuk mempercantik halaman utama beranda PKBM Anda.</p>
                    <button @click="modalTambah = true" class="px-4 py-2 bg-navy-950 text-white rounded-xl text-xs font-bold">+ Tambah Slider Hero</button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($heroSlides as $slide)
                        <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="relative h-44 bg-surface-muted overflow-hidden">
                                    <img src="{{ $slide->gambar_url }}" alt="{{ $slide->judul }}" class="w-full h-full object-cover">
                                    <div class="absolute top-3 left-3 bg-black/60 backdrop-blur-xs text-white text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        Urutan #{{ $slide->urutan }}
                                    </div>
                                    <div class="absolute top-3 right-3">
                                        <form method="POST" action="{{ route('admin.cms.galeri.status', $slide) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" @class([
                                                'text-[10px] font-bold px-2.5 py-1 rounded-full backdrop-blur-xs transition-transform hover:scale-105',
                                                'bg-emerald-500/90 text-white' => $slide->is_aktif,
                                                'bg-rose-500/90 text-white' => !$slide->is_aktif,
                                            ])>
                                                {{ $slide->is_aktif ? '● Aktif' : '○ Non-aktif' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="p-5">
                                    <h4 class="font-bold text-ink-900 text-sm mb-1 line-clamp-1">{{ $slide->judul }}</h4>
                                    <p class="text-xs text-muted-600 line-clamp-2 leading-relaxed mb-3">{{ $slide->deskripsi ?: 'Tidak ada deskripsi singkat.' }}</p>
                                    @if($slide->link_url)
                                        <div class="text-[11px] text-muted-500 truncate flex items-center gap-1 bg-surface-muted p-2 rounded-lg">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                            <span class="truncate">{{ $slide->link_url }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="px-5 py-3 border-t border-surface-border bg-surface-base/50 flex items-center justify-between">
                                <button type="button" 
                                        @click="editItem = { id: {{ $slide->id }}, judul: '{{ addslashes($slide->judul) }}', tipe: '{{ $slide->tipe }}', deskripsi: '{{ addslashes($slide->deskripsi ?? '') }}', link_url: '{{ addslashes($slide->link_url ?? '') }}', kategori: '{{ addslashes($slide->kategori ?? '') }}', urutan: {{ $slide->urutan }} }; modalEdit = true"
                                        class="text-xs font-semibold text-navy-950 hover:underline">
                                    Edit Slide
                                </button>
                                <form method="POST" action="{{ route('admin.cms.galeri.hapus', $slide) }}" onsubmit="return confirm('Hapus slider hero ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-status-crimson hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- TAB 2: FOTO GALERI KEGIATAN --}}
        <div x-show="tabAktif === 'galeri'">
            @if($fotoGaleri->isEmpty())
                <div class="bg-white rounded-2xl border border-surface-border p-12 text-center">
                    <div class="w-16 h-16 rounded-full bg-surface-muted text-muted-400 mx-auto flex items-center justify-center mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink-900">Belum Ada Foto Galeri</h3>
                    <p class="text-xs text-muted-500 max-w-sm mx-auto mt-1 mb-4">Unggah foto dokumentasi kegiatan PKBM Pintar Berbakat untuk dipublikasikan.</p>
                    <button @click="modalTambah = true" class="px-4 py-2 bg-navy-950 text-white rounded-xl text-xs font-bold">+ Unggah Foto Galeri</button>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 mb-6">
                    @foreach($fotoGaleri as $foto)
                        <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="relative h-36 bg-surface-muted overflow-hidden">
                                    <img src="{{ $foto->gambar_url }}" alt="{{ $foto->judul }}" class="w-full h-full object-cover">
                                    <span class="absolute top-2 left-2 bg-black/60 backdrop-blur-xs text-white text-[9px] font-bold px-2 py-0.5 rounded-md uppercase tracking-wider">
                                        {{ $foto->kategori ?: 'Kegiatan' }}
                                    </span>
                                </div>
                                <div class="p-3.5">
                                    <h4 class="font-bold text-ink-900 text-xs line-clamp-1 mb-1">{{ $foto->judul }}</h4>
                                    <p class="text-[11px] text-muted-500 line-clamp-2 leading-relaxed">{{ $foto->deskripsi ?: 'Dokumentasi kegiatan PKBM Pintar Berbakat.' }}</p>
                                </div>
                            </div>
                            <div class="px-3.5 py-2.5 border-t border-surface-border bg-surface-base/50 flex items-center justify-between text-[11px]">
                                <button type="button" 
                                        @click="editItem = { id: {{ $foto->id }}, judul: '{{ addslashes($foto->judul) }}', tipe: '{{ $foto->tipe }}', deskripsi: '{{ addslashes($foto->deskripsi ?? '') }}', link_url: '{{ addslashes($foto->link_url ?? '') }}', kategori: '{{ addslashes($foto->kategori ?? '') }}', urutan: {{ $foto->urutan }} }; modalEdit = true"
                                        class="font-semibold text-navy-950 hover:underline">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.cms.galeri.hapus', $foto) }}" onsubmit="return confirm('Hapus foto galeri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-status-crimson hover:underline">Hapus</button>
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

        {{-- MODAL TAMBAH ITEM MEDIA --}}
        <div x-show="modalTambah" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div @click.outside="modalTambah = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Tambah Item Galeri / Slider Hero</h3>
                    <button type="button" @click="modalTambah = false" class="text-muted-400 hover:text-ink-900">✕</button>
                </div>

                <form method="POST" action="{{ route('admin.cms.galeri.simpan') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Tipe Media</label>
                        <select name="tipe" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" required>
                            <option value="hero_slide">Slider Hero Landing Page</option>
                            <option value="foto_galeri">Foto Galeri Kegiatan PKBM</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Media / Banner</label>
                        <input type="text" name="judul" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Misal: Penerimaan Murid Baru 2026 / Foto Kegiatan Outbound" required>
                    </div>

                    <div>
                        @include('komponen.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Berkas Gambar (WebP Otomatis)',
                            'required' => true,
                            'height' => 'h-36',
                            'hint' => 'Tarik & lepas gambar kegiatan/banner di sini'
                        ])
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Kategori / Event</label>
                        <input type="text" name="kategori" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Misal: Pembelajaran, Ekstrakulikuler, Kelulusan">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Deskripsi / Subjudul</label>
                        <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Keterangan singkat materi gambar..."></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Link Target CTA (Khusus Slider Hero)</label>
                        <input type="text" name="link_url" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Misal: /pmb/daftar atau https://wa.me/628123456789">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Urutan Tampil (Angka)</label>
                        <input type="number" name="urutan" value="1" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <button type="button" @click="modalTambah = false" class="px-4 py-2 bg-surface-muted text-muted-600 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-navy-950 text-white rounded-lg text-xs font-bold">Simpan Media</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL EDIT ITEM MEDIA --}}
        <div x-show="modalEdit" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div @click.outside="modalEdit = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Edit Item Galeri / Slider</h3>
                    <button type="button" @click="modalEdit = false" class="text-muted-400 hover:text-ink-900">✕</button>
                </div>

                <form method="POST" :action="'/admin/cms/galeri/' + editItem.id" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Tipe Media</label>
                        <select name="tipe" x-model="editItem.tipe" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" required>
                            <option value="hero_slide">Slider Hero Landing Page</option>
                            <option value="foto_galeri">Foto Galeri Kegiatan PKBM</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Media / Banner</label>
                        <input type="text" name="judul" x-model="editItem.judul" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" required>
                    </div>

                    <div>
                        @include('komponen.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Ganti Gambar (Opsional — WebP)',
                            'required' => false,
                            'height' => 'h-36',
                            'hint' => 'Tarik & lepas gambar baru jika ingin mengganti'
                        ])
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Kategori / Event</label>
                        <input type="text" name="kategori" x-model="editItem.kategori" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Deskripsi / Subjudul</label>
                        <textarea name="deskripsi" x-model="editItem.deskripsi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900"></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Link Target CTA</label>
                        <input type="text" name="link_url" x-model="editItem.link_url" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Urutan Tampil (Angka)</label>
                        <input type="number" name="urutan" x-model="editItem.urutan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <button type="button" @click="modalEdit = false" class="px-4 py-2 bg-surface-muted text-muted-600 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-navy-950 text-white rounded-lg text-xs font-bold">Perbarui Item</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
