<nav class="nav-publik" role="navigation" aria-label="Navigasi Utama">
    {{-- Brand / Logo --}}
    <div class="flex-1 flex items-center justify-start min-w-0">
        <a href="{{ route('beranda') }}" class="nav-logo" aria-label="{{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}">
            <div class="nav-logo-img-wrapper shrink-0">
                <img src="{{ logo_situs() }}"
                     alt="Logo {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}"
                     class="h-9 w-auto object-contain rounded-md shadow-xs">
            </div>
            <span class="nav-logo-text hidden sm:inline-block font-bold tracking-tight text-sm md:text-base truncate">
                {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
            </span>
        </a>
    </div>

    {{-- Desktop Navigation Links --}}
    <ul class="hidden lg:flex nav-links shrink-0" role="list">
        <li><a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a></li>
        <li><a href="{{ route('program.index') }}" class="nav-link {{ request()->routeIs('program.*') ? 'aktif' : '' }}">Program</a></li>
        <li><a href="{{ route('berita.index') }}" class="nav-link {{ request()->routeIs('berita.*') ? 'aktif' : '' }}">Berita</a></li>
        <li><a href="{{ route('galeri.index') }}" class="nav-link {{ request()->routeIs('galeri.*') ? 'aktif' : '' }}">Galeri</a></li>
        <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'aktif' : '' }}">Kontak</a></li>
        <li><a href="{{ route('pmb.daftar') }}" class="nav-link {{ request()->routeIs('pmb.daftar') ? 'aktif' : '' }}">Daftar PMB</a></li>
    </ul>

    {{-- Desktop CTA / User Dropdown --}}
    <div class="hidden lg:flex flex-1 items-center justify-end gap-2.5 min-w-0">
        @guest
            <a href="{{ route('auth.masuk') }}" class="nav-btn-portal">
                <x-komponen.ikon nama="logout" kelas="w-4 h-4 rotate-180" />
                Portal
            </a>
        @endguest

        @auth
            @php
                $pengguna = auth()->user();
                $dashboardRoute = match (true) {
                    $pengguna->isAdmin()         => route('admin.dashboard'),
                    $pengguna->isKepalaSekolah() => route('kepala_sekolah.dashboard'),
                    $pengguna->isTutor()         => route('tutor.dashboard'),
                    $pengguna->isMurid()         => route('murid.dashboard'),
                    $pengguna->isOrangTua()      => route('orangtua.dashboard'),
                    $pengguna->isAsesor()        => route('asesor.dashboard'),
                    default                      => route('beranda'),
                };
            @endphp
            <div class="nav-user-dropdown" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" class="nav-user-trigger" aria-expanded="false" aria-haspopup="true" :aria-expanded="open.toString()">
                    <img src="{{ $pengguna->foto_url }}" alt="Foto {{ $pengguna->nama }}" class="nav-user-avatar">
                    <span class="text-xs font-bold leading-tight whitespace-nowrap">{{ $pengguna->nama }}</span>
                    <x-komponen.ikon nama="chevron-down" kelas="w-3.5 h-3.5 transition-transform duration-200" />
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
                     class="nav-user-menu max-w-[calc(100vw-1.5rem)]">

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
                            <x-komponen.ikon nama="home" kelas="w-4 h-4 text-blue-600 shrink-0" />
                            <span>Ke Dashboard {{ $pengguna->label_peran }}</span>
                        </a>

                        @if($pengguna->isAdmin())
                            <a href="{{ route('admin.buku_induk.index') }}" class="nav-user-item">
                                <x-komponen.ikon nama="book" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Buku Induk Register</span>
                            </a>
                            <a href="{{ route('admin.cms.pengaturan.index') }}" class="nav-user-item">
                                <x-komponen.ikon nama="cog" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Pengaturan CMS</span>
                            </a>
                        @elseif($pengguna->isKepalaSekolah())
                            <a href="{{ route('kepala_sekolah.akademik') }}" class="nav-user-item">
                                <x-komponen.ikon nama="academic" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Akademik & Rombel</span>
                            </a>
                            <a href="{{ route('kepala_sekolah.akreditasi') }}" class="nav-user-item">
                                <x-komponen.ikon nama="badge-check" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Kesiapan 8 Standar</span>
                            </a>
                        @elseif($pengguna->isTutor())
                            <a href="{{ route('tutor.nilai') }}" class="nav-user-item">
                                <x-komponen.ikon nama="check-circle" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Penilaian Murid</span>
                            </a>
                        @elseif($pengguna->isMurid())
                            <a href="{{ route('murid.raport') }}" class="nav-user-item">
                                <x-komponen.ikon nama="document" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>e-Rapor Saya</span>
                            </a>
                            <a href="{{ route('murid.kartu') }}" class="nav-user-item">
                                <x-komponen.ikon nama="card" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Kartu Pelajar</span>
                            </a>
                        @elseif($pengguna->isOrangTua())
                            <a href="{{ route('orangtua.perkembangan') }}" class="nav-user-item">
                                <x-komponen.ikon nama="chart" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Perkembangan Anak</span>
                            </a>
                        @elseif($pengguna->isAsesor())
                            <a href="{{ route('asesor.butir') }}" class="nav-user-item">
                                <x-komponen.ikon nama="clipboard-check" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Matriks 72 Butir</span>
                            </a>
                            <a href="{{ route('asesor.cetak_audit') }}" target="_blank" class="nav-user-item">
                                <x-komponen.ikon nama="printer" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>Cetak Audit A4</span>
                            </a>
                        @endif

                        @php
                            $profilRoute = match (true) {
                                $pengguna->isAdmin()         => route('admin.profil.index'),
                                $pengguna->isKepalaSekolah() => route('kepala_sekolah.profil.index'),
                                $pengguna->isTutor()         => route('tutor.profil.index'),
                                $pengguna->isMurid()         => route('murid.profil.index'),
                                $pengguna->isOrangTua()      => route('orangtua.profil.index'),
                                $pengguna->isAsesor()        => route('asesor.profil'),
                                default                      => null,
                            };
                        @endphp

                        @if($profilRoute)
                            <a href="{{ $profilRoute }}" class="nav-user-item">
                                <x-komponen.ikon nama="user" kelas="w-4 h-4 text-slate-500 shrink-0" />
                                <span>{{ $pengguna->isAsesor() ? 'Info Akun (Read-Only)' : 'Edit Profil Saya' }}</span>
                            </a>
                        @endif
                    </div>

                    <div class="h-px bg-slate-100 my-1"></div>

                    {{-- Logout Action --}}
                    <form method="POST" action="{{ route('auth.keluar') }}">
                        @csrf
                        <button type="submit" class="nav-user-item nav-user-item-danger">
                            <x-komponen.ikon nama="logout" kelas="w-4 h-4 shrink-0" />
                            <span>Keluar dari Portal</span>
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </div>

    {{-- Mobile Controls (Avatar Quick Jump & Hamburger) --}}
    <div class="flex items-center justify-end gap-2 lg:hidden">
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

