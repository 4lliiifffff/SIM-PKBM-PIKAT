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
                {{ now()->isoFormat('dddd, D MMMM Y') }} - Ringkasan analitik kepatuhan 8 Standar Nasional Pendidikan, pertumbuhan peserta didik, dan tata kelola keuangan.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5">
            <a href="{{ route('admin.akreditasi.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-xs transition-all duration-200 w-full sm:w-auto">
                <x-komponen.ikon nama="shield" kelas="w-4 h-4 text-emerald-400" />
                Audit 8 Standar SNP
            </a>
            <a href="{{ route('admin.keuangan.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-black shadow-xs transition-all w-full sm:w-auto">
                <x-komponen.ikon nama="wallet" kelas="w-4 h-4 text-emerald-600" />
                Buku Besar & Keuangan
            </a>
            <a href="{{ route('admin.pmb.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-700 hover:text-black shadow-xs transition-all w-full sm:w-auto">
                <x-komponen.ikon nama="users" kelas="w-4 h-4 text-amber-500" />
                PMB ({{ $statistik['pmb_baru'] }})
            </a>
        </div>
    </div>

    {{-- ── 2. EXECUTIVE DECISION & ACTION RECOMMENDATIONS ─────────────────────── --}}
    @if(count($rekomendasiKeputusan) > 0)
        <div class="mb-8">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                    <x-komponen.ikon nama="bolt" kelas="w-4 h-4 text-indigo-600" />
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
                    <x-komponen.ikon nama="shield" kelas="w-5 h-5" />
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
                    <x-komponen.ikon nama="users" kelas="w-5 h-5" />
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
                    <x-komponen.ikon nama="cash" kelas="w-5 h-5" />
                </div>
                <a href="{{ route('admin.keuangan.index') }}" class="text-[11px] font-bold text-slate-400 hover:text-emerald-600">Keuangan →</a>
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
                    <x-komponen.ikon nama="building" kelas="w-5 h-5" />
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
                        <x-komponen.ikon nama="chart" kelas="w-5 h-5 text-blue-600" />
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
                        <x-komponen.ikon nama="chart" kelas="w-5 h-5 text-emerald-600" />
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
                        <x-komponen.ikon nama="academic" kelas="w-5 h-5 text-indigo-600" />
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
            {{-- TAMPILAN DESKTOP (TABEL) --}}
            <div class="hidden md:block overflow-x-auto">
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
                                    <a href="{{ route('admin.inbox.index') }}" class="text-xs font-bold text-slate-700 hover:text-blue-600">Respon WA &rarr;</a>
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

            {{-- TAMPILAN MOBILE (CARD VIEW) --}}
            <div class="block md:hidden divide-y divide-slate-100">
                @forelse($pesanTerbaru as $p)
                    <div class="p-4 space-y-2.5 bg-white hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">{{ $p->nama_pengirim }}</h4>
                                <div class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $p->nomor_wa }}</div>
                            </div>
                            <div>
                                @if($p->status === 'belum_dibalas')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-700 border border-amber-200">Perlu Direspon</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah Dibalas</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs py-2 px-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Tujuan Program</span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-blue-50 text-blue-700">{{ $p->tujuan_program ?? 'Umum' }}</span>
                        </div>

                        <div class="pt-1">
                            <a href="{{ route('admin.inbox.index') }}" 
                               class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-navy-50 hover:bg-navy-100 text-navy-800 rounded-xl text-xs font-bold border border-navy-100 transition-colors">
                                <x-komponen.ikon nama="chat" kelas="w-4 h-4 text-navy-700" />
                                <span>Buka Pesan & Respon WA</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400 text-xs font-medium">Belum ada pesan masuk terbaru.</div>
                @endforelse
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
                                        - {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->isoFormat('D MMM Y') }}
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
