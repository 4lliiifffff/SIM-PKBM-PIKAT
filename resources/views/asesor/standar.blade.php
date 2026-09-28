@extends('layouts.admin')

@section('judul_halaman', "Standar {$standar}: {$namaStandar}")

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Standar {{ $standar }}</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-muted-400 mb-1">
                Standar Nasional Pendidikan {{ $standar }}
            </div>
            <h1 class="text-2xl font-serif italic text-ink-900">
                {{ $namaStandar }}
            </h1>
        </div>
        <div>
            <x-komponen.ui.tombol tautan="{{ route(\'asesor.dashboard\') }}" varian="secondary" ukuran="sm" ikon="arrow-left" label="Kembali ke Dashboard" />
        </div>
    </div>

    <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs">
        <div class="flex items-center justify-between gap-4 mb-6 pb-4 border-b border-surface-border">
            <h3 class="font-bold text-sm text-ink-900">
                Daftar Butir Instrumen Akreditasi ({{ count($butirList) }} Butir)
            </h3>
            <span class="text-xs text-muted-600 font-medium">
                Klik butir untuk meninjau dokumen & menginput penilaian asesor
            </span>
        </div>

        <div class="space-y-4">
            @foreach($butirList as $b)
                @php
                    $dok = $dokumenRepo[$b] ?? null;
                    $pen = $penilaianAsesor[$b] ?? null;
                @endphp
                <div class="border border-surface-border rounded-2xl p-5 hover:border-slate-400 transition-all flex flex-col md:flex-row md:items-center justify-between gap-4 bg-surface-base">
                    <div class="flex items-start gap-4 flex-1">
                        <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-sm shrink-0">
                            {{ $b }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1 flex-wrap">
                                <h4 class="font-bold text-sm text-ink-900">
                                    {{ $judulButir[$b] ?? "Butir {$b}" }}
                                </h4>
                                @if($dok && $dok->file_url)
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        ✓ Berkas Fisik Ada
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                        Data Terintegrasi Sistem
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-muted-600 font-medium">
                                Instrumen evaluasi kecukupan standar {{ $standar }} butir ke-{{ $b }} BAN-PNF.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        {{-- Status Penilaian Asesor --}}
                        @if($pen)
                            @if($pen->status_kelayakan === 'memenuhi')
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Memenuhi (Skor: {{ $pen->skor ?? '-' }})
                                </span>
                            @elseif($pen->status_kelayakan === 'perlu_perbaikan')
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                    Perlu Perbaikan (Skor: {{ $pen->skor ?? '-' }})
                                </span>
                            @else
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                                    Belum Memenuhi (Skor: {{ $pen->skor ?? '-' }})
                                </span>
                            @endif
                        @else
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-muted-600">
                                Belum Dinilai
                            </span>
                        @endif

                        <x-komponen.ui.tombol tautan="{{ route(\'asesor.butir.tampil\', $b) }}" varian="primary" ukuran="xs" label="Verifikasi Butir {{ $b }} &rarr;" />
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
