@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Tutor')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 text-emerald-800 text-[11px] font-bold rounded-full mb-3 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Portal Pengajar Vokasi & Kesetaraan
                </div>
                <h2 class="text-2xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}!
                </h2>
                <p class="text-muted-600 text-sm leading-relaxed max-w-xl font-medium">
                    Portal pengajar khusus untuk penginputan dan evaluasi nilai akhir semester peserta didik pada rombel dan mata pelajaran yang Anda ampu.
                </p>
            </div>
            <div class="w-full md:w-auto">
                <a href="{{ route('tutor.nilai') }}" class="btn-primary w-full md:w-auto justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>Input Nilai Akhir Semester</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Kartu Petunjuk Penilaian --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-status-info-bg text-status-info flex items-center justify-center font-bold mb-4">
                1
            </div>
            <h4 class="font-bold text-ink-900 text-sm mb-1">Pilih Rombel & Mapel</h4>
            <p class="text-xs text-muted-600 leading-relaxed">
                Pilih rombongan belajar dan mata pelajaran yang Anda ampu pada halaman Penilaian Siswa.
            </p>
        </div>

        <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center font-bold mb-4">
                2
            </div>
            <h4 class="font-bold text-ink-900 text-sm mb-1">Input Nilai & Capaian</h4>
            <p class="text-xs text-muted-600 leading-relaxed">
                Masukkan nilai pengetahuan, nilai keterampilan, sikap, serta deskripsi capaian akhir semester setiap siswa.
            </p>
        </div>

        <div class="bg-white border border-surface-border p-6 rounded-2xl shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center font-bold mb-4">
                3
            </div>
            <h4 class="font-bold text-ink-900 text-sm mb-1">Simpan Otomatis ke Rapor</h4>
            <p class="text-xs text-muted-600 leading-relaxed">
                Sistem menghitung predikat otomatis berdasarkan KKM dan langsung mengintegrasikannya ke lembar e-Raport siswa.
            </p>
        </div>
    </div>
@endsection
