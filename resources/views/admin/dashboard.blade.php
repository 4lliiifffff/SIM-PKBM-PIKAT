@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Admin')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <span class="font-medium text-[#111111]">Dashboard</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Selamat datang, {{ Auth::user()->nama }}!
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                {{ now()->isoFormat('dddd, D MMMM Y') }} — Ringkasan performa dan pengelolaan sistem SIMPIKAT.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.pmb.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#111111] hover:bg-[#333333] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Pendaftaran PMB
            </a>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                Lihat Website
            </a>
        </div>
    </div>

    {{-- Quick Stats (Bento Grid Style) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @php
            $stat = [
                [
                    'label' => 'Total Pengguna',
                    'val'   => $statistik['total_pengguna'] ?? 0,
                    'url'   => '#',
                    'color' => 'bg-[#E1F3FE] text-[#1F6C9F] border-[#BDE0FE]',
                    'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'
                ],
                [
                    'label' => 'Pesan Masuk Baru',
                    'val'   => $statistik['pesan_belum_dibaca'] ?? 0,
                    'url'   => route('admin.inbox.index'),
                    'color' => 'bg-[#FBF3DB] text-[#956400] border-[#FDE68A]',
                    'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>'
                ],
                [
                    'label' => 'Program Aktif',
                    'val'   => $statistik['program_aktif'] ?? 0,
                    'url'   => route('admin.cms.program.index'),
                    'color' => 'bg-[#EDF3EC] text-[#346538] border-[#A7F3D0]',
                    'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
                ],
                [
                    'label' => 'Postingan Terbit',
                    'val'   => $statistik['postingan_terbit'] ?? 0,
                    'url'   => route('admin.cms.postingan.index'),
                    'color' => 'bg-[#F3E8FF] text-[#701A75] border-[#E9D5FF]',
                    'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 01-2-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>'
                ],
            ];
        @endphp

        @foreach($stat as $s)
            <div class="bg-white rounded-lg border border-[#EAEAEA] p-6 transition-all duration-200 hover:border-[#D5D5D5]">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center border {{ $s['color'] }} shadow-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $s['svg'] !!}</svg>
                    </div>
                    <a href="{{ $s['url'] }}" class="text-[10px] font-bold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-colors">Detail →</a>
                </div>
                <div class="text-3xl font-bold font-mono text-[#111111] tracking-tight">{{ $s['val'] }}</div>
                <div class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mt-1.5">{{ $s['label'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Tabel Pesan Masuk Terbaru (Minimalist Bento Style) --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
        <div class="px-6 py-5 border-b border-[#EAEAEA] flex items-center justify-between">
            <div>
                <h3 class="font-bold text-[#111111] text-base">Pesan Masuk Terbaru</h3>
                <p class="text-xs text-[#787774] font-medium mt-0.5">Permintaan konsultasi & informasi dari warga belajar</p>
            </div>
            <a href="{{ route('admin.inbox.index') }}" class="text-xs font-semibold text-[#787774] hover:text-[#111111] hover:underline transition-colors">Semua Pesan →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Pengirim</th>
                        <th class="px-6 py-3.5">Nomor WA</th>
                        <th class="px-6 py-3.5">Program</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($pesanTerbaru as $p)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4 font-semibold text-[#111111]">{{ $p->nama_pengirim }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-[#787774]">{{ $p->nomor_wa }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F]">
                                    {{ $p->tujuan_program ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($p->status === 'belum_dibalas')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#FBF3DB] text-[#956400] border border-[#FDE68A]">Belum Dibalas</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDF3EC] text-[#346538] border border-[#A7F3D0]">Sudah Dibalas</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.inbox.index') }}" class="text-xs font-semibold text-[#787774] hover:text-[#111111] hover:underline transition-colors">Respon →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Belum ada pesan masuk terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
