@extends('layouts.admin')

@section('judul_halaman', 'Kesiapan 8 Standar Akreditasi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kesiapan Akreditasi</span>
    </nav>
@endsection

@section('konten')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-ink-900">Kesiapan Bukti Fisik Akreditasi BAN-PDM</h2>
            <p class="text-xs text-muted-600 mt-0.5">Pemantauan 72 butir instrumen digital BAN-PDM / BAN-PNF.</p>
        </div>
        <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-gold-100 text-gold-800 border border-gold-200">
            {{ $butirTerpenuhi }} dari 72 Butir Siap
        </span>
    </div>

    {{-- Dokumen Akreditasi Terbaru --}}
    <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs">
        <h3 class="text-sm font-bold text-ink-900 mb-4 flex items-center gap-2">
            <x-komponen.ikon nama="badge-check" kelas="w-4 h-4 text-gold-600" />
            Dokumen Bukti Fisik Terunggah
        </h3>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-hidden border border-surface-border rounded-2xl">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Nama Dokumen</th>
                        <th class="py-3 px-4">Standar / Butir</th>
                        <th class="py-3 px-4">Petugas Pengunggah</th>
                        <th class="py-3 px-4 text-center">Tanggal Unggah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($dokumenList as $dok)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4 font-bold text-ink-900">{{ $dok->judul }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-ink-900 font-mono text-[11px] font-semibold">
                                    Standar {{ $dok->standar }} - Butir {{ $dok->butir_ke }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-muted-600">{{ $dok->pengunggah->nama ?? 'Sistem' }}</td>
                            <td class="py-3 px-4 text-center text-muted-500 font-mono">{{ $dok->created_at ? $dok->created_at->format('d/m/Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-muted-500">Belum ada dokumen akreditasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden space-y-2.5">
            @forelse($dokumenList as $dok)
                <div class="p-3.5 rounded-xl border border-surface-border bg-slate-50 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-ink-900">{{ $dok->judul }}</span>
                        <span class="text-[10px] font-bold font-mono px-1.5 py-0.5 bg-slate-200 rounded">
                            Std {{ $dok->standar }} - Butir {{ $dok->butir_ke }}
                        </span>
                    </div>
                    <div class="text-[11px] text-muted-500 flex items-center justify-between">
                        <span>Oleh: {{ $dok->pengunggah->nama ?? 'Sistem' }}</span>
                        <span class="font-mono">{{ $dok->created_at ? $dok->created_at->format('d/m/Y') : '-' }}</span>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-xs text-muted-500">Belum ada dokumen akreditasi.</div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $dokumenList->links() }}
        </div>
    </div>
@endsection
