<header class="shrink-0 bg-surface-base border-b border-surface-border sticky top-0 z-40 transition-all duration-300">
    <div class="flex items-center justify-between px-4 sm:px-8 h-16">

        {{-- Sidebar Toggle (Mobile) --}}
        <div class="flex items-center gap-3 lg:hidden">
            <button @click="sidebarOpen = !sidebarOpen"
                class="w-10 h-10 flex items-center justify-center rounded-lg bg-transparent text-ink-900 hover:bg-surface-muted transition-all border border-surface-border">
                <x-komponen.ikon nama="menu" kelas="w-5 h-5" />
            </button>
        </div>

        {{-- Left Side: Breadcrumb & Search Trigger --}}
        <div class="hidden lg:flex items-center gap-6">
            @yield('breadcrumb')

            {{-- Spotlight Search Trigger Button (Admin, Kepala Sekolah, & Asesor Read-Only) --}}
            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isKepalaSekolah() || auth()->user()->isAsesor()))
                <button @click="$dispatch('buka-spotlight')"
                        type="button"
                        class="flex items-center gap-3 px-3 py-1.5 bg-surface-muted hover:bg-surface-border border border-surface-border rounded-lg text-muted-600 text-xs font-medium transition-all group">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4 text-muted-600 group-hover:text-ink-900 transition-colors" />
                    <span class="text-muted-600 group-hover:text-ink-900">
                        {{ auth()->user()->isAsesor() ? 'Cari bukti & dokumen akreditasi...' : 'Cari dokumen & data SIMPIKAT...' }}
                    </span>
                    <kbd class="px-1.5 py-0.5 bg-white border border-surface-border rounded text-[10px] font-mono text-muted-600 ml-2">Ctrl K</kbd>
                </button>
            @endif
        </div>

        {{-- Right Side --}}
        <div class="flex items-center gap-2 sm:gap-4">

            {{-- Mobile Quick Search Button (Admin, Kepala Sekolah, & Asesor Read-Only) --}}
            @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isKepalaSekolah() || auth()->user()->isAsesor()))
                <button @click="$dispatch('buka-spotlight')" type="button" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-lg text-muted-600 hover:bg-surface-muted border border-surface-border transition-all active:scale-95" title="Pencarian Dokumen & Data">
                    <x-komponen.ikon nama="search" kelas="w-5 h-5" />
                </button>
            @endif

            {{-- Badge Indikator Read-Only khusus Asesor --}}
            @if(auth()->check() && auth()->user()->isAsesor())
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-800 text-[11px] font-bold">
                    <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                    <span>Hanya Lihat (Read-Only)</span>
                </span>
            @endif

            {{-- Link ke Website --}}
            <a href="{{ route('beranda') }}" target="_blank"
                class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-transparent hover:bg-surface-muted border border-surface-border rounded-lg text-muted-600 hover:text-ink-900 transition-all duration-200 text-xs font-semibold">
                <x-komponen.ikon nama="external-link" kelas="w-4 h-4" />
                <span>Website Publik</span>
            </a>

            {{-- Notifikasi Sistem In-App (R10 - Disembunyikan bagi Asesor agar 100% bebas form mutasi POST) --}}
            @if(auth()->check() && !auth()->user()->isAsesor())
            @php
                $notifikasiBelumDibaca = collect();
                $jumlahNotifikasiBelumDibaca = 0;
                try {
                    if (auth()->check()) {
                        $currentUser = auth()->user();
                        $notifikasiBelumDibaca = $currentUser->notifications()->latest()->take(6)->get();
                        $jumlahNotifikasiBelumDibaca = $currentUser->unreadNotifications()->count();
                    }
                } catch (\Throwable) {
                    $notifikasiBelumDibaca = collect();
                }
            @endphp
            <div class="relative" x-data="{ openNotif: false }" @click.outside="openNotif = false" @keydown.escape.window="openNotif = false">
                <button @click="openNotif = !openNotif"
                    type="button"
                    title="Notifikasi Sistem"
                    aria-label="Notifikasi Sistem"
                    class="relative w-10 h-10 flex items-center justify-center rounded-lg bg-transparent text-muted-600 hover:text-ink-900 transition-all duration-200 border border-surface-border hover:bg-surface-muted active:scale-95">
                    <x-komponen.ikon nama="bell" kelas="w-5 h-5" />
                    @if($jumlahNotifikasiBelumDibaca > 0)
                        <span class="absolute -top-1 -right-1 h-4 min-w-[16px] px-1 bg-amber-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border border-surface-border">
                            {{ $jumlahNotifikasiBelumDibaca > 9 ? '9+' : $jumlahNotifikasiBelumDibaca }}
                        </span>
                    @endif
                </button>

                <div x-show="openNotif" x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                    class="fixed inset-x-3 top-[4.25rem] sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto z-[70] sm:mt-3 w-auto sm:w-96 max-w-[calc(100vw-1.5rem)] rounded-2xl sm:rounded-xl shadow-xl border border-surface-border bg-white overflow-hidden ring-1 ring-black/5">
                    <div class="px-4 py-3 border-b border-surface-border flex items-center justify-between gap-2 bg-surface-base">
                        <div class="min-w-0">
                            <h4 class="text-xs font-bold text-ink-900 truncate">Notifikasi Sistem</h4>
                            <p class="text-[10px] text-muted-500">{{ $jumlahNotifikasiBelumDibaca }} belum dibaca</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if($jumlahNotifikasiBelumDibaca > 0)
                                <form action="{{ route('notifikasi.baca_semua') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-bold text-navy-700 hover:text-navy-900 py-1 px-1.5 rounded">
                                        Tandai Semua Dibaca
                                    </button>
                                </form>
                            @endif
                            <button type="button" @click="openNotif = false" class="sm:hidden p-1 text-slate-400 hover:text-slate-700 rounded-lg" aria-label="Tutup notifikasi">
                                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    <div class="max-h-[65vh] sm:max-h-80 overflow-y-auto divide-y divide-surface-border overscroll-contain">
                        @forelse($notifikasiBelumDibaca as $notifItem)
                            <form action="{{ route('notifikasi.baca', $notifItem->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-3 hover:bg-surface-muted transition-colors flex items-start gap-3 {{ is_null($notifItem->read_at) ? 'bg-amber-50/40' : '' }}">
                                    <span class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 {{ is_null($notifItem->read_at) ? 'bg-amber-500' : 'bg-slate-300' }}"></span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-ink-900 break-words">{{ $notifItem->data['judul'] ?? 'Pemberitahuan' }}</p>
                                        <p class="text-[11px] text-muted-600 line-clamp-2 mt-0.5 break-words">{{ $notifItem->data['pesan'] ?? '' }}</p>
                                        <span class="text-[10px] text-muted-400 block mt-1">{{ $notifItem->created_at?->diffForHumans() }}</span>
                                    </div>
                                </button>
                            </form>
                        @empty
                            <div class="px-4 py-6 text-center text-xs text-muted-400">
                                Belum ada notifikasi terbaru.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endif

            {{-- Notifikasi Pesan Inbox --}}
            @if(auth()->user()->isAdmin())
                @php
                    $totalPesan = hitung_badge_admin()['pesan'];
                @endphp
                <a href="{{ route('admin.inbox.index') }}"
                    class="relative w-10 h-10 flex items-center justify-center rounded-lg bg-transparent text-muted-600 hover:text-ink-900 transition-all duration-200 border border-surface-border hover:bg-surface-muted active:scale-95">
                    <x-komponen.ikon nama="mail" kelas="w-5 h-5" />
                    @if($totalPesan > 0)
                        <span
                            class="absolute -top-1 -right-1 h-4 min-w-[16px] px-1 bg-status-crimson-bg text-status-crimson text-[10px] font-bold rounded-full flex items-center justify-center border border-surface-border">
                            {{ $totalPesan > 9 ? '9+' : $totalPesan }}
                        </span>
                    @endif
                </a>
            @endif

            {{-- Profile Dropdown --}}
            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false" @keydown.escape.window="open = false">
                <button @click="open = !open" class="flex items-center gap-2.5 sm:gap-3 focus:outline-none group min-h-[40px]">
                    <div class="text-right hidden sm:block">
                        <p
                            class="text-xs font-semibold text-ink-900 group-hover:text-ink-900 transition-colors leading-none mb-1">
                            {{ auth()->user()->nama ?? 'Administrator' }}
                        </p>
                        <span class="inline-block px-2 py-0.5 bg-surface-alt text-slate-600 text-[10px] font-bold uppercase tracking-wider rounded border border-surface-border">
                            {{ auth()->user()->label_peran ?? 'Admin' }}
                        </span>
                    </div>
                    <div class="relative">
                        @if(auth()->check() && auth()->user()->foto_url)
                            <img src="{{ auth()->user()->foto_url }}" alt="{{ auth()->user()->nama }}"
                                class="h-9 w-9 rounded-lg object-cover shadow-xs scale-100 group-hover:scale-105 transition-all duration-300 ring-1 ring-surface-border">
                        @else
                            <div
                                class="h-9 w-9 rounded-lg bg-slate-900 text-white flex items-center justify-center font-bold text-xs shadow-xs scale-100 group-hover:scale-105 transition-all duration-300 ring-1 ring-surface-border">
                                {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </button>

                <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                    class="fixed right-3 left-3 sm:left-auto sm:absolute sm:right-0 top-[4.25rem] sm:top-auto z-[70] sm:mt-3 w-auto sm:w-60 max-w-[calc(100vw-1.5rem)] rounded-2xl sm:rounded-lg shadow-xl sm:shadow-[0_4px_12px_rgba(0,0,0,0.05)] border border-surface-border bg-white overflow-hidden p-2 ring-1 ring-black/5">

                    <div class="px-4 py-2.5 mb-1 border-b border-surface-border">
                        <p class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-0.5">Sesi {{ auth()->user()->label_peran ?? 'Pengguna' }}</p>
                        <p class="text-xs font-semibold text-ink-900 truncate">{{ auth()->user()->email ?? '-' }}</p>
                    </div>

                    @php
                        $peranPengguna = auth()->user()->peran ?? 'admin';
                        $profilRoute = match ($peranPengguna) {
                            'kepala_sekolah' => 'kepala_sekolah.profil.index',
                            'tutor' => 'tutor.profil.index',
                            'murid', 'peserta_didik' => 'murid.profil.index',
                            'orang_tua' => 'orangtua.profil.index',
                            'asesor' => 'asesor.profil',
                            default => 'admin.profil.index',
                        };
                    @endphp
                    <a href="{{ route($profilRoute) }}"
                        class="flex items-center gap-3 w-full px-3.5 py-2.5 rounded-lg text-xs font-medium text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all group/item">
                        <x-komponen.ikon nama="user" kelas="w-4 h-4 text-muted-600 group-hover/item:text-ink-900 transition-colors" />
                        {{ $peranPengguna === 'asesor' ? 'Info Akun (Read-Only)' : 'Edit Profil Saya' }}
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.cms.pengaturan.index') }}"
                            class="flex items-center gap-3 w-full px-3.5 py-2 rounded-lg text-xs font-medium text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all group/item">
                            <x-komponen.ikon nama="cog" kelas="w-4 h-4 text-muted-600 group-hover/item:text-ink-900 transition-colors" />
                            Pengaturan CMS
                        </a>
                    @endif

                    <div class="h-[1px] bg-surface-border my-1"></div>

                    <form method="POST" action="{{ route('auth.keluar') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-3 w-full px-3.5 py-2 rounded-lg text-xs font-medium text-status-crimson hover:bg-status-crimson-bg transition-all group/logout">
                            <x-komponen.ikon nama="logout" kelas="w-4 h-4 group-hover/logout:translate-x-1 transition-transform" />
                            Keluar Sistem
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</header>
