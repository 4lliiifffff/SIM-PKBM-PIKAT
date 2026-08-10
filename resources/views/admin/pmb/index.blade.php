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
        {{-- Sidebar Shared --}}
        @include('komponen.sidebar-admin')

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
