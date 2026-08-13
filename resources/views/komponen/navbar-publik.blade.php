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
        <li><a href="{{ route('beranda') }}"       class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a></li>
        <li><a href="{{ route('program.index') }}" class="nav-link {{ request()->routeIs('program.*') ? 'aktif' : '' }}">Program</a></li>
        <li><a href="{{ route('berita.index') }}"  class="nav-link {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">Berita</a></li>
        <li><a href="{{ route('kontak') }}"        class="nav-link {{ request()->routeIs('kontak') ? 'aktif' : '' }}">Kontak</a></li>
        <li><a href="{{ route('pmb.daftar') }}"    class="nav-link {{ request()->routeIs('pmb.daftar') ? 'aktif' : '' }}">Daftar PMB</a></li>
    </ul>

    {{-- Search Icon Button --}}
    <button type="button" @click="$dispatch('buka-modal-pencarian')"
            class="nav-search-btn p-2 rounded-lg transition-colors focus:outline-none outline-none text-slate-600 hover:bg-slate-100 flex items-center justify-center cursor-pointer ml-auto mr-2 md:mr-0"
            aria-label="Cari Konten">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
    </button>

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
