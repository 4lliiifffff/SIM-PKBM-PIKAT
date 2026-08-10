@extends('layouts.publik')

@section('judul', $postingan->judul . ' — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', $postingan->ringkasan_otomatis)

@section('konten')

<section class="seksi-xl" style="padding-bottom:2rem;" aria-label="Artikel Berita">
    <div class="orb orb-biru" aria-hidden="true" style="opacity:0.5;"></div>
    <div class="wadah" style="position:relative; z-index:2;">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" style="margin-bottom:2rem;">
            <ol style="display:flex; align-items:center; gap:0.5rem; list-style:none; font-size:0.8125rem; color:var(--text-muted); flex-wrap:wrap;">
                <li><a href="{{ route('beranda') }}" style="color:var(--text-muted); text-decoration:none;">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('berita.index') }}" style="color:var(--text-muted); text-decoration:none;">Berita</a></li>
                <li aria-hidden="true">/</li>
                <li style="color:var(--text-secondary);" aria-current="page">{{ Str::limit($postingan->judul, 40) }}</li>
            </ol>
        </nav>

        {{-- Meta --}}
        <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap; margin-bottom:1.5rem;" class="aniamsi-masuk">
            <span class="lencana lencana-biru">{{ $postingan->label_kategori }}</span>
            <time datetime="{{ $postingan->dipublikasikan_pada?->toDateString() }}"
                  style="font-size:0.8125rem; color:var(--text-muted);">
                {{ format_tanggal_id($postingan->dipublikasikan_pada) }}
            </time>
            <span style="font-size:0.8125rem; color:var(--text-muted);">·</span>
            <span style="font-size:0.8125rem; color:var(--text-muted); display:inline-flex; align-items:center; gap:0.25rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                {{ number_format($postingan->jumlah_tayang) }} kali dilihat
            </span>
        </div>

        <h1 class="h-hero aniamsi-masuk delay-100" style="margin-bottom:1.5rem; max-width:54rem;">
            {{ $postingan->judul }}
        </h1>

        @if($postingan->ringkasan)
            <p class="aniamsi-masuk delay-200" style="font-size:1.125rem; color:var(--text-secondary); line-height:1.7; max-width:48rem; font-style:italic;">
                {{ $postingan->ringkasan }}
            </p>
        @endif

        {{-- Penulis --}}
        @if($postingan->penulis)
            <div class="aniamsi-masuk delay-300" style="display:flex; align-items:center; gap:0.75rem; margin-top:1.75rem; padding-top:1.5rem; border-top:1px solid var(--border-hairline);">
                <img src="{{ $postingan->penulis->foto_url }}" alt="{{ $postingan->penulis->nama }}"
                     style="width:2.25rem; height:2.25rem; border-radius:50%; object-fit:cover; border:1px solid var(--border-card);">
                <div>
                    <p style="font-size:0.875rem; font-weight:600; color:var(--text-primary);">{{ $postingan->penulis->nama }}</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">{{ $postingan->penulis->label_peran }}</p>
                </div>
            </div>
        @endif
    </div>
</section>

