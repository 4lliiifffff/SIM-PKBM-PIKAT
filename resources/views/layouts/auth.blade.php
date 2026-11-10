<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Masuk') - {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    <meta name="robots" content="noindex, nofollow">
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')

    {{-- Preconnect Font CDNs (Optimasi DNS & TLS Handshake) --}}
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    {{-- Pop-up Notifikasi Floating Terpadu --}}
    @include('komponen.ui.notifikasi-alert')

    {{-- Preloader Premium PKBM Pikat --}}
    @include('komponen.preloader', ['subtitle' => 'Sistem Informasi Manajemen'])

    <div class="halaman-auth">
        {{-- Auth Card --}}
        <div class="kartu-auth aniamsi-masuk">
            {{-- Logo --}}
            <div style="text-align:center; margin-bottom:2rem;">
                <a href="{{ route('beranda') }}" style="display:inline-flex; flex-direction:column; align-items:center; gap:0.625rem; text-decoration:none;">
                    <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}"
                         alt="Logo {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}"
                         style="height:4rem; width:auto; object-fit:contain;">
                    <span style="font-size:1rem; font-weight:700; color:var(--text-primary); letter-spacing:-0.01em;">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</span>
                </a>
            </div>

            {{-- Card --}}
            <div class="kartu-auth-inner shadow-xs">
                @yield('konten-auth')
            </div>

            {{-- Back to Home --}}
            <div style="text-align:center; margin-top:1.5rem;">
                <a href="{{ route('beranda') }}" class="link-kembali-beranda">
                    <x-komponen.ikon nama="arrow-left" kelas="w-3.5 h-3.5 inline-block" />
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
