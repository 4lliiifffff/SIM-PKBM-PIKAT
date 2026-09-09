@extends('layouts.admin')

@section('judul_halaman', 'Executive Dashboard')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Eksekutif & Manajemen Mutu</span>
    </nav>
@endsection

@section('konten')
    {{-- ── 1. HEADER UTAMA & KONTROL CEPAT ──────────────────────────────────────── --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 text-white rounded-full text-[11px] font-bold tracking-wide uppercase mb-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Pusat Kendali Manajemen Mutu PKBM
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-slate-900 tracking-tight">
                Selamat Datang, {{ Auth::user()->nama }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                {{ now()->isoFormat('dddd, D MMMM Y') }} — Ringkasan analitik kepatuhan 8 Standar Nasional Pendidikan, pertumbuhan peserta didik, dan tata kelola keuangan.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5">
            <a href="{{ route('admin.akreditasi.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-xs transition-all duration-200 w-full sm:w-auto">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                Audit 8 Standar SNP
            </a>
            <a href="{{ route('admin.akreditasi.keuangan.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-black shadow-xs transition-all w-full sm:w-auto">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Buku Kas & BOP
            </a>
            <a href="{{ route('admin.pmb.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-black shadow-xs transition-all w-full sm:w-auto">
                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                PMB ({{ $statistik['pmb_baru'] }})
            </a>
        </div>
    </div>

    {{-- ── 2. EXECUTIVE DECISION & ACTION RECOMMENDATIONS ─────────────────────── --}}
    @if(count($rekomendasiKeputusan) > 0)
        <div class="mb-8">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Tindak Lanjut & Rekomendasi Keputusan Manajemen
                </h3>
                <span class="text-[11px] text-slate-400">{{ count($rekomendasiKeputusan) }} Rekomendasi Aktif</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($rekomendasiKeputusan as $rek)
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                        <div>
                            <div class="flex items-center justify-between mb-2.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $rek['badge'] }}">
                                    {{ $rek['kategori'] }}
                                </span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                    Prioritas: {{ $rek['prioritas'] }}
                                </span>
                            </div>
                            <h4 class="font-bold text-slate-900 text-sm leading-snug mb-1.5">{{ $rek['judul'] }}</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">{{ $rek['rekomendasi'] }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                            <a href="{{ $rek['url'] }}" class="inline-flex items-center text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                {{ $rek['cta'] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ── 3. EXECUTIVE KPI CARDS (4 KOLOM BENTO GRID) ────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- KPI 1: Kepatuhan 8 Standar SNP --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-blue-300 hover:shadow-sm transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-blue-50 text-blue-600 border border-blue-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $statistik['predikat_akreditasi'] }}
                </span>
            </div>
            <div class="text-3xl font-black font-mono text-slate-900 tracking-tight">{{ $statistik['akreditasi_persen'] }}%</div>
            <div class="text-xs font-semibold text-slate-500 mt-1">Kepatuhan 8 Standar SNP</div>
            <div class="text-[10px] text-slate-400 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
                <span>Standar Mutu BAN-PDM</span>
                <a href="{{ route('admin.akreditasi.dashboard') }}" class="font-bold text-blue-600 hover:underline">Detail Standar →</a>
            </div>
        </div>

        {{-- KPI 2: Populasi Warga Belajar --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-indigo-300 hover:shadow-sm transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-indigo-50 text-indigo-600 border border-indigo-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <a href="{{ route('admin.buku_induk.index') }}" class="text-[11px] font-bold text-slate-400 hover:text-indigo-600">Buku Induk →</a>
            </div>
            <div class="text-3xl font-black font-mono text-slate-900 tracking-tight">{{ $statistik['total_siswa'] }}</div>
            <div class="text-xs font-semibold text-slate-500 mt-1">Warga Belajar Terdaftar</div>
            <div class="text-[10px] text-slate-400 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
                <span>{{ $statistik['total_program'] }} Program Layanan</span>
                <span class="text-emerald-600 font-bold">+{{ $statistik['pmb_baru'] }} Pendaftar PMB</span>
            </div>
        </div>

        {{-- KPI 3: Likuiditas & Arus Kas --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-emerald-300 hover:shadow-sm transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <a href="{{ route('admin.akreditasi.keuangan.index') }}" class="text-[11px] font-bold text-slate-400 hover:text-emerald-600">Keuangan →</a>
            </div>
            <div class="text-2xl sm:text-3xl font-black font-mono text-slate-900 tracking-tight">
                Rp {{ number_format($statistik['saldo_kas'], 0, ',', '.') }}
            </div>
            <div class="text-xs font-semibold text-slate-500 mt-1">Saldo Kas Operasional</div>
            <div class="text-[10px] text-slate-400 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
                <span>Penerimaan: Rp {{ number_format($statistik['kas_masuk'], 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- KPI 4: Sarana & Tenaga Pendidik --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-amber-300 hover:shadow-sm transition-all">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-amber-50 text-amber-600 border border-amber-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <a href="{{ route('admin.akreditasi.sarpras.index') }}" class="text-[11px] font-bold text-slate-400 hover:text-amber-600">Sarpras →</a>
            </div>
            <div class="text-3xl font-black font-mono text-slate-900 tracking-tight">{{ $statistik['total_ruangan'] }} <span class="text-sm font-sans font-normal text-slate-500">Ruangan</span></div>
            <div class="text-xs font-semibold text-slate-500 mt-1">{{ $statistik['total_tutor'] }} Tutor Bersertifikat PNF</div>
            <div class="text-[10px] text-slate-400 mt-2 pt-2 border-t border-slate-100 flex items-center justify-between">
                <span>Gedung Milik Sendiri (SHM)</span>
                <span class="text-amber-600 font-bold">{{ $statistik['total_alat'] }} Unit Sarana</span>
            </div>
        </div>
    </div>

    {{-- ── 4. ANALISIS STRATEGIS 8 STANDAR NASIONAL PENDIDIKAN (SNP) ──────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        {{-- Grafik Komparasi 8 Standar SNP --}}
        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div class="mb-4 pb-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Tingkat Kepatuhan 8 Standar SNP
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Evaluasi kesiapan per pilar Standar Nasional Pendidikan</p>
                </div>
                <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100">
                    Rata-rata: {{ $statistik['akreditasi_persen'] }}%
                </span>
            </div>

            <div class="h-72 w-full relative">
                <canvas id="chartStandarAkreditasi"></canvas>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-center text-xs text-slate-500">
                Target Standar Akreditasi Unggul BAN-PDM: Minimal 85% di setiap standar
            </div>
        </div>

        {{-- Breakdown 8 Standar Table & Direct Actions --}}
        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div class="mb-3 pb-3 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Rincian Kategori Standar Mutu</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Status kelengkapan dan navigasi cepat ke modul</p>
                </div>
                <a href="{{ route('admin.akreditasi.dashboard') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">Audit Lengkap →</a>
            </div>

            <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                @foreach($standarBreakdown as $sb)
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 hover:bg-slate-100/80 transition-all flex items-center justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-900 truncate">{{ $sb['nama'] }}</span>
                                <span class="px-2 py-0.2 rounded-md text-[9px] font-bold uppercase border {{ $sb['badgeClass'] }}">
                                    {{ $sb['status'] }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ $sb['deskripsi'] }}</div>
                            <div class="w-full bg-slate-200 rounded-full h-1.5 mt-2">
                                <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $sb['persen'] }}%"></div>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="text-xs font-black font-mono text-slate-900">{{ $sb['persen'] }}%</div>
                            <a href="{{ $sb['url'] }}" class="text-[11px] font-bold text-blue-600 hover:text-blue-800 mt-1 inline-block">
                                Kelola →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 pt-3 border-t border-slate-100 text-right">
                <a href="{{ route('admin.akreditasi.dashboard') }}" class="text-xs font-bold text-slate-700 hover:text-black">
                    Lihat Matriks Instrumen Akreditasi →
                </a>
            </div>
        </div>
    </div>

    {{-- ── 5. ANALISIS FINANSIAL & KAPASITAS PROGRAM PENDIDIKAN ────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        {{-- Grafik Arus Kas & Tren Anggaran --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                        Arus Kas & Realisasi Anggaran Operasional ({{ date('Y') }})
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Analisis tren likuiditas: Penerimaan BOP/Swadana vs Belanja Operasional Lembaga</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold">
                    <span class="flex items-center gap-1.5 text-emerald-600">
                        <span class="w-3 h-3 rounded-sm bg-emerald-500"></span> Penerimaan Kas
                    </span>
                    <span class="flex items-center gap-1.5 text-rose-500">
                        <span class="w-3 h-3 rounded-sm bg-rose-400"></span> Belanja Kas
                    </span>
                </div>
            </div>

            <div class="h-64 w-full relative">
                <canvas id="chartKeuangan"></canvas>
            </div>
        </div>

        {{-- Grafik Distribusi & Kapasitas Siswa --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="mb-4 pb-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                        </svg>
                        Kapasitas & Alokasi Program
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Proporsi warga belajar per program layanan</p>
                </div>

                <div class="h-48 w-full relative flex items-center justify-center">
                    <canvas id="chartProgramSiswa"></canvas>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                <a href="{{ route('admin.buku_induk.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">
                    Kelola Rombel & Data Siswa di Buku Induk →
                </a>
            </div>
        </div>
    </div>

    {{-- ── 6. FEED OPERASIONAL: PESAN KONSULTASI & AGENDA KALENDER ─────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Tabel Permintaan Konsultasi & PMB --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="px-6 py-4.5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Konsultasi & PMB Masuk</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Permintaan info pendaftaran dari calon warga belajar</p>
                </div>
                <a href="{{ route('admin.inbox.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">Semua Pesan →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Pengirim</th>
                            <th class="px-5 py-3">Program Pilihan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($pesanTerbaru as $p)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $p->nama_pengirim }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono">{{ $p->nomor_wa }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-blue-50 text-blue-700">
                                        {{ $p->tujuan_program ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($p->status === 'belum_dibalas')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">Perlu Direspon</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah Dibalas</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.inbox.index') }}" class="text-xs font-bold text-slate-700 hover:text-blue-600">Respon WA →</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada pesan masuk terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Agenda Kalender Pendidikan Terdekat --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base">Agenda Akademik Terdekat</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Jadwal penting kalender pendidikan aktif</p>
                    </div>
                    <a href="{{ route('admin.akreditasi.kurikulum.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">Kalender →</a>
                </div>

                <div class="space-y-3">
                    @forelse($agendaMendatang as $agenda)
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="w-10 h-10 rounded-lg flex flex-col items-center justify-center bg-white border border-slate-200 font-mono flex-shrink-0">
                                <span class="text-[9px] font-bold text-slate-400 uppercase leading-none">{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->translatedFormat('M') }}</span>
                                <span class="text-sm font-black text-slate-900 leading-tight">{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-bold text-slate-900 truncate">{{ $agenda->nama_kegiatan }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->isoFormat('D MMM Y') }}
                                    @if($agenda->tanggal_selesai && $agenda->tanggal_selesai !== $agenda->tanggal_mulai)
                                        — {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->isoFormat('D MMM Y') }}
                                    @endif
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider
                                @if($agenda->jenis === 'ujian') bg-purple-50 text-purple-700 border border-purple-200
                                @elseif($agenda->jenis === 'libur') bg-rose-50 text-rose-700 border border-rose-200
                                @else bg-emerald-50 text-emerald-700 border border-emerald-200 @endif">
                                {{ $agenda->jenis }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">Belum ada agenda terdaftar dalam waktu dekat.</div>
                    @endforelse
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                <a href="{{ route('admin.akreditasi.kurikulum.index') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900">
                    Tambah Jadwal Agenda →
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Load Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ── CHART 1: KETERCAPAIAN 8 STANDAR SNP (BAR CHART) ──────────────────────
    const ctxStandar = document.getElementById('chartStandarAkreditasi');
    if (ctxStandar) {
        new Chart(ctxStandar, {
            type: 'bar',
            data: {
                labels: {!! json_encode($standarLabels) !!},
                datasets: [{
                    label: 'Tingkat Kepatuhan (%)',
                    data: {!! json_encode($standarValues) !!},
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.85)',
                        'rgba(16, 185, 129, 0.85)',
                        'rgba(99, 102, 241, 0.85)',
                        'rgba(245, 158, 11, 0.85)',
                        'rgba(236, 72, 153, 0.85)',
                        'rgba(14, 165, 233, 0.85)',
                        'rgba(168, 85, 247, 0.85)',
                        'rgba(20, 184, 166, 0.85)'
                    ],
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Kepatuhan: ' + context.raw + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) { return value + '%'; },
                            font: { size: 11 }
                        },
                        grid: { color: '#F1F5F9' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: 'bold' } }
                    }
                }
            }
        });
    }

    // ── CHART 2: DISTRIBUSI SISWA PER PROGRAM (DOUGHNUT) ────────────────────
    const ctxProgram = document.getElementById('chartProgramSiswa');
    if (ctxProgram) {
        new Chart(ctxProgram, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartProgramLabels) !!},
                datasets: [{
                    data: {!! json_encode($chartProgramData) !!},
                    backgroundColor: [
                        '#3B82F6',
                        '#10B981',
                        '#6366F1',
                        '#F59E0B'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { size: 11, weight: 'bold' },
                            padding: 14
                        }
                    }
                },
                cutout: '68%'
            }
        });
    }

    // ── CHART 3: ARUS KAS BULANAN (BAR CHART) ───────────────────────────────
    const ctxKeuangan = document.getElementById('chartKeuangan');
    if (ctxKeuangan) {
        const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        const dataMasuk   = {!! json_encode(array_values($kasMasukBulanan)) !!};
        const dataKeluar  = {!! json_encode(array_values($kasKeluarBulanan)) !!};

        new Chart(ctxKeuangan, {
            type: 'bar',
            data: {
                labels: bulanLabels,
                datasets: [
                    {
                        label: 'Kas Masuk',
                        data: dataMasuk,
                        backgroundColor: 'rgba(16, 185, 129, 0.85)',
                        borderRadius: 6,
                    },
                    {
                        label: 'Kas Keluar',
                        data: dataKeluar,
                        backgroundColor: 'rgba(244, 63, 94, 0.75)',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let val = context.raw || 0;
                                return ' ' + context.dataset.label + ': Rp ' + val.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000) + ' Jt';
                                }
                                return 'Rp ' + value;
                            },
                            font: { size: 10 }
                        },
                        grid: { color: '#F1F5F9' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    }
});
</script>
@endpush
