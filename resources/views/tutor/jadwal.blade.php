<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Mengajar — Portal Tutor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        <aside id="sidebar-admin" class="sidebar">
            <a href="{{ route('tutor.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg, #10B981, #059669);">TP</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary);">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Portal Tutor</p>
                </div>
            </a>
            <nav class="sidebar-nav">
                <a href="{{ route('tutor.beranda') }}" class="sidebar-item">Dashboard</a>
                <a href="{{ route('tutor.jadwal') }}" class="sidebar-item aktif">Jadwal Mengajar</a>
                <a href="{{ route('tutor.materi') }}" class="sidebar-item">Materi & Modul</a>
                <a href="{{ route('tutor.nilai') }}" class="sidebar-item">Penilaian Siswa</a>
                <a href="{{ route('tutor.profil.index') }}" class="sidebar-item">Edit Profil Saya</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Jadwal Mengajar Pengajar</h1>
            </header>
            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2rem;">
                        <h2 class="h-card" style="margin-bottom:1rem;">Jadwal Mengajar Semester Ini</h2>
                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            <div style="padding:1rem; background:var(--surface-bg); border-radius:0.75rem; border:1px solid var(--border-card);">
                                <span class="lencana lencana-emerald">Senin, 09.00 - 11.00 WIB</span>
                                <h4 style="font-weight:600; margin-top:0.5rem;">Paket C Kelas 10 — Bahasa Indonesia</h4>
                                <p style="font-size:0.875rem; color:var(--text-secondary);">Ruang Kelas Virtual 1 & Tatap Muka Luring</p>
                            </div>
                            <div style="padding:1rem; background:var(--surface-bg); border-radius:0.75rem; border:1px solid var(--border-card);">
                                <span class="lencana lencana-biru">Rabu, 13.00 - 15.00 WIB</span>
                                <h4 style="font-weight:600; margin-top:0.5rem;">Paket B Kelas 8 — Matematika Terapan</h4>
                                <p style="font-size:0.875rem; color:var(--text-secondary);">Ruang Kelas Virtual 2</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
