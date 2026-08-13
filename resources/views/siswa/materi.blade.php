@extends('layouts.admin')

@section('judul_halaman', 'Modul & Materi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('siswa.dashboard') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">Modul & Materi</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell">
        <div class="kartu bg-white border border-[#EAEAEA] p-6 sm:p-8 rounded-3xl shadow-xs">
            <h2 class="h-card text-lg font-bold text-[#111111] mb-6">Daftar Modul Pembelajaran</h2>
            <div class="flex items-center justify-between p-5 bg-[var(--surface-bg)] rounded-2xl border border-[var(--border-card)]">
                <div>
                    <h4 class="font-semibold text-sm sm:text-base text-[#111111]">Modul 1: Bahasa Indonesia Kesetaraan Paket C</h4>
                    <p class="text-xs text-[var(--text-muted)] mt-1">Ukuran: 2.4 MB | Format: PDF</p>
                </div>
                <button type="button" class="btn btn-kaca btn-sm">Unduh Modul →</button>
            </div>
        </div>
    </div>
@endsection
