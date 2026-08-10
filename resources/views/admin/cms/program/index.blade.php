<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Program Pendidikan — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        {{-- Sidebar Shared --}}
        @include('komponen.sidebar-admin')

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Kelola Program Pendidikan CMS</h1>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell" style="margin-bottom:1.5rem;">
                    <div class="kartu-inti" style="padding:1.5rem;">
                        <h3 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1rem;">Tambah Program Pendidikan Baru</h3>
                        <form method="POST" action="{{ route('admin.cms.program.simpan') }}">
                            @csrf
                            <div style="display:grid; grid-template-columns:1fr 2fr; gap:1rem; margin-bottom:1rem;">
                                <div>
                                    <label class="label-form">Judul Program</label>
                                    <input type="text" name="judul" class="input-form" placeholder="Contoh: Paket A (Setara SD)" required>
                                </div>
                                <div>
                                    <label class="label-form">Deskripsi Singkat</label>
                                    <input type="text" name="deskripsi_singkat" class="input-form" placeholder="Ringkasan singkat program..." required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primer btn-sm">+ Simpan Program Baru</button>
                        </form>
                    </div>
                </div>

                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:0; overflow:hidden;">
                        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                            <thead>
                                <tr style="background:var(--surface-bg); border-bottom:1px solid var(--border-hairline);">
                                    <th style="padding:1rem 1.25rem;">Judul Program</th>
                                    <th style="padding:1rem 1.25rem;">Deskripsi Singkat</th>
                                    <th style="padding:1rem 1.25rem;">Status</th>
                                    <th style="padding:1rem 1.25rem; text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($program as $prog)
                                    <tr style="border-bottom:1px solid var(--border-hairline);">
                                        <td style="padding:1rem 1.25rem; font-weight:600; color:var(--text-primary);">{{ $prog->judul }}</td>
                                        <td style="padding:1rem 1.25rem; color:var(--text-secondary);">{{ $prog->deskripsi_singkat }}</td>
                                        <td style="padding:1rem 1.25rem;"><span class="lencana lencana-emerald">Aktif</span></td>
                                        <td style="padding:1rem 1.25rem; text-align:right;">
                                            <form method="POST" action="{{ route('admin.cms.program.hapus', $prog->id) }}" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-kaca btn-sm" style="color:var(--color-rose-500);" onclick="return confirm('Hapus program ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
