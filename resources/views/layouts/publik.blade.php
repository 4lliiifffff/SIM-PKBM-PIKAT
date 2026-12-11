<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    <title>@yield('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat')) | SIMPIKAT</title>
    <meta name="description" content="@yield('deskripsi', setting('deskripsi_singkat', 'Pusat Kegiatan Belajar Masyarakat Pintar Berbakat, Pendidikan Kesetaraan Resmi Paket A, Paket B, dan Paket C.'))">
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

    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')

    {{-- Preconnect Font CDNs (Optimasi DNS & TLS Handshake) --}}
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Vite Assets (CSS + JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Additional Head --}}
    @stack('head')
</head>
<body class="bg-mesh antialiased {{ request()->routeIs('beranda') ? 'halaman-beranda' : '' }}">
    {{-- Preloader Premium PKBM Pikat --}}
    @include('komponen.preloader', ['subtitle' => 'Sistem Informasi Manajemen'])

    {{-- ===== FLOATING NAVBAR ===== --}}
    @include('komponen.publik.navbar')

    {{-- ===== MOBILE NAV OVERLAY ===== --}}
    <div id="nav-overlay-mobile" class="nav-overlay-mobile" role="dialog" aria-modal="true" aria-label="Menu Navigasi Mobile">
        <div class="nav-overlay-inner">
            
            {{-- USER / PORTAL HEADER CARD --}}
            @guest
                <a href="{{ route('auth.masuk') }}" class="nav-link-overlay nav-link-overlay-portal mb-1">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0">
                            <x-komponen.ikon nama="login" kelas="w-4 h-4" />
                        </div>
                        <span class="font-bold">Masuk Portal Sistem</span>
                    </div>
                    <span class="nav-link-overlay-arrow"><x-komponen.ikon nama="panah-kanan" kelas="w-3.5 h-3.5 inline-block" /></span>
                </a>
            @endguest

            @auth
                @php
                    $penggunaMobile = auth()->user();
                    $dashboardUrlMobile = match (true) {
                        $penggunaMobile->isAdmin()         => route('admin.dashboard'),
                        $penggunaMobile->isKepalaSekolah() => route('kepala_sekolah.dashboard'),
                        $penggunaMobile->isTutor()         => route('tutor.dashboard'),
                        $penggunaMobile->isMurid()         => route('murid.dashboard'),
                        $penggunaMobile->isOrangTua()      => route('orangtua.dashboard'),
                        $penggunaMobile->isAsesor()        => route('asesor.dashboard'),
                        default                            => route('beranda'),
                    };

                    $profilRouteMobile = match (true) {
                        $penggunaMobile->isAdmin()         => route('admin.profil.index'),
                        $penggunaMobile->isKepalaSekolah() => route('kepala_sekolah.profil.index'),
                        $penggunaMobile->isTutor()         => route('tutor.profil.index'),
                        $penggunaMobile->isMurid()         => route('murid.profil.index'),
                        $penggunaMobile->isOrangTua()      => route('orangtua.profil.index'),
                        $penggunaMobile->isAsesor()        => route('asesor.profil'),
                        default                            => null,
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
                            <x-komponen.ikon nama="home" kelas="w-3.5 h-3.5 shrink-0" />
                            <span>Dashboard</span>
                        </a>

                        @if($profilRouteMobile)
                            <a href="{{ $profilRouteMobile }}" class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition-all">
                                <x-komponen.ikon nama="user" kelas="w-3.5 h-3.5 shrink-0 text-slate-300" />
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
                            <x-komponen.ikon nama="logout" kelas="w-3.5 h-3.5 shrink-0" />
                            <span>Keluar dari Portal</span>
                        </button>
                    </form>
                </div>
            @endauth

            {{-- NAV LINKS WITH ICONS --}}
            <div class="flex flex-col gap-1.5">
                <a href="{{ route('beranda') }}" class="nav-link-overlay {{ request()->routeIs('beranda') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <x-komponen.ikon nama="home" kelas="w-4 h-4 shrink-0 opacity-70" />
                        <span>Beranda</span>
                    </div>
                    <span class="nav-link-overlay-arrow"><x-komponen.ikon nama="panah-kanan" kelas="w-3.5 h-3.5 inline-block" /></span>
                </a>

                <a href="{{ route('program.index') }}" class="nav-link-overlay {{ request()->routeIs('program.*') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <x-komponen.ikon nama="academic" kelas="w-4 h-4 shrink-0 opacity-70" />
                        <span>Program Pendidikan</span>
                    </div>
                    <span class="nav-link-overlay-arrow"><x-komponen.ikon nama="panah-kanan" kelas="w-3.5 h-3.5 inline-block" /></span>
                </a>

                <a href="{{ route('berita.index') }}" class="nav-link-overlay {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <x-komponen.ikon nama="newspaper" kelas="w-4 h-4 shrink-0 opacity-70" />
                        <span>Berita & Informasi</span>
                    </div>
                    <span class="nav-link-overlay-arrow"><x-komponen.ikon nama="panah-kanan" kelas="w-3.5 h-3.5 inline-block" /></span>
                </a>

                <a href="{{ route('galeri.index') }}" class="nav-link-overlay {{ request()->routeIs('galeri.*') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <x-komponen.ikon nama="photo" kelas="w-4 h-4 shrink-0 opacity-70" />
                        <span>Galeri Foto</span>
                    </div>
                    <span class="nav-link-overlay-arrow"><x-komponen.ikon nama="panah-kanan" kelas="w-3.5 h-3.5 inline-block" /></span>
                </a>

                <a href="{{ route('kontak') }}" class="nav-link-overlay {{ request()->routeIs('kontak') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <x-komponen.ikon nama="mail" kelas="w-4 h-4 shrink-0 opacity-70" />
                        <span>Hubungi Kami</span>
                    </div>
                    <span class="nav-link-overlay-arrow"><x-komponen.ikon nama="panah-kanan" kelas="w-3.5 h-3.5 inline-block" /></span>
                </a>

                <a href="{{ route('pmb.daftar') }}" class="nav-link-overlay {{ request()->routeIs('pmb.daftar') ? 'aktif' : '' }}">
                    <div class="flex items-center gap-3">
                        <x-komponen.ikon nama="edit" kelas="w-4 h-4 shrink-0 opacity-70" />
                        <span>Daftar PMB Online</span>
                    </div>
                    <span class="nav-link-overlay-arrow"><x-komponen.ikon nama="panah-kanan" kelas="w-3.5 h-3.5 inline-block" /></span>
                </a>
            </div>

        </div>
    </div>

    {{-- ===== HALAMAN UTAMA ===== --}}
    <main id="main-content" role="main" style="padding-top: var(--navbar-h);">
        {{-- Pop-up Notifikasi Floating Terpadu --}}
        @include('komponen.ui.notifikasi-alert')

        @yield('konten')
    </main>

    {{-- ===== FOOTER ===== --}}
    @include('komponen.publik.footer')

    {{-- ===== MODAL DIALOGS (Fixed Overlays) ===== --}}
    @include('publik.partials._modal_pencarian')
    <x-komponen.ui.modal-konfirmasi id="global-konfirmasi" />

    {{-- ===== FLOATING ACTION BUTTONS ===== --}}
    <div class="floating-actions">
        <button id="back-to-top" class="back-to-top" aria-label="Kembali ke atas">
            <x-komponen.ikon nama="chevron-up" kelas="w-4 h-4 inline-block" strokeWidth="2.5" />
        </button>

        @php
            $waPhoneFloat   = setting('wa_admin_phone', '6281234567890');
            $waPesanFloat   = urlencode(setting('wa_message_template', 'Halo Admin PKBM Pintar Berbakat, saya ingin berkonsultasi mengenai program pendidikan kesetaraan.'));
        @endphp
        @if($waPhoneFloat)
            <a href="https://api.whatsapp.com/send?phone={{ $waPhoneFloat }}&text={{ $waPesanFloat }}"
               target="_blank" rel="noopener noreferrer"
               class="whatsapp-float" aria-label="Konsultasi via WhatsApp">
                <x-komponen.ikon nama="whatsapp" kelas="w-7 h-7" />
            </a>
        @endif
    </div>

    {{-- ===== SCRIPTS ===== --}}
    @stack('scripts')

</body>
</html>
