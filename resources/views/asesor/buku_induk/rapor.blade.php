@extends('layouts.admin')

@section('judul_halaman', "e-Rapor: {$siswa->nama_lengkap}")

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Asesor</a>
        <span>/</span>
        <a href="{{ route('asesor.buku_induk.index') }}" class="hover:text-ink-900">Buku Induk</a>
        <span>/</span>
        <a href="{{ route('asesor.buku_induk.tampil', $siswa->id) }}" class="hover:text-ink-900">{{ $siswa->nama_lengkap }}</a>
        <span>/</span>
        <span class="font-medium text-ink-900">e-Rapor</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-muted-400 mb-1">
                Laporan Capaian Kompetensi Peserta Didik
            </div>
            <h1 class="text-2xl font-serif italic text-ink-900">
                e-Rapor Semester: {{ $rapor->tahunAjaran?->nama ?? '-' }}
            </h1>
        </div>
        <div>
            <x-komponen.ui.tombol tautan="{{ route('asesor.buku_induk.tampil', $siswa->id) }}" varian="secondary" ukuran="sm" ikon="arrow-left" label="Kembali ke Lembar Siswa" />
        </div>
    </div>

    {{-- Kartu Info Rapor --}}
    <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs mb-6 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
            <span class="text-[10px] font-bold text-muted-400 uppercase block">Nama Siswa</span>
            <span class="font-bold text-ink-900">{{ $siswa->nama_lengkap }}</span>
        </div>
        <div>
            <span class="text-[10px] font-bold text-muted-400 uppercase block">Nomor Register / NISN</span>
            <span class="font-bold text-ink-900">{{ $siswa->nomor_register }} / {{ $siswa->nisn ?? '-' }}</span>
        </div>
        <div>
            <span class="text-[10px] font-bold text-muted-400 uppercase block">Program & Rombel</span>
            <span class="font-bold text-ink-900">{{ $siswa->program_pendidikan }} ({{ $rapor->rombel?->nama_rombel ?? 'Kelas 10' }})</span>
        </div>
        <div>
            <span class="text-[10px] font-bold text-muted-400 uppercase block">Tutor Wali Rombel</span>
            <span class="font-bold text-ink-900">{{ $rapor->rombel?->tutor?->nama ?? 'Tutor Pembina' }}</span>
        </div>
    </div>

    {{-- Tabel Nilai Capaian Belajar --}}
    <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden mb-6">
        <div class="p-5 border-b border-surface-border flex items-center justify-between">
            <h3 class="font-bold text-sm text-ink-900">Daftar Nilai Akademik & Predikat</h3>
            <span class="text-xs text-muted-600 font-medium">Standar KKM: 75</span>
        </div>

        {{-- Tampilan Desktop: Tabel Relasional --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-base border-b border-surface-border text-muted-600 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">No.</th>
                        <th class="py-3 px-4">Mata Pelajaran</th>
                        <th class="py-3 px-4 text-center">Pengetahuan</th>
                        <th class="py-3 px-4 text-center">Keterampilan</th>
                        <th class="py-3 px-4 text-center">Sikap</th>
                        <th class="py-3 px-4">Deskripsi Capaian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($rapor->nilaiAkademik as $index => $nilai)
                        <tr class="hover:bg-surface-base/50">
                            <td class="py-3 px-4 font-mono font-bold">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 font-bold text-ink-900">
                                {{ $nilai->mataPelajaran?->nama_mapel ?? 'Mata Pelajaran' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-extrabold text-ink-900">{{ $nilai->nilai_pengetahuan ?? '-' }}</span>
                                <span class="text-[10px] font-bold text-muted-600 ml-1">({{ $nilai->predikat_pengetahuan ?? '-' }})</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-extrabold text-ink-900">{{ $nilai->nilai_keterampilan ?? '-' }}</span>
                                <span class="text-[10px] font-bold text-muted-600 ml-1">({{ $nilai->predikat_keterampilan ?? '-' }})</span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-ink-900">
                                {{ $nilai->nilai_sikap ?? 'A' }}
                            </td>
                            <td class="py-3 px-4 text-muted-600 text-[11px] leading-relaxed">
                                {{ $nilai->deskripsi_capaian ?? 'Telah mencapai ketuntasan kompetensi dengan predikat memuaskan.' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-muted-600">
                                Belum ada rincian nilai mata pelajaran yang diinput.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile: Kartu Mandiri (Table-to-Card Pattern) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($rapor->nilaiAkademik as $index => $nilai)
                <div class="p-4 space-y-3 bg-white hover:bg-surface-base/40 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-surface-base text-muted-600 font-bold font-mono text-xs flex items-center justify-center border border-surface-border">
                                {{ $index + 1 }}
                            </span>
                            <h4 class="font-bold text-ink-900 text-sm leading-snug">
                                {{ $nilai->mataPelajaran?->nama_mapel ?? 'Mata Pelajaran' }}
                            </h4>
                        </div>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                            Sikap: {{ $nilai->nilai_sikap ?? 'A' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-surface-base/70 rounded-2xl border border-surface-border">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-muted-600 block">Pengetahuan</span>
                            <div class="mt-0.5">
                                <span class="font-extrabold text-ink-900 text-sm">{{ $nilai->nilai_pengetahuan ?? '-' }}</span>
                                <span class="text-[11px] font-bold text-muted-600 ml-1">({{ $nilai->predikat_pengetahuan ?? '-' }})</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-bold uppercase text-muted-600 block">Keterampilan</span>
                            <div class="mt-0.5">
                                <span class="font-extrabold text-ink-900 text-sm">{{ $nilai->nilai_keterampilan ?? '-' }}</span>
                                <span class="text-[11px] font-bold text-muted-600 ml-1">({{ $nilai->predikat_keterampilan ?? '-' }})</span>
                            </div>
                        </div>
                    </div>

                    @if($nilai->deskripsi_capaian)
                        <div class="text-[11px] text-muted-600 bg-white p-2.5 rounded-xl border border-surface-border/80 leading-relaxed">
                            <span class="font-bold text-ink-900 block text-[10px] uppercase mb-0.5">Capaian Kompetensi:</span>
                            {{ $nilai->deskripsi_capaian }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-6 text-center text-muted-600 text-xs">
                    Belum ada rincian nilai mata pelajaran yang diinput.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Catatan Wali & Kehadiran --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs">
            <h3 class="font-bold text-xs uppercase tracking-wider text-muted-600 mb-3 flex items-center justify-between">
                <span>Rekapitulasi Presensi Semester</span>
                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                    Standar Butir 16 BAN-PDM
                </span>
            </h3>
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200">
                    <span class="block font-extrabold text-emerald-800 text-base">{{ $rapor->hadir }}</span>
                    <span class="text-[10px] font-bold text-emerald-600 uppercase">Hadir</span>
                </div>
                <div class="p-3 bg-blue-50 rounded-xl border border-blue-200">
                    <span class="block font-extrabold text-blue-800 text-base">{{ $rapor->sakit }}</span>
                    <span class="text-[10px] font-bold text-blue-600 uppercase">Sakit</span>
                </div>
                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200">
                    <span class="block font-extrabold text-amber-800 text-base">{{ $rapor->izin }}</span>
                    <span class="text-[10px] font-bold text-amber-600 uppercase">Izin</span>
                </div>
                <div class="p-3 bg-rose-50 rounded-xl border border-rose-200">
                    <span class="block font-extrabold text-rose-800 text-base">{{ $rapor->alpa }}</span>
                    <span class="text-[10px] font-bold text-rose-600 uppercase">Alpa</span>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-surface-border flex items-center justify-between text-xs">
                <span class="font-semibold text-muted-600">Tingkat Kehadiran:</span>
                <span class="font-bold font-mono text-ink-900 flex items-center gap-1.5">
                    {{ $rapor->persentase_kehadiran }}%
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $rapor->persentase_kehadiran >= 85 ? 'bg-emerald-100 text-emerald-800' : ($rapor->persentase_kehadiran >= 70 ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800') }}">
                        {{ $rapor->predikat_kehadiran }}
                    </span>
                </span>
            </div>
        </div>

        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs">
            <h3 class="font-bold text-xs uppercase tracking-wider text-muted-600 mb-3">Catatan Wali Rombel</h3>
            <p class="text-xs text-slate-700 italic leading-relaxed">
                "{{ $rapor->catatan_wali ?? 'Pertahankan prestasi belajar, aktif mengikuti tutorial, dan kembangkan kemandirian wirausaha.' }}"
            </p>
        </div>
    </div>
@endsection
