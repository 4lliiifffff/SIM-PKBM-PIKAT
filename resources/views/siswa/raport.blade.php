@extends('layouts.admin')

@section('judul_halaman', 'e-Raport Hasil Belajar')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('siswa.beranda') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">e-Raport</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8 no-print">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                e-Raport Hasil Belajar
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Laporan capaian kompetensi akademis dan perkembangan belajar digital Anda.
            </p>
        </div>
        @if($rapor)
            <div>
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs">
                    🖨 Cetak / Unduh Rapor PDF
                </button>
            </div>
        @endif
    </div>

    @if(!$rapor)
        <div class="bg-white rounded-2xl border border-[#EAEAEA] p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-[#F5F5F4] flex items-center justify-center mx-auto mb-4 text-3xl">
                📄
            </div>
            <h2 class="text-lg font-bold text-[#111111] mb-2">Belum Ada Rapor</h2>
            <p class="text-xs text-[#787774] leading-relaxed mb-6">
                Rapor digital hasil belajar Anda belum diterbitkan atau Anda belum terdaftar di Rombongan Belajar aktif semester ini. Silakan hubungi wali kelas Anda untuk info lebih lanjut.
            </p>
            <a href="{{ route('siswa.beranda') }}" class="btn btn-kaca btn-md w-full justify-center">
                Kembali ke Dashboard
            </a>
        </div>
    @else
        {{-- Card Biodata & Rapor Header --}}
        <div class="bg-white rounded-2xl border border-[#EAEAEA] p-6 sm:p-8 shadow-xs mb-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#EAEAEA] pb-6 mb-6">
                <div>
                    <span class="eyebrow eyebrow-emerald">Laporan Hasil Belajar</span>
                    <h2 class="text-xl font-bold text-[#111111] mt-1">Tahun Ajaran {{ $rapor->tahunAjaran->nama ?? '-' }}</h2>
                    <span class="text-xs text-[#787774] font-semibold mt-1 block capitalize">Semester: {{ $rapor->tahunAjaran->semester ?? '-' }}</span>
                </div>
                <div class="text-right">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $rapor->is_terbit ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $rapor->is_terbit ? 'Status: Terbit' : 'Status: Draf (Belum Terbit)' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Nama Lengkap Siswa</span>
                    <span class="text-sm font-semibold text-[#111111]">{{ $siswa->nama_lengkap }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">NISN / Nomor Register</span>
                    <span class="text-sm font-semibold text-[#111111]">{{ $siswa->nisn ?? '-' }} / {{ $siswa->nomor_register }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Rombel / Kelas</span>
                    <span class="text-sm font-semibold text-[#111111]">{{ $rapor->rombel->nama_rombel }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Program Pendidikan</span>
                    <span class="text-sm font-semibold text-[#111111]">{{ $rapor->rombel->program }}</span>
                </div>
                @if($rapor->rombel->waliTutor)
                    <div>
                        <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Wali Kelas</span>
                        <span class="text-sm font-semibold text-[#111111]">{{ $rapor->rombel->waliTutor->nama }}</span>
                    </div>
                @endif
                <div>
                    <span class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider block">Keputusan Akhir Semester</span>
                    <span class="text-sm font-bold text-navy-800">{{ $rapor->keputusan_akhir ?? 'Sedang Diproses' }}</span>
                </div>
            </div>
        </div>

        {{-- Tabel Capaian Nilai --}}
        <div class="bg-white rounded-2xl border border-[#EAEAEA] overflow-hidden shadow-xs mb-8">
            <div class="px-6 py-5 border-b border-[#EAEAEA]">
                <h3 class="font-bold text-[#111111] text-base">Capaian Kompetensi Mata Pelajaran</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#787774] border-collapse">
                    <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                        <tr>
                            <th class="px-6 py-3.5 w-64">Mata Pelajaran</th>
                            <th class="px-6 py-3.5 text-center w-20">KKM</th>
                            <th class="px-6 py-3.5 text-center w-28">Nilai Pengetahuan</th>
                            <th class="px-6 py-3.5 text-center w-28">Nilai Keterampilan</th>
                            <th class="px-6 py-3.5 text-center w-24">Nilai Sikap</th>
                            <th class="px-6 py-3.5">Deskripsi Capaian Kompetensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAEAEA]">
                        @forelse($rapor->nilaiAkademik as $nilai)
                            <tr class="hover:bg-[#F9F9F8] transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#111111]">{{ $nilai->mataPelajaran->nama_mapel }}</div>
                                    <div class="text-[10px] text-[#A09F9C] font-mono mt-0.5">Kode: {{ $nilai->mataPelajaran->kode_mapel }}</div>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-[#111111] bg-[#FBFBFA]/50">
                                    {{ $nilai->mataPelajaran->kkm }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="font-bold {{ $nilai->nilai_pengetahuan >= $nilai->mataPelajaran->kkm ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $nilai->nilai_pengetahuan }}
                                    </div>
                                    <div class="text-[10px] text-[#A09F9C] font-bold uppercase tracking-wider mt-0.5">Predikat {{ $nilai->predikat_pengetahuan }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="font-bold {{ $nilai->nilai_keterampilan >= $nilai->mataPelajaran->kkm ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $nilai->nilai_keterampilan }}
                                    </div>
                                    <div class="text-[10px] text-[#A09F9C] font-bold uppercase tracking-wider mt-0.5">Predikat {{ $nilai->predikat_keterampilan }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-xs bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $nilai->nilai_sikap }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs font-medium text-[#475569] leading-relaxed">
                                    {{ $nilai->deskripsi_capaian ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-[#A09F9C] font-medium">
                                    <div class="w-12 h-12 rounded-full bg-[#F5F5F4] flex items-center justify-center mx-auto mb-3 text-[#787774]">
                                        📝
                                    </div>
                                    Nilai hasil belajar mata pelajaran belum diinput oleh tutor pengampu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kehadiran & Catatan --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="bg-white rounded-2xl border border-[#EAEAEA] p-6 shadow-xs">
                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                    Rekapitulasi Absensi
                </h3>
                <div class="grid grid-cols-4 gap-4 text-center">
                    <div class="p-3 bg-emerald-50/50 border border-emerald-100 rounded-xl">
                        <span class="text-lg font-bold text-emerald-600 block">{{ $rapor->hadir }}</span>
                        <span class="text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider block mt-1">Hadir</span>
                    </div>
                    <div class="p-3 bg-blue-50/50 border border-blue-100 rounded-xl">
                        <span class="text-lg font-bold text-blue-600 block">{{ $rapor->izin }}</span>
                        <span class="text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider block mt-1">Izin</span>
                    </div>
                    <div class="p-3 bg-amber-50/50 border border-amber-100 rounded-xl">
                        <span class="text-lg font-bold text-amber-600 block">{{ $rapor->sakit }}</span>
                        <span class="text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider block mt-1">Sakit</span>
                    </div>
                    <div class="p-3 bg-rose-50/50 border border-rose-100 rounded-xl">
                        <span class="text-lg font-bold text-rose-600 block">{{ $rapor->alpa }}</span>
                        <span class="text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider block mt-1">Alpa</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#EAEAEA] p-6 shadow-xs">
                <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-4">
                    Catatan Wali Kelas
                </h3>
                <p class="text-sm font-medium text-[#475569] leading-relaxed italic">
                    "{{ $rapor->catatan_wali ?? 'Pertahankan prestasi belajar Anda, tetap tekun, dan aktif berdiskusi di kelas digital.' }}"
                </p>
            </div>
        </div>

        {{-- Print styles stylesheet (only active when printing) --}}
        <style>
            @media print {
                body {
                    background: #FFFFFF !important;
                    color: #000000 !important;
                }
                .no-print, aside, header, .sidebar, .topbar-admin {
                    display: none !important;
                }
                .konten-utama {
                    padding: 0 !important;
                    margin: 0 !important;
                    width: 100% !important;
                }
                .bg-white {
                    border: none !important;
                    box-shadow: none !important;
                    padding: 0 !important;
                    margin-bottom: 2rem !important;
                }
                table {
                    border: 1px solid #CBD5E1 !important;
                }
                th, td {
                    border-bottom: 1px solid #CBD5E1 !important;
                    border-right: 1px solid #CBD5E1 !important;
                }
                th {
                    background-color: #F1F5F9 !important;
                    color: #000000 !important;
                }
            }
        </style>
    @endif
@endsection
