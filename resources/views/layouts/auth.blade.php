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
    <div class="orb orb-biru"    aria-hidden="true" style="position:fixed;"></div>
    <div class="orb orb-emerald" aria-hidden="true" style="position:fixed;"></div>

    {{-- Back to Home --}}
    <a href="{{ route('beranda') }}"
       style="position:fixed; top:1.5rem; left:1.5rem; z-index:50; display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; color:var(--text-secondary); text-decoration:none; padding:0.5rem 1rem; background:var(--surface-card); border:1px solid var(--border-hairline); border-radius:99px; transition:all 200ms ease;"
       onmouseover="this.style.color='var(--text-primary)'; this.style.background='var(--surface-card-hover)';"
       onmouseout="this.style.color='var(--text-secondary)'; this.style.background='var(--surface-card)';">
        ← Kembali ke Beranda
    </a>

    <div class="halaman-auth">
        {{-- Auth Card --}}
        <div class="kartu-auth aniamsi-masuk">
            {{-- Logo --}}
            <div style="text-align:center; margin-bottom:2rem;">
                <a href="{{ route('beranda') }}" style="display:inline-flex; align-items:center; gap:0.75rem; text-decoration:none;">
                    <span class="nav-logo-badge" style="width:2.75rem; height:2.75rem; border-radius:0.875rem; font-size:1rem;">PB</span>
                    <span style="font-size:1.0625rem; font-weight:700; color:var(--text-primary);">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</span>
                </a>
            </div>

            {{-- Card --}}
            <div class="kartu-auth-inner">
                @yield('konten-auth')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
