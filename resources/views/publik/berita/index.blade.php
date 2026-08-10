@extends('layouts.publik')

@section('judul', 'Berita & Pengumuman — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Informasi terkini, berita, dan pengumuman dari ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))

@section('konten')

{{-- Header --}}
<section class="seksi-xl" style="padding-bottom:3rem;" aria-label="Header Berita">
    <div class="orb orb-biru" aria-hidden="true"></div>
    <div class="wadah" style="position:relative; z-index:2;">
        <div class="aniamsi-masuk" style="margin-bottom:1rem;">
            <span class="eyebrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                Informasi
            </span>
        </div>
        <h1 class="h-hero aniamsi-masuk delay-100">
            Berita & <span class="gradient-text-navy font-serif" style="font-style:italic; font-weight:400;">Pengumuman</span>
        </h1>
    </div>
</section>

<section class="seksi" style="padding-top:0;" aria-label="Daftar Berita">
    <div class="wadah">

        {{-- Filter Kategori --}}
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:3rem;" class="aniamsi-masuk" role="group" aria-label="Filter kategori">
            <a href="{{ route('berita.index') }}"
               class="lencana {{ !$kategori ? 'lencana-biru' : 'lencana-abu' }}"
               style="padding:0.5rem 1rem; font-size:0.8125rem; cursor:pointer; text-decoration:none;">
                Semua
            </a>
            <a href="{{ route('berita.index', ['kategori' => 'berita']) }}"
               class="lencana {{ $kategori === 'berita' ? 'lencana-biru' : 'lencana-abu' }}"
               style="padding:0.5rem 1rem; font-size:0.8125rem; cursor:pointer; text-decoration:none;">
                Berita
            </a>
            <a href="{{ route('berita.index', ['kategori' => 'pengumuman']) }}"
               class="lencana {{ $kategori === 'pengumuman' ? 'lencana-biru' : 'lencana-abu' }}"
               style="padding:0.5rem 1rem; font-size:0.8125rem; cursor:pointer; text-decoration:none;">
                Pengumuman
            </a>
            <a href="{{ route('berita.index', ['kategori' => 'artikel']) }}"
               class="lencana {{ $kategori === 'artikel' ? 'lencana-biru' : 'lencana-abu' }}"
               style="padding:0.5rem 1rem; font-size:0.8125rem; cursor:pointer; text-decoration:none;">
                Artikel
            </a>
        </div>

        {{-- Grid Postingan --}}
        @if($postingan->count() > 0)
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:1.5rem;">
                @foreach($postingan as $index => $post)
                    <article class="kartu aniamsi-masuk delay-{{ ($index % 6 + 1) * 100 }}" style="overflow:hidden;">
                        <div style="width:100%; height:200px; overflow:hidden; background:rgba(59,130,246,0.05);">
                            <img src="{{ $post->gambar_url }}"
                                 alt="{{ $post->judul }}"
                                 loading="lazy"
                                 style="width:100%; height:100%; object-fit:cover; transition:transform 600ms cubic-bezier(0.32,0.72,0,1);"
                                 onmouseover="this.style.transform='scale(1.05)'"
                                 onmouseout="this.style.transform='scale(1)'">
                        </div>
                        <div style="padding:1.5rem;">
                            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.875rem;">
                                <span class="lencana lencana-biru" style="font-size:0.6875rem;">{{ $post->label_kategori }}</span>
                                <time datetime="{{ $post->dipublikasikan_pada?->toDateString() }}"
                                      style="font-size:0.75rem; color:var(--text-muted);">
                                    {{ format_tanggal_pendek($post->dipublikasikan_pada) }}
                                </time>
                            </div>
                            <h2 style="font-size:1.0625rem; font-weight:600; color:var(--text-primary); line-height:1.35; margin-bottom:0.75rem;">
                                <a href="{{ route('berita.tampil', $post->slug) }}"
                                   style="text-decoration:none; color:inherit; transition:color 200ms ease;"
                                   onmouseover="this.style.color='var(--text-accent)'"
                                   onmouseout="this.style.color='inherit'">
                                    {{ $post->judul }}
                                </a>
                            </h2>
                            <p style="font-size:0.875rem; color:var(--text-secondary); line-height:1.6; margin-bottom:1.25rem;">
                                {{ $post->ringkasan_otomatis }}
                            </p>
                            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
                                <a href="{{ route('berita.tampil', $post->slug) }}"
                                   style="font-size:0.875rem; font-weight:600; color:var(--text-accent); text-decoration:none;">
                                    Baca Selengkapnya →
                                </a>
                                <span style="font-size:0.75rem; color:var(--text-muted); display:inline-flex; align-items:center; gap:0.25rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    {{ number_format($post->jumlah_tayang) }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($postingan->hasPages())
                <div style="margin-top:3rem;" class="aniamsi-masuk">
                    {{ $postingan->appends(request()->query())->links() }}
                </div>
            @endif

        @else
            {{-- Empty State --}}
            <div style="text-align:center; padding:6rem 2rem;" class="aniamsi-masuk">
                <div style="width:4rem; height:4rem; margin:0 auto 1.25rem; border-radius:1rem; background:rgba(59,130,246,0.1); border:1px solid rgba(59,130,246,0.2); display:flex; align-items:center; justify-content:center; color:var(--text-muted);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                </div>
                <h2 style="font-size:1.25rem; font-weight:600; color:var(--text-primary); margin-bottom:0.75rem;">
                    Belum Ada Konten
                </h2>
                <p style="color:var(--text-secondary); margin-bottom:2rem; max-width:28rem; margin-left:auto; margin-right:auto;">
                    Berita dan pengumuman terbaru akan segera hadir. Pantau terus halaman ini!
                </p>
                <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg">← Kembali ke Beranda</a>
            </div>
        @endif
    </div>
</section>

@endsection
