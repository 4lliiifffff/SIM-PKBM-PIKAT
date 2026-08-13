<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Masuk') — {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <style>
        .link-kembali-beranda {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .link-kembali-beranda:hover {
            color: var(--text-primary);
        }
        .link-kembali-beranda svg {
            transition: transform 0.2s ease;
        }
        .link-kembali-beranda:hover svg {
            transform: translateX(-3px);
        }
    </style>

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
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:14px; height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
