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
            <x-komponen.ikon nama="chevron-double-left" kelas="w-4 h-4 text-muted-600" />
        </div>
    </div>

    {{-- Scrollable Nav Area --}}
    <div class="flex-1 overflow-y-auto sidebar-scroll py-5 min-w-0">
        <nav class="px-3.5 space-y-1">

            {{-- ============================================================
                 ROLE: ADMINISTRATOR UTAMA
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
                        <x-komponen.ikon nama="dashboard" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    SDM & Pengguna
                </h3>
                @php
                    $lencanaAdmin = hitung_badge_admin();
                    $tiketResetMenungguBadge = $lencanaAdmin['tiket_reset'] ?? 0;
                @endphp
                <a href="{{ route('admin.pengguna.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.pengguna.*') && !request()->routeIs('admin.pengguna.tiket_reset.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !(request()->routeIs('admin.pengguna.*') && !request()->routeIs('admin.pengguna.tiket_reset.*')),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="users" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">SDM & Pengguna</span>
                </a>

                <a href="{{ route('admin.pengguna.tiket_reset.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.pengguna.tiket_reset.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.pengguna.tiket_reset.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="key" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        Tiket Lupa Sandi
                        @if($tiketResetMenungguBadge > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500 text-white animate-pulse">
                                {{ $tiketResetMenungguBadge }}
                            </span>
                        @endif
                    </span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-status-purple uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Kontrol Sistem
                </h3>
                <a href="{{ route('admin.log_audit.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-status-purple-bg text-status-purple font-bold' => request()->routeIs('admin.log_audit.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.log_audit.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="document" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Log Audit Aktivitas</span>
                </a>
                <a href="{{ route('admin.sistem.status') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-status-purple-bg text-status-purple font-bold' => request()->routeIs('admin.sistem.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.sistem.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="cog" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Status & Cache Sistem</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Kemuridan & PMB
                </h3>
                <a href="{{ route('admin.buku_induk.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.buku_induk.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.buku_induk.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="book" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Buku Induk Murid</span>
                </a>

                @php
                    $lencanaAdmin = hitung_badge_admin();
                    $pmbBaru = $lencanaAdmin['pmb'];
                @endphp
                <a href="{{ route('admin.pmb.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.pmb.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.pmb.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center relative">
                        <x-komponen.ikon nama="pmb" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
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
                        <x-komponen.ikon nama="card" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kartu Pelajar</span>
                </a>

                <a href="{{ route('admin.pengajuan_dapodik.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.pengajuan_dapodik.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.pengajuan_dapodik.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="arrow-path" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Monitoring Berkas Dapodik</span>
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
                        <x-komponen.ikon nama="academic" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Rombel & Mapel</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Keuangan & LPJ
                </h3>
                <a href="{{ route('admin.keuangan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.keuangan.index') || request()->routeIs('admin.keuangan.kas_sederhana.*') || request()->routeIs('admin.keuangan.jurnal.*') || request()->routeIs('admin.keuangan.akun.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !(request()->routeIs('admin.keuangan.index') || request()->routeIs('admin.keuangan.kas_sederhana.*') || request()->routeIs('admin.keuangan.jurnal.*') || request()->routeIs('admin.keuangan.akun.*')),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="wallet" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Keuangan & Kas</span>
                </a>

                @php
                    $tagihanMenunggu = $lencanaAdmin['tagihan'];
                @endphp
                <a href="{{ route('admin.keuangan.tagihan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.keuangan.tagihan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.keuangan.tagihan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="receipt" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        Tagihan Murid
                        @if($tagihanMenunggu > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500 text-white animate-pulse">
                                {{ $tagihanMenunggu }}
                            </span>
                        @endif
                    </span>
                </a>

                <a href="{{ route('admin.penggajian.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.penggajian.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.penggajian.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="banknotes" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Penggajian Tutor</span>
                </a>

                <a href="{{ route('admin.bosp.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.bosp.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.bosp.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="bosp" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kearsipan & Bundel LPJ</span>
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
                                <x-komponen.ikon nama="chart" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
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
                            <x-komponen.ikon nama="chevron-down" kelas="w-4 h-4" />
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
                            <x-komponen.ikon nama="book" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
                            <span>Kurikulum & RPP (Std 1-3)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.sarpras.index') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.sarpras.*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.sarpras.*'),
                        ])>
                            <x-komponen.ikon nama="building" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
                            <span>Sarana & Prasarana (Std 5)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.pengelolaan.index') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.pengelolaan.*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.pengelolaan.*'),
                        ])>
                            <x-komponen.ikon nama="document-check" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
                            <span>Pengelolaan Lembaga (Std 6)</span>
                        </a>

                        <a href="{{ route('admin.keuangan.index') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.keuangan.*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.keuangan.*'),
                        ])>
                            <x-komponen.ikon nama="currency-dollar" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
                            <span>Keuangan & Buku Besar (Std 7)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.profil_pimpinan') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.profil_pimpinan*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.profil_pimpinan*'),
                        ])>
                            <x-komponen.ikon nama="user" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
                            <span>Profil Pimpinan (Std 4 & 6)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.struktur_organisasi') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.struktur_organisasi*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.struktur_organisasi*'),
                        ])>
                            <x-komponen.ikon nama="structure" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
                            <span>Struktur Organisasi (Std 6)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.forum_masyarakat') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.forum_masyarakat*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.forum_masyarakat*'),
                        ])>
                            <x-komponen.ikon nama="user-group" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
                            <span>Forum Masyarakat (Std 6)</span>
                        </a>

                        <a href="{{ route('admin.akreditasi.mitra_kerjasama') }}" @class([
                            'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                            'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.akreditasi.mitra_kerjasama*'),
                            'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.akreditasi.mitra_kerjasama*'),
                        ])>
                            <x-komponen.ikon nama="briefcase" kelas="w-3.5 h-3.5 flex-shrink-0 text-slate-400" />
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
                                    <x-komponen.ikon nama="badge-check" kelas="w-3.5 h-3.5 text-status-warning" />
                                    Kesiapan 8 Standar
                                </span>
                                <button type="button" @click="akreditasiFlyout = false" class="text-muted-400 hover:text-ink-900 p-0.5 rounded-lg hover:bg-surface-muted">
                                    <x-komponen.ikon nama="x" kelas="w-3.5 h-3.5" />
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

                            <a href="{{ route('admin.keuangan.index') }}" 
                               @click="akreditasiFlyout = false"
                               @class([
                                   'flex items-center gap-2 px-2.5 py-1.5 text-[11px] rounded-lg transition-colors font-medium',
                                   'bg-gold-100 text-gold-700 font-bold' => request()->routeIs('admin.keuangan.*'),
                                   'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.keuangan.*'),
                               ])>
                                <span>4. Keuangan & Buku Besar (Std 7)</span>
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
                    $pesanBelumDibalas = $lencanaAdmin['pesan'];
                @endphp
                <a href="{{ route('admin.inbox.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.inbox.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.inbox.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="mail" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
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
                        <x-komponen.ikon nama="cog" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Pengaturan CMS Website</span>
                </a>
                <a href="{{ route('admin.cms.galeri.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.galeri.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.galeri.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="photo" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Galeri & Slider Hero</span>
                </a>
                <a href="{{ route('admin.cms.postingan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.postingan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.postingan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="newspaper" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Berita & Artikel</span>
                </a>
                <a href="{{ route('admin.cms.program.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.program.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.program.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="academic" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Program Layanan</span>
                </a>
                <a href="{{ route('admin.cms.faq.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('admin.cms.faq.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('admin.cms.faq.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="faq" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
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
                        <x-komponen.ikon nama="user" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: KEPALA SEKOLAH / PIMPINAN PKBM (EKSEKUTIF TERPADU)
                 ============================================================ --}}
            @elseif(auth()->user()->peran === 'kepala_sekolah')
                @php
                    $lencanaKepsek = hitung_badge_kepala_sekolah();
                    $totalAntreanKepsek = $lencanaKepsek['total'] ?? 0;
                @endphp
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('kepala_sekolah.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-ink-900 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="dashboard" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard Pimpinan</span>
                </a>

                <a href="{{ route('kepala_sekolah.persetujuan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.persetujuan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.persetujuan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="badge-check" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        <span>Pusat Pengesahan</span>
                        @if($totalAntreanKepsek > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500 text-white animate-pulse">
                                {{ $totalAntreanKepsek }}
                            </span>
                        @endif
                    </span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Kemuridan & Akademik
                </h3>
                <a href="{{ route('kepala_sekolah.kesiswaan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.kesiswaan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.kesiswaan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="book" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kesiswaan, PMB & Dapodik</span>
                </a>

                <a href="{{ route('kepala_sekolah.akademik') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.akademik'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.akademik'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="academic" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Akademik, Rombel & PTK</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Keuangan & Mutu
                </h3>
                <a href="{{ route('kepala_sekolah.keuangan') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.keuangan*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.keuangan*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="wallet" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Keuangan, Gaji & LPJ</span>
                </a>

                <a href="{{ route('kepala_sekolah.akreditasi') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.akreditasi*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.akreditasi*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="chart" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kesiapan 8 Standar</span>
                </a>

                <a href="{{ route('kepala_sekolah.log_audit') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.log_audit'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.log_audit'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="document" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Log Audit Lembaga</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akun
                </h3>
                <a href="{{ route('kepala_sekolah.profil.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('kepala_sekolah.profil.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('kepala_sekolah.profil.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="user" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: TUTOR / PENGAJAR
                 ============================================================ --}}
            @elseif(auth()->user()->isTutor())
                @php
                    $lencanaTutor = hitung_badge_tutor();
                @endphp
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('tutor.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="home" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard Tutor</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akademik & Pengajaran
                </h3>
                <a href="{{ route('tutor.murid.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.murid.index', 'tutor.murid.detail'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.murid.index', 'tutor.murid.detail'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="users" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        <span>Murid Binaan</span>
                        @if(($lencanaTutor['rapor_revisi'] ?? 0) > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-600 text-white" title="e-Rapor perlu revisi Kepala Sekolah">
                                {{ $lencanaTutor['rapor_revisi'] }}
                            </span>
                        @endif
                    </span>
                </a>

                <a href="{{ route('tutor.murid.tagihan') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.murid.tagihan'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.murid.tagihan'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="wallet" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Tagihan Murid</span>
                </a>

                <a href="{{ route('tutor.bahan_ajar.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.bahan_ajar.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.bahan_ajar.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="book" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Modul & Bahan Ajar</span>
                </a>

                <a href="{{ route('tutor.nilai') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.nilai*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.nilai*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="check-circle" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Penilaian & e-Rapor</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Kesejahteraan
                </h3>
                <a href="{{ route('tutor.slip_gaji.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('tutor.slip_gaji.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('tutor.slip_gaji.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="cash" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Honor & Slip Gaji</span>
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
                        <x-komponen.ikon nama="user" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: MURID KESETARAAN
                 ============================================================ --}}
            @elseif(auth()->user()->isMurid())
                @php
                    $lencanaMurid = hitung_badge_murid();
                @endphp
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('murid.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('murid.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('murid.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="home" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard Belajar</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akademik
                </h3>
                <a href="{{ route('murid.raport') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('murid.raport*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('murid.raport*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="document" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">e-Rapor Digital</span>
                </a>
                <a href="{{ route('murid.bahan_ajar.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('murid.bahan_ajar.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('murid.bahan_ajar.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="book" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Bahan & Modul Ajar</span>
                </a>
                <a href="{{ route('murid.rombel') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('murid.rombel'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('murid.rombel'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="academic" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Rombongan Belajar</span>
                </a>
                <a href="{{ route('murid.kartu') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('murid.kartu'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('murid.kartu'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="card" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kartu Pelajar</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Administrasi
                </h3>
                <a href="{{ route('murid.dokumen.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('murid.dokumen.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('murid.dokumen.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="archive" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        <span>Berkas Persyaratan</span>
                        @if(($lencanaMurid['dokumen_kurang'] ?? 0) > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500 text-white" title="Berkas wajib belum lengkap">
                                {{ $lencanaMurid['dokumen_kurang'] }}
                            </span>
                        @endif
                    </span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Akun
                </h3>
                <a href="{{ route('murid.profil.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('murid.profil.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('murid.profil.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="user" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: ORANG TUA / WALI
                 ============================================================ --}}
            @elseif(auth()->user()->isOrangTua())
                @php
                    $lencanaOrtu = hitung_badge_orang_tua();
                @endphp
                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Utama
                </h3>
                <a href="{{ route('orangtua.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="home" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard</span>
                </a>

                <a href="{{ route('orangtua.pendaftaran') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.pendaftaran'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.pendaftaran'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="pmb" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Daftar Anak Baru</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Perkembangan Belajar
                </h3>
                <a href="{{ route('orangtua.perkembangan') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.perkembangan*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.perkembangan*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="book" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Hasil Belajar & e-Rapor</span>
                </a>
                <a href="{{ route('orangtua.kehadiran') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.kehadiran'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.kehadiran'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="clipboard-check" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kehadiran Presensi</span>
                </a>
                <a href="{{ route('orangtua.kartu') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.kartu'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.kartu'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="card" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Kartu Pelajar Anak</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Administrasi
                </h3>
                <a href="{{ route('orangtua.tagihan.index') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('orangtua.tagihan.*'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('orangtua.tagihan.*'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="wallet" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex-1 flex items-center justify-between">
                        <span>Tagihan &amp; Pembayaran</span>
                        @if(($lencanaOrtu['tagihan_aktif'] ?? 0) > 0)
                            <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-full {{ ($lencanaOrtu['tagihan_ditolak'] ?? 0) > 0 ? 'bg-rose-600 text-white' : 'bg-amber-500 text-white' }}">
                                {{ $lencanaOrtu['tagihan_aktif'] }}
                            </span>
                        @endif
                    </span>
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
                        <x-komponen.ikon nama="user" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Edit Profil Saya</span>
                </a>

            {{-- ============================================================
                 ROLE: ASESOR AKREDITASI BAN-PDM (100% READ-ONLY)
                 ============================================================ --}}
            @elseif(auth()->user()->isAsesor())
                <div x-show="!sidebarMinimized" class="mx-2 mb-3 px-3 py-2 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-900">
                    <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider">
                        <x-komponen.ikon nama="badge-check" kelas="w-3.5 h-3.5 text-indigo-700 shrink-0" />
                        <span>Mode Audit Read-Only</span>
                    </div>
                    <p class="text-[10px] text-indigo-700 mt-0.5 leading-snug">Hanya lihat &amp; verifikasi 8 Standar BAN-PDM.</p>
                </div>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-1 flex items-center gap-1.5">
                    Ringkasan Audit
                </h3>
                <a href="{{ route('asesor.dashboard') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.dashboard'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.dashboard'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="home" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Dashboard Audit</span>
                </a>

                <a href="{{ route('asesor.butir') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.butir'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.butir'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="clipboard-check" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Matriks 72 Butir</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Verifikasi 8 Standar
                </h3>
                <a href="{{ route('asesor.kurikulum') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.kurikulum'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.kurikulum'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="book" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">SKL, Isi &amp; Proses (1-3)</span>
                </a>

                <a href="{{ route('asesor.ptk_sarpras') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.ptk_sarpras'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.ptk_sarpras'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="building" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">PTK &amp; Sarpras (4-5)</span>
                </a>

                <a href="{{ route('asesor.pengelolaan') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.pengelolaan'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.pengelolaan'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="structure" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Pengelolaan (Std 6)</span>
                </a>

                <a href="{{ route('asesor.pembiayaan_penilaian') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.pembiayaan_penilaian'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.pembiayaan_penilaian'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="chart" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Biaya &amp; Penilaian (7-8)</span>
                </a>

                <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 mt-5 flex items-center gap-1.5">
                    Laporan &amp; Akun
                </h3>
                <a href="{{ route('asesor.cetak_audit') }}" target="_blank" :class="sidebarMinimized ? 'justify-center !px-0' : ''" class="flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all duration-200 group relative">
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="printer" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Cetak Audit (A4)</span>
                </a>

                <a href="{{ route('asesor.profil') }}" :class="sidebarMinimized ? 'justify-center !px-0' : ''" @class([
                    'flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl transition-all duration-200 group relative',
                    'bg-navy-950 text-white font-bold shadow-xs' => request()->routeIs('asesor.profil'),
                    'text-muted-600 hover:bg-surface-muted hover:text-ink-900' => !request()->routeIs('asesor.profil'),
                ])>
                    <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center">
                        <x-komponen.ikon nama="user" kelas="w-5 h-5 transition-transform duration-300 group-hover:scale-105" />
                    </div>
                    <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap">Info Akun (Read-Only)</span>
                </a>

            @endif

            {{-- ============================================================
                 EKOSISTEM TERPADU (SSO - Dikecualikan bagi Asesor Eksternal)
                 ============================================================ --}}
            @if(auth()->check() && !auth()->user()->isAsesor())
                <div class="pt-4 mt-4 border-t border-surface-border">
                    <h3 x-show="!sidebarMinimized" class="px-3 text-[10px] font-bold text-muted-400 uppercase tracking-[0.2em] mb-2 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Ekosistem Pikat (SSO)
                    </h3>
                    
                    {{-- Presensi Pikat (Hanya untuk Admin, Kepala Sekolah, Tutor, dan Murid) --}}
                    @if(!auth()->user()->isOrangTua())
                        <a href="{{ route('sso.ke-presensi') }}" target="_blank" rel="noopener noreferrer" :class="sidebarMinimized ? 'justify-center !px-0' : ''" class="flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all duration-200 group relative">
                            <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center text-emerald-600 group-hover:scale-105 transition-transform">
                                <x-komponen.ikon nama="clock" kelas="w-5 h-5" />
                            </div>
                            <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex items-center gap-1.5">
                                Presensi Pikat
                                <x-komponen.ikon nama="external-link" kelas="w-3 h-3 text-muted-400" />
                            </span>
                        </a>
                    @endif

                    {{-- Lapor Pikat (Untuk Seluruh Civitas Termasuk Orang Tua) --}}
                    <a href="{{ route('sso.ke-lapor') }}" target="_blank" rel="noopener noreferrer" :class="sidebarMinimized ? 'justify-center !px-0' : ''" class="flex items-center px-3.5 py-2.5 text-xs font-semibold rounded-xl text-muted-600 hover:bg-surface-muted hover:text-ink-900 transition-all duration-200 group relative">
                        <div class="flex-shrink-0 w-5 h-5 flex items-center justify-center text-rose-500 group-hover:scale-105 transition-transform">
                            <x-komponen.ikon nama="shield" kelas="w-5 h-5" />
                        </div>
                        <span x-show="!sidebarMinimized" class="ml-3 whitespace-nowrap flex items-center gap-1.5">
                            Lapor Pikat
                            <x-komponen.ikon nama="external-link" kelas="w-3 h-3 text-muted-400" />
                        </span>
                    </a>
                </div>
            @endif

        </nav>
    </div>

    {{-- Bottom Profile / Logout Button --}}
    <div class="p-3.5 border-t border-surface-border bg-surface-base">
        <form method="POST" action="{{ route('auth.keluar') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 bg-transparent hover:bg-status-crimson-bg text-muted-600 hover:text-status-crimson rounded-xl text-xs font-semibold transition-all border border-surface-border hover:border-status-crimson-border">
                <x-komponen.ikon nama="logout" kelas="w-4 h-4" />
                <span x-show="sidebarMinimized ? false : true">Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>
