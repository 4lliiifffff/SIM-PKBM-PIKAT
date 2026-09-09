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
        @guest
            <a href="{{ route('auth.masuk') }}" class="nav-btn-portal">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25" />
                </svg>
                Portal
            </a>
        @endguest

        @auth
            @php
                $pengguna = auth()->user();
                $dashboardRoute = match (true) {
                    $pengguna->isAdmin()       => route('admin.dashboard'),
                    $pengguna->isTutor()       => route('tutor.dashboard'),
                    $pengguna->isPesertaDidik()=> route('siswa.dashboard'),
                    $pengguna->isOrangTua()    => route('orangtua.dashboard'),
                    $pengguna->isAsesor()      => route('asesor.dashboard'),
                    default                    => route('beranda'),
                };
            @endphp
            <div class="nav-user-dropdown" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" class="nav-user-trigger" aria-expanded="false" aria-haspopup="true" :aria-expanded="open.toString()">
                    <img src="{{ $pengguna->foto_url }}" alt="Foto {{ $pengguna->nama }}" class="nav-user-avatar">
                    <span class="text-xs font-bold leading-tight whitespace-nowrap">{{ $pengguna->nama }}</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                {{-- Floating Dropdown Card --}}
                <div x-show="open"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                     class="nav-user-menu">

                    {{-- User Profile Info Header --}}
                    <div class="nav-user-header">
                        <img src="{{ $pengguna->foto_url }}" alt="{{ $pengguna->nama }}" class="w-10 h-10 rounded-xl object-cover ring-2 ring-blue-500/20 shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-900 leading-snug break-words">{{ $pengguna->nama }}</p>
                            <p class="text-[11px] text-slate-500 leading-snug break-all">{{ $pengguna->email ?? $pengguna->nama_pengguna }}</p>
                            <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80">
                                {{ $pengguna->label_peran }}
                            </span>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100 my-1"></div>

                    {{-- Dynamic Action Links Based on Role --}}
                    <div class="py-0.5 space-y-0.5">
                        <a href="{{ $dashboardRoute }}" class="nav-user-item text-blue-700 hover:bg-blue-50 font-bold">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Ke Dashboard {{ $pengguna->label_peran }}</span>
                        </a>

                        @if($pengguna->isAdmin())
                            <a href="{{ route('admin.buku_induk.index') }}" class="nav-user-item">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span>Buku Induk Register</span>
                            </a>
                            <a href="{{ route('admin.cms.pengaturan.index') }}" class="nav-user-item">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                </svg>
                                <span>Pengaturan CMS</span>
                            </a>
                        @elseif($pengguna->isTutor())
                            <a href="{{ route('tutor.nilai') }}" class="nav-user-item">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                                <span>Penilaian Siswa</span>
                            </a>
                        @elseif($pengguna->isPesertaDidik())
                            <a href="{{ route('siswa.raport') }}" class="nav-user-item">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>e-Raport Saya</span>
                            </a>
                            <a href="{{ route('siswa.kartu') }}" class="nav-user-item">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/>
                                </svg>
                                <span>Kartu Pelajar</span>
                            </a>
                        @elseif($pengguna->isOrangTua())
                            <a href="{{ route('orangtua.perkembangan') }}" class="nav-user-item">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span>Perkembangan Anak</span>
                            </a>
                        @endif

                        @php
                            $profilRoute = match (true) {
                                $pengguna->isTutor()       => route('tutor.profil.index'),
                                $pengguna->isPesertaDidik()=> route('siswa.profil.index'),
                                $pengguna->isOrangTua()    => route('orangtua.profil.index'),
                                $pengguna->isAdmin()       => route('admin.profil.index'),
                                default                    => null,
                            };
                        @endphp

                        @if($profilRoute)
                            <a href="{{ $profilRoute }}" class="nav-user-item">
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Edit Profil Saya</span>
                            </a>
                        @endif
                    </div>

                    <div class="h-px bg-slate-100 my-1"></div>

                    {{-- Logout Action --}}
                    <form method="POST" action="{{ route('auth.keluar') }}">
                        @csrf
                        <button type="submit" class="nav-user-item nav-user-item-danger">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar dari Portal</span>
                        </button>
                    </form>
                </div>
            </div>
        @endauth

        <a href="{{ route('pmb.daftar') }}" class="nav-btn-cta" id="nav-cta-wa">
            Daftar Online
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" class="transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
            </svg>
        </a>
    </div>

    {{-- Mobile Controls (Avatar Quick Jump & Hamburger) --}}
    <div class="flex items-center gap-2 md:hidden">
        @auth
            <a href="{{ $dashboardRoute }}" class="h-9 w-9 rounded-xl overflow-hidden border border-slate-200/90 shadow-xs flex items-center justify-center shrink-0 ring-2 ring-blue-500/20 active:scale-95 transition-all" aria-label="Ke Dashboard {{ $pengguna->label_peran }}">
                <img src="{{ $pengguna->foto_url }}" alt="{{ $pengguna->nama }}" class="h-full w-full object-cover">
            </a>
        @endauth
        <button
            id="nav-hamburger"
            class="nav-hamburger"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="nav-overlay-mobile"
        >
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
        </button>
    </div>
</nav>

