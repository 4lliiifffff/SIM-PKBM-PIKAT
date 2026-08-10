<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Situs — {{ setting('nama_lembaga', 'SIMPIKAT') }}</title>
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

                <span class="sidebar-grup-label">Komunikasi & PMB</span>
                <a href="{{ route('admin.inbox.index') }}" class="sidebar-item {{ request()->routeIs('admin.inbox.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    Pesan Masuk
                </a>

                <span class="sidebar-grup-label">CMS Website</span>
                <a href="{{ route('admin.cms.pengaturan') }}" class="sidebar-item {{ request()->routeIs('admin.cms.pengaturan') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pengaturan Situs
                </a>
                <a href="{{ route('admin.cms.postingan.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.postingan.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    Postingan Berita
                </a>
                <a href="{{ route('admin.cms.program.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.program.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Program Pendidikan
                </a>
                <a href="{{ route('admin.cms.faq.index') }}" class="sidebar-item {{ request()->routeIs('admin.cms.faq.*') ? 'aktif' : '' }}">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M12 18h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    FAQ Pertanyaan
                </a>
            </nav>
        </aside>

        {{-- Konten Utama --}}
        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Pengaturan CMS Situs</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Lihat Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                @if(session('sukses'))
                    <div class="notifikasi notifikasi-sukses" style="margin-bottom:1.5rem;">
                        <span>✓</span>
                        <p style="font-size:0.875rem;">{{ session('sukses') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.cms.pengaturan.update') }}">
                    @csrf

                    {{-- Informasi Lembaga & Kontak --}}
                    <div class="kartu-shell" style="margin-bottom:1.5rem;">
                        <div class="kartu-inti" style="padding:1.5rem;">
                            <h2 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1.25rem; display:flex; align-items:center; gap:0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:var(--text-navy);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5M4.5 21V10.5"/></svg>
                                Informasi Lembaga & Kontak WA Admin
                            </h2>

                            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:1.25rem;">
                                <div>
                                    <label class="label-form">Nama Lembaga</label>
                                    <input type="text" name="nama_lembaga" value="{{ setting('nama_lembaga') }}" class="input-form" required>
                                </div>

                                <div>
                                    <label class="label-form">Tagline</label>
                                    <input type="text" name="tagline_lembaga" value="{{ setting('tagline_lembaga') }}" class="input-form">
                                </div>

                                <div>
                                    <label class="label-form">Nomor WhatsApp Admin (Format 62xxx)</label>
                                    <input type="text" name="wa_admin_phone" value="{{ setting('wa_admin_phone') }}" class="input-form" required>
                                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Digunakan untuk menerima pesan dari widget kontak publik.</p>
                                </div>

                                <div>
                                    <label class="label-form">Email Resmi</label>
                                    <input type="email" name="email_lembaga" value="{{ setting('email_lembaga') }}" class="input-form">
                                </div>

                                <div>
                                    <label class="label-form">Nomor Telepon</label>
                                    <input type="text" name="telepon_lembaga" value="{{ setting('telepon_lembaga') }}" class="input-form">
                                </div>

                                <div>
                                    <label class="label-form">Jam Operasional</label>
                                    <input type="text" name="jam_operasional" value="{{ setting('jam_operasional') }}" class="input-form">
                                </div>
                            </div>

                            <div style="margin-top:1.25rem;">
                                <label class="label-form">Alamat Lengkap</label>
                                <textarea name="alamat_lembaga" class="input-form" rows="2">{{ setting('alamat_lembaga') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Hero Section --}}
                    <div class="kartu-shell" style="margin-bottom:1.5rem;">
                        <div class="kartu-inti" style="padding:1.5rem;">
                            <h2 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1.25rem; display:flex; align-items:center; gap:0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:var(--text-navy);"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.58-5.84a14.927 14.927 0 015.84 2.58m-5.84-2.58a6 6 0 00-5.84-5.84v4.8"/></svg>
                                Hero Section Halaman Depan
                            </h2>

                            <div style="margin-bottom:1.25rem;">
                                <label class="label-form">Judul Utama Hero</label>
                                <input type="text" name="hero_judul" value="{{ setting('hero_judul') }}" class="input-form">
                            </div>

                            <div style="margin-bottom:1.25rem;">
                                <label class="label-form">Sub-Judul Deskripsi Hero</label>
                                <textarea name="hero_subjudul" class="input-form" rows="3">{{ setting('hero_subjudul') }}</textarea>
                            </div>

                            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:1.25rem;">
                                <div>
                                    <label class="label-form">Teks Tombol CTA Utama</label>
                                    <input type="text" name="hero_teks_cta" value="{{ setting('hero_teks_cta') }}" class="input-form">
                                </div>
                                <div>
                                    <label class="label-form">Teks Tombol CTA Sekunder</label>
                                    <input type="text" name="hero_teks_cta2" value="{{ setting('hero_teks_cta2') }}" class="input-form">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Media Sosial --}}
                    <div class="kartu-shell" style="margin-bottom:2rem;">
                        <div class="kartu-inti" style="padding:1.5rem;">
                            <h2 style="font-size:1.125rem; font-weight:700; color:var(--text-primary); margin-bottom:1.25rem; display:flex; align-items:center; gap:0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:var(--text-navy);"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18zM3.6 9h16.8M3.6 15h16.8"/></svg>
                                Tautan Media Sosial
                            </h2>

                            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:1.25rem;">
                                <div>
                                    <label class="label-form">URL Instagram</label>
                                    <input type="url" name="sosmed_instagram" value="{{ setting('sosmed_instagram') }}" class="input-form" placeholder="https://instagram.com/...">
                                </div>

                                <div>
                                    <label class="label-form">URL Facebook</label>
                                    <input type="url" name="sosmed_facebook" value="{{ setting('sosmed_facebook') }}" class="input-form" placeholder="https://facebook.com/...">
                                </div>

                                <div>
                                    <label class="label-form">URL YouTube</label>
                                    <input type="url" name="sosmed_youtube" value="{{ setting('sosmed_youtube') }}" class="input-form" placeholder="https://youtube.com/...">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="text-align:right;">
                        <button type="submit" class="btn btn-primer btn-lg">
                            Simpan Perubahan Pengaturan
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</body>
</html>
