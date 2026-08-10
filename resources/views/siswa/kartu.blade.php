<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pelajar Digital — Portal Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        <aside id="sidebar-admin" class="sidebar">
            <a href="{{ route('siswa.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg, #6366F1, #4F46E5);">PS</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary);">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Portal Siswa</p>
                </div>
            </a>
            <nav class="sidebar-nav">
                <a href="{{ route('siswa.beranda') }}" class="sidebar-item">Dashboard</a>
                <a href="{{ route('siswa.jadwal') }}" class="sidebar-item">Jadwal Belajar</a>
                <a href="{{ route('siswa.materi') }}" class="sidebar-item">Modul & Materi</a>
                <a href="{{ route('siswa.raport') }}" class="sidebar-item">Raport & Hasil Belajar</a>
                <a href="{{ route('siswa.kartu') }}" class="sidebar-item aktif">Kartu Pelajar Digital</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Identitas Kartu Pelajar Digital</h1>
            </header>
            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell" style="max-width:28rem; margin:0 auto;">
                    <div class="kartu-inti" style="padding:2rem; background:linear-gradient(135deg, #0F172A, #1E3A8A); color:white; border-radius:1.25rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(255,255,255,0.15); padding-bottom:1rem; margin-bottom:1.5rem;">
                            <div>
                                <p style="font-size:0.75rem; color:#93C5FD; text-transform:uppercase; letter-spacing:0.05em; font-weight:600;">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</p>
                                <p style="font-size:1.125rem; font-weight:700;">KARTU PELAJAR DIGITAL</p>
                            </div>
                            <span class="lencana lencana-emas" style="font-size:0.75rem;">AKTIF</span>
                        </div>

                        <div style="display:flex; gap:1.25rem; align-items:center; margin-bottom:1.5rem;">
                            <div style="width:4.5rem; height:4.5rem; border-radius:50%; background:rgba(255,255,255,0.1); border:2px solid #3B82F6; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.5rem; color:white;">
                                {{ substr(Auth::user()->nama, 0, 1) }}
                            </div>
                            <div>
                                <h3 style="font-size:1.125rem; font-weight:700; color:white;">{{ Auth::user()->nama }}</h3>
                                <p style="font-size:0.875rem; color:#94A3B8;">Peserta Didik Kesetaraan</p>
                            </div>
                        </div>

                        <div style="font-size:0.8125rem; color:#CBD5E1; display:flex; justify-content:space-between; border-top:1px solid rgba(255,255,255,0.15); padding-top:1rem;">
                            <span>Status Terverifikasi QR</span>
                            <span style="font-weight:600; color:#34D399;">✓ Sah & Resmi</span>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
