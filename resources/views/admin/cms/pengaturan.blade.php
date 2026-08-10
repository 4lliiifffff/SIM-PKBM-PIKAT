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
        {{-- Sidebar Shared --}}
        @include('komponen.sidebar-admin')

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
