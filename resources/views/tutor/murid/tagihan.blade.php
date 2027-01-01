@extends('layouts.admin')

@section('judul_halaman', 'Tagihan Murid Binaan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <a href="{{ route('tutor.murid.index') }}" class="hover:text-ink-900 transition-colors">Murid Binaan</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Tagihan Murid</span>
    </nav>
@endsection

@section('konten')
@php
    $opsiStatus = [
        'semua' => 'Semua Status Tagihan',
        'ditangguhkan' => 'Akun Ditangguhkan',
        'menunggak' => 'Ada Tunggakan Jatuh Tempo',
        'dicicil' => 'Sedang Diangsur',
        'belum_dibayar' => 'Belum Dibayar',
        'lunas' => 'Lunas 100%',
        'belum_ada' => 'Belum Ada Tagihan',
    ];
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Pantauan Tagihan Murid Binaan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Informasi status tagihan Semester (3 Bulan: 50%/25%/25%) dan SPP (6 Bulan) khusus murid yang Anda ampu. Tampilan bersifat informasi saja (read-only).
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full md:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('tutor.murid.index') }}" varian="secondary" ukuran="md" ikon="users" kelas="w-full sm:w-auto">
                Direktori Murid Binaan
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- 4 KPI Ringkas --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Murid Binaan</span>
            <div class="text-2xl font-black text-slate-900 font-mono mt-1.5">{{ $ringkasanStat['total_murid'] }}</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Sesuai rombel &amp; mapel diampu</p>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Lunas</span>
            <div class="text-2xl font-black text-emerald-700 font-mono mt-1.5">{{ $ringkasanStat['lunas'] }}</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Seluruh tagihan aktif lunas</p>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Perlu Perhatian</span>
            <div class="text-2xl font-black text-amber-700 font-mono mt-1.5">{{ $ringkasanStat['menunggak'] }}</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Tunggakan Rp {{ number_format($ringkasanStat['total_tunggakan'], 0, ',', '.') }}</p>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Akun Ditangguhkan</span>
            <div class="text-2xl font-black text-rose-700 font-mono mt-1.5">{{ $ringkasanStat['ditangguhkan'] }}</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Menunggu penyelesaian ke TU</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('tutor.murid.tagihan') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-6">
                <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Cari Murid Binaan</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </span>
                    <input type="text" name="q" value="{{ $cari }}" placeholder="Nama murid, NISN, atau NIS..." class="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-xl min-h-[44px]">
                </div>
            </div>
            <div class="sm:col-span-4">
                <x-komponen.ui.dropdown-searchable
                    name="status_tagihan"
                    id="filter-tutor-status-tagihan"
                    label="Status Tagihan"
                    :opsi="$opsiStatus"
                    :value="$statusFilter"
                    :autoSubmit="true"
                    ukuran="md"
                />
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="search" kelas="w-full">
                    Cari
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>

    {{-- Daftar Rekap Tagihan Murid Binaan --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Murid &amp; Status Akun</th>
                        <th class="px-4 py-3.5">Tagihan Semester (3 Bln)</th>
                        <th class="px-4 py-3.5">Tagihan SPP (6 Bln)</th>
                        <th class="px-4 py-3.5 text-right">Terbayar / Sisa</th>
                        <th class="px-4 py-3.5 text-right">Tunggakan</th>
                        <th class="px-5 py-3.5 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rekapTagihan as $row)
                        @php
                            $m = $row['murid'];
                            $rSem = $row['rincian_semester'];
                            $rSpp = $row['rincian_spp'];
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-900">{{ $m->nama_lengkap }}</div>
                                <div class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $m->program_pendidikan }} (Kelas {{ $m->tingkat_kelas ?? '-' }})</div>
                                <div class="mt-1">
                                    @if($row['ditangguhkan'])
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Akun Ditangguhkan</span>
                                    @elseif($row['dispensasi'])
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Dispensasi Aktif</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Akun Aktif</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($rSem)
                                    <div class="font-bold text-slate-900">{{ $rSem['bulan_lunas'] }}/{{ $rSem['total_bulan_aktif'] }} Angsuran Lunas</div>
                                    <div class="flex items-center gap-1 mt-1">
                                        @foreach($rSem['daftar_bulan'] as $b)
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $b['status_visual'] === 'lunas' ? 'bg-emerald-100 text-emerald-800' : ($b['status_visual'] === 'menunggak' ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-600') }}">
                                                {{ (int) ($b['persentase_angsuran'] ?? 0) }}%
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400">Belum diterbitkan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($rSpp)
                                    <div class="font-bold text-slate-900">{{ $rSpp['bulan_lunas'] }}/{{ $rSpp['total_bulan_aktif'] }} Bulan Lunas</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Sisa Rp {{ number_format($rSpp['sisa_semester'], 0, ',', '.') }}</div>
                                @else
                                    <span class="text-slate-400">Belum diterbitkan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono">
                                <div class="text-emerald-700 font-bold">Rp {{ number_format($row['total_terbayar'], 0, ',', '.') }}</div>
                                <div class="text-[11px] text-slate-500">Sisa Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono font-bold {{ $row['tunggakan_berjalan'] > 0 ? 'text-rose-700' : 'text-slate-400' }}">
                                Rp {{ number_format($row['tunggakan_berjalan'], 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <x-komponen.ui.tombol tautan="{{ route('tutor.murid.detail', ['murid' => $m->id, 'tab' => 'tagihan']) }}" varian="secondary" ukuran="xs" ikon="eye">
                                    Lihat Rincian
                                </x-komponen.ui.tombol>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada murid binaan yang cocok dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards (Mandatory Table-to-Card) --}}
        <div class="block md:hidden divide-y divide-slate-100">
            @forelse($rekapTagihan as $row)
                @php
                    $m = $row['murid'];
                    $rSem = $row['rincian_semester'];
                    $rSpp = $row['rincian_spp'];
                @endphp
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-slate-900">{{ $m->nama_lengkap }}</h4>
                            <p class="text-[11px] text-slate-500">{{ $m->program_pendidikan }} (Kelas {{ $m->tingkat_kelas ?? '-' }})</p>
                        </div>
                        @if($row['ditangguhkan'])
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">Ditangguhkan</span>
                        @elseif($row['tunggakan_berjalan'] > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">Menunggak</span>
                        @elseif($row['status_ringkas'] === 'lunas')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">Lunas</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 shrink-0">Berjalan</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Semester (3 Bln)</span>
                            <span class="font-bold text-slate-800">{{ $rSem ? $rSem['bulan_lunas'] . '/' . $rSem['total_bulan_aktif'] . ' Lunas' : '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">SPP (6 Bln)</span>
                            <span class="font-bold text-slate-800">{{ $rSpp ? $rSpp['bulan_lunas'] . '/' . $rSpp['total_bulan_aktif'] . ' Lunas' : '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Sisa Kewajiban</span>
                            <span class="font-mono font-bold text-slate-900">Rp {{ number_format($row['sisa_kewajiban'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Tunggakan</span>
                            <span class="font-mono font-bold {{ $row['tunggakan_berjalan'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($row['tunggakan_berjalan'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <x-komponen.ui.tombol tautan="{{ route('tutor.murid.detail', ['murid' => $m->id, 'tab' => 'tagihan']) }}" varian="secondary" ukuran="md" ikon="eye" kelas="w-full">
                        Lihat Detail Tagihan Murid
                    </x-komponen.ui.tombol>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">
                    Tidak ada murid binaan yang cocok dengan kriteria filter.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
