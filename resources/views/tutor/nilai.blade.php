@extends('layouts.admin')

@section('judul_halaman', 'Penilaian Siswa')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Penilaian Siswa</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            Penilaian Siswa
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Daftar rombongan belajar dan mata pelajaran yang Anda ampu semester ini.
        </p>
    </div>

    @if(session('sukses') || session('pesan_sukses'))
        <div class="alert alert-sukses mb-6 flex items-center gap-2 p-4 rounded-2xl bg-status-success-bg border border-status-success-border text-status-success text-sm">
            <span>✓</span>
            <p class="font-semibold">{{ session('sukses') ?? session('pesan_sukses') }}</p>
        </div>
    @endif

    {{-- Daftar Tugas Mengajar --}}
    <div x-data="{ nilaiSearch: '' }" class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
        <div class="px-6 py-5 border-b border-surface-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h3 class="font-bold text-ink-900 text-base">Jadwal & Tugas Mengajar Anda</h3>
            <div class="relative w-full sm:max-w-xs">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" x-model="nilaiSearch" placeholder="Cari rombel atau mapel..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400">
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600 border-collapse">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Nama Rombel / Kelas</th>
                        <th class="px-6 py-3.5">Mata Pelajaran</th>
                        <th class="px-6 py-3.5">Semester / Tahun Ajaran</th>
                        <th class="px-6 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($tugasMengajar as $t)
                        <tr x-show="'{{ strtolower($t->nama_rombel) }} {{ strtolower($t->nama_mapel) }} {{ strtolower($t->kode_mapel) }}'.includes(nilaiSearch.toLowerCase())"
                            class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-ink-900">{{ $t->nama_rombel }}</div>
                                <div class="text-[10px] text-muted-400 font-mono mt-0.5">Tingkat {{ $t->tingkat }} · {{ $t->program }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-ink-900">{{ $t->nama_mapel }}</div>
                                <div class="text-[10px] text-muted-400 font-mono mt-0.5">{{ $t->kode_mapel }} · KKM: {{ $t->kkm }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-muted-600">
                                <div>{{ $t->tahun_ajaran_nama }}</div>
                                <div class="text-[10px] text-muted-400 uppercase font-mono mt-0.5">{{ $t->tahun_ajaran_semester }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('tutor.nilai.input', [$t->rombel_id, $t->mapel_id]) }}" class="btn-action-edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    <span>Beri Nilai</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-muted-400 font-medium">
                                <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                Belum ada mata pelajaran rombel yang ditugaskan kepada Anda semester ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
