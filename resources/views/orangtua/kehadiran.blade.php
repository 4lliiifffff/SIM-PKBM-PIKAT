@extends('layouts.admin')

@section('judul_halaman', 'Kehadiran & Absensi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kehadiran</span>
    </nav>
@endsection

@section('konten')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs text-center sm:text-left">
            <div class="text-4xl font-extrabold text-emerald-600">98%</div>
            <div class="text-xs font-bold text-muted-400 uppercase tracking-wider mt-2">Persentase Kehadiran</div>
        </div>
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs text-center sm:text-left">
            <div class="text-4xl font-extrabold text-ink-900">24 Hari</div>
            <div class="text-xs font-bold text-muted-400 uppercase tracking-wider mt-2">Hadir Tepat Waktu</div>
        </div>
    </div>
@endsection
