<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kehadiran & Absensi — Portal Orang Tua</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        <aside id="sidebar-admin" class="sidebar">
            <a href="{{ route('orangtua.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg, #F59E0B, #D97706);">PO</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary);">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Portal Orang Tua</p>
                </div>
            </a>
            <nav class="sidebar-nav">
                <a href="{{ route('orangtua.beranda') }}" class="sidebar-item">Dashboard</a>
                <a href="{{ route('orangtua.perkembangan') }}" class="sidebar-item">Perkembangan Belajar</a>
                <a href="{{ route('orangtua.kehadiran') }}" class="sidebar-item aktif">Kehadiran & Absensi</a>
                <a href="{{ route('orangtua.tagihan') }}" class="sidebar-item">Informasi Biaya / Tagihan</a>
                <a href="{{ route('orangtua.profil.index') }}" class="sidebar-item">Edit Profil Saya</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Rekapitulasi Kehadiran & Absensi Putra/Putri</h1>
            </header>
            <main style="flex:1; padding:2rem 1.5rem;">
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:1rem; margin-bottom:1.5rem;">
                    <div class="kartu-statistik">
                        <div class="angka-besar" style="color:var(--color-emerald-600);">98%</div>
                        <div class="label-muted">Persentase Kehadiran</div>
                    </div>
                    <div class="kartu-statistik">
                        <div class="angka-besar">24 Hari</div>
                        <div class="label-muted">Hadir Tepat Waktu</div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
