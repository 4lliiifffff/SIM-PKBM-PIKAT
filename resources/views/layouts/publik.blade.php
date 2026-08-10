<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    <title>@yield('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat')) — SIMPIKAT</title>
    <meta name="description" content="@yield('deskripsi', setting('deskripsi_singkat', 'Pusat Kegiatan Belajar Masyarakat Pintar Berbakat — Pendidikan kesetaraan Paket A, B, C, dan Kursus Vokasi.'))">
    <meta name="keywords" content="PKBM, Paket A, Paket B, Paket C, kesetaraan, pendidikan non-formal, ijazah kesetaraan">
    <meta name="author" content="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat'))">
    <meta property="og:description" content="@yield('deskripsi', setting('deskripsi_singkat'))">
    <meta property="og:image" content="{{ asset('storage/' . setting('hero_gambar', 'images/og-image.webp')) }}">
    <meta property="og:site_name" content="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
    <meta property="og:locale" content="id_ID">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ setting('favicon_situs') ? asset('storage/' . setting('favicon_situs')) : asset('favicon.ico') }}">

    {{-- Vite Assets (CSS + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Additional Head --}}
    @stack('head')
</head>
<body class="bg-mesh antialiased">

    {{-- ===== FLOATING NAVBAR ===== --}}
    @include('komponen.navbar-publik')

    {{-- ===== MOBILE NAV OVERLAY ===== --}}
    <div id="nav-overlay-mobile" class="nav-overlay-mobile" role="dialog" aria-modal="true" aria-label="Menu Navigasi">
        <a href="{{ route('beranda') }}"       class="nav-link-overlay">Beranda</a>
        <a href="{{ route('program.index') }}" class="nav-link-overlay">Program</a>
        <a href="{{ route('berita.index') }}"  class="nav-link-overlay">Berita</a>
        <a href="{{ route('kontak') }}"        class="nav-link-overlay">Kontak</a>
        <a href="{{ route('auth.masuk') }}"    class="nav-link-overlay">Masuk</a>
        <div class="nav-link-overlay" style="transition-delay:380ms; padding-top:1rem;">
            <a href="{{ route('kontak') }}" class="btn btn-primer btn-lg">
                Konsultasi via WA
                <span class="btn-icon-trail">↗</span>
            </a>
        </div>
    </div>

    {{-- ===== HALAMAN UTAMA ===== --}}
    <main id="main-content" role="main">
        @if (session('sukses'))
            <div class="fixed top-24 right-4 z-50 max-w-sm w-full" data-notifikasi-auto>
                <div class="notifikasi notifikasi-sukses shadow-elevated">
                    <span>✓</span>
                    <p>{{ session('sukses') }}</p>
                    <button data-tutup-notifikasi class="ml-auto opacity-60 hover:opacity-100 transition-opacity" aria-label="Tutup">✕</button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="fixed top-24 right-4 z-50 max-w-sm w-full" data-notifikasi-auto>
                <div class="notifikasi notifikasi-error shadow-elevated">
                    <span>✕</span>
                    <p>{{ session('error') }}</p>
                    <button data-tutup-notifikasi class="ml-auto opacity-60 hover:opacity-100 transition-opacity" aria-label="Tutup">✕</button>
                </div>
            </div>
        @endif

        @yield('konten')
    </main>

    {{-- ===== FOOTER ===== --}}
    @include('komponen.footer-publik')

    {{-- ===== SCRIPTS ===== --}}
    @stack('scripts')

</body>
</html>
