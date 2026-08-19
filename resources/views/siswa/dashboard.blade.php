@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Siswa')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6"
             style="background: linear-gradient(135deg, rgba(99,102,241,0.04) 0%, transparent 60%);">
            <div>
                <h2 class="text-2xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}!
                </h2>
                <p class="text-muted-600 text-sm leading-relaxed max-w-xl font-medium">
                    Ruang informasi kesiswaan resmi PKBM Pintar Berbakat. Anda dapat mengakses lembar e-Raport akademik semester dan kartu pelajar digital resmi Anda.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('siswa.raport') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    📄 Lihat e-Raport
                </a>
                <a href="{{ route('siswa.kartu') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-surface-muted border border-surface-border text-ink-900 rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    🪪 Kartu Pelajar
                </a>
            </div>
        </div>
    </div>
@endsection
