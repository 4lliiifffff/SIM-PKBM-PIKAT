@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Tutor')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <span class="font-medium text-[#111111]">Dashboard</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell mb-8">
        <div class="kartu bg-white border border-[#EAEAEA] p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6"
             style="background: linear-gradient(135deg, rgba(16,185,129,0.04) 0%, transparent 60%);">
            <div>
                <h2 class="text-2xl font-bold text-[#111111] mb-2">
                    Selamat Datang, {{ Auth::user()->nama }}!
                </h2>
                <p class="text-[#787774] text-sm leading-relaxed max-w-xl font-medium">
                    Portal pengajar khusus untuk penginputan dan evaluasi nilai akhir semester peserta didik pada rombel dan mata pelajaran yang Anda ampu.
                </p>
            </div>
            <div>
                <a href="{{ route('tutor.nilai') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    ✍ Input Nilai Akhir Semester
                </a>
            </div>
        </div>
    </div>

    {{-- Kartu Petunjuk Penilaian --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-[#EAEAEA] p-6 rounded-2xl shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-[#E1F3FE] text-[#1F6C9F] flex items-center justify-center font-bold mb-4">
                1
            </div>
            <h4 class="font-bold text-[#111111] text-sm mb-1">Pilih Rombel & Mapel</h4>
            <p class="text-xs text-[#787774] leading-relaxed">
                Pilih rombongan belajar dan mata pelajaran yang Anda ampu pada halaman Penilaian Siswa.
            </p>
        </div>

        <div class="bg-white border border-[#EAEAEA] p-6 rounded-2xl shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-[#EDF3EC] text-[#346538] flex items-center justify-center font-bold mb-4">
                2
            </div>
            <h4 class="font-bold text-[#111111] text-sm mb-1">Input Nilai & Capaian</h4>
            <p class="text-xs text-[#787774] leading-relaxed">
                Masukkan nilai pengetahuan, nilai keterampilan, sikap, serta deskripsi capaian akhir semester setiap siswa.
            </p>
        </div>

        <div class="bg-white border border-[#EAEAEA] p-6 rounded-2xl shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-[#FBF3DB] text-[#956400] flex items-center justify-center font-bold mb-4">
                3
            </div>
            <h4 class="font-bold text-[#111111] text-sm mb-1">Simpan Otomatis ke Rapor</h4>
            <p class="text-xs text-[#787774] leading-relaxed">
                Sistem menghitung predikat otomatis berdasarkan KKM dan langsung mengintegrasikannya ke lembar e-Raport siswa.
            </p>
        </div>
    </div>
@endsection
