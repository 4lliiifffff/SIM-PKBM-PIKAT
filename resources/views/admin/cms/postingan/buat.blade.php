<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Berita Baru — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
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
                <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item">← Kembali ke Daftar</a>
            </nav>
        </aside>

        <div class="konten-utama">
            <header class="topbar-admin">
                <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Tulis Berita / Pengumuman Baru</h1>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2rem;">
                        <form method="POST" action="{{ route('admin.cms.postingan.simpan') }}" enctype="multipart/form-data">
                            @csrf
                            <div style="margin-bottom:1.25rem;">
                                <label class="label-form">Judul Berita / Pengumuman</label>
                                <input type="text" name="judul" class="input-form" placeholder="Judul postingan..." required>
                            </div>
                            <div style="margin-bottom:1.25rem;">
                                <label class="label-form">Kategori</label>
                                <select name="kategori" class="input-form" required>
                                    <option value="berita">Berita</option>
                                    <option value="pengumuman">Pengumuman PMB</option>
                                    <option value="artikel">Artikel Edukasi</option>
                                </select>
                            </div>
                            <div style="margin-bottom:1.25rem;">
                                <label class="label-form">Isi Konten Berita</label>
                                <textarea name="konten" rows="8" class="input-form" placeholder="Tulis isi berita di sini..." required></textarea>
                            </div>
                            <div style="margin-bottom:1.5rem;">
                                <label class="label-form">Gambar Sampul (Gambar akan otomatis dioptimasi ke WebP)</label>
                                <input type="file" name="gambar" class="input-form" accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-primer btn-lg">Terbitkan Berita Sekarang</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
