<header class="bg-surface-base border-b border-surface-border sticky top-0 z-40 transition-all duration-300">
    <div class="flex items-center justify-between px-4 sm:px-8 h-16">

        {{-- Sidebar Toggle (Mobile) --}}
        <div class="flex items-center gap-3 lg:hidden">
            <button @click="sidebarOpen = !sidebarOpen"
                class="w-10 h-10 flex items-center justify-center rounded-lg bg-transparent text-ink-900 hover:bg-surface-muted transition-all border border-surface-border">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        {{-- Left Side: Breadcrumb & Search Trigger --}}
        <div class="hidden lg:flex items-center gap-6">
            @yield('breadcrumb')

            {{-- Command Palette Trigger Button --}}
            <button @click="commandPaletteOpen = true"
                    type="button"
                    class="flex items-center gap-3 px-3 py-1.5 bg-surface-muted hover:bg-surface-border border border-surface-border rounded-lg text-muted-600 text-xs font-medium transition-all group">
                <svg class="w-4 h-4 text-muted-600 group-hover:text-ink-900 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span class="text-muted-600 group-hover:text-ink-900">Cari menu SIMPIKAT...</span>
                <kbd class="px-1.5 py-0.5 bg-white border border-surface-border rounded text-[10px] font-mono text-muted-600 ml-2">Ctrl K</kbd>
            </button>
        </div>

        {{-- Right Side --}}
        <div class="flex items-center gap-3 sm:gap-4">

            {{-- Mobile Quick Search Button --}}
            <button @click="commandPaletteOpen = true" type="button" class="lg:hidden p-2 rounded-lg text-muted-600 hover:bg-surface-muted">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>

            {{-- Link ke Website --}}
            <a href="{{ route('beranda') }}" target="_blank"
                class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-transparent hover:bg-surface-muted border border-surface-border rounded-lg text-muted-600 hover:text-ink-900 transition-all duration-200 text-xs font-semibold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>Website Publik</span>
            </a>

            {{-- Notifikasi Pesan Inbox --}}
            @if(auth()->user()->isAdmin())
                @php
                    try { $totalPesan = \App\Models\PesanMasuk::where('status', 'belum_dibalas')->count(); } catch(\Throwable $e) { $totalPesan = 0; }
                @endphp
                <a href="{{ route('admin.inbox.index') }}"
                    class="relative w-10 h-10 flex items-center justify-center rounded-lg bg-transparent text-muted-600 hover:text-ink-900 transition-all duration-200 border border-surface-border hover:bg-surface-muted active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    @if($totalPesan > 0)
                        <span
                            class="absolute -top-1 -right-1 h-4 min-w-[16px] px-1 bg-status-crimson-bg text-status-crimson text-[10px] font-bold rounded-full flex items-center justify-center border border-surface-border">
                            {{ $totalPesan > 9 ? '9+' : $totalPesan }}
                        </span>
                    @endif
                </a>
            @endif

            {{-- Profile Dropdown --}}
            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
                <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">
                    <div class="text-right hidden sm:block">
                        <p
                            class="text-xs font-semibold text-ink-900 group-hover:text-ink-900 transition-colors leading-none mb-1">
                            {{ auth()->user()->nama ?? 'Administrator' }}
                        </p>
                        @if(auth()->user()->isSuperAdmin())
                            <span class="inline-block px-2 py-0.5 bg-status-purple-bg text-status-purple text-[10px] font-bold uppercase tracking-wider rounded border border-status-purple-border">
                                Super Admin
                            </span>
                        @else
                            <span class="inline-block px-2 py-0.5 bg-surface-alt text-slate-600 text-[10px] font-bold uppercase tracking-wider rounded border border-surface-border">
                                {{ auth()->user()->label_peran ?? 'Admin' }}
                            </span>
                        @endif
                    </div>
                    <div class="relative">
                        @if(auth()->check() && auth()->user()->foto_url)
                            <img src="{{ auth()->user()->foto_url }}" alt="{{ auth()->user()->nama }}"
                                class="h-9 w-9 rounded-lg object-cover shadow-xs scale-100 group-hover:scale-105 transition-all duration-300 ring-1 ring-surface-border">
                        @else
                            <div
                                class="h-9 w-9 rounded-lg text-white flex items-center justify-center font-bold text-xs shadow-xs scale-100 group-hover:scale-105 transition-all duration-300 ring-1 ring-surface-border"
                                style="background:linear-gradient(135deg, #1B3A78 0%, #E31E24 60%, #F5A017 100%)">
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
                    class="absolute right-0 z-[60] mt-3 w-60 rounded-lg shadow-[0_4px_12px_rgba(0,0,0,0.05)] border border-surface-border bg-white overflow-hidden p-2 ring-1 ring-black/5">

                    <div class="px-4 py-2.5 mb-1 border-b border-surface-border">
                        <p class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-0.5">Sesi {{ auth()->user()->label_peran ?? 'Pengguna' }}</p>
                        <p class="text-xs font-semibold text-ink-900 truncate">{{ auth()->user()->email ?? '-' }}</p>
                    </div>

                    @php
                        $peranPengguna = auth()->user()->peran ?? 'admin';
                        $profilRoute = match ($peranPengguna) {
                            'tutor'         => 'tutor.profil.index',
                            'peserta_didik' => 'siswa.profil.index',
                            'orang_tua'     => 'orangtua.profil.index',
                            default         => 'admin.profil.index',
                        };
                    @endphp
                    <a href="{{ route($profilRoute) }}"
                        class="flex items-center gap-3 w-full px-3.5 py-2.5 rounded-lg text-xs font-medium text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all group/item">
                        <svg class="w-4 h-4 text-muted-600 group-hover/item:text-ink-900 transition-colors"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Edit Profil Saya
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.cms.pengaturan.index') }}"
                            class="flex items-center gap-3 w-full px-3.5 py-2 rounded-lg text-xs font-medium text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all group/item">
                            <svg class="w-4 h-4 text-muted-600 group-hover/item:text-ink-900 transition-colors"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            </svg>
                            Pengaturan CMS
                        </a>
                    @endif

                    <div class="h-[1px] bg-surface-border my-1"></div>

                    <form method="POST" action="{{ route('auth.keluar') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-3 w-full px-3.5 py-2 rounded-lg text-xs font-medium text-status-crimson hover:bg-status-crimson-bg transition-all group/logout">
                            <svg class="w-4 h-4 group-hover/logout:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Keluar Sistem
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</header>
