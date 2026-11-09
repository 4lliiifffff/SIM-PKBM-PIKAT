@extends('layouts.publik')

@section('judul', 'Berita & Pengumuman - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Informasi terkini, berita, dan pengumuman dari ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')

{{-- Header --}}
<section class="py-8 sm:py-12 md:py-16 border-b border-surface-border relative overflow-hidden" aria-label="Header Berita">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        <h1 class="h-hero animasi-masuk delay-100 text-ink-900 font-extrabold tracking-tight">
            Berita & <span class="font-serif text-muted-600 italic font-normal tracking-normal">Pengumuman</span>
        </h1>
    </div>
</section>

<section class="py-10 sm:py-16" aria-label="Daftar Berita">
    <div class="wadah">

        {{-- Filter Kategori & Pencarian --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6 mb-8 sm:mb-12 animasi-masuk">
            <div class="flex gap-1.5 sm:gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none flex-nowrap sm:flex-wrap" role="group" aria-label="Filter kategori">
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
            <form action="{{ route('berita.index') }}" method="GET" class="relative max-w-full md:max-w-xs w-full">
                @if($kategori)
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari berita..." class="w-full px-3.5 py-2 pl-9 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-navy-800 focus:ring-1 focus:ring-navy-800">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" strokeWidth="2.5" />
                </span>
                @if($cari)
                    <a href="{{ route('berita.index', array_filter(['kategori' => $kategori])) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-muted-600 hover:text-ink-900 font-bold p-1"><x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5" /></a>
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
                    <article class="kartu animasi-masuk delay-{{ ($index % 6 + 1) * 100 }} overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="w-full h-[180px] sm:h-[200px] overflow-hidden bg-surface-base border-b border-surface-border">
                                <img src="{{ $post->gambar_url }}"
                                     alt="{{ $post->judul }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-300 hover:scale-[1.03]">
                            </div>
                            <div class="p-4.5 sm:p-6">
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
                        <div class="px-4.5 pb-4.5 sm:px-6 sm:pb-6 pt-0 flex items-center justify-between flex-wrap gap-2">
                            <a href="{{ route('berita.tampil', $post->slug) }}"
                               class="text-sm font-semibold text-ink-900 hover:text-muted-600 transition-colors">
                                Baca Selengkapnya →
                            </a>
                            <span class="text-xs text-muted-400 inline-flex items-center gap-1">
                                <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                {{ number_format($post->jumlah_tayang) }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($postingan->hasPages())
                <div class="mt-14 animasi-masuk">
                    {{ $postingan->appends(request()->query())->links() }}
                </div>
            @endif

        @else
            {{-- Empty State --}}
            <div class="text-center py-24 px-6 animasi-masuk">
                <div class="w-14 h-14 mx-auto mb-5 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-muted-400">
                    <x-komponen.ikon nama="archive" kelas="w-6 h-6" strokeWidth="1.5" />
                </div>
                <h2 class="text-xl font-semibold text-ink-900 mb-3">
                    Belum Ada Konten
                </h2>
                <p class="text-muted-600 mb-8 max-w-[28rem] mx-auto text-sm leading-relaxed">
                    Berita dan pengumuman terbaru akan segera hadir. Pantau terus halaman ini!
                </p>
                <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg w-full sm:w-auto justify-center">Kembali ke Beranda</a>
            </div>
        @endif
    </div>
</section>

@endsection