<section style="padding-bottom:6rem;" aria-label="Konten Berita">
    <div class="wadah">
        <div style="display:grid; grid-template-columns:2fr 1fr; gap:3rem; align-items:flex-start;">

            {{-- Konten Artikel --}}
            <div>
                {{-- Gambar Utama --}}
                @if($postingan->gambar_utama)
                    <div style="width:100%; border-radius:1.25rem; overflow:hidden; margin-bottom:2.5rem; border:1px solid var(--border-card);" class="aniamsi-masuk">
                        <img src="{{ $postingan->gambar_url }}" alt="{{ $postingan->judul }}"
                             style="width:100%; max-height:480px; object-fit:cover;">
                    </div>
                @endif

                {{-- Konten HTML --}}
                <article class="aniamsi-masuk prose-konten" style="color:var(--text-secondary); font-size:1rem; line-height:1.85;">
                    {!! $postingan->konten !!}
                </article>

                {{-- Share --}}
                <div style="margin-top:3rem; padding-top:2rem; border-top:1px solid var(--border-hairline); display:flex; align-items:center; gap:1rem; flex-wrap:wrap;" class="aniamsi-masuk">
                    <p style="font-size:0.875rem; color:var(--text-muted); font-weight:500;">Bagikan:</p>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($postingan->judul . ' - ' . request()->url()) }}"
                       target="_blank" rel="noopener noreferrer" class="btn btn-kaca btn-sm">
                        WhatsApp
                    </a>
                    <button data-salin="{{ request()->url() }}" class="btn btn-kaca btn-sm" type="button">
                        Salin Tautan
                    </button>
                </div>
            </div>

            {{-- Sidebar --}}
            <div style="position:sticky; top:7rem; display:flex; flex-direction:column; gap:1rem;">
                {{-- CTA WA --}}
                <div class="kartu animasi-masuk-kanan" style="padding:1.75rem; text-align:center;">
                    <div style="width:3rem; height:3rem; margin:0 auto 0.875rem; border-radius:0.875rem; background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.2); color:var(--text-emerald); display:flex; align-items:center; justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                    </div>
                    <h3 style="font-size:1rem; font-weight:600; color:var(--text-primary); margin-bottom:0.5rem;">Ada Pertanyaan?</h3>
                    <p style="font-size:0.8125rem; color:var(--text-secondary); margin-bottom:1.25rem; line-height:1.5;">Hubungi kami langsung via WhatsApp untuk konsultasi gratis.</p>
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode(setting('wa_message_template', 'Halo, saya ingin bertanya.')) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-emerald btn-sm" style="width:100%; justify-content:center;">
                        Hubungi Admin →
                    </a>
                </div>

                {{-- Berita Terkait --}}
                @if($postinganTerkait->count() > 0)
                    <div class="kartu animasi-masuk-kanan delay-200" style="padding:1.5rem;">
                        <h3 style="font-size:0.875rem; font-weight:600; color:var(--text-muted); letter-spacing:0.08em; text-transform:uppercase; margin-bottom:1rem;">
                            {{ $postingan->label_kategori }} Terkait
                        </h3>
                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            @foreach($postinganTerkait as $terkait)
                                <a href="{{ route('berita.tampil', $terkait->slug) }}"
                                   style="display:flex; gap:0.75rem; text-decoration:none; transition:opacity 200ms ease;"
                                   onmouseover="this.style.opacity='0.7'"
                                   onmouseout="this.style.opacity='1'">
                                    @if($terkait->gambar_utama)
                                        <img src="{{ $terkait->gambar_url }}" alt="{{ $terkait->judul }}"
                                             style="width:3.5rem; height:3.5rem; border-radius:0.625rem; object-fit:cover; flex-shrink:0; border:1px solid var(--border-card);">
                                    @else
                                        <div style="width:3.5rem; height:3.5rem; border-radius:0.625rem; background:rgba(59,130,246,0.08); border:1px solid var(--border-card); flex-shrink:0; display:flex; align-items:center; justify-content:center; color:var(--text-accent);">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </div>
                                    @endif
                                    <div style="flex:1; min-width:0;">
                                        <p style="font-size:0.8125rem; font-weight:600; color:var(--text-secondary); line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                            {{ $terkait->judul }}
                                        </p>
                                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">
                                            {{ format_tanggal_pendek($terkait->dipublikasikan_pada) }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('berita.index') }}" style="display:block; text-align:center; font-size:0.8125rem; color:var(--text-accent); text-decoration:none; margin-top:1.25rem; font-weight:500;">
                            Lihat Semua Berita →
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@push('head')
{{-- Prose Styling untuk konten HTML editor --}}
<style>
.prose-konten h1, .prose-konten h2, .prose-konten h3 {
    color: var(--text-primary);
    font-weight: 700;
    letter-spacing: -0.015em;
    line-height: 1.3;
    margin-top: 2rem;
    margin-bottom: 0.875rem;
}
.prose-konten h2 { font-size: 1.375rem; }
.prose-konten h3 { font-size: 1.125rem; }
.prose-konten p  { margin-bottom: 1.25rem; }
.prose-konten a  { color: var(--text-accent); text-decoration: underline; text-underline-offset: 3px; }
.prose-konten ul, .prose-konten ol { padding-left: 1.5rem; margin-bottom: 1.25rem; }
.prose-konten li { margin-bottom: 0.375rem; }
.prose-konten strong { color: var(--text-primary); font-weight: 600; }
.prose-konten img { border-radius: 0.875rem; max-width: 100%; border: 1px solid var(--border-card); margin: 1.5rem 0; }
.prose-konten blockquote {
    border-left: 3px solid rgba(59,130,246,0.5);
    padding-left: 1.25rem;
    margin: 1.5rem 0;
    color: var(--text-secondary);
    font-style: italic;
}
.prose-konten code {
    background: rgba(59,130,246,0.08);
    border: 1px solid rgba(59,130,246,0.15);
    border-radius: 0.375rem;
    padding: 0.125rem 0.375rem;
    font-size: 0.875em;
    font-family: var(--font-mono);
    color: var(--text-accent);
}
</style>
@endpush

@endsection
