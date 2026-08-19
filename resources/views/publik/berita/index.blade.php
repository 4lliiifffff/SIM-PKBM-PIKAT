@extends('layouts.publik')

@section('judul', 'Berita & Pengumuman — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Informasi terkini, berita, dan pengumuman dari ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')

{{-- Header --}}
<section class="py-12 md:py-16 border-b border-surface-border relative overflow-hidden" aria-label="Header Berita">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        <h1 class="h-hero aniamsi-masuk delay-100 text-ink-900 font-extrabold tracking-tight">
            Berita & <span class="font-serif text-muted-600 italic font-normal tracking-normal">Pengumuman</span>
        </h1>
    </div>
</section>

<section class="py-16" aria-label="Daftar Berita">
    <div class="wadah">

        {{-- Filter Kategori & Pencarian --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12 aniamsi-masuk">
            <div class="flex gap-2 flex-wrap" role="group" aria-label="Filter kategori">
                <a href="{{ route('berita.index', array_filter(['cari' => $cari])) }}"
                   class="btn {{ !$kategori ? 'btn-primer' : 'btn-kaca' }} btn-sm text-decoration-none">
                    Semua
                </a>
                <a href="{{ route('berita.index', array_filter(['kategori' => 'berita', 'cari' => $cari])) }}"
                   class="btn {{ $kategori === 'berita' ? 'btn-primer' : 'btn-kaca' }} btn-sm text-decoration-none">
                    Berita
                </a>
                <a href="{{ route('berita.index', array_filter(['kategori' => 'pengumuman', 'cari' => $cari])) }}"
                   class="btn {{ $kategori === 'pengumuman' ? 'btn-primer' : 'btn-kaca' }} btn-sm text-decoration-none">
                    Pengumuman
                </a>
                <a href="{{ route('berita.index', array_filter(['kategori' => 'artikel', 'cari' => $cari])) }}"
                   class="btn {{ $kategori === 'artikel' ? 'btn-primer' : 'btn-kaca' }} btn-sm text-decoration-none">
                    Artikel
                </a>
            </div>

            {{-- Form Pencarian --}}
            <form action="{{ route('berita.index') }}" method="GET" class="relative max-w-xs w-full">
                @if($kategori)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari berita..." class="w-full px-3.5 py-2 pl-9 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-navy-800 focus:ring-1 focus:ring-navy-800">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                @if($cari)
                    <a href="{{ route('berita.index', array_filter(['kategori' => $kategori])) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-muted-600 hover:text-ink-900 font-bold">✕</a>
                @endif
            </form>
        </div>

        {{-- Grid Postingan --}}
        @if($postingan->count() > 0)
            @php
                $countPost = $postingan->count();
                if ($countPost === 1) {
                    $postGridClass = 'max-w-xl mx-auto';
                } elseif ($countPost === 2) {
                    $postGridClass = 'grid grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto gap-8';
                } else {
                    $postGridClass = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6';
                }
            @endphp
            <div class="{{ $postGridClass }}">
                @foreach($postingan as $index => $post)
                    <article class="kartu aniamsi-masuk delay-{{ ($index % 6 + 1) * 100 }} overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="w-full h-[200px] overflow-hidden bg-surface-base border-b border-surface-border">
                                <img src="{{ $post->gambar_url }}"
                                     alt="{{ $post->judul }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-300 hover:scale-[1.03]">
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-3 mb-3.5">
                                    <span class="lencana lencana-biru text-[10px]">{{ $post->label_kategori }}</span>
                                    <time datetime="{{ $post->dipublikasikan_pada?->toDateString() }}"
                                          class="text-xs text-muted-600">
                                        {{ format_tanggal_pendek($post->dipublikasikan_pada) }}
                                    </time>
                                </div>
                                <h2 class="text-[17px] font-semibold text-ink-900 leading-snug mb-3">
                                    <a href="{{ route('berita.tampil', $post->slug) }}"
                                       class="hover:text-muted-600 transition-colors">
                                        {{ $post->judul }}
                                    </a>
                                </h2>
                                <p class="text-sm text-muted-600 leading-relaxed mb-5">
                                    {{ $post->ringkasan_otomatis }}
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-0 flex items-center justify-between flex-wrap gap-2">
                            <a href="{{ route('berita.tampil', $post->slug) }}"
                               class="text-sm font-semibold text-ink-900 hover:text-muted-600 transition-colors">
                                Baca Selengkapnya →
                            </a>
                            <span class="text-xs text-muted-400 inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                {{ number_format($post->jumlah_tayang) }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($postingan->hasPages())
                <div class="mt-14 aniamsi-masuk">
                    {{ $postingan->appends(request()->query())->links() }}
                </div>
            @endif

        @else
            {{-- Empty State --}}
            <div class="text-center py-24 px-6 aniamsi-masuk">
                <div class="w-14 h-14 mx-auto mb-5 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-muted-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                </div>
                <h2 class="text-xl font-semibold text-ink-900 mb-3">
                    Belum Ada Konten
                </h2>
                <p class="text-muted-600 mb-8 max-w-[28rem] mx-auto text-sm leading-relaxed">
                    Berita dan pengumuman terbaru akan segera hadir. Pantau terus halaman ini!
                </p>
                <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg">← Kembali ke Beranda</a>
            </div>
        @endif
    </div>
</section>

@endsection
