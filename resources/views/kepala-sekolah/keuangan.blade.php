@extends('layouts.admin')

@section('judul_halaman', 'Laporan Keuangan & BOSP Pimpinan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Laporan Keuangan & BOSP</span>
    </nav>
@endsection

@section('konten')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-ink-900">Laporan Keuangan & Pembukuan Kas</h2>
            <p class="text-xs text-muted-600 mt-0.5">Ringkasan Chart of Accounts (COA) dan mutasi jurnal kas lembaga.</p>
        </div>
    </div>

    {{-- Daftar Bagan Akun (COA) --}}
    <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs mb-8">
        <h3 class="text-sm font-bold text-ink-900 mb-4 flex items-center gap-2">
            <x-komponen.ikon nama="wallet" kelas="w-4 h-4 text-amber-600" />
            Bagan Akun Standar (Chart of Accounts)
        </h3>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-hidden border border-surface-border rounded-2xl">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Kode Akun</th>
                        <th class="py-3 px-4">Nama Akun</th>
                        <th class="py-3 px-4">Kategori Akun</th>
                        <th class="py-3 px-4 text-right">Saldo Berjalan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($daftarAkun as $akun)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4 font-mono font-bold text-ink-900">{{ $akun->kode_akun }}</td>
                            <td class="py-3 px-4 font-medium text-ink-900">{{ $akun->nama_akun }}</td>
                            <td class="py-3 px-4 text-muted-600 capitalize">{{ str_replace('_', ' ', $akun->kategori) }}</td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-ink-900">
                                Rp {{ number_format((float)$akun->saldo_berjalan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-muted-500">Belum ada data bagan akun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden space-y-2.5">
            @forelse($daftarAkun as $akun)
                <div class="p-3.5 rounded-xl border border-surface-border bg-slate-50 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-mono font-bold text-ink-900 block">{{ $akun->kode_akun }} - {{ $akun->nama_akun }}</span>
                        <span class="text-[10px] text-muted-500 capitalize">{{ str_replace('_', ' ', $akun->kategori) }}</span>
                    </div>
                    <span class="text-xs font-mono font-bold text-ink-900">
                        Rp {{ number_format((float)$akun->saldo_berjalan, 0, ',', '.') }}
                    </span>
                </div>
            @empty
                <div class="p-4 text-center text-xs text-muted-500">Belum ada data bagan akun.</div>
            @endforelse
        </div>
    </div>
@endsection
