<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspeksi Buku Induk — {{ $siswa->nama_lengkap }}</title>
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
                <a href="{{ route('admin.buku_induk.index') }}" class="sidebar-item">← Kembali ke Buku Induk</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Inspeksi Berkas Register Abadi</h1>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell" style="margin-bottom:1.5rem;">
                    <div class="kartu-inti" style="padding:2rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                            <div>
                                <span class="eyebrow eyebrow-emerald">Nomor Register Abadi</span>
                                <h2 style="font-size:1.5rem; font-weight:700; color:var(--text-navy);">{{ $siswa->nomor_register }}</h2>
                            </div>
                            <span class="lencana lencana-emerald" style="font-size:0.875rem; padding:0.5rem 1rem;">Status: {{ strtoupper($siswa->status_siswa) }}</span>
                        </div>

                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem;">
                            <div><p style="font-size:0.75rem; color:var(--text-muted);">Nama Lengkap</p><p style="font-weight:600;">{{ $siswa->nama_lengkap }}</p></div>
                            <div><p style="font-size:0.75rem; color:var(--text-muted);">NISN</p><p style="font-weight:600;">{{ $siswa->nisn ?? '-' }}</p></div>
                            <div><p style="font-size:0.75rem; color:var(--text-muted);">Program Pendidikan</p><p style="font-weight:600;">{{ $siswa->program_pendidikan }}</p></div>
                            <div><p style="font-size:0.75rem; color:var(--text-muted);">Nomor WhatsApp</p><p style="font-weight:600;">{{ $siswa->nomor_wa }}</p></div>
                        </div>
                    </div>
                </div>

                {{-- Form Catat Inspeksi --}}
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:1.5rem;">
                        <h3 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1rem;">Catat Log Inspeksi / Pemeriksaan Berkas</h3>
                        <form method="POST" action="{{ route('admin.buku_induk.inspek', $siswa->id) }}">
                            @csrf
                            <div style="margin-bottom:1rem;">
                                <label class="label-form">Jabatan Pemeriksa</label>
                                <input type="text" name="jabatan_pemeriksa" value="Petugas Admin PKBM" class="input-form" required>
                            </div>
                            <div style="margin-bottom:1rem;">
                                <label class="label-form">Catatan Inspeksi</label>
                                <textarea name="catatan_pemeriksaan" class="input-form" rows="3" placeholder="Contoh: Berkas KK dan Akta sesuai..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primer btn-sm">Simpan Log Inspeksi</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
