@extends('layouts.admin')

@section('judul_halaman', 'Kehadiran & Absensi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">Kehadiran</span>
    </nav>
@endsection

@section('konten')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
        <div class="bg-white border border-[#EAEAEA] p-6 rounded-3xl shadow-xs text-center sm:text-left">
            <div class="text-4xl font-extrabold text-emerald-600">98%</div>
            <div class="text-xs font-bold text-[#A09F9C] uppercase tracking-wider mt-2">Persentase Kehadiran</div>
        </div>
        <div class="bg-white border border-[#EAEAEA] p-6 rounded-3xl shadow-xs text-center sm:text-left">
            <div class="text-4xl font-extrabold text-[#111111]">24 Hari</div>
            <div class="text-xs font-bold text-[#A09F9C] uppercase tracking-wider mt-2">Hadir Tepat Waktu</div>
        </div>
    </div>
@endsection
