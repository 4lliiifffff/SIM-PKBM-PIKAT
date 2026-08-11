<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        {{-- Sidebar --}}
        <aside id="sidebar-admin" class="sidebar" aria-label="Navigasi Orang Tua">
            <a href="{{ route('orangtua.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg, #F59E0B, #D97706);">PO</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary); line-height:1.2;">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Portal Orang Tua</p>
                </div>
            </a>

            <nav class="sidebar-nav">
                <span class="sidebar-grup-label">Utama</span>
                <a href="{{ route('orangtua.beranda') }}" class="sidebar-item {{ request()->routeIs('orangtua.beranda') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                <span class="sidebar-grup-label">Pemantauan</span>
                <a href="{{ route('orangtua.perkembangan') }}" class="sidebar-item {{ request()->routeIs('orangtua.perkembangan') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                    Perkembangan Belajar
                </a>
                <a href="{{ route('orangtua.kehadiran') }}" class="sidebar-item {{ request()->routeIs('orangtua.kehadiran') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Kehadiran & Absensi
                </a>
                <a href="{{ route('orangtua.tagihan') }}" class="sidebar-item {{ request()->routeIs('orangtua.tagihan') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h16.5a1.5 1.5 0 011.5 1.5v9.75a1.5 1.5 0 01-1.5 1.5H3.75a1.5 1.5 0 01-1.5-1.5V6a1.5 1.5 0 011.5-1.5z"/></svg>
                    Informasi Biaya / Tagihan
                </a>
                <a href="{{ route('orangtua.profil.index') }}" class="sidebar-item {{ request()->routeIs('orangtua.profil.index') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Edit Profil Saya
                </a>
            </nav>

            {{-- Profil Pengguna --}}
            <div style="padding:1rem 1.25rem; border-top:1px solid var(--border-hairline);">
                <a href="{{ route('orangtua.profil.index') }}" style="display:flex; align-items:center; gap:0.75rem; text-decoration:none;" class="hover:opacity-80 transition-opacity">
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->nama }}"
                         style="width:2.25rem; height:2.25rem; border-radius:50%; object-fit:cover; border:1px solid var(--border-card);">
                    <div style="flex:1; min-width:0;">
                        <p style="font-size:0.875rem; font-weight:600; color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;">
                            {{ Auth::user()->nama }}
                        </p>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin:0;">{{ Auth::user()->label_peran }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('auth.keluar') }}" style="margin-top:0.75rem;">
                    @csrf
                    <button type="submit" class="sidebar-item" style="color:var(--color-rose-500); width:100%;">
                        <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Portal Orang Tua / Wali</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell" style="margin-bottom:2rem;">
                    <div class="kartu-inti" style="padding:2rem; background:linear-gradient(135deg, rgba(245,158,11,0.08), rgba(59,130,246,0.04));">
                        <h2 class="h-card" style="color:var(--text-primary); margin-bottom:0.5rem;">
                            Selamat Datang, {{ Auth::user()->nama }}!
                        </h2>
                        <p style="color:var(--text-secondary); font-size:0.9375rem;">
                            Pantau perkembangan akademis dan absensi putra/putri Anda secara langsung di portal orang tua.
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
