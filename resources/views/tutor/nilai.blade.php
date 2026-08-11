<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Siswa — Portal Tutor</title>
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
                <a href="{{ route('tutor.materi') }}" class="sidebar-item">Materi & Modul</a>
                <a href="{{ route('tutor.nilai') }}" class="sidebar-item aktif">Penilaian Siswa</a>
                <a href="{{ route('tutor.profil.index') }}" class="sidebar-item">Edit Profil Saya</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Input Matriks Nilai & Rapor Kesetaraan</h1>
            </header>
            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2rem;">
                        <h2 class="h-card" style="margin-bottom:1.5rem;">Input Nilai Akademik per Rombel</h2>
                        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                            <thead>
                                <tr style="background:var(--surface-bg); border-bottom:1px solid var(--border-hairline);">
                                    <th style="padding:0.75rem 1rem;">Nama Peserta Didik</th>
                                    <th style="padding:0.75rem 1rem;">Nilai Pengetahuan</th>
                                    <th style="padding:0.75rem 1rem;">Nilai Keterampilan</th>
                                    <th style="padding:0.75rem 1rem;">Predikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="border-bottom:1px solid var(--border-hairline);">
                                    <td style="padding:0.75rem 1rem; font-weight:600;">Budi Santoso (REG-2026-00001)</td>
                                    <td style="padding:0.75rem 1rem;"><input type="number" class="input-form" value="85" style="width:5rem;"></td>
                                    <td style="padding:0.75rem 1rem;"><input type="number" class="input-form" value="88" style="width:5rem;"></td>
                                    <td style="padding:0.75rem 1rem;"><span class="lencana lencana-emerald">A</span></td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-primer btn-sm" style="margin-top:1.5rem;">Simpan Nilai Rapor</button>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
