<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Induk Register Abadi — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        {{-- Sidebar --}}
        <aside id="sidebar-admin" class="sidebar" aria-label="Navigasi Admin">
            <a href="{{ route('admin.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem;">PB</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary); line-height:1.2;">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Panel Admin</p>
                </div>
            </a>

            <nav class="sidebar-nav">
                <span class="sidebar-grup-label">Utama</span>
                <a href="{{ route('admin.beranda') }}" class="sidebar-item {{ request()->routeIs('admin.beranda') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                <span class="sidebar-grup-label">PMB & Buku Induk</span>
                <a href="{{ route('admin.pmb.index') }}" class="sidebar-item {{ request()->routeIs('admin.pmb.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a6.002 6.002 0 00-.941 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                    Pendaftaran PMB
                </a>
                <a href="{{ route('admin.buku_induk.index') }}" class="sidebar-item {{ request()->routeIs('admin.buku_induk.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"/></svg>
                    Buku Induk Register
                </a>
            </nav>
        </aside>

        {{-- Konten Utama --}}
        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Buku Induk Register Abadi Peserta Didik</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:0; overflow:hidden;">
                        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                            <thead>
                                <tr style="background:var(--surface-bg); border-bottom:1px solid var(--border-hairline);">
                                    <th style="padding:1rem 1.25rem;">No. Register Abadi</th>
                                    <th style="padding:1rem 1.25rem;">NISN / NIK</th>
                                    <th style="padding:1rem 1.25rem;">Nama Lengkap</th>
                                    <th style="padding:1rem 1.25rem;">Program</th>
                                    <th style="padding:1rem 1.25rem;">Penguncian Berkas</th>
                                    <th style="padding:1rem 1.25rem; text-align:right;">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesertaDidik as $s)
                                    <tr style="border-bottom:1px solid var(--border-hairline);">
                                        <td style="padding:1rem 1.25rem; font-weight:700; font-family:monospace; color:var(--text-navy);">{{ $s->nomor_register }}</td>
                                        <td style="padding:1rem 1.25rem;">{{ $s->nisn ?? '-' }}</td>
                                        <td style="padding:1rem 1.25rem; font-weight:600; color:var(--text-primary);">{{ $s->nama_lengkap }}</td>
                                        <td style="padding:1rem 1.25rem;"><span class="lencana lencana-biru">{{ $s->program_pendidikan }}</span></td>
                                        <td style="padding:1rem 1.25rem;">
                                            @if($s->is_dikunci)
                                                <span class="lencana lencana-emerald">Dikunci & Sah</span>
                                            @else
                                                <span class="lencana lencana-emas">Draft</span>
                                            @endif
                                        </td>
                                        <td style="padding:1rem 1.25rem; text-align:right;">
                                            <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="btn btn-kaca btn-sm">Inspeksi & Berkas →</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="padding:3rem; text-align:center; color:var(--text-muted);">
                                            Belum ada peserta didik terdaftar di Buku Induk.
                                        </td>
                                    </tr>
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
