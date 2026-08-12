@extends('layouts.admin')

@section('judul_halaman', 'Penilaian Siswa')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('tutor.beranda') }}" class="hover:text-[#111111] transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-[#111111]">Penilaian Siswa</span>
    </nav>
@endsection

@section('konten')
    <div class="kartu-shell">
        <div class="kartu bg-white border border-[#EAEAEA] p-6 sm:p-8 rounded-3xl shadow-xs overflow-hidden">
            <h2 class="h-card text-lg font-bold text-[#111111] mb-6">Input Nilai Akademik per Rombel</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-[var(--surface-bg)] border-b border-[#EAEAEA]">
                            <th class="p-4 font-bold text-[#111111] uppercase tracking-wider text-xs">Nama Peserta Didik</th>
                            <th class="p-4 font-bold text-[#111111] uppercase tracking-wider text-xs w-28">Nilai Pengetahuan</th>
                            <th class="p-4 font-bold text-[#111111] uppercase tracking-wider text-xs w-28">Nilai Keterampilan</th>
                            <th class="p-4 font-bold text-[#111111] uppercase tracking-wider text-xs w-24">Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-[#EAEAEA]">
                            <td class="p-4 font-semibold text-[#111111]">Budi Santoso (REG-2026-00001)</td>
                            <td class="p-4"><input type="number" class="input-form w-20 text-center" value="85"></td>
                            <td class="p-4"><input type="number" class="input-form w-20 text-center" value="88"></td>
                            <td class="p-4"><span class="lencana lencana-emerald text-[11px]">A</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-primer btn-md mt-6">Simpan Nilai Rapor</button>
        </div>
    </div>
@endsection
