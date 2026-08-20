@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Asesmen Akreditasi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Asesor</span>
    </nav>
@endsection

@section('konten')
    {{-- Kartu Sambutan & Status Asesor --}}
    <div class="bg-white border border-surface-border p-8 rounded-3xl shadow-xs mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6"
         style="background: linear-gradient(135deg, rgba(245,158,11,0.05) 0%, transparent 60%);">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-gold-100 text-gold-800 text-[11px] font-bold rounded-full mb-3 border border-gold-200">
                <span class="w-2 h-2 rounded-full bg-gold-600 animate-pulse"></span>
                Mode Auditor / Asesor BAN-PNF
            </div>
            <h2 class="text-2xl font-bold text-ink-900 mb-2">
                Selamat Datang, {{ $asesor->nama }}!
            </h2>
            <p class="text-muted-600 text-sm leading-relaxed max-w-2xl font-medium">
                Portal khusus asesmen dan verifikasi kelayakan 8 Standar Nasional Pendidikan (72 Butir Instrumen BAN-PNF). Seluruh data operasional disajikan dalam mode tinjau (*Read-Only*) untuk integritas penilaian.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('asesor.laporan.index') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Berita Acara & Rekap Skor
            </a>
        </div>
    </div>

    {{-- Ringkasan Metrik Akreditasi --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- Card 1: Kesiapan Sekolah --}}
        <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-muted-600 uppercase tracking-wider">Kesiapan Berkas Sekolah</span>
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                    {{ $totalTerpenuhiSekolah }}/72 Butir
                </span>
            </div>
            <div class="text-3xl font-extrabold text-ink-900 tracking-tight mb-2">
                {{ $persenKesiapanSekolah }}%
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: {{ $persenKesiapanSekolah }}%"></div>
            </div>
        </div>

        {{-- Card 2: Progres Penilaian Asesor --}}
        <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-muted-600 uppercase tracking-wider">Progres Asesmen Anda</span>
                <span class="text-xs font-bold text-gold-700 bg-amber-50 px-2 py-0.5 rounded-full border border-gold-200">
                    {{ $totalDinilaiAsesor }}/72 Butir
                </span>
            </div>
            <div class="text-3xl font-extrabold text-ink-900 tracking-tight mb-2">
                {{ $persenPenilaianAsesor }}%
            </div>
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-gold-500 h-2 rounded-full transition-all duration-500" style="width: {{ $persenPenilaianAsesor }}%"></div>
            </div>
        </div>

        {{-- Card 3: Butir Memenuhi Kelayakan --}}
        <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-muted-600 uppercase tracking-wider">Status Memenuhi</span>
                <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">
                    Lolos
                </span>
            </div>
            <div class="text-3xl font-extrabold text-ink-900 tracking-tight mb-2">
                {{ $totalMemenuhiAsesor }} <span class="text-sm font-semibold text-muted-600">Butir</span>
            </div>
            <p class="text-[11px] text-muted-400 font-medium">Memenuhi seluruh kriteria instrumen</p>
        </div>

        {{-- Card 4: Rata-Rata Skor --}}
        <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-muted-600 uppercase tracking-wider">Rerata Skor Instrumen</span>
                <span class="text-xs font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200">
                    Skala 100
                </span>
            </div>
            <div class="text-3xl font-extrabold text-ink-900 tracking-tight mb-2">
                {{ $rerataSkor }} <span class="text-sm font-semibold text-muted-600">/ 100</span>
            </div>
            <p class="text-[11px] text-muted-400 font-medium">Berdasarkan butir yang telah diberi nilai</p>
        </div>
    </div>

    {{-- Grid 8 Standar Akreditasi --}}
    <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-surface-border">
            <div>
                <h3 class="text-lg font-bold text-ink-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Daftar 8 Standar Nasional Pendidikan (72 Butir)
                </h3>
                <p class="text-xs text-muted-600 mt-0.5">Klik standar untuk meninjau instrumen, memeriksa berkas bukti fisik sekolah, dan memasukkan nilai/catatan asesor.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($progressStandar as $stdId => $std)
                <div class="border border-surface-border rounded-2xl p-5 hover:border-slate-400 hover:shadow-xs transition-all flex flex-col justify-between bg-surface-base">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-400">
                                Standar {{ $stdId }}
                            </span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $std['persen'] >= 80 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $std['terpenuhi'] }}/{{ $std['total'] }} Dokumen
                            </span>
                        </div>
                        <h4 class="text-sm font-bold text-ink-900 mb-2 leading-snug">
                            {{ $std['label'] }}
                        </h4>
                        <div class="text-xs text-muted-600 mb-4 flex items-center justify-between font-medium">
                            <span>Status Asesmen:</span>
                            <span class="font-bold text-ink-900">{{ $std['dinilai'] }}/{{ $std['total'] }} Dinilai</span>
                        </div>
                    </div>

                    <div>
                        <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden mb-4">
                            <div class="bg-navy-900 h-1.5 rounded-full" style="width: {{ $std['total'] > 0 ? ($std['dinilai'] / $std['total']) * 100 : 0 }}%"></div>
                        </div>
                        <a href="{{ route('asesor.standar.tampil', $stdId) }}" class="w-full btn-secondary text-center justify-center text-xs">
                            Buka Instrumen Standar {{ $stdId }} →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
