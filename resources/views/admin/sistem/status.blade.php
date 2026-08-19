@extends('layouts.admin')

@section('judul_halaman', 'Status & Pemeliharaan Sistem')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Status Sistem</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-status-purple-bg text-status-purple text-[10px] font-bold tracking-wider uppercase mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                </svg>
                Diagnostik & Pemeliharaan
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Status & Pemeliharaan Sistem
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Informasi arsitektur server, basis data, utilisasi kapasitas disk, dan utilitas cache sistem.
            </p>
        </div>
    </div>

    {{-- Grid 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Kolom 1 & 2: Informasi Sistem --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Kartu Penyimpanan Disk --}}
            <div class="bg-white rounded-xl border border-surface-border p-6 shadow-xs">
                <h3 class="text-sm font-bold text-ink-900 mb-2 flex items-center justify-between">
                    <span>Kapasitas Penyimpanan Disk Server</span>
                    <span class="text-xs font-mono font-bold text-ink-900">{{ $infoSistem['disk_percentage'] }}% Terpakai</span>
                </h3>
                <div class="w-full bg-surface-alt rounded-full h-3 mb-3 overflow-hidden">
                    <div class="bg-ink-900 h-3 rounded-full transition-all duration-500" style="width: {{ $infoSistem['disk_percentage'] }}%"></div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <div>
                        <p class="text-[10px] font-bold text-muted-400 uppercase">Total Kapasitas</p>
                        <p class="font-bold text-ink-900 font-mono mt-0.5">{{ $infoSistem['disk_total'] }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-muted-400 uppercase">Terpakai</p>
                        <p class="font-bold text-ink-900 font-mono mt-0.5">{{ $infoSistem['disk_used'] }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-emerald-600 uppercase">Tersedia (Bebas)</p>
                        <p class="font-bold text-emerald-600 font-mono mt-0.5">{{ $infoSistem['disk_free'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Kartu Rincian Teknis --}}
            <div class="bg-white rounded-xl border border-surface-border overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-surface-border bg-surface-base">
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">Spesifikasi Lingkungan & Runtime</h3>
                </div>
                <div class="divide-y divide-surface-border text-xs">
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Versi PHP</span>
                        <span class="font-bold font-mono text-ink-900">{{ $infoSistem['php_version'] }}</span>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Versi Framework Laravel</span>
                        <span class="font-bold font-mono text-ink-900">{{ $infoSistem['laravel_version'] }}</span>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Sistem Operasi Server</span>
                        <span class="font-medium text-ink-900">{{ $infoSistem['os'] }}</span>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Web Server</span>
                        <span class="font-medium text-ink-900">{{ $infoSistem['server_software'] }}</span>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Database Driver & Status</span>
                        <div class="text-right">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800">
                                ● {{ $infoSistem['db_status'] }}
                            </span>
                            <p class="text-[11px] font-mono text-muted-600 mt-0.5">{{ $infoSistem['db_connection'] }} (v{{ $infoSistem['db_version'] }})</p>
                        </div>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Memory Limit (PHP)</span>
                        <span class="font-bold font-mono text-ink-900">{{ $infoSistem['memory_limit'] }}</span>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Max Upload Filesize</span>
                        <span class="font-bold font-mono text-ink-900">{{ $infoSistem['upload_max_filesize'] }} (Post: {{ $infoSistem['post_max_size'] }})</span>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Lingkungan Aplikasi (APP_ENV)</span>
                        <span class="font-semibold text-ink-900">{{ strtoupper($infoSistem['app_env']) }}</span>
                    </div>
                    <div class="px-6 py-3 flex items-center justify-between">
                        <span class="text-muted-600">Zona Waktu (Timezone)</span>
                        <span class="font-medium font-mono text-ink-900">{{ $infoSistem['timezone'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom 3: Aksi Pemeliharaan & Cache --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-surface-border p-6 shadow-xs">
                <h3 class="text-sm font-bold text-ink-900 mb-1">Utilitas Pembersihan Cache</h3>
                <p class="text-xs text-muted-600 mb-5">
                    Gunakan aksi berikut jika terjadi perubahan konfigurasi, stylesheet, atau data statis yang belum ter-refresh.
                </p>

                <div class="space-y-3">
                    {{-- Optimize Clear --}}
                    <form method="POST" action="{{ route('admin.sistem.bersihkan_cache') }}">
                        @csrf
                        <input type="hidden" name="tipe" value="optimize">
                        <button type="submit" class="w-full flex items-center justify-between p-3 rounded-lg bg-ink-900 hover:bg-ink-800 text-white text-xs font-semibold transition-all">
                            <span>Bersihkan Seluruh Cache (Optimize)</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>

                    {{-- Config Clear --}}
                    <form method="POST" action="{{ route('admin.sistem.bersihkan_cache') }}">
                        @csrf
                        <input type="hidden" name="tipe" value="config">
                        <button type="submit" class="w-full flex items-center justify-between p-3 rounded-lg bg-surface-base hover:bg-surface-muted text-ink-900 text-xs font-semibold border border-surface-border transition-all">
                            <span>Bersihkan Cache Konfigurasi</span>
                            <span class="text-[10px] text-muted-400 font-mono">config:clear</span>
                        </button>
                    </form>

                    {{-- Route Clear --}}
                    <form method="POST" action="{{ route('admin.sistem.bersihkan_cache') }}">
                        @csrf
                        <input type="hidden" name="tipe" value="route">
                        <button type="submit" class="w-full flex items-center justify-between p-3 rounded-lg bg-surface-base hover:bg-surface-muted text-ink-900 text-xs font-semibold border border-surface-border transition-all">
                            <span>Bersihkan Cache Rute</span>
                            <span class="text-[10px] text-muted-400 font-mono">route:clear</span>
                        </button>
                    </form>

                    {{-- View Clear --}}
                    <form method="POST" action="{{ route('admin.sistem.bersihkan_cache') }}">
                        @csrf
                        <input type="hidden" name="tipe" value="view">
                        <button type="submit" class="w-full flex items-center justify-between p-3 rounded-lg bg-surface-base hover:bg-surface-muted text-ink-900 text-xs font-semibold border border-surface-border transition-all">
                            <span>Kompilasi Ulang Template Blade</span>
                            <span class="text-[10px] text-muted-400 font-mono">view:clear</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Pintasan Cepat --}}
            <div class="bg-surface-base rounded-xl border border-surface-border p-5">
                <h4 class="text-xs font-bold text-ink-900 uppercase tracking-wider mb-2">Pintasan Super Admin</h4>
                <div class="space-y-2 text-xs">
                    <a href="{{ route('admin.pengguna.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-white text-muted-600 hover:text-ink-900 border border-transparent hover:border-surface-border transition-all">
                        <span>Kelola Akun Pengguna</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('admin.log_audit.index') }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-white text-muted-600 hover:text-ink-900 border border-transparent hover:border-surface-border transition-all">
                        <span>Lihat Log Audit Sistem</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection
