@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Siswa')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <span class="font-medium text-[#111111]">Dashboard</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell mb-8">
        <div class="kartu-inti p-8 rounded-3xl" style="background:linear-gradient(135deg, rgba(99,102,241,0.08), rgba(59,130,246,0.04));">
            <h2 class="text-2xl font-bold text-[var(--text-primary)] mb-2">
                Selamat Belajar, {{ Auth::user()->nama }}!
            </h2>
            <p class="text-[var(--text-secondary)] text-[15px]">
                Selamat datang di ruang belajar digital PKBM. Cek jadwal dan materi pembelajaran Anda hari ini.
            </p>
        </div>
    </div>
@endsection
