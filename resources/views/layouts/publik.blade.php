<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    <title>@yield('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat')) — SIMPIKAT</title>
    <meta name="description" content="@yield('deskripsi', setting('deskripsi_singkat', 'Pusat Kegiatan Belajar Masyarakat Pintar Berbakat — Pendidikan kesetaraan Paket A, B, C, dan Kursus Vokasi.'))">
    <meta name="keywords" content="PKBM, Paket A, Paket B, Paket C, kesetaraan, pendidikan non-formal, ijazah kesetaraan">
    <meta name="author" content="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat'))">
    <meta property="og:description" content="@yield('deskripsi', setting('deskripsi_singkat'))">
    <meta property="og:image" content="{{ asset('storage/' . setting('hero_gambar', 'images/og-image.webp')) }}">
    <meta property="og:site_name" content="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
    <meta property="og:locale" content="id_ID">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ favicon_situs() }}">

    {{-- Vite Assets (CSS + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Additional Head --}}
    @stack('head')
</head>
<body class="bg-mesh antialiased {{ request()->routeIs('beranda') ? 'halaman-beranda' : '' }}">
    {{-- Preloader Premium PKBM Pikat --}}
    @include('komponen.preloader', ['subtitle' => 'Sistem Informasi Manajemen'])

    {{-- ===== FLOATING NAVBAR ===== --}}
    @include('komponen.navbar-publik')

    {{-- ===== MOBILE NAV OVERLAY ===== --}}
    <div id="nav-overlay-mobile" class="nav-overlay-mobile" role="dialog" aria-modal="true" aria-label="Menu Navigasi Mobile">
        <div class="nav-overlay-inner">
            
            {{-- USER / PORTAL HEADER CARD --}}
            @guest
                <a href="{{ route('auth.masuk') }}" class="nav-link-overlay nav-link-overlay-portal mb-1">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25" />
                            </svg>
                        </div>
                        <span class="font-bold">Masuk Portal Sistem</span>
                    </div>
                    <span class="nav-link-overlay-arrow">→</span>
                </a>
            @endguest

            @auth
                @php
                    $penggunaMobile = auth()->user();
                    $dashboardUrlMobile = match (true) {
                        $penggunaMobile->isAdmin()       => route('admin.dashboard'),
                        $penggunaMobile->isTutor()       => route('tutor.dashboard'),
                        $penggunaMobile->isPesertaDidik()=> route('siswa.dashboard'),
                        $penggunaMobile->isOrangTua()    => route('orangtua.dashboard'),
                        $penggunaMobile->isAsesor()      => route('asesor.dashboard'),
                        default                          => route('beranda'),
                    };

                    $profilRouteMobile = match (true) {
                        $penggunaMobile->isTutor()       => route('tutor.profil.index'),
                        $penggunaMobile->isPesertaDidik()=> route('siswa.profil.index'),
                        $penggunaMobile->isOrangTua()    => route('orangtua.profil.index'),
                        $penggunaMobile->isAdmin()       => route('admin.profil.index'),
                        default                          => null,
                    };
                @endphp
                <div class="mb-2 p-4 rounded-2xl bg-slate-900 border border-slate-700 shadow-xl text-white flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $penggunaMobile->foto_url }}" alt="{{ $penggunaMobile->nama }}" class="h-11 w-11 rounded-xl object-cover ring-2 ring-blue-500/50 shadow-sm shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-white leading-snug break-words">{{ $penggunaMobile->nama }}</p>
                            <p class="text-[11px] text-slate-300 truncate leading-tight mt-0.5">{{ $penggunaMobile->email ?? $penggunaMobile->nama_pengguna }}</p>
                            <span class="inline-flex items-center mt-1 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-blue-900 text-blue-200 border border-blue-700">
                                {{ $penggunaMobile->label_peran }}
                            </span>
                        </div>
                    </div>

                    <div class="h-px bg-slate-800 my-0.5"></div>

                    {{-- Quick Action Buttons Grid --}}
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ $dashboardUrlMobile }}" class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md transition-all">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        @if($profilRouteMobile)
                            <a href="{{ $profilRouteMobile }}" class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition-all">
                                <svg class="w-3.5 h-3.5 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Profil Saya</span>
                            </a>
                        @else
                            <a href="{{ route('beranda') }}" class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition-all">
                                <span>Beranda</span>
                            </a>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('auth.keluar') }}" class="mt-0.5">
                        @csrf
                        <button type="submit" class="flex items-center justify-center gap-2 w-full px-3.5 py-2 rounded-xl bg-red-950 hover:bg-red-900 text-red-200 font-semibold text-xs transition-colors border border-red-800">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar dari Portal</span>
                        </button>
                    </form>
                </div>
            @endauth

            {{-- NAV LINKS WITH ICONS --}}
            <div class="flex flex-col gap-1.5">
                <a href="{{ route('beranda') }}" class="nav-link-overlay {{ request()->routeIs('beranda') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Beranda</span>
                    </div>
                    <span class="nav-link-overlay-arrow">→</span>
                </a>

                <a href="{{ route('program.index') }}" class="nav-link-overlay {{ request()->routeIs('program.*') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                        <span>Program Pendidikan</span>
                    </div>
                    <span class="nav-link-overlay-arrow">→</span>
                </a>

                <a href="{{ route('berita.index') }}" class="nav-link-overlay {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"/>
                        </svg>
                        <span>Berita & Informasi</span>
                    </div>
                    <span class="nav-link-overlay-arrow">→</span>
                </a>

                <a href="{{ route('galeri.index') }}" class="nav-link-overlay {{ request()->routeIs('galeri.*') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Galeri Foto</span>
                    </div>
                    <span class="nav-link-overlay-arrow">→</span>
                </a>

                <a href="{{ route('kontak') }}" class="nav-link-overlay {{ request()->routeIs('kontak') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Hubungi Kami</span>
                    </div>
                    <span class="nav-link-overlay-arrow">→</span>
                </a>

                <a href="{{ route('pmb.daftar') }}" class="nav-link-overlay {{ request()->routeIs('pmb.daftar') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 012.828 0L20 4.586a2 2 0 010 2.828l-8.586 8.586A2 2 0 019 16.5V14h2.5a2 2 0 011.414.586l6.586-6.586z"/>
                        </svg>
                        <span>Daftar PMB Online</span>
                    </div>
                    <span class="nav-link-overlay-arrow">→</span>
                </a>
            </div>

        </div>
    </div>

    {{-- ===== HALAMAN UTAMA ===== --}}
    <main id="main-content" role="main" @unless(request()->routeIs('beranda')) style="padding-top: var(--navbar-h);" @endunless>
        @if (session('sukses'))
            <div class="fixed top-24 right-4 z-[999] max-w-sm w-full" data-notifikasi-auto>
                <div class="notifikasi notifikasi-sukses shadow-elevated">
                    <span>✓</span>
                    <p>{{ session('sukses') }}</p>
                    <button data-tutup-notifikasi class="ml-auto opacity-60 hover:opacity-100 transition-opacity" aria-label="Tutup">✕</button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="fixed top-24 right-4 z-[999] max-w-sm w-full" data-notifikasi-auto>
                <div class="notifikasi notifikasi-error shadow-elevated">
                    <span>✕</span>
                    <p>{{ session('error') }}</p>
                    <button data-tutup-notifikasi class="ml-auto opacity-60 hover:opacity-100 transition-opacity" aria-label="Tutup">✕</button>
                </div>
            </div>
        @endif

        @yield('konten')
    </main>

    {{-- ===== FOOTER ===== --}}
    @include('komponen.footer-publik')

    {{-- ===== FLOATING ACTION BUTTONS ===== --}}
    <div class="floating-actions">
        <button id="back-to-top" class="back-to-top" aria-label="Kembali ke atas">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>

        @php
            $waPhoneFloat   = setting('wa_admin_phone', '6281234567890');
            $waPesanFloat   = urlencode(setting('wa_message_template', 'Halo, saya ingin bertanya tentang pendaftaran PKBM.'));
        @endphp
        @if($waPhoneFloat)
            <a href="https://api.whatsapp.com/send?phone={{ $waPhoneFloat }}&text={{ $waPesanFloat }}"
               target="_blank" rel="noopener noreferrer"
               class="whatsapp-float" aria-label="Chat WhatsApp Admin">
                <svg width="22" height="22" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                </svg>
                <span class="whatsapp-float-label">Bantuan WA</span>
            </a>
        @endif
    </div>

    {{-- ===== SCRIPTS ===== --}}
    @stack('scripts')

</body>
</html>
