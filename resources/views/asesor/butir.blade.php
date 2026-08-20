@extends('layouts.admin')

@section('judul_halaman', "Verifikasi Butir {$butir}: {$judul}")

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Asesor</a>
        <span>/</span>
        <a href="{{ route('asesor.standar.tampil', $nomorStandar) }}" class="hover:text-ink-900">Standar {{ $nomorStandar }}</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Butir {{ $butir }}</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-muted-400 mb-1">
                {{ $namaStandar }} — Butir ke-{{ $butir }}
            </div>
            <h1 class="text-2xl font-serif italic text-ink-900">
                {{ $judul }}
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('asesor.standar.tampil', $nomorStandar) }}" class="btn-secondary">
                ← Kembali ke Standar {{ $nomorStandar }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Sisi Kiri: Bukti Fisik Sekolah & Data Terkait (2 Kolom) --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Card 1: Dokumen Bukti Fisik yang Diunggah --}}
            <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs">
                <h3 class="font-bold text-sm text-ink-900 mb-4 pb-3 border-b border-surface-border flex items-center justify-between">
                    <span>1. Dokumen Bukti Fisik Sekolah</span>
                    @if($dokumen && $dokumen->file_url)
                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            Berkas Terlampir
                        </span>
                    @else
                        <span class="text-[11px] font-bold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">
                            Belum Diunggah
                        </span>
                    @endif
                </h3>

                @if($dokumen && $dokumen->file_url)
                    <div class="bg-surface-base border border-surface-border rounded-2xl p-4 mb-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-navy-950 text-white flex items-center justify-center font-bold text-xs uppercase">
                                {{ $dokumen->tipe_file ?? 'PDF' }}
                            </div>
                            <div>
                                <div class="font-bold text-xs text-ink-900">{{ $dokumen->judul }}</div>
                                <div class="text-[11px] text-muted-600">
                                    Ukuran: {{ $dokumen->ukuran_file ? round($dokumen->ukuran_file / 1024, 1) . ' KB' : 'Standard' }} • Diperbarui: {{ $dokumen->updated_at?->translatedFormat('d F Y') }}
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ Storage::url($dokumen->file_url) }}" target="_blank" class="btn-primary text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Buka Berkas
                            </a>
                        </div>
                    </div>
                    @if($dokumen->deskripsi)
                        <div class="text-xs text-muted-600 bg-surface-muted p-3.5 rounded-xl border border-surface-border mb-2 font-medium">
                            <strong class="text-ink-900 block mb-1">Catatan Sekolah / Pengantar Berkas:</strong>
                            {{ $dokumen->deskripsi }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-8 bg-surface-base border border-dashed border-surface-border rounded-2xl text-muted-600 text-xs font-medium">
                        Sekolah belum mengunggah lampiran file PDF/Scan mandiri untuk butir ini. Silakan periksa catatan dan data entitas terintegrasi sistem di bawah.
                    </div>
                @endif
            </div>

            {{-- Card 2: Data Riil Terintegrasi Sistem --}}
            <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs">
                <h3 class="font-bold text-sm text-ink-900 mb-4 pb-3 border-b border-surface-border flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7C5 4 4 5 4 7z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6"/>
                    </svg>
                    2. Arsip & Data Sistem Terkait
                </h3>

                @if(!empty($dataTerkait))
                    <div class="space-y-3">
                        @foreach($dataTerkait as $kunci => $nilai)
                            <div class="p-3.5 bg-surface-base border border-surface-border rounded-xl">
                                <div class="text-[11px] font-bold text-muted-400 uppercase tracking-wider mb-1.5">
                                    {{ Str::title(str_replace('_', ' ', $kunci)) }}
                                </div>
                                @if(is_array($nilai) || $nilai instanceof \Illuminate\Support\Collection)
                                    <div class="text-xs font-semibold text-ink-900">
                                        Tercatat {{ count($nilai) }} entitas aktif pada database sekolah.
                                    </div>
                                @elseif(is_string($nilai) || is_numeric($nilai))
                                    <div class="text-xs text-ink-900 font-medium whitespace-pre-line">
                                        {{ $nilai }}
                                    </div>
                                @else
                                    <div class="text-xs text-ink-900 font-medium">
                                        {{ json_encode($nilai) }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-muted-600 font-medium italic">
                        Tidak ada entitas data khusus tambahan yang di-binding langsung. Verifikasi difokuskan pada kelengkapan berkas fisik sekolah.
                    </p>
                @endif
            </div>
        </div>

        {{-- Sisi Kanan: Formulir Penilaian & Rekomendasi Asesor (1 Kolom) --}}
        <div>
            <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs sticky top-24">
                <h3 class="font-bold text-sm text-ink-900 mb-4 pb-3 border-b border-surface-border flex items-center gap-2">
                    <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Lembar Verifikasi Asesor
                </h3>

                <form method="POST" action="{{ route('asesor.butir.nilai', $butir) }}" class="space-y-5">
                    @csrf

                    {{-- Status Kelayakan --}}
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Status Kelayakan Butir
                        </label>
                        <select name="status_kelayakan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-medium" required>
                            <option value="memenuhi" {{ old('status_kelayakan', $penilaian->status_kelayakan ?? 'memenuhi') === 'memenuhi' ? 'selected' : '' }}>
                                ✓ Memenuhi Kriteria (Lolos)
                            </option>
                            <option value="perlu_perbaikan" {{ old('status_kelayakan', $penilaian->status_kelayakan ?? '') === 'perlu_perbaikan' ? 'selected' : '' }}>
                                ⚠ Perlu Perbaikan Dokumen
                            </option>
                            <option value="belum_memenuhi" {{ old('status_kelayakan', $penilaian->status_kelayakan ?? '') === 'belum_memenuhi' ? 'selected' : '' }}>
                                ✕ Belum Memenuhi Kriteria
                            </option>
                        </select>
                    </div>

                    {{-- Skor Penilaian (0 - 100) --}}
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Skor Penilaian (Skala 0 - 100)
                        </label>
                        <input type="number" name="skor" min="0" max="100"
                               value="{{ old('skor', $penilaian->skor ?? 85) }}"
                               placeholder="Contoh: 90"
                               class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-medium">
                        <p class="text-[10px] text-muted-400 mt-1">Skor bobot butir untuk perhitungan agregat standar.</p>
                    </div>

                    {{-- Catatan & Rekomendasi Asesor --}}
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-muted-600 mb-2">
                            Catatan Temuan & Rekomendasi Asesor
                        </label>
                        <textarea name="catatan_rekomendasi" rows="4"
                                  placeholder="Tuliskan temuan audit, kesesuaian bukti fisik, atau saran perbaikan untuk satuan PKBM..."
                                  class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-medium resize-none">{{ old('catatan_rekomendasi', $penilaian->catatan_rekomendasi ?? '') }}</textarea>
                    </div>

                    <div class="pt-2 border-t border-surface-border flex flex-col gap-2">
                        <button type="submit" class="w-full btn-primary justify-center text-xs">
                            Simpan Penilaian Butir {{ $butir }}
                        </button>
                        @if($butir < 72)
                            <a href="{{ route('asesor.butir.tampil', $butir + 1) }}" class="w-full btn-secondary justify-center text-xs">
                                Lanjut ke Butir {{ $butir + 1 }} →
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
