@extends('layouts.admin')

@section('judul_halaman', 'Penilaian Siswa')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-[#111111] transition-colors">Tutor</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Penilaian Siswa</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
            Penilaian Siswa
        </h1>
        <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
            Daftar rombongan belajar dan mata pelajaran yang Anda ampu semester ini.
        </p>
    </div>

    @if(session('sukses') || session('pesan_sukses'))
        <div class="alert alert-sukses mb-6 flex items-center gap-2 p-4 rounded-2xl bg-[#EDF3EC] border border-[#A7F3D0] text-[#346538] text-sm">
            <span>✓</span>
            <p class="font-semibold">{{ session('sukses') ?? session('pesan_sukses') }}</p>
        </div>
    @endif

    {{-- Daftar Tugas Mengajar --}}
    <div x-data="{ nilaiSearch: '' }" class="bg-white rounded-2xl border border-[#EAEAEA] overflow-hidden shadow-xs">
        <div class="px-6 py-5 border-b border-[#EAEAEA] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h3 class="font-bold text-[#111111] text-base">Jadwal & Tugas Mengajar Anda</h3>
            <div class="relative w-full sm:max-w-xs">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" x-model="nilaiSearch" placeholder="Cari rombel atau mapel..." class="w-full pl-9 pr-4 py-2 text-xs border border-[#EAEAEA] rounded-lg bg-white text-[#111111] focus:outline-none focus:border-[#111111] focus:ring-1 focus:ring-[#111111] placeholder-[#A09F9C]">
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774] border-collapse">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Nama Rombel / Kelas</th>
                        <th class="px-6 py-3.5">Mata Pelajaran</th>
                        <th class="px-6 py-3.5">Semester / Tahun Ajaran</th>
                        <th class="px-6 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($tugasMengajar as $t)
                        <tr x-show="'{{ strtolower($t->nama_rombel) }} {{ strtolower($t->nama_mapel) }} {{ strtolower($t->kode_mapel) }}'.includes(nilaiSearch.toLowerCase())"
                            class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-[#111111]">{{ $t->nama_rombel }}</div>
                                <div class="text-[10px] text-[#A09F9C] font-mono mt-0.5">Tingkat {{ $t->tingkat }} · {{ $t->program }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-[#111111]">{{ $t->nama_mapel }}</div>
                                <div class="text-[10px] text-[#A09F9C] font-mono mt-0.5">{{ $t->kode_mapel }} · KKM: {{ $t->kkm }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-[#787774]">
                                <div>{{ $t->tahun_ajaran_nama }}</div>
                                <div class="text-[10px] text-[#A09F9C] uppercase font-mono mt-0.5">{{ $t->tahun_ajaran_semester }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('tutor.nilai.input', [$t->rombel_id, $t->mapel_id]) }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                                    ✍ Beri Nilai Akhir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-[#A09F9C] font-medium">
                                <div class="w-12 h-12 rounded-full bg-[#F5F5F4] flex items-center justify-center mx-auto mb-3 text-[#787774]">
                                    📅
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
