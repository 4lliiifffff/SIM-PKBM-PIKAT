<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS FAQ Pertanyaan — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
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
                <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item">Postingan Berita</a>
                <a href="{{ route('admin.cms.program.index') }}" class="sidebar-item">Program Pendidikan</a>
                <a href="{{ route('admin.cms.faq.index') }}" class="sidebar-item aktif">FAQ Pertanyaan</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Kelola Pertanyaan FAQ Website</h1>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell" style="margin-bottom:1.5rem;">
                    <div class="kartu-inti" style="padding:1.5rem;">
                        <h3 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1rem;">Tambah Pertanyaan FAQ Baru</h3>
                        <form method="POST" action="{{ route('admin.cms.faq.simpan') }}">
                            @csrf
                            <div style="margin-bottom:1rem;">
                                <label class="label-form">Pertanyaan</label>
                                <input type="text" name="pertanyaan" class="input-form" placeholder="Contoh: Apakah ijazah Paket C diakui masuk kuliah?" required>
                            </div>
                            <div style="margin-bottom:1rem;">
                                <label class="label-form">Jawaban</label>
                                <textarea name="jawaban" class="input-form" rows="3" placeholder="Tulis jawaban lengkap..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primer btn-sm">+ Simpan FAQ</button>
                        </form>
                    </div>
                </div>

                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:1.5rem;">
                        <div style="display:flex; flex-direction:column; gap:1.25rem;">
                            @foreach($faq as $f)
                                <div style="border-bottom:1px solid var(--border-hairline); padding-bottom:1rem;">
                                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem;">
                                        <div>
                                            <h4 style="font-size:0.9375rem; font-weight:600; color:var(--text-primary); margin-bottom:0.25rem;">{{ $f->pertanyaan }}</h4>
                                            <p style="font-size:0.875rem; color:var(--text-secondary); line-height:1.6;">{{ $f->jawaban }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('admin.cms.faq.hapus', $f->id) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-kaca btn-sm" style="color:var(--color-rose-500);" onclick="return confirm('Hapus FAQ ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
