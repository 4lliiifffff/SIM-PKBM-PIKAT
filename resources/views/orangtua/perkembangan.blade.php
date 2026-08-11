<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perkembangan Anak — Portal Orang Tua</title>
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
                <a href="{{ route('orangtua.perkembangan') }}" class="sidebar-item aktif">Perkembangan Belajar</a>
                <a href="{{ route('orangtua.kehadiran') }}" class="sidebar-item">Kehadiran & Absensi</a>
                <a href="{{ route('orangtua.tagihan') }}" class="sidebar-item">Informasi Biaya / Tagihan</a>
                <a href="{{ route('orangtua.profil.index') }}" class="sidebar-item">Edit Profil Saya</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Pemantauan Perkembangan Akademis Putra/Putri</h1>
            </header>
            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2rem;">
                        <h2 class="h-card" style="margin-bottom:1rem;">Capaian & Evaluasi Perkembangan</h2>
                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            <div style="padding:1rem; background:var(--surface-bg); border-radius:0.75rem; border:1px solid var(--border-card);">
                                <span class="lencana lencana-emerald">Perkembangan Sangat Baik</span>
                                <h4 style="font-weight:600; margin-top:0.5rem;">Aktif Mengikuti Sesi Pembelajaran & Tugas</h4>
                                <p style="font-size:0.875rem; color:var(--text-secondary);">Wali Rombel: Dra. Siti Rahmah | Rekapitulasi Rapor: Lulus KKM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
