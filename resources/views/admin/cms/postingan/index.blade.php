<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Postingan Berita — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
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
                <a href="{{ route('admin.cms.pengaturan') }}" class="sidebar-item">Pengaturan Situs</a>
                <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item aktif">Postingan Berita</a>
                <a href="{{ route('admin.cms.program.index') }}" class="sidebar-item">Program Pendidikan</a>
                <a href="{{ route('admin.cms.faq.index') }}" class="sidebar-item">FAQ Pertanyaan</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Kelola Berita & Pengumuman</h1>
                </div>
                <a href="{{ route('admin.cms.postingan.buat') }}" class="btn btn-primer btn-sm">+ Buat Berita Baru</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:0; overflow:hidden;">
                        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                            <thead>
                                <tr style="background:var(--surface-bg); border-bottom:1px solid var(--border-hairline);">
                                    <th style="padding:1rem 1.25rem;">Judul Postingan</th>
                                    <th style="padding:1rem 1.25rem;">Kategori</th>
                                    <th style="padding:1rem 1.25rem;">Status</th>
                                    <th style="padding:1rem 1.25rem;">Tanggal terbit</th>
                                    <th style="padding:1rem 1.25rem; text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($postingan as $p)
                                    <tr style="border-bottom:1px solid var(--border-hairline);">
                                        <td style="padding:1rem 1.25rem; font-weight:600; color:var(--text-primary);">{{ $p->judul }}</td>
                                        <td style="padding:1rem 1.25rem;"><span class="lencana lencana-biru">{{ strtoupper($p->kategori) }}</span></td>
                                        <td style="padding:1rem 1.25rem;"><span class="lencana lencana-emerald">Terbit</span></td>
                                        <td style="padding:1rem 1.25rem;">{{ $p->created_at->format('d/m/Y') }}</td>
                                        <td style="padding:1rem 1.25rem; text-align:right;">
                                            <a href="{{ route('admin.cms.postingan.edit', $p->id) }}" class="btn btn-kaca btn-sm">Edit</a>
                                            <form method="POST" action="{{ route('admin.cms.postingan.hapus', $p->id) }}" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-kaca btn-sm" style="color:var(--color-rose-500);" onclick="return confirm('Hapus berita ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" style="padding:3rem; text-align:center; color:var(--text-muted);">Belum ada postingan.</td></tr>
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
