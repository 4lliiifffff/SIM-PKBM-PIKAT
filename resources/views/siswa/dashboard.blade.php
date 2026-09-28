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
                    <x-komponen.ikon nama="document" kelas="w-4 h-4" />
                    <span>Lihat e-Rapor</span>
                </a>
                <a href="{{ route('siswa.kartu') }}" class="btn-secondary w-full sm:w-auto justify-center">
                    <x-komponen.ikon nama="card" kelas="w-4 h-4" />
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
                            <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                            Terkunci & Sah
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            <x-komponen.ikon nama="unlock" kelas="w-3 h-3" />
                            Sedang Diverifikasi
                        </span>
                    @endif
                </div>
                <span class="text-[10px] text-muted-600 block mt-1">Status Siswa: {{ ucfirst($siswa->status_siswa) }}</span>
            </div>
        </div>
    @endif
@endsection
