<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pelajar Digital — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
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
                <a href="{{ route('admin.buku_induk.index') }}" class="sidebar-item">Buku Induk Register</a>
                <a href="{{ route('admin.kartu_pelajar.index') }}" class="sidebar-item aktif">Kartu Pelajar Digital</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Penerbitan & QR Validator Kartu Pelajar Digital</h1>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                {{-- Form Penerbitan --}}
                @if($siswaTanpaKartu->count() > 0)
                    <div class="kartu-shell" style="margin-bottom:1.5rem;">
                        <div class="kartu-inti" style="padding:1.5rem;">
                            <h3 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1rem;">Terbitkan Kartu Pelajar Baru</h3>
                            <div style="display:flex; gap:1rem; flex-wrap:wrap; align-items:center;">
                                @foreach($siswaTanpaKartu as $s)
                                    <form method="POST" action="{{ route('admin.kartu_pelajar.terbitkan', $s->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-emerald btn-sm">
                                            + Terbitkan untuk {{ $s->nama_lengkap }} ({{ $s->nomor_register }})
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Tabel Kartu Diterbitkan --}}
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:0; overflow:hidden;">
                        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                            <thead>
                                <tr style="background:var(--surface-bg); border-bottom:1px solid var(--border-hairline);">
                                    <th style="padding:1rem 1.25rem;">Nomor Kartu</th>
                                    <th style="padding:1rem 1.25rem;">Nama Peserta Didik</th>
                                    <th style="padding:1rem 1.25rem;">Token QR Hash</th>
                                    <th style="padding:1rem 1.25rem;">Tanggal Terbit</th>
                                    <th style="padding:1rem 1.25rem; text-align:right;">Pratinjau QR Validator</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kartu as $k)
                                    <tr style="border-bottom:1px solid var(--border-hairline);">
                                        <td style="padding:1rem 1.25rem; font-weight:700; font-family:monospace; color:var(--text-navy);">{{ $k->nomor_kartu }}</td>
                                        <td style="padding:1rem 1.25rem; font-weight:600; color:var(--text-primary);">{{ $k->pesertaDidik->nama_lengkap ?? '-' }}</td>
                                        <td style="padding:1rem 1.25rem; font-family:monospace; font-size:0.75rem; color:var(--text-muted);">{{ substr($k->token_qr, 0, 16) }}...</td>
                                        <td style="padding:1rem 1.25rem;">{{ $k->tanggal_terbit->format('d/m/Y') }}</td>
                                        <td style="padding:1rem 1.25rem; text-align:right;">
                                            <a href="{{ route('verifikasi.kartu', $k->token_qr) }}" target="_blank" class="btn btn-kaca btn-sm">Uji QR Validator ↗</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding:3rem; text-align:center; color:var(--text-muted);">
                                            Belum ada Kartu Pelajar Digital yang diterbitkan.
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
