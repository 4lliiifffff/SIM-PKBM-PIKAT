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
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" strokeWidth="2.5" />
                </span>
                <input type="text" x-model="nilaiSearch" placeholder="Cari rombel atau mapel..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400">
            </div>
        </div>
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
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
                                    <x-komponen.ikon nama="edit" kelas="w-3.5 h-3.5" />
                                    <span>Beri Nilai</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-muted-400 font-medium">
                                <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-400">
                                    <x-komponen.ikon nama="calendar" kelas="w-6 h-6" />
                                </div>
                                Belum ada mata pelajaran rombel yang ditugaskan kepada Anda semester ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($tugasMengajar as $t)
                <div x-show="'{{ strtolower($t->nama_rombel) }} {{ strtolower($t->nama_mapel) }} {{ strtolower($t->kode_mapel) }}'.includes(nilaiSearch.toLowerCase())"
                     class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h4 class="text-sm font-bold text-ink-900 leading-tight">
                                {{ $t->nama_mapel }}
                            </h4>
                            <p class="text-[11px] font-medium text-muted-500 mt-0.5">
                                {{ $t->kode_mapel }} · KKM: {{ $t->kkm }}
                            </p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-surface-base text-ink-800 border border-surface-border font-mono uppercase">
                            {{ $t->tahun_ajaran_semester }}
                        </span>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-lg border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Rombel / Kelas</span>
                            <span class="font-semibold text-ink-900 block">{{ $t->nama_rombel }}</span>
                            <span class="text-[10px] text-muted-500">Tingkat {{ $t->tingkat }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Tahun Ajaran</span>
                            <span class="text-ink-900 font-medium block">{{ $t->tahun_ajaran_nama }}</span>
                            <span class="text-[10px] text-muted-500">{{ $t->program }}</span>
                        </div>
                    </div>

                    {{-- Tombol Aksi Mobile 44px --}}
                    <div class="pt-1">
                        <a href="{{ route('tutor.nilai.input', [$t->rombel_id, $t->mapel_id]) }}"
                           class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-xs">
                            <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                            <span>Beri & Kelola Nilai</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400 font-medium text-xs">
                    Belum ada mata pelajaran rombel yang ditugaskan kepada Anda semester ini.
                </div>
            @endforelse
        </div>
    </div>
@endsection
