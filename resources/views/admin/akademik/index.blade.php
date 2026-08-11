@extends('layouts.admin')

@section('judul_halaman', 'Master Data Akademik & Rombel')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.beranda') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Akademik & Rombel</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Master Data Akademik & Rombel
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Kelola rombongan belajar, tahun ajaran aktif, dan mata pelajaran kesetaraan.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Card Rombongan Belajar --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden mb-8">
        <div class="px-6 py-5 border-b border-[#EAEAEA] flex items-center justify-between">
            <h3 class="font-bold text-[#111111] text-base">Rombongan Belajar (Rombel) Aktif</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Nama Rombel</th>
                        <th class="px-6 py-3.5">Program</th>
                        <th class="px-6 py-3.5">Tingkat</th>
                        <th class="px-6 py-3.5">Tahun Ajaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($rombel as $r)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4 font-semibold text-[#111111]">{{ $r->nama_rombel }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F]">{{ $r->program }}</span>
                            </td>
                            <td class="px-6 py-4 font-medium text-[#475569]">Kelas {{ $r->tingkat }}</td>
                            <td class="px-6 py-4 text-xs font-semibold text-[#787774]">{{ $r->tahunAjaran->nama ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Belum ada rombel terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
