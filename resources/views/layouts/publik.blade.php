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
<body class="bg-mesh antialiased {{ request()->routeIs('beranda') ? 'halaman-beranda' : '' }}">

    {{-- ===== FLOATING NAVBAR ===== --}}
    @include('komponen.navbar-publik')

    {{-- ===== MOBILE NAV OVERLAY ===== --}}
    <div id="nav-overlay-mobile" class="nav-overlay-mobile" role="dialog" aria-modal="true" aria-label="Menu Navigasi">
        <div class="nav-overlay-inner">
            <a href="{{ route('beranda') }}" class="nav-link-overlay {{ request()->routeIs('beranda') ? 'aktif' : '' }}">
                <span>Beranda</span>
                <span class="nav-link-overlay-arrow">→</span>
            </a>
            <a href="{{ route('program.index') }}" class="nav-link-overlay {{ request()->routeIs('program.*') ? 'aktif' : '' }}">
                <span>Program Pendidikan</span>
                <span class="nav-link-overlay-arrow">→</span>
            </a>
            <a href="{{ route('berita.index') }}" class="nav-link-overlay {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">
                <span>Berita & Informasi</span>
                <span class="nav-link-overlay-arrow">→</span>
            </a>
            <a href="{{ route('kontak') }}" class="nav-link-overlay {{ request()->routeIs('kontak') ? 'aktif' : '' }}">
                <span>Hubungi Kami</span>
                <span class="nav-link-overlay-arrow">→</span>
            </a>
            <a href="{{ route('pmb.daftar') }}" class="nav-link-overlay {{ request()->routeIs('pmb.daftar') ? 'aktif' : '' }}">
                <span>Daftar PMB</span>
                <span class="nav-link-overlay-arrow">→</span>
            </a>
            <a href="{{ route('auth.masuk') }}" class="nav-link-overlay nav-link-overlay-portal">
                <span>Masuk Portal</span>
                <span class="nav-link-overlay-arrow">→</span>
            </a>
            
            <div class="pt-4 w-full">
                <a href="{{ route('pmb.daftar') }}" class="btn-overlay-cta">
                    Daftar Online PMB
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- ===== HALAMAN UTAMA ===== --}}
    <main id="main-content" role="main" @unless(request()->routeIs('beranda')) style="padding-top: var(--navbar-h);" @endunless>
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

    {{-- ===== FLOATING ACTION BUTTONS ===== --}}
    <div class="floating-actions">
        <button id="back-to-top" class="back-to-top" aria-label="Kembali ke atas">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>

        @php
            $waPhoneFloat   = setting('wa_admin_phone', '6281234567890');
            $waPesanFloat   = urlencode(setting('wa_message_template', 'Halo, saya ingin bertanya tentang pendaftaran PKBM.'));
        @endphp
        @if($waPhoneFloat)
            <a href="https://api.whatsapp.com/send?phone={{ $waPhoneFloat }}&text={{ $waPesanFloat }}"
               target="_blank" rel="noopener noreferrer"
               class="whatsapp-float" aria-label="Chat WhatsApp Admin">
                <svg width="22" height="22" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                </svg>
                <span class="whatsapp-float-label">Bantuan WA</span>
            </a>
        @endif
    </div>

    {{-- ===== SCRIPTS ===== --}}
    @stack('scripts')

</body>
</html>
