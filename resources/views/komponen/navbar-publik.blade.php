<nav class="nav-publik" role="navigation" aria-label="Navigasi Utama">
    {{-- Brand / Logo --}}
    <a href="{{ route('beranda') }}" class="nav-logo" aria-label="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
        <div class="nav-logo-img-wrapper">
            <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}"
                 alt="Logo {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}"
                 class="h-9 w-auto object-contain rounded-md shadow-xs">
        </div>
        <span class="nav-logo-text hidden sm:inline-block font-bold tracking-tight text-sm md:text-base">
            {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
        </span>
    </a>

    {{-- Desktop Navigation Links --}}
    <ul class="nav-links" role="list">
        <li><a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a></li>
        <li><a href="{{ route('program.index') }}" class="nav-link {{ request()->routeIs('program.*') ? 'aktif' : '' }}">Program</a></li>
        <li><a href="{{ route('berita.index') }}" class="nav-link {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">Berita</a></li>
        <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'aktif' : '' }}">Kontak</a></li>
        <li><a href="{{ route('pmb.daftar') }}" class="nav-link {{ request()->routeIs('pmb.daftar') ? 'aktif' : '' }}">Daftar PMB</a></li>
    </ul>

    {{-- Desktop CTA --}}
    <div class="hidden md:flex items-center gap-2.5">
        <a href="{{ route('auth.masuk') }}" class="nav-btn-portal">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25" />
            </svg>
            Portal
        </a>
        <a href="{{ route('pmb.daftar') }}" class="nav-btn-cta" id="nav-cta-wa">
            Daftar Online
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" class="transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
            </svg>
        </a>
    </div>

    {{-- Mobile Hamburger --}}
    <button
        id="nav-hamburger"
        class="nav-hamburger md:hidden"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="nav-overlay-mobile"
    >
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
    </button>
</nav>

