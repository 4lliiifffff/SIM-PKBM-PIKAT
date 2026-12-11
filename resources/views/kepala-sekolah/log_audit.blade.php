@extends('layouts.admin')

@section('judul_halaman', 'Log Audit & Pengawasan Aktivitas Lembaga')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Log Audit Lembaga</span>
    </nav>
@endsection

@section('konten')
@php
    $opsiModul = ['' => 'Semua Modul Sistem'];
    foreach ($daftarModul as $m) {
        $opsiModul[$m] = strtoupper(str_replace('_', ' ', (string) $m));
    }
@endphp

    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-ink-900">Log Audit &amp; Pengawasan Aktivitas Lembaga</h1>
            <p class="text-xs text-muted-600 mt-1">
                Rekam jejak transparan seluruh perubahan data akademik, buku induk, keuangan, penggajian, akreditasi, dan pengesahan pimpinan (read-only).
            </p>
        </div>
    </div>

    {{-- Filter Log Audit --}}
    <form action="{{ route('kepala_sekolah.log_audit') }}" method="GET" class="bg-white border border-surface-border rounded-2xl p-4 mb-6 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Cari Aktivitas / Pelaku</label>
                <div class="relative">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input type="text" name="q" value="{{ $q }}" placeholder="Nama pengguna, tindakan, atau modul..."
                           class="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:border-slate-900 min-h-[40px]">
                </div>
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable
                    name="modul"
                    label="Filter Modul"
                    :opsi="$opsiModul"
                    :value="$modul"
                    placeholder="Semua Modul"
                />
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="filter" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terapkan Filter
                </x-komponen.ui.tombol>
                @if($q !== '' || $modul !== '')
                    <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.log_audit') }}" varian="secondary" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Reset
                    </x-komponen.ui.tombol>
                @endif
            </div>
        </div>
    </form>

    <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-ink-900">Catatan Aktivitas Sistem</h2>
            <span class="text-xs font-mono font-bold text-slate-500">{{ $daftarLog->total() }} Entri Log</span>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Pengguna / Pelaku</th>
                        <th class="py-3 px-4">Modul</th>
                        <th class="py-3 px-4">Tindakan</th>
                        <th class="py-3 px-4 text-center">Target ID</th>
                        <th class="py-3 px-4 text-right">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($daftarLog as $log)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-ink-900">{{ $log->pengguna?->nama ?? 'Sistem Otomatis' }}</div>
                                @if($log->pengguna?->peran)
                                    <div class="text-[10px] uppercase font-mono text-slate-500">{{ str_replace('_', ' ', (string) $log->pengguna->peran) }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-800 border border-slate-200 font-mono text-[10px] font-bold uppercase">
                                    {{ $log->modul ?: 'sistem' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-medium text-ink-900">{{ str_replace('_', ' ', (string) $log->tindakan) }}</td>
                            <td class="py-3 px-4 text-center font-mono text-slate-500">{{ $log->target_id ? '#' . $log->target_id : '-' }}</td>
                            <td class="py-3 px-4 text-right font-mono text-slate-500">{{ $log->alamat_ip ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-muted-500">Belum ada catatan log audit yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden space-y-2.5">
            @forelse($daftarLog as $log)
                <div class="p-3.5 rounded-2xl border border-surface-border bg-slate-50/70 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 font-mono text-[10px] font-bold uppercase text-slate-800">
                            {{ $log->modul ?: 'sistem' }}
                        </span>
                        <span class="text-[11px] font-mono text-slate-500">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}</span>
                    </div>
                    <div class="text-xs font-bold text-ink-900">{{ str_replace('_', ' ', (string) $log->tindakan) }}</div>
                    <div class="text-[11px] text-slate-600 flex items-center justify-between">
                        <span>Oleh: <strong>{{ $log->pengguna?->nama ?? 'Sistem' }}</strong></span>
                        <span class="font-mono text-slate-500">{{ $log->target_id ? '#' . $log->target_id : '-' }}</span>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    Belum ada catatan log audit yang cocok.
                </div>
            @endforelse
        </div>

        @if($daftarLog->hasPages())
            <div class="mt-4">{{ $daftarLog->links() }}</div>
        @endif
    </div>
@endsection
