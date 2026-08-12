@extends('layouts.admin')

@section('judul_halaman', 'e-Raport Hasil Belajar')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('siswa.beranda') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">e-Raport</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell">
        <div class="kartu bg-white border border-[#EAEAEA] p-6 sm:p-8 rounded-3xl shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div>
                    <span class="eyebrow eyebrow-emerald">Status Rapor Digital</span>
                    <h2 class="h-card text-lg font-bold text-[#111111] mt-1">Tahun Ajaran 2025/2026 — Ganjil</h2>
                </div>
                <span class="lencana lencana-emerald text-xs py-2 px-4">Keputusan: Naik Kelas</span>
            </div>
            <button type="button" class="btn btn-primer btn-lg" onclick="window.print()">🖨 Cetak / Unduh e-Raport PDF</button>
        </div>
    </div>
@endsection
