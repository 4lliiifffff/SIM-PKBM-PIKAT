<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Postingan — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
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
                <a href="{{ route('admin.beranda') }}" class="sidebar-item">Dashboard</a>
                <span class="sidebar-grup-label">CMS Website</span>
                <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item aktif">Postingan Berita</a>
            </nav>
        </aside>

        {{-- Konten Utama --}}
        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Edit Postingan</h1>
                </div>
                <a href="{{ route('admin.cms.postingan.index') }}" class="btn btn-kaca btn-sm">← Kembali</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                <form method="POST" action="{{ route('admin.cms.postingan.update', $postingan->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="kartu-shell">
                        <div class="kartu-inti" style="padding:1.5rem;">
                            <div style="margin-bottom:1.25rem;">
                                <label class="label-form">Judul Postingan <span style="color:var(--color-rose-500);">*</span></label>
                                <input type="text" name="judul" value="{{ old('judul', $postingan->judul) }}" class="input-form" required>
                                @error('judul') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem; margin-bottom:1.25rem;">
                                <div>
                                    <label class="label-form">Kategori <span style="color:var(--color-rose-500);">*</span></label>
                                    <select name="kategori" class="input-form" required>
                                        <option value="berita" {{ $postingan->kategori === 'berita' ? 'selected' : '' }}>Berita</option>
                                        <option value="pengumuman" {{ $postingan->kategori === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                        <option value="artikel" {{ $postingan->kategori === 'artikel' ? 'selected' : '' }}>Artikel</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="label-form">Status Publikasi <span style="color:var(--color-rose-500);">*</span></label>
                                    <select name="status" class="input-form" required>
                                        <option value="terbit" {{ $postingan->status === 'terbit' ? 'selected' : '' }}>Terbit</option>
                                        <option value="draf" {{ $postingan->status === 'draf' ? 'selected' : '' }}>Draf</option>
                                        <option value="diarsipkan" {{ $postingan->status === 'diarsipkan' ? 'selected' : '' }}>Arsip</option>
                                    </select>
                                </div>
                            </div>

                            <div style="margin-bottom:1.25rem;">
                                <label class="label-form">Ringkasan Singkat</label>
                                <textarea name="ringkasan" class="input-form" rows="2">{{ old('ringkasan', $postingan->ringkasan) }}</textarea>
                            </div>

                            <div style="margin-bottom:1.5rem;">
                                <label class="label-form">Konten Lengkap <span style="color:var(--color-rose-500);">*</span></label>
                                <textarea name="konten" class="input-form" rows="10" required>{{ old('konten', $postingan->konten) }}</textarea>
                                @error('konten') <p class="teks-error">{{ $message }}</p> @enderror
                            </div>

                            <div style="text-align:right;">
                                <button type="submit" class="btn btn-primer btn-lg">Perbarui Postingan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>
</body>
</html>
