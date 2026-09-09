@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Siswa')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Siswa</span>
    </nav>
@endsection

@section('konten')
    {{-- Kartu Sambutan Siswa --}}
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 text-indigo-800 text-[11px] font-bold rounded-full mb-3 border border-indigo-200">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    Portal Informasi Kesiswaan & Akademik
                </div>
                <h2 class="text-2xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}!
                </h2>
                <p class="text-muted-600 text-sm leading-relaxed max-w-xl font-medium">
                    Ruang informasi kesiswaan resmi PKBM Pintar Berbakat. Anda dapat mengakses lembar e-Rapor akademik semester dan kartu pelajar digital resmi Anda.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row flex-wrap gap-3 w-full md:w-auto">
                <a href="{{ route('siswa.raport') }}" class="btn-primary w-full sm:w-auto justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Lihat e-Rapor</span>
                </a>
                <a href="{{ route('siswa.kartu') }}" class="btn-secondary w-full sm:w-auto justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                    </svg>
                    <span>Kartu Pelajar</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Detail Identitas Kesiswaan --}}
    @if($siswa)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nomor Register Abadi</span>
                <span class="text-base font-bold text-ink-900 font-mono block mt-1">{{ $siswa->nomor_register }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">Buku Induk Sah</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">NISN / NIK</span>
                <span class="text-base font-bold text-ink-900 font-mono block mt-1">{{ $siswa->nisn ?? '-' }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">NIK: {{ $siswa->nik }}</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Program & Kelas</span>
                <span class="text-base font-bold text-ink-900 block mt-1">{{ $siswa->program_pendidikan }}</span>
                <span class="text-[10px] text-muted-600 block mt-0.5">Tingkat Kelas {{ $siswa->tingkat_kelas }}</span>
            </div>
            <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
                <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Status Berkas</span>
                <div class="mt-1">
                    @if($siswa->is_dikunci)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Terkunci & Sah
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                            Sedang Diverifikasi
                        </span>
                    @endif
                </div>
                <span class="text-[10px] text-muted-600 block mt-1">Status Siswa: {{ ucfirst($siswa->status_siswa) }}</span>
            </div>
        </div>
    @endif
@endsection
