@extends('layouts.admin')

@section('judul_halaman', 'Input Nilai Akhir')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <a href="{{ route('tutor.nilai') }}" class="hover:text-ink-900 transition-colors">Penilaian</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Input Nilai</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            Input Nilai Akhir Semester
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Silakan masukkan nilai pengetahuan, keterampilan, predikat sikap, dan deskripsi pencapaian kompetensi siswa.
        </p>
    </div>

    {{-- Detail Info Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Mata Pelajaran</span>
            <span class="text-sm font-bold text-ink-900 block mt-1">{{ $mapel->nama_mapel }}</span>
            <span class="text-[10px] text-muted-600 font-mono block mt-0.5">Kode: {{ $mapel->kode_mapel }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Rombel / Kelas</span>
            <span class="text-sm font-bold text-ink-900 block mt-1">{{ $rombel->nama_rombel }}</span>
            <span class="text-[10px] text-muted-600 font-mono block mt-0.5">Tingkat {{ $rombel->tingkat }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">KKM Mapel</span>
            <span class="text-sm font-bold text-navy-800 block mt-1">{{ $mapel->kkm }}</span>
            <span class="text-[10px] text-muted-600 block mt-0.5">Kriteria Ketuntasan Minimal</span>
        </div>
        <div class="bg-white rounded-2xl border border-surface-border p-5 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Tahun Ajaran / Semester</span>
            <span class="text-sm font-bold text-ink-900 block mt-1">{{ $rombel->tahunAjaran->nama ?? '-' }}</span>
            <span class="text-[10px] text-muted-600 uppercase font-mono block mt-0.5">{{ $rombel->tahunAjaran->semester ?? '' }}</span>
        </div>
    </div>

    {{-- Form Penilaian --}}
    <div x-data="{ studentSearch: '' }" class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs mb-8">
        <div class="px-6 py-5 border-b border-surface-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h3 class="font-bold text-ink-900 text-base">Matriks Nilai Rapor Siswa</h3>
            <div class="relative w-full sm:max-w-xs">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" strokeWidth="2.5" />
                </span>
                <input type="text" x-model="studentSearch" placeholder="Cari nama siswa..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400">
            </div>
        </div>

        <form action="{{ route('tutor.nilai.simpan', [$rombel->id, $mapel->id]) }}" method="POST" class="p-6 space-y-6">
            @csrf

            <div class="overflow-x-auto -mx-6">
                <table class="w-full text-left text-sm text-muted-600 border-collapse block md:table">
                    <thead class="hidden md:table-header-group bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                        <tr>
                            <th class="px-6 py-3.5 w-64">Siswa</th>
                            <th class="px-6 py-3.5 w-32">Nilai Pengetahuan</th>
                            <th class="px-6 py-3.5 w-32">Nilai Keterampilan</th>
                            <th class="px-6 py-3.5 w-28">Nilai Sikap</th>
                            <th class="px-6 py-3.5">Deskripsi Capaian Kompetensi</th>
                        </tr>
                    </thead>
                    <tbody class="block md:table-row-group p-4 md:p-0 space-y-4 md:space-y-0 md:divide-y md:divide-surface-border">
                        @forelse($raporSiswa as $rapor)
                            @php
                                $nilai = $existingNilai->get($rapor->id);
                            @endphp
                            <tr x-show="'{{ strtolower($rapor->pesertaDidik->nama_lengkap) }}'.includes(studentSearch.toLowerCase())"
                                class="block md:table-row bg-white border border-surface-border rounded-2xl p-4 md:p-0 md:border-0 shadow-xs md:shadow-none space-y-3 md:space-y-0 hover:bg-surface-subtle transition-colors">
                                <td class="block md:table-cell md:px-6 md:py-4">
                                    <div class="font-bold text-ink-900 text-sm md:text-base">{{ $rapor->pesertaDidik->nama_lengkap }}</div>
                                    <div class="text-[10px] text-muted-400 font-mono mt-0.5">NISN: {{ $rapor->pesertaDidik->nisn ?? '-' }}</div>
                                </td>
                                <td class="block md:table-cell md:px-6 md:py-4">
                                    <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Nilai Pengetahuan (0-100)</div>
                                    <input type="number" name="nilai_pengetahuan[{{ $rapor->id }}]" min="0" max="100" required
                                           value="{{ old('nilai_pengetahuan.'.$rapor->id, $nilai ? $nilai->nilai_pengetahuan : '') }}"
                                           placeholder="0-100"
                                           class="w-full md:w-24 px-3 py-2.5 md:py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium min-h-[44px] md:min-h-0">
                                </td>
                                <td class="block md:table-cell md:px-6 md:py-4">
                                    <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Nilai Keterampilan (0-100)</div>
                                    <input type="number" name="nilai_keterampilan[{{ $rapor->id }}]" min="0" max="100" required
                                           value="{{ old('nilai_keterampilan.'.$rapor->id, $nilai ? $nilai->nilai_keterampilan : '') }}"
                                           placeholder="0-100"
                                           class="w-full md:w-24 px-3 py-2.5 md:py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium min-h-[44px] md:min-h-0">
                                </td>
                                <td class="block md:table-cell md:px-6 md:py-4">
                                    <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Nilai Sikap</div>
                                    <select name="nilai_sikap[{{ $rapor->id }}]" required
                                            class="w-full md:w-20 px-3 md:px-2 py-2.5 md:py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none bg-white font-medium min-h-[44px] md:min-h-0">
                                        <option value="A" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                </td>
                                <td class="block md:table-cell md:px-6 md:py-4">
                                    <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Deskripsi Capaian Kompetensi</div>
                                    <textarea name="deskripsi_capaian[{{ $rapor->id }}]" rows="2" placeholder="Sangat baik dalam memahami materi..."
                                              class="w-full px-3 py-2.5 md:py-2 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none resize-y min-h-[44px] font-medium">{{ old('deskripsi_capaian.'.$rapor->id, $nilai ? $nilai->deskripsi_capaian : '') }}</textarea>
                                </td>
                            </tr>
                        @empty
                            <tr class="block md:table-row">
                                <td colspan="5" class="block md:table-cell px-6 py-12 text-center text-muted-400 font-medium">
                                    <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-400">
                                        <x-komponen.ikon nama="users" kelas="w-6 h-6" />
                                    </div>
                                    Belum ada siswa yang terdaftar di rombongan belajar ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-surface-border flex flex-col-reverse sm:flex-row items-center justify-end gap-2">
                <x-komponen.ui.tombol tautan="{{ route('tutor.nilai') }}" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                    Batal
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                    Simpan Nilai Rapor
                </x-komponen.ui.tombol>
            </div>
        </form>
    </div>
@endsection
