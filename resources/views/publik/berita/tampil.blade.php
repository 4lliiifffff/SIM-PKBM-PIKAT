@extends('layouts.publik')

@section('judul', $postingan->judul . ' - ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', $postingan->ringkasan_otomatis)

@section('konten')

<section class="py-8 sm:py-12 md:py-16 border-b border-surface-border relative overflow-hidden" aria-label="Artikel Berita">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_-20%,rgba(30,58,138,0.02)_0%,transparent_60%)] z-1 pointer-events-none"></div>
    <div class="wadah relative z-2">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-8">
            <ol class="flex flex-wrap items-center gap-2 list-none text-xs text-muted-400">
                <li><a href="{{ route('beranda') }}" class="text-muted-400 hover:text-ink-900 transition-colors">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('berita.index') }}" class="text-muted-400 hover:text-ink-900 transition-colors">Berita</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-muted-600" aria-current="page">{{ Str::limit($postingan->judul, 45) }}</li>
            </ol>
        </nav>

        {{-- Meta --}}
        <div class="flex items-center gap-3 flex-wrap mb-6 aniamsi-masuk">
            <span class="lencana lencana-biru text-[10px]">{{ $postingan->label_kategori }}</span>
            <time datetime="{{ $postingan->dipublikasikan_pada?->toDateString() }}"
                  class="text-xs text-muted-600">
                {{ format_tanggal_id($postingan->dipublikasikan_pada) }}
            </time>
            <span class="text-xs text-muted-400">·</span>
            <span class="text-xs text-muted-600 inline-flex items-center gap-1">
                <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                {{ number_format($postingan->jumlah_tayang) }} kali dilihat
            </span>
        </div>

        <h1 class="h-hero aniamsi-masuk delay-100 mb-6 max-w-[54rem] text-ink-900 font-extrabold tracking-tight leading-tight">
            {{ $postingan->judul }}
        </h1>


        {{-- Penulis --}}
        @if($postingan->penulis)
            <div class="aniamsi-masuk delay-300 flex items-center gap-3.5 mt-8 pt-6 border-t border-surface-border">
                <img src="{{ $postingan->penulis->foto_url }}" alt="{{ $postingan->penulis->nama }}"
                     class="w-9 h-9 rounded-full object-cover border border-surface-border">
                <div>
                    <p class="text-sm font-semibold text-ink-900 leading-none mb-1">{{ $postingan->penulis->nama }}</p>
                    <p class="text-[11px] text-muted-600 leading-none">{{ $postingan->penulis->label_peran }}</p>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="py-10 sm:py-16" aria-label="Konten Berita">
    <div class="wadah">
        <div class="grid grid-cols-1 lg:grid-cols-[1.6fr_1fr] gap-8 lg:gap-12 items-start">

            {{-- Konten Artikel --}}
            <div>
                {{-- Gambar Utama --}}
                @if($postingan->gambar_utama)
                    <div class="w-full rounded-xl sm:rounded-2xl overflow-hidden mb-6 sm:mb-10 border border-surface-border aniamsi-masuk">
                        <img src="{{ $postingan->gambar_url }}" alt="{{ $postingan->judul }}"
                             class="w-full max-h-[480px] object-cover">
                    </div>
                @endif

                {{-- Konten HTML --}}
                <article class="aniamsi-masuk prose-konten text-ink-800 text-[15px] leading-relaxed">
                    {!! $postingan->konten !!}
                </article>

                {{-- Share --}}
                <div class="mt-8 sm:mt-14 pt-6 sm:pt-8 border-t border-surface-border flex flex-col sm:flex-row sm:items-center gap-3 flex-wrap aniamsi-masuk">
                    <p class="text-[11px] font-bold text-muted-400 tracking-widest uppercase mr-2">Bagikan:</p>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($postingan->judul . ' - ' . request()->url()) }}"
                       target="_blank" rel="noopener noreferrer" class="btn btn-kaca btn-sm text-decoration-none inline-flex items-center justify-center gap-1.5 w-full sm:w-auto">
                        <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4 text-emerald-600" />
                        WhatsApp
                    </a>
                    <button data-salin="{{ request()->url() }}" class="btn btn-kaca btn-sm w-full sm:w-auto justify-center" type="button">
                        Salin Tautan
                    </button>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:sticky lg:top-28 flex flex-col gap-5">
                {{-- CTA WA --}}
                <div class="kartu p-5 sm:p-8 text-center bg-[rgba(52,101,56,0.01)] border-[rgba(52,101,56,0.1)]">
                    <div class="w-10 h-10 mx-auto mb-4 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-ink-900">
                        <x-komponen.ikon nama="whatsapp" kelas="w-5 h-5 text-emerald-600" />
                    </div>
                    <h3 class="text-sm font-bold text-ink-900 mb-2">Ada Pertanyaan?</h3>
                    <p class="text-xs text-muted-600 mb-5 leading-relaxed">Hubungi kami langsung via WhatsApp untuk konsultasi gratis.</p>
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode(setting('wa_message_template', 'Halo Admin PKBM, saya ingin bertanya.')) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-emerald btn-lg w-full justify-center">
                        Hubungi Admin →
                    </a>
                </div>

                {{-- Berita Terkait --}}
                @if($postinganTerkait->count() > 0)
                    <div class="kartu p-4.5 sm:p-6">
                        <h3 class="text-[10px] font-bold text-muted-400 tracking-widest uppercase mb-5">
                            {{ $postingan->label_kategori }} Terkait
                        </h3>
                        <div class="flex flex-col gap-5">
                            @foreach($postinganTerkait as $terkait)
                                <a href="{{ route('berita.tampil', $terkait->slug) }}"
                                   class="flex gap-3 text-decoration-none group">
                                    @if($terkait->gambar_utama)
                                        <img src="{{ $terkait->gambar_url }}" alt="{{ $terkait->judul }}"
                                             class="w-14 h-14 rounded-lg object-cover shrink-0 border border-surface-border group-hover:scale-[1.03] transition-all duration-300">
                                    @else
                                        <div class="w-14 h-14 rounded-lg bg-surface-base border border-surface-border shrink-0 flex items-center justify-center text-ink-900">
                                            <x-komponen.ikon nama="newspaper" kelas="w-4.5 h-4.5 text-muted-600" />
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-semibold text-ink-900 leading-snug line-clamp-2 group-hover:text-muted-600 transition-colors">
                                            {{ $terkait->judul }}
                                        </p>
                                        <p class="text-[10px] text-muted-600 mt-1">
                                            {{ format_tanggal_pendek($terkait->dipublikasikan_pada) }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('berita.index') }}" class="block text-center text-xs text-ink-900 text-decoration-none mt-6 font-semibold border-t border-surface-border pt-4 hover:opacity-75 transition-opacity">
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

@endpush

@endsection
