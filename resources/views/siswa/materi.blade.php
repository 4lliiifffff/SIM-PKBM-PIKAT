<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul & Materi — Portal Siswa</title>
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
                <a href="{{ route('siswa.materi') }}" class="sidebar-item aktif">Modul & Materi</a>
                <a href="{{ route('siswa.raport') }}" class="sidebar-item">Raport & Hasil Belajar</a>
                <a href="{{ route('siswa.kartu') }}" class="sidebar-item">Kartu Pelajar Digital</a>
                <a href="{{ route('siswa.profil.index') }}" class="sidebar-item">Edit Profil Saya</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Modul & Bahan Ajar Pembelajaran</h1>
            </header>
            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2rem;">
                        <h2 class="h-card" style="margin-bottom:1rem;">Daftar Modul Didownload</h2>
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:1rem; background:var(--surface-bg); border-radius:0.75rem; border:1px solid var(--border-card);">
                            <div>
                                <h4 style="font-weight:600;">Modul 1: Bahasa Indonesia Kesetaraan Paket C</h4>
                                <p style="font-size:0.8125rem; color:var(--text-muted);">Ukuran: 2.4 MB | Format: PDF</p>
                            </div>
                            <button type="button" class="btn btn-kaca btn-sm">Unduh Modul →</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
