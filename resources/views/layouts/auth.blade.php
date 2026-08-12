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
    {{-- Tricolor Brand Bar --}}
    <div style="position:fixed; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg, #1B3A78 0%, #E31E24 50%, #F5A017 100%); z-index:100;"></div>

    {{-- Back to Home --}}
    <a href="{{ route('beranda') }}"
       style="position:fixed; top:1.25rem; left:1.5rem; z-index:50; display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; color:var(--text-secondary); text-decoration:none; padding:0.5rem 1rem; background:var(--surface-card); border:1px solid var(--border-hairline); border-radius:6px; transition:all 200ms ease;"
       onmouseover="this.style.color='var(--text-primary)'; this.style.background='var(--surface-card-hover)';"
       onmouseout="this.style.color='var(--text-secondary)'; this.style.background='var(--surface-card)';">
        ← Kembali ke Beranda
    </a>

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
            <div class="kartu-auth-inner" style="border-top: 3px solid #1B3A78;">
                @yield('konten-auth')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
