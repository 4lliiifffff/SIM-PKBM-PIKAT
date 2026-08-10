<nav class="nav-publik" role="navigation" aria-label="Navigasi Utama">
    {{-- Brand / Logo --}}
    <a href="{{ route('beranda') }}" class="nav-logo" aria-label="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
        @if(setting('logo_situs'))
            <img src="{{ asset('storage/' . setting('logo_situs')) }}"
                 alt="Logo {{ setting('nama_lembaga') }}"
                 class="h-8 w-auto object-contain">
        @else
            <span class="nav-logo-badge" aria-hidden="true">PB</span>
        @endif
        <span class="hidden sm:block">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</span>
    </a>

    {{-- Desktop Navigation Links --}}
    <ul class="nav-links" role="list">
        <li><a href="{{ route('beranda') }}"       class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a></li>
        <li><a href="{{ route('program.index') }}" class="nav-link {{ request()->routeIs('program.*') ? 'aktif' : '' }}">Program</a></li>
        <li><a href="{{ route('berita.index') }}"  class="nav-link {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">Berita</a></li>
        <li><a href="{{ route('kontak') }}"        class="nav-link {{ request()->routeIs('kontak') ? 'aktif' : '' }}">Kontak</a></li>
    </ul>

    {{-- Desktop CTA --}}
    <div class="hidden md:flex items-center gap-2">
        <a href="{{ route('auth.masuk') }}" class="btn btn-kaca btn-sm">Masuk</a>
        <a href="{{ route('kontak') }}" class="btn btn-primer btn-sm" id="nav-cta-wa">
            Konsultasi Gratis
            <span class="btn-icon-trail" aria-hidden="true">↗</span>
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
