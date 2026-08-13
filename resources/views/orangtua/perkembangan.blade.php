@extends('layouts.admin')

@section('judul_halaman', 'Perkembangan Belajar Anak')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">Perkembangan</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell">
        <div class="kartu bg-white border border-[#EAEAEA] p-6 sm:p-8 rounded-3xl shadow-xs">
            <h2 class="h-card text-lg font-bold text-[#111111] mb-6">Capaian & Evaluasi Perkembangan</h2>
            <div class="flex flex-col gap-4">
                <div class="p-5 bg-[var(--surface-bg)] rounded-2xl border border-[var(--border-card)]">
                    <span class="lencana lencana-emerald">Perkembangan Sangat Baik</span>
                    <h4 class="font-semibold text-sm sm:text-base mt-2 text-[#111111]">Aktif Mengikuti Sesi Pembelajaran & Tugas</h4>
                    <p class="text-xs sm:text-sm text-[var(--text-secondary)] mt-1">Wali Rombel: Dra. Siti Rahmah | Rekapitulasi Rapor: Lulus KKM</p>
                </div>
            </div>
        </div>
    </div>
@endsection
