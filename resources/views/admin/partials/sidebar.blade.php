<aside
    x-data="{ 
        akreditasiExpanded: {{ request()->routeIs('admin.akreditasi.*') ? 'true' : 'false' }},
        akreditasiFlyout: false
    }"
    class="fixed inset-y-0 left-0 z-50 bg-surface-base border-r border-surface-border transition-all duration-300 transform flex flex-col overflow-hidden min-w-0"
    :class="[
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
        sidebarMinimized ? 'w-20' : 'w-64'
    ]">

    {{-- Logo / Toggle Area --}}
    <div @click="toggleMinimize()"
        class="flex items-center h-16 bg-surface-base border-b border-surface-border transition-all duration-300 cursor-pointer hover:bg-surface-muted group overflow-hidden relative shrink-0"
        :class="sidebarMinimized ? 'justify-center px-0' : 'justify-start px-6'">

        <div class="flex items-center gap-3 transition-all duration-300 transform"
            :class="sidebarMinimized ? 'scale-110' : 'scale-100'">
            <div class="flex-shrink-0 flex items-center justify-center w-9 h-9">
                <img src="{{ logo_situs() }}"
                     alt="Logo PKBM"
                     class="h-9 w-auto object-contain">
            </div>

            <div x-show="!sidebarMinimized" 
                 x-transition:enter="transition ease-out duration-300 delay-100"
                 x-transition:enter-start="opacity-0 translate-x-2" 
                 x-transition:enter-end="opacity-100 translate-x-0"
                 class="whitespace-nowrap overflow-hidden flex flex-col justify-center">
                <span class="font-bold text-xs text-ink-900 tracking-tight leading-none uppercase">
                    SIMPIKAT {{ strtoupper(str_replace('_', ' ', auth()->user()->peran)) }}
                </span>
                <span class="text-muted-600 text-[10px] font-medium tracking-wider leading-none mt-1">
                    {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
                </span>
            </div>
        </div>

        <div class="absolute right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
            x-show="!sidebarMinimized">
            <svg class="w-4 h-4 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
        </div>
    </div>

    {{-- Scrollable Nav Area --}}
    <div class="flex-1 overflow-y-auto sidebar-scroll py-5 min-w-0">
        <nav class="px-3.5 space-y-1">

            {{-- ============================================================
                 ROLE: ADMINISTRATOR & SUPER ADMINISTRATOR
                 ============================================================ --}}
            @if(auth()->user()->isAdmin())
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('admin.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-ink-900 text-white font-bold shadow-xs' => request()->routeIs('admin.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    SDM & Pengguna
                </h3>
                <a href="{{ route('admin.pengguna.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.pengguna.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.pengguna.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">SDM & Pengguna</span>
                </a>

                @if(auth()->user()->isSuperAdmin())
                    <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-status-purple uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                        Kontrol Sistem
                    </h3>
                    <a href="{{ route('admin.log_audit.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                        'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                        'bg-status-purple-bg text-status-purple font-bold' => request()->routeIs('admin.log_audit.*'),
                        'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.log_audit.*'),
                    ])>
                        <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Log Audit Aktivitas</span>
                    </a>
                    <a href="{{ route('admin.sistem.status') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                        'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                        'bg-status-purple-bg text-status-purple font-bold' => request()->routeIs('admin.sistem.*'),
                        'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.sistem.*'),
                    ])>
                        <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            </svg>
                        </div>
                        <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Status & Cache Sistem</span>
                    </a>
                @endif

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Kesiswaan & PMB
                </h3>
                <a href="{{ route('admin.buku_induk.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.buku_induk.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.buku_induk.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Buku Induk Siswa</span>
                </a>

                @php
                    try { $pmbBaru = \App\Models\PendaftaranPmb::where('status', 'baru')->orWhere('status', 'menunggu')->count(); } catch(\Throwable $e) { $pmbBaru = 0; }
                @endphp
                <a href="{{ route('admin.pmb.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.pmb.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.pmb.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center relative">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        PMB Online
                        @if($pmbBaru > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-gold-100 text-gold-700">
                                {{ $pmbBaru }}
                            </span>
                        @endif
                    </span>
                </a>

                <a href="{{ route('admin.kartu_pelajar.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.kartu_pelajar.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.kartu_pelajar.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kartu Pelajar</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Kurikulum & Pembelajaran
                </h3>
                <a href="{{ route('admin.akademik.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.akademik.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akademik.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Rombel & Mapel</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Keuangan & BOSP
                </h3>
                <a href="{{ route('admin.keuangan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.keuangan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.keuangan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Buku Besar Akuntansi</span>
                </a>

                <a href="{{ route('admin.bosp.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.bosp.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.bosp.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kearsipan & Bundel BOSP</span>
                </a>

                {{-- ============================================================
                     AKREDITASI BAN-PDM (COLLAPSIBLE ACCORDION & SIDE FLYOUT POPUP)
                     ============================================================ --}}
                <div class="pt-2 relative">
                    <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-status-warning uppercase tracking-[0.2em] mb-2 mt-3 flex items-center gap-1.5">
                        Akreditasi BAN-PDM
                    </h3>

                    {{-- Main Accordion / Flyout Header Button --}}
                    <div class="flex items-center justify-between rounded-xl transition-all duration-200"
                         @class([
                             'bg-status-warning-bg text-status-warning font-bold' => request()->routeIs('admin.akreditasi.*'),
                             'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.*'),
                         ])>
                        <a href="{{ route('admin.akreditasi.dashboard') }}" 
                           @click="if (sidebarMinimized) { $event.preventDefault(); akreditasiFlyout = !akreditasiFlyout; }"
                           :class="sidebarMinimized ? 'justify-center !px-0 flex-1' : 'flex-1'"
                           class="flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl group">
                            <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center text-status-warning">
                                <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap font-bold text-ink-900">
                                Kesiapan 8 Standar
                            </span>
                        </a>

                        {{-- Minimize / Maximize Chevron Toggle Button (Normal Sidebar Mode) --}}
                        <button type="button" 
                                x-show="!sidebarMinimized"
                                @click.stop="akreditasiExpanded = !akreditasiExpanded"
                                class="p-2 mr-1 rounded-lg hover:bg-black/5 text-muted-600 hover:text-ink-900 transition-transform duration-200"
                                :title="akreditasiExpanded ? 'Kecilkan Sub-Menu (Minimize)' : 'Perluas Sub-Menu (Maximize)'"
                                :class="akreditasiExpanded ? 'rotate-180' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                    {{-- 1. Normal View (Sidebar Full): Collapsible Submenu --}}
                    <div x-show="akreditasiExpanded && !sidebarMinimized"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2 max-h-0"
                         x-transition:enter-end="opacity-100 translate-y-0 max-h-[600px]"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 max-h-[600px]"
                         x-transition:leave-end="opacity-0 -translate-y-2 max-h-0"
                         class="ml-3 pl-3 border-l-2 border-slate-200 space-y-1 mt-1.5 overflow-hidden">
                        
                        <a href="{{ route('admin.akreditasi.kurikulum.index') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.kurikulum.*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.kurikulum.*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span>Kurikulum & RPP (Std 1-3)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.sarpras.index') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.sarpras.*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.sarpras.*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4"/>
                            </svg>
                            <span>Sarana & Prasarana (Std 5)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.pengelolaan.index') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.pengelolaan.*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.pengelolaan.*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <span>Pengelolaan Lembaga (Std 6)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.keuangan.index') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.keuangan.*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.keuangan.*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Keuangan & Penilaian (Std 7-8)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.profil_pimpinan') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.profil_pimpinan*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.profil_pimpinan*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Profil Pimpinan (Std 4 & 6)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.struktur_organisasi') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.struktur_organisasi*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.struktur_organisasi*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <span>Struktur Organisasi (Std 6)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.forum_masyarakat') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.forum_masyarakat*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.forum_masyarakat*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span>Forum Masyarakat (Std 6)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.mitra_kerjasama') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.mitra_kerjasama*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.mitra_kerjasama*'),
                        ])>
                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>Mitra Kerjasama / MoU (Std 6)</span>
                        </a>
                    </div>

                    {{-- 2. Minimized View: Pure Right-Side Flyout Popup (NO BACKDROP, TELEPORTED OUTSIDE SIDEBAR) --}}
                    <template x-teleport="body">
                        <div x-show="sidebarMinimized && akreditasiFlyout"
                             @click.outside="akreditasiFlyout = false"
                             x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-x-2 scale-95"
                             x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-x-2 scale-95"
                             class="fixed left-24 top-48 w-72 bg-surface-base border border-surface-border rounded-2xl shadow-2xl p-3 z-[9999] space-y-1">
                            
                            <div class="px-2 py-1.5 border-b border-surface-border mb-1.5 flex items-center justify-between">
                                <span class="text-[11px] font-bold text-ink-900 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-status-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z"/>
                                    </svg>
                                    Kesiapan 8 Standar
                                </span>
                                <button type="button" @click="akreditasiFlyout = false" class="text-muted-400 hover:text-ink-900 p-0.5 rounded-lg hover:bg-surface-muted">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <a href="{{ route('admin.akreditasi.dashboard') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-semibold',
                                   'bg-status-warning text-white font-bold' => request()->routeIs('admin.akreditasi.dashboard'),
                                   'text-ink-900 hover:bg-surface-muted' => !request()->routeIs('admin.akreditasi.dashboard'),
                               ])>
                                <span>Ringkasan Dashboard</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.kurikulum.index') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.kurikulum.*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.kurikulum.*'),
                               ])>
                                <span>1. Kurikulum & RPP (Std 1-3)</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.sarpras.index') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.sarpras.*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.sarpras.*'),
                               ])>
                                <span>2. Sarana & Prasarana (Std 5)</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.pengelolaan.index') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.pengelolaan.*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.pengelolaan.*'),
                               ])>
                                <span>3. Pengelolaan Lembaga (Std 6)</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.keuangan.index') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.keuangan.*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.keuangan.*'),
                               ])>
                                <span>4. Keuangan & Penilaian (Std 7-8)</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.profil_pimpinan') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.profil_pimpinan*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.profil_pimpinan*'),
                               ])>
                                <span>5. Profil Pimpinan (Std 4 & 6)</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.struktur_organisasi') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.struktur_organisasi*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.struktur_organisasi*'),
                               ])>
                                <span>6. Struktur Organisasi (Std 6)</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.forum_masyarakat') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.forum_masyarakat*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.forum_masyarakat*'),
                               ])>
                                <span>7. Forum Masyarakat (Std 6)</span>
                            </a>

                            <a href="{{ route('admin.akreditasi.mitra_kerjasama') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.mitra_kerjasama*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.mitra_kerjasama*'),
                               ])>
                                <span>8. Mitra Kerjasama / MoU (Std 6)</span>
                            </a>
                        </div>
                    </template>
                </div>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Komunikasi & Pesan
                </h3>
                @php
                    try { $pesanBelumDibalas = \App\Models\PesanMasuk::where('status', 'belum_dibalas')->count(); } catch(\Throwable $e) { $pesanBelumDibalas = 0; }
                @endphp
                <a href="{{ route('admin.inbox.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.inbox.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.inbox.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        Inbox Pesan
                        @if($pesanBelumDibalas > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-status-crimson-bg text-status-crimson border border-status-crimson-border">
                                {{ $pesanBelumDibalas }}
                            </span>
                        @endif
                    </span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    CMS Publik & Tampilan
                </h3>
                <a href="{{ route('admin.cms.pengaturan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.pengaturan.*') || request()->routeIs('admin.cms.index'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.pengaturan.*') && !request()->routeIs('admin.cms.index'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Pengaturan CMS Website</span>
                </a>
                <a href="{{ route('admin.cms.galeri.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.galeri.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.galeri.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Galeri & Slider Hero</span>
                </a>
                <a href="{{ route('admin.cms.postingan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.postingan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.postingan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Berita & Artikel</span>
                </a>
                <a href="{{ route('admin.cms.program.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.program.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.program.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Program Layanan</span>
                </a>
                <a href="{{ route('admin.cms.faq.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.faq.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.faq.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Pertanyaan FAQ</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Pengaturan Akun
                </h3>
                <a href="{{ route('admin.profil.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.profil.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.profil.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: TUTOR / PENGAJAR
                 ============================================================ --}}
            @elseif(auth()->user()->peran === 'tutor')
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('tutor.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard Tutor</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Pembelajaran
                </h3>
                <a href="{{ route('tutor.nilai') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.nilai*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.nilai*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Penilaian & Rapor</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akun
                </h3>
                <a href="{{ route('tutor.profil.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.profil.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.profil.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: SISWA / PESERTA DIDIK
                 ============================================================ --}}
            @elseif(auth()->user()->peran === 'peserta_didik')
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('siswa.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('siswa.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('siswa.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard Belajar</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akademik
                </h3>
                <a href="{{ route('siswa.raport') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('siswa.raport'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('siswa.raport'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">e-Rapor Digital</span>
                </a>
                <a href="{{ route('siswa.kartu') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('siswa.kartu'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('siswa.kartu'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 9a2 2 0 10-4 0 2 2 0 004 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kartu Pelajar</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akun
                </h3>
                <a href="{{ route('siswa.profil.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('siswa.profil.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('siswa.profil.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: ORANG TUA / WALI
                 ============================================================ --}}
            @elseif(auth()->user()->peran === 'orang_tua')
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('orangtua.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard</span>
                </a>

                <a href="{{ route('orangtua.pendaftaran') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.pendaftaran'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.pendaftaran'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Daftar Anak Baru</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Perkembangan Belajar
                </h3>
                <a href="{{ route('orangtua.perkembangan') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.perkembangan'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.perkembangan'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Hasil Belajar</span>
                </a>
                <a href="{{ route('orangtua.kehadiran') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.kehadiran'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.kehadiran'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kehadiran Presensi</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akun
                </h3>
                <a href="{{ route('orangtua.profil.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.profil.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.profil.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: ASESOR AKREDITASI / AUDITOR EKSTERNAL
                 ============================================================ --}}
            @elseif(auth()->user()->peran === 'asesor')
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Asesmen
                </h3>
                <a href="{{ route('asesor.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard Asesmen</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Instrumen 8 Standar
                </h3>
                @php
                    $navStandar = [
                        1 => 'Std 1 - SKL (Butir 1-2)',
                        2 => 'Std 2 - Isi (Butir 3-10)',
                        3 => 'Std 3 - Proses (Butir 11-17)',
                        4 => 'Std 4 - PTK (Butir 18-23)',
                        5 => 'Std 5 - Sarpras (Butir 24-29)',
                        6 => 'Std 6 - Pengelolaan (30-57)',
                        7 => 'Std 7 - Pembiayaan (58-62)',
                        8 => 'Std 8 - Penilaian (63-72)',
                    ];
                @endphp
                @foreach($navStandar as $stdNum => $stdLabel)
                    @php
                        $isStdAktif = request()->routeIs('asesor.standar.*') && (int) request()->route('standar') === $stdNum;
                    @endphp
                    <a href="{{ route('asesor.standar.tampil', $stdNum) }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                        'flex items-center px-3.5 py-2 text-[11px] font-semibold rounded-xl transition-all duration-200 group relative',
                        'bg-gold-100 text-gold-800 font-bold' => $isStdAktif,
                        'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !$isStdAktif,
                    ])>
                        <div class="flex-shrink-0 w-4 h-4 flex items-center justify-center">
                            <span class="w-2 h-2 rounded-full {{ $isStdAktif ? 'bg-gold-600' : 'bg-slate-300 group-hover:bg-slate-500' }}"></span>
                        </div>
                        <span x-show="!sidebarMinimized" class="ml-2.5 whitespace-nowrap">{{ $stdLabel }}</span>
                    </a>
                @endforeach

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Validasi Data & Berita Acara
                </h3>
                <a href="{{ route('asesor.buku_induk.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.buku_induk.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.buku_induk.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Buku Induk Warga Belajar</span>
                </a>

                <a href="{{ route('asesor.laporan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.laporan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.laporan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Berita Acara & Hasil</span>
                </a>
            @endif

            {{-- ============================================================
                 EKOSISTEM TERPADU (SSO)
                 ============================================================ --}}
            <div class="pt-4 mt-4 border-t border-surface-border">
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Ekosistem Pikat (SSO)
                </h3>
                
                {{-- Presensi Pikat --}}
                <a href="{{ route('sso.ke-presensi') }}" target="_blank" rel="noopener noreferrer" :class="sidebarMinimized ? 'justify-center !px-0' : ''" class="flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all duration-200 group relative">
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center text-emerald-600 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex items-center gap-1.5">
                        Presensi Pikat
                        <svg class="w-3 h-3 text-muted-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </span>
                </a>

                {{-- Lapor Pikat --}}
                <a href="{{ route('sso.ke-lapor') }}" target="_blank" rel="noopener noreferrer" :class="sidebarMinimized ? 'justify-center !px-0' : ''" class="flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all duration-200 group relative">
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center text-rose-500 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex items-center gap-1.5">
                        Lapor Pikat
                        <svg class="w-3 h-3 text-muted-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </span>
                </a>
            </div>

        </nav>
    </div>

    {{-- Bottom Profile / Logout Button --}}
    <div class="p-3.5 border-t border-surface-border bg-surface-base">
        <form method="POST" action="{{ route('auth.keluar') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 bg-transparent hover:bg-status-crimson-bg text-muted-600 hover:text-status-crimson rounded-xl text-xs font-semibold transition-all border border-surface-border hover:border-status-crimson-border">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span x-show="sidebarMinimized ? false : true">Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>
