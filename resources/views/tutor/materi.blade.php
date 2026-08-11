<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi & Modul — Portal Tutor</title>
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
                <a href="{{ route('tutor.jadwal') }}" class="sidebar-item">Jadwal Mengajar</a>
                <a href="{{ route('tutor.materi') }}" class="sidebar-item aktif">Materi & Modul</a>
                <a href="{{ route('tutor.nilai') }}" class="sidebar-item">Penilaian Siswa</a>
                <a href="{{ route('tutor.profil.index') }}" class="sidebar-item">Edit Profil Saya</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Pengelolaan Materi & Modul Pembelajaran</h1>
            </header>
            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2rem;">
                        <h2 class="h-card" style="margin-bottom:1rem;">Unggah Modul Baru</h2>
                        <form style="display:flex; flex-direction:column; gap:1rem;">
                            <div>
                                <label class="label-form">Judul Modul</label>
                                <input type="text" class="input-form" placeholder="Modul 1: Literasi Bahasa & Komunikasi">
                            </div>
                            <div>
                                <label class="label-form">File Modul (PDF / DOCX)</label>
                                <input type="file" class="input-form">
                            </div>
                            <button type="button" class="btn btn-primer btn-sm" style="align-self:flex-start;">+ Unggah Modul</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
