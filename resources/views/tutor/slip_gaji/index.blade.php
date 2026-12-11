@extends('layouts.admin')

@section('judul_halaman', 'Honorarium & Slip Gaji')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Honor & Slip Gaji</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Rekapitulasi Honor & Slip Gaji
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Transparansi perhitungan honorarium mengajar berdasarkan SK Tarif Penggajian Kepala Sekolah dan rekonsiliasi presensi mengajar.
            </p>
        </div>
        <div>
            <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-200">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Total Honor Diterima</span>
                <span class="text-xl font-bold text-emerald-950 font-mono block mt-0.5">
                    Rp {{ number_format((float) $totalAkumulasiHonor, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Daftar Slip Gaji --}}
    <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs mb-8">
        <div class="px-5 py-4 border-b border-surface-border bg-slate-50/50 flex items-center justify-between">
            <h3 class="font-bold text-ink-900 text-sm sm:text-base">Riwayat Dokumen Slip Gaji Bulanan</h3>
            <span class="text-xs font-mono text-muted-500">Tercatat {{ $daftarSlip->total() }} Periode</span>
        </div>

        {{-- 1. Tampilan Desktop (Tabel Tabular) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600 border-collapse">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Periode & Nomor Slip</th>
                        <th class="px-6 py-3.5">Honor Tutorial</th>
                        <th class="px-6 py-3.5">Honor Tambahan</th>
                        <th class="px-6 py-3.5">Potongan</th>
                        <th class="px-6 py-3.5">Grand Total</th>
                        <th class="px-6 py-3.5">Status Pembayaran</th>
                        <th class="px-6 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($daftarSlip as $slip)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-ink-900 text-sm">
                                    {{ $slip->nama_periode }}
                                </div>
                                <div class="text-[11px] text-muted-400 font-mono mt-0.5">
                                    {{ $slip->nomor_slip }} · SK: {{ $slip->sk ? $slip->sk->nomor_sk : 'SK Standar' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-slate-700">
                                Rp {{ number_format((float) $slip->total_honor_tutorial, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-slate-700">
                                Rp {{ number_format((float) $slip->total_honor_tambahan, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-rose-600">
                                @if($slip->total_potongan > 0)
                                    -Rp {{ number_format((float) $slip->total_potongan, 0, ',', '.') }}
                                @else
                                    Rp 0
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono font-bold text-sm text-[#1B3A78]">
                                Rp {{ number_format((float) $slip->grand_total_diterima, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($slip->status === 'dibayarkan')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Lunas / Ditransfer
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                        Disetujui
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-komponen.ui.tombol tautan="{{ route('tutor.slip_gaji.cetak', $slip->id) }}" target="_blank" varian="primary" ukuran="xs" ikon="file-pdf">
                                    Cetak Slip PDF
                                </x-komponen.ui.tombol>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-muted-400">
                                <x-komponen.ikon nama="cash" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                                Belum ada dokumen slip gaji yang disetujui atau dibayarkan untuk akun Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 2. Tampilan Mobile (Table-to-Card Pattern) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($daftarSlip as $slip)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h4 class="text-sm font-bold text-ink-900">
                                {{ $slip->nama_periode }}
                            </h4>
                            <p class="text-[11px] text-muted-500 font-mono mt-0.5">
                                {{ $slip->nomor_slip }} · SK: {{ $slip->sk ? $slip->sk->nomor_sk : 'SK Standar' }}
                            </p>
                        </div>
                        @if($slip->status === 'dibayarkan')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">
                                Lunas
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 shrink-0">
                                Disetujui
                            </span>
                        @endif
                    </div>

                    <div class="p-3 bg-surface-base rounded-xl border border-surface-border space-y-1.5 text-xs">
                        <div class="flex justify-between text-muted-600">
                            <span>Honor Tutorial (Jam Mengajar):</span>
                            <span class="font-mono text-ink-900">Rp {{ number_format((float) $slip->total_honor_tutorial, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-muted-600">
                            <span>Honor Tambahan (Rapor/Tugas):</span>
                            <span class="font-mono text-ink-900">Rp {{ number_format((float) $slip->total_honor_tambahan, 0, ',', '.') }}</span>
                        </div>
                        @if($slip->total_potongan > 0)
                            <div class="flex justify-between text-rose-600">
                                <span>Potongan:</span>
                                <span class="font-mono">-Rp {{ number_format((float) $slip->total_potongan, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="pt-2 border-t border-surface-border flex justify-between font-bold text-sm text-[#1B3A78]">
                            <span>Grand Total Diterima:</span>
                            <span class="font-mono">Rp {{ number_format((float) $slip->grand_total_diterima, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div>
                        <x-komponen.ui.tombol tautan="{{ route('tutor.slip_gaji.cetak', $slip->id) }}" target="_blank" varian="primary" ukuran="sm" ikon="file-pdf" kelas="w-full justify-center min-h-[44px]">
                            Buka & Cetak Slip Gaji PDF
                        </x-komponen.ui.tombol>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400">
                    <x-komponen.ikon nama="cash" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                    Belum ada slip gaji yang disetujui.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($daftarSlip->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $daftarSlip->links() }}
            </div>
        @endif
    </div>
@endsection
