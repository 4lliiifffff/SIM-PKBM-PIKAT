<nav class="nav-publik" role="navigation" aria-label="Navigasi Utama">
    {{-- Brand / Logo --}}
    <a href="{{ route('beranda') }}" class="nav-logo" aria-label="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
        <img src="{{ asset('storage/PKBM Pintar Berbakat.jpg.jpeg') }}"
             alt="Logo {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}"
             class="h-10 w-auto object-contain">
        <span class="hidden sm:block">{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</span>
    </a>

    {{-- Desktop Navigation Links --}}
    <ul class="nav-links" role="list">
        <li><a href="{{ route('beranda') }}"            class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a></li>
        <!-- <li><a href="{{ route('beranda') }}#visi-misi"  class="nav-link">Visi & Misi</a></li> -->
        <li><a href="{{ route('program.index') }}"      class="nav-link {{ request()->routeIs('program.*') ? 'aktif' : '' }}">Program</a></li>
        <li><a href="{{ route('berita.index') }}"       class="nav-link {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">Berita</a></li>
        <li><a href="{{ route('kontak') }}"             class="nav-link {{ request()->routeIs('kontak') ? 'aktif' : '' }}">Kontak</a></li>
        <li><a href="{{ route('pmb.daftar') }}"         class="nav-link {{ request()->routeIs('pmb.daftar') ? 'aktif' : '' }}">Daftar PMB</a></li>
    </ul>


    {{-- Desktop CTA --}}
    <div class="hidden md:flex items-center gap-2">
        <a href="{{ route('auth.masuk') }}" class="btn btn-kaca btn-sm">Masuk Portal</a>
        <a href="{{ route('pmb.daftar') }}" class="btn btn-primer btn-sm" id="nav-cta-wa">
            Daftar Online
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
