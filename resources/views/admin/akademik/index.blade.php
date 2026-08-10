<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Akademik & Rombel — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        <aside id="sidebar-admin" class="sidebar">
            <a href="{{ route('admin.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem;">PB</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary);">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Panel Admin</p>
                </div>
            </a>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.beranda') }}" class="sidebar-item">Dashboard</a>
                <a href="{{ route('admin.akademik.index') }}" class="sidebar-item aktif">Master Akademik & Rombel</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Master Data Akademik, Rombel & Mapel</h1>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell" style="margin-bottom:1.5rem;">
                    <div class="kartu-inti" style="padding:1.5rem;">
                        <h2 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1rem;">Rombongan Belajar (Rombel) Aktif</h2>
                        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                            <thead>
                                <tr style="background:var(--surface-bg); border-bottom:1px solid var(--border-hairline);">
                                    <th style="padding:0.75rem 1rem;">Nama Rombel</th>
                                    <th style="padding:0.75rem 1rem;">Program</th>
                                    <th style="padding:0.75rem 1rem;">Tingkat</th>
                                    <th style="padding:0.75rem 1rem;">Tahun Ajaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rombel as $r)
                                    <tr style="border-bottom:1px solid var(--border-hairline);">
                                        <td style="padding:0.75rem 1rem; font-weight:600;">{{ $r->nama_rombel }}</td>
                                        <td style="padding:0.75rem 1rem;"><span class="lencana lencana-biru">{{ $r->program }}</span></td>
                                        <td style="padding:0.75rem 1rem;">Kelas {{ $r->tingkat }}</td>
                                        <td style="padding:0.75rem 1rem;">{{ $r->tahunAjaran->nama ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" style="padding:2rem; text-align:center; color:var(--text-muted);">Belum ada rombel.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
