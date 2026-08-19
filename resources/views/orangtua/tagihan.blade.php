@extends('layouts.admin')

@section('judul_halaman', 'Tagihan & Keuangan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Tagihan</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs">
            <h2 class="h-card text-lg font-bold text-ink-900 mb-6">Status Administrasi & Biaya</h2>
            <div class="p-5 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 font-semibold text-sm">
                ✓ Seluruh kewajiban administrasi pendidikan semester ini telah LUNAS.
            </div>
        </div>
    </div>
@endsection
