<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Murid Baru (PMB) — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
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
                <a href="{{ route('admin.inbox.index') }}" class="sidebar-item {{ request()->routeIs('admin.inbox.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    Inbox Pesan
                </a>
                <a href="{{ route('admin.pmb.index') }}" class="sidebar-item {{ request()->routeIs('admin.pmb.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a6.002 6.002 0 00-.941 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                    Pendaftaran PMB
                </a>
                <a href="{{ route('admin.buku_induk.index') }}" class="sidebar-item {{ request()->routeIs('admin.buku_induk.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"/></svg>
                    Buku Induk Register
                </a>
                <a href="{{ route('admin.kartu_pelajar.index') }}" class="sidebar-item {{ request()->routeIs('admin.kartu_pelajar.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                    Kartu Pelajar Digital
                </a>
            </nav>
        </aside>

        {{-- Konten Utama --}}
        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Penerimaan Murid Baru (PMB)</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                {{-- Quick Stats --}}
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:1rem; margin-bottom:1.5rem;">
                    <div class="kartu-statistik">
                        <div class="angka-besar">{{ $jumlahStat['semua'] }}</div>
                        <div class="label-muted">Total Pendaftar</div>
                    </div>
                    <div class="kartu-statistik">
                        <div class="angka-besar" style="color:var(--color-emerald-600);">{{ $jumlahStat['diterima'] }}</div>
                        <div class="label-muted">Diterima</div>
                    </div>
                </div>

                {{-- Table Card --}}
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:0; overflow:hidden;">
                        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                            <thead>
                                <tr style="background:var(--surface-bg); border-bottom:1px solid var(--border-hairline);">
                                    <th style="padding:1rem 1.25rem;">No. Pendaftaran</th>
                                    <th style="padding:1rem 1.25rem;">Nama Pendaftar</th>
                                    <th style="padding:1rem 1.25rem;">Program</th>
                                    <th style="padding:1rem 1.25rem;">Nomor WA</th>
                                    <th style="padding:1rem 1.25rem;">Status</th>
                                    <th style="padding:1rem 1.25rem; text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftarPmb as $p)
                                    <tr style="border-bottom:1px solid var(--border-hairline);">
                                        <td style="padding:1rem 1.25rem; font-weight:600; font-family:monospace; color:var(--text-navy);">{{ $p->nomor_pendaftaran }}</td>
                                        <td style="padding:1rem 1.25rem; font-weight:600; color:var(--text-primary);">{{ $p->nama_lengkap }}</td>
                                        <td style="padding:1rem 1.25rem;">
                                            <span class="lencana lencana-biru">{{ $p->tujuan_program }}</span>
                                        </td>
                                        <td style="padding:1rem 1.25rem;">{{ $p->nomor_wa }}</td>
                                        <td style="padding:1rem 1.25rem;">
                                            @if($p->status === 'diterima')
                                                <span class="lencana lencana-emerald">Diterima</span>
                                            @else
                                                <span class="lencana lencana-emas">Diproses</span>
                                            @endif
                                        </td>
                                        <td style="padding:1rem 1.25rem; text-align:right;">
                                            @if($p->status !== 'diterima')
                                                <form method="POST" action="{{ route('admin.pmb.terima', $p->id) }}" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-emerald btn-sm" onclick="return confirm('Terima calon siswa ini dan daftarkan ke Buku Induk Register Abadi?')">
                                                        Terima ke Buku Induk →
                                                    </button>
                                                </form>
                                            @else
                                                <span style="font-size:0.75rem; color:var(--text-muted);">Sudah Diterima</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="padding:3rem; text-align:center; color:var(--text-muted);">
                                            Belum ada pendaftaran PMB.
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
