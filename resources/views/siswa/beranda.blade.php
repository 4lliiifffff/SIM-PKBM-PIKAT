<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        {{-- Sidebar --}}
        <aside id="sidebar-admin" class="sidebar" aria-label="Navigasi Siswa">
            <a href="{{ route('siswa.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg, #6366F1, #4F46E5);">PS</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary); line-height:1.2;">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Portal Siswa</p>
                </div>
            </a>

            <nav class="sidebar-nav">
                <span class="sidebar-grup-label">Utama</span>
                <a href="{{ route('siswa.beranda') }}" class="sidebar-item {{ request()->routeIs('siswa.beranda') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                <span class="sidebar-grup-label">Akademik</span>
                <a href="{{ route('siswa.jadwal') }}" class="sidebar-item {{ request()->routeIs('siswa.jadwal') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    Jadwal Belajar
                </a>
                <a href="{{ route('siswa.materi') }}" class="sidebar-item {{ request()->routeIs('siswa.materi') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Modul & Materi
                </a>
                <a href="{{ route('siswa.raport') }}" class="sidebar-item {{ request()->routeIs('siswa.raport') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84 51.38 51.38 0 00-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                    Raport & Hasil Belajar
                </a>
                <a href="{{ route('siswa.profil.index') }}" class="sidebar-item {{ request()->routeIs('siswa.profil.index') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Edit Profil Saya
                </a>
            </nav>

            {{-- Profil Pengguna --}}
            <div style="padding:1rem 1.25rem; border-top:1px solid var(--border-hairline);">
                <a href="{{ route('siswa.profil.index') }}" style="display:flex; align-items:center; gap:0.75rem; text-decoration:none;" class="hover:opacity-80 transition-opacity">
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
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Portal Peserta Didik</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell" style="margin-bottom:2rem;">
                    <div class="kartu-inti" style="padding:2rem; background:linear-gradient(135deg, rgba(99,102,241,0.08), rgba(59,130,246,0.04));">
                        <h2 class="h-card" style="color:var(--text-primary); margin-bottom:0.5rem;">
                            Selamat Belajar, {{ Auth::user()->nama }}!
                        </h2>
                        <p style="color:var(--text-secondary); font-size:0.9375rem;">
                            Selamat datang di ruang belajar digital PKBM. Cek jadwal dan materi pembelajaran Anda hari ini.
                        </p>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
