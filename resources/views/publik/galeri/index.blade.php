@extends('layouts.publik')

@section('judul', 'Galeri Foto & Dokumentasi Kegiatan — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Dokumentasi foto kegiatan pembelajaran, event, kelulusan, dan aktivitas warga belajar di ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')

{{-- Header Section --}}
<section class="py-12 md:py-16 border-b border-surface-border relative overflow-hidden" aria-label="Galeri Foto Kegiatan">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(13,32,69,0.03)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        <div class="max-w-3xl">
            <span class="text-xs font-bold text-gold-600 uppercase tracking-widest block mb-2">Dokumentasi & Portofolio</span>
            <h1 class="h-hero text-ink-900 font-extrabold tracking-tight">
                Galeri Foto <span class="font-serif text-muted-600 italic font-normal tracking-normal">Kegiatan PKBM</span>
            </h1>
            <p class="text-sm md:text-base text-muted-600 mt-3 leading-relaxed">
                Momen-momen berharga dalam perjalanan pembelajaran, pelatihan vokasi, kegiatan sosial, dan kebersamaan warga belajar kami.
            </p>
        </div>
    </div>
</section>

{{-- Main Gallery Content --}}
<section class="py-16" aria-label="Koleksi Galeri Foto" x-data="{ activeModal: false, activeFoto: {} }">
    <div class="wadah">

        {{-- Filter & Search Bar --}}
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-6 mb-12">
            
            {{-- Category Filter Pills --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none">
                <a href="{{ route('galeri.index', array_filter(['cari' => $cari])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-all shrink-0 {{ empty($kategori) || $kategori === 'semua' ? 'bg-navy-950 text-white shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900' }}">
                    Semua Foto
                </a>
                @foreach($kategoriList as $kat)
                    <a href="{{ route('galeri.index', array_filter(['kategori' => $kat, 'cari' => $cari])) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all shrink-0 {{ $kategori === $kat ? 'bg-navy-950 text-white shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900' }}">
                        {{ $kat }}
                    </a>
                @endforeach
            </div>

            {{-- Search Box --}}
            <form action="{{ route('galeri.index') }}" method="GET" class="relative max-w-xs w-full shrink-0">
                @if($kategori)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Cari galeri foto..." class="w-full px-3.5 py-2 pl-9 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-navy-800 focus:ring-1 focus:ring-navy-800">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                @if(!empty($cari))
                    <a href="{{ route('galeri.index', array_filter(['kategori' => $kategori])) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-muted-600 hover:text-ink-900 font-bold">✕</a>
                @endif
            </form>
        </div>

        {{-- Photos Grid --}}
        @if($galeriFoto->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($galeriFoto as $foto)
                    <article class="group kartu overflow-hidden flex flex-col justify-between cursor-pointer transition-all duration-300 hover:-translate-y-1.5 hover:shadow-elevated"
                             @click="activeFoto = {
                                 judul: '{{ addslashes($foto->judul) }}',
                                 gambar: '{{ $foto->gambar_url }}',
                                 deskripsi: '{{ addslashes($foto->deskripsi ?? '') }}',
                                 kategori: '{{ addslashes($foto->kategori ?? 'Kegiatan PKBM') }}',
                                 link: '{{ $foto->link_url ?? '' }}'
                             }; activeModal = true">
                        
                        {{-- Image Wrapper --}}
                        <div class="relative w-full aspect-[4/3] overflow-hidden bg-slate-900">
                            <img src="{{ $foto->gambar_url }}"
                                 alt="{{ $foto->judul }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            
                            {{-- Gradient Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                            
                            {{-- Category Badge --}}
                            <div class="absolute top-3 left-3 z-10">
                                <span class="lencana bg-navy-950/80 backdrop-blur-xs text-white text-[10px] border border-white/20">
                                    {{ $foto->kategori ?? 'Kegiatan' }}
                                </span>
                            </div>

                            {{-- Zoom Icon Hover --}}
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10">
                                <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white flex items-center justify-center shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Card Details --}}
                        <div class="p-4 bg-white flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-ink-900 leading-snug group-hover:text-gold-600 transition-colors line-clamp-2">
                                    {{ $foto->judul }}
                                </h3>
                                @if($foto->deskripsi)
                                    <p class="text-xs text-muted-600 mt-1 line-clamp-2 leading-relaxed">
                                        {{ $foto->deskripsi }}
                                    </p>
                                @endif
                            </div>
                            <div class="mt-3 pt-3 border-t border-surface-border flex items-center justify-between text-[11px] text-muted-400 font-medium">
                                <span>Klik untuk memperbesar</span>
                                <span class="text-gold-600 group-hover:translate-x-1 transition-transform">→</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination Links --}}
            <div class="mt-12">
                {{ $galeriFoto->links() }}
            </div>

        @else
            {{-- Empty State --}}
            <div class="text-center py-20 px-6 bg-surface-subtle border border-surface-border rounded-2xl w-full">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-white border border-surface-border flex items-center justify-center text-muted-400 shadow-xs">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-900 mb-1">Belum Ada Foto Galeri</h3>
                <p class="text-xs text-muted-600 max-w-sm mx-auto leading-relaxed mb-6">
                    @if(!empty($cari) || !empty($kategori))
                        Tidak ditemukan foto yang sesuai dengan pencarian atau filter yang dipilih.
                    @else
                        Dokumentasi foto kegiatan PKBM akan ditampilkan di halaman ini.
                    @endif
                </p>
                @if(!empty($cari) || !empty($kategori))
                    <a href="{{ route('galeri.index') }}" class="btn btn-kaca btn-sm">Reset Filter Pencarian</a>
                @endif
            </div>
        @endif

    </div>

    {{-- Lightbox Modal --}}
    <div x-show="activeModal"
         x-cloak
         @keydown.escape.window="activeModal = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md transition-opacity"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="relative max-w-4xl w-full bg-slate-900 rounded-2xl overflow-hidden border border-white/15 shadow-2xl"
             @click.outside="activeModal = false">
            
            {{-- Close Button --}}
            <button @click="activeModal = false"
                    class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-black/50 hover:bg-black/80 text-white flex items-center justify-center transition-colors border border-white/20 cursor-pointer">
                ✕
            </button>

            {{-- Image Preview --}}
            <div class="relative bg-black flex items-center justify-center max-h-[70vh] overflow-hidden">
                <img :src="activeFoto.gambar" :alt="activeFoto.judul" class="max-h-[70vh] w-auto max-w-full object-contain">
            </div>

            {{-- Caption Info --}}
            <div class="p-6 bg-slate-900 text-white border-t border-white/10">
                <div class="flex items-center gap-3 mb-2">
                    <span class="lencana bg-gold-500/20 text-gold-400 border border-gold-500/30 text-[10px]" x-text="activeFoto.kategori"></span>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-white leading-snug" x-text="activeFoto.judul"></h3>
                <p class="text-xs md:text-sm text-slate-300 mt-2 leading-relaxed" x-show="activeFoto.deskripsi" x-text="activeFoto.deskripsi"></p>
                <template x-if="activeFoto.link">
                    <div class="mt-4 pt-3 border-t border-white/10">
                        <a :href="activeFoto.link" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-400 hover:underline">
                            Kunjungi Tautan Terkait ↗
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

@endsection
