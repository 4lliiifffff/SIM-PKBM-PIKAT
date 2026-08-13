@extends('layouts.admin')

@section('judul_halaman', 'Materi & Modul')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">Materi & Modul</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell">
        <div class="kartu bg-white border border-[#EAEAEA] p-6 sm:p-8 rounded-3xl shadow-xs">
            <h2 class="h-card text-lg font-bold text-[#111111] mb-6">Unggah Modul Baru</h2>
            <form class="space-y-5">
                <div>
                    <label class="label-form text-xs font-bold text-[#111111] uppercase tracking-wider block mb-2">Judul Modul</label>
                    <input type="text" class="input-form" placeholder="Modul 1: Literasi Bahasa & Komunikasi">
                </div>
                <div>
                    <label class="label-form text-xs font-bold text-[#111111] uppercase tracking-wider block mb-2">File Modul (PDF / DOCX)</label>
                    <input type="file" class="input-form">
                </div>
                <button type="button" class="btn btn-primer btn-md">+ Unggah Modul</button>
            </form>
        </div>
    </div>
@endsection
