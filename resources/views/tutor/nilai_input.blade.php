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
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" x-model="studentSearch" placeholder="Cari nama siswa..." class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400">
            </div>
        </div>

        <form action="{{ route('tutor.nilai.simpan', [$rombel->id, $mapel->id]) }}" method="POST" class="p-6 space-y-6">
            @csrf

            <div class="overflow-x-auto -mx-6">
                <table class="w-full text-left text-sm text-muted-600 border-collapse">
                    <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                        <tr>
                            <th class="px-6 py-3.5 w-64">Siswa</th>
                            <th class="px-6 py-3.5 w-32">Nilai Pengetahuan</th>
                            <th class="px-6 py-3.5 w-32">Nilai Keterampilan</th>
                            <th class="px-6 py-3.5 w-28">Nilai Sikap</th>
                            <th class="px-6 py-3.5">Deskripsi Capaian Kompetensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($raporSiswa as $rapor)
                            @php
                                $nilai = $existingNilai->get($rapor->id);
                            @endphp
                            <tr x-show="'{{ strtolower($rapor->pesertaDidik->nama_lengkap) }}'.includes(studentSearch.toLowerCase())"
                                class="hover:bg-surface-subtle transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-ink-900">{{ $rapor->pesertaDidik->nama_lengkap }}</div>
                                    <div class="text-[10px] text-muted-400 font-mono mt-0.5">NISN: {{ $rapor->pesertaDidik->nisn ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <input type="number" name="nilai_pengetahuan[{{ $rapor->id }}]" min="0" max="100" required
                                           value="{{ old('nilai_pengetahuan.'.$rapor->id, $nilai ? $nilai->nilai_pengetahuan : '') }}"
                                           placeholder="0-100"
                                           class="w-24 px-3 py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                                </td>
                                <td class="px-6 py-4">
                                    <input type="number" name="nilai_keterampilan[{{ $rapor->id }}]" min="0" max="100" required
                                           value="{{ old('nilai_keterampilan.'.$rapor->id, $nilai ? $nilai->nilai_keterampilan : '') }}"
                                           placeholder="0-100"
                                           class="w-24 px-3 py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none font-medium">
                                </td>
                                <td class="px-6 py-4">
                                    <select name="nilai_sikap[{{ $rapor->id }}]" required
                                            class="w-20 px-2 py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none bg-white font-medium">
                                        <option value="A" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4">
                                    <textarea name="deskripsi_capaian[{{ $rapor->id }}]" rows="1" placeholder="Sangat baik dalam memahami materi..."
                                              class="w-full px-3 py-2 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none resize-y min-h-[38px] font-medium">{{ old('deskripsi_capaian.'.$rapor->id, $nilai ? $nilai->deskripsi_capaian : '') }}</textarea>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-muted-400 font-medium">
                                    <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                        </svg>
                                    </div>
                                    Belum ada siswa yang terdaftar di rombongan belajar ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-surface-border flex items-center justify-end gap-3">
                <a href="{{ route('tutor.nilai') }}" class="btn-secondary">
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Simpan Nilai Rapor</span>
                </button>
            </div>
        </form>
    </div>
@endsection
