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
        {{-- Sidebar Shared --}}
        @include('komponen.sidebar-admin')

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
