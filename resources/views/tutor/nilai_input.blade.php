@extends('layouts.admin')

@section('judul_halaman', 'Input Asesmen Murid')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <a href="{{ route('tutor.nilai') }}" class="hover:text-ink-900 transition-colors">Penilaian</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Input Asesmen</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Input Asesmen Capaian Belajar
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Asesmen Kurikulum Merdeka: Nilai Formatif Lingkup Materi, Nilai Sumatif Akhir, dan Narasi Capaian Pembelajaran.
            </p>
        </div>
        <div>
            <x-komponen.ui.tombol tautan="{{ route('tutor.nilai') }}" varian="secondary" ukuran="sm" ikon="arrow-left">
                Kembali ke Daftar Mapel
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Detail Info Bento Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Mata Pelajaran</span>
            <span class="text-sm font-bold text-ink-900 block mt-1 truncate">{{ $mapel->nama_mapel }}</span>
            <span class="text-[10px] text-muted-500 font-mono block mt-0.5">Kode: {{ $mapel->kode_mapel }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Rombel / Kelas</span>
            <span class="text-sm font-bold text-ink-900 block mt-1 truncate">{{ $rombel->nama_rombel }}</span>
            <span class="text-[10px] text-muted-500 block mt-0.5">{{ $rombel->program }} (Tingkat {{ $rombel->tingkat }})</span>
        </div>
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">KKM / Kriteria Ketuntasan</span>
            <span class="text-sm font-bold text-[#1B3A78] block mt-1 font-mono">{{ $mapel->kkm }}</span>
            <span class="text-[10px] text-muted-500 block mt-0.5">Ambang batas tuntas</span>
        </div>
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Tahun Ajaran / Semester</span>
            <span class="text-sm font-bold text-ink-900 block mt-1 truncate">{{ $rombel->tahunAjaran->nama ?? '2026/2027' }}</span>
            <span class="text-[10px] text-muted-500 uppercase font-mono block mt-0.5">{{ $rombel->tahunAjaran->semester ?? 'Ganjil' }}</span>
        </div>
    </div>

    {{-- Form Penilaian --}}
    <div x-data="{ studentSearch: '', isMobile: window.innerWidth < 768 }" @resize.window="isMobile = window.innerWidth < 768" class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs mb-8">
        <div class="px-5 py-4 border-b border-surface-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/50">
            <div>
                <h3 class="font-bold text-ink-900 text-sm sm:text-base">Matriks Asesmen Murid</h3>
                <p class="text-xs text-muted-500">Total: {{ $raporMurid->count() }} murid terdaftar di kelas ini</p>
            </div>
            <div class="relative w-full sm:max-w-xs">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                </span>
                <input
                    type="text"
                    x-model="studentSearch"
                    placeholder="Cari nama murid..."
                    class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 placeholder-muted-400"
                />
            </div>
        </div>

        <form action="{{ route('tutor.nilai.simpan', [$rombel->id, $mapel->id]) }}" method="POST" class="p-4 sm:p-6 space-y-6">
            @csrf

            {{-- 1. Tampilan Desktop (Tabel Tabular) --}}
            <fieldset :disabled="isMobile" class="hidden md:block overflow-x-auto -mx-6 border-0 p-0 m-0 min-w-0">
                <table class="w-full text-left text-sm text-muted-600 border-collapse">
                    <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                        <tr>
                            <th class="px-6 py-3.5 w-56">Nama Murid</th>
                            <th class="px-6 py-3.5 w-32 text-center">Formatif (Materi)</th>
                            <th class="px-6 py-3.5 w-32 text-center">Sumatif (Akhir)</th>
                            <th class="px-6 py-3.5 w-24 text-center">Karakter</th>
                            <th class="px-6 py-3.5">Deskripsi Capaian Pembelajaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($raporMurid as $rapor)
                            @php
                                $nilai = $existingNilai->get($rapor->id);
                            @endphp
                            <tr x-show="'{{ strtolower($rapor->murid->nama_lengkap) }}'.includes(studentSearch.toLowerCase())"
                                class="hover:bg-surface-subtle transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-ink-900 text-sm">{{ $rapor->murid->nama_lengkap }}</div>
                                    <div class="text-[11px] text-muted-400 font-mono mt-0.5">
                                        NISN: {{ $rapor->murid->nisn ?? '-' }}
                                        @if($rapor->murid->is_abk)
                                            <span class="ml-1 px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[10px] font-bold rounded">Inklusi</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <input
                                        type="number"
                                        name="nilai_pengetahuan[{{ $rapor->id }}]"
                                        min="0"
                                        max="100"
                                        inputmode="numeric"
                                        required
                                        value="{{ old('nilai_pengetahuan.'.$rapor->id, $nilai ? $nilai->nilai_pengetahuan : '') }}"
                                        placeholder="0-100"
                                        class="w-24 px-3 py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center font-mono font-bold focus:border-[#1B3A78] focus:ring-1 focus:ring-[#1B3A78] outline-none"
                                    />
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <input
                                        type="number"
                                        name="nilai_keterampilan[{{ $rapor->id }}]"
                                        min="0"
                                        max="100"
                                        inputmode="numeric"
                                        required
                                        value="{{ old('nilai_keterampilan.'.$rapor->id, $nilai ? $nilai->nilai_keterampilan : '') }}"
                                        placeholder="0-100"
                                        class="w-24 px-3 py-2 border border-surface-border rounded-xl text-sm text-ink-900 text-center font-mono font-bold focus:border-[#1B3A78] focus:ring-1 focus:ring-[#1B3A78] outline-none"
                                    />
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <select
                                        name="nilai_sikap[{{ $rapor->id }}]"
                                        required
                                        class="w-20 px-2 py-2 border border-surface-border rounded-xl text-xs text-ink-900 text-center font-bold focus:border-[#1B3A78] outline-none bg-white"
                                    >
                                        <option value="A" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'A' ? 'selected' : '' }}>A (Sangat Baik)</option>
                                        <option value="B" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'B' ? 'selected' : '' }}>B (Baik)</option>
                                        <option value="C" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'C' ? 'selected' : '' }}>C (Cukup)</option>
                                        <option value="D" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'D' ? 'selected' : '' }}>D (Kurang)</option>
                                    </select>
                                </td>
                                <td class="px-6 py-4">
                                    <textarea
                                        name="deskripsi_capaian[{{ $rapor->id }}]"
                                        rows="2"
                                        placeholder="Menunjukkan penguasaan sangat baik dalam capaian pembelajaran..."
                                        class="w-full px-3 py-2 border border-surface-border rounded-xl text-xs text-ink-900 focus:border-[#1B3A78] focus:ring-1 focus:ring-[#1B3A78] outline-none resize-y"
                                    >{{ old('deskripsi_capaian.'.$rapor->id, $nilai ? $nilai->deskripsi_capaian : '') }}</textarea>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-muted-400 font-medium">
                                    <x-komponen.ikon nama="users" kelas="w-8 h-8 mx-auto mb-2 opacity-50" />
                                    Belum ada murid yang terdaftar di rombel ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </fieldset>

            {{-- 2. Tampilan Mobile (Table-to-Card Pattern Ergonomis) --}}
            <fieldset disabled :disabled="!isMobile" class="block md:hidden space-y-4 border-0 p-0 m-0 min-w-0">
                @forelse($raporMurid as $rapor)
                    @php
                        $nilai = $existingNilai->get($rapor->id);
                    @endphp
                    <div x-show="'{{ strtolower($rapor->murid->nama_lengkap) }}'.includes(studentSearch.toLowerCase())"
                         class="p-4 bg-white border border-surface-border rounded-2xl shadow-xs space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h4 class="font-bold text-ink-900 text-sm">{{ $rapor->murid->nama_lengkap }}</h4>
                                <p class="text-[11px] font-mono text-muted-500 mt-0.5">
                                    NISN: {{ $rapor->murid->nisn ?? '-' }}
                                </p>
                            </div>
                            @if($rapor->murid->is_abk)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                    Inklusi
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-muted-500 mb-1">Formatif (0-100)</label>
                                <input
                                    type="number"
                                    name="nilai_pengetahuan[{{ $rapor->id }}]"
                                    min="0"
                                    max="100"
                                    inputmode="numeric"
                                    required
                                    value="{{ old('nilai_pengetahuan.'.$rapor->id, $nilai ? $nilai->nilai_pengetahuan : '') }}"
                                    placeholder="0-100"
                                    class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-center font-mono font-bold text-ink-900 min-h-[44px]"
                                />
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-muted-500 mb-1">Sumatif (0-100)</label>
                                <input
                                    type="number"
                                    name="nilai_keterampilan[{{ $rapor->id }}]"
                                    min="0"
                                    max="100"
                                    inputmode="numeric"
                                    required
                                    value="{{ old('nilai_keterampilan.'.$rapor->id, $nilai ? $nilai->nilai_keterampilan : '') }}"
                                    placeholder="0-100"
                                    class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-center font-mono font-bold text-ink-900 min-h-[44px]"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-muted-500 mb-1">Karakter Profil Pelajar Pancasila</label>
                            <select
                                name="nilai_sikap[{{ $rapor->id }}]"
                                required
                                class="w-full px-3 py-2.5 border border-surface-border rounded-xl text-xs font-semibold bg-white min-h-[44px]"
                            >
                                <option value="A" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'A' ? 'selected' : '' }}>A (Sangat Baik / Mandiri)</option>
                                <option value="B" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'B' ? 'selected' : '' }}>B (Baik / Berkembang Sesuai Harapan)</option>
                                <option value="C" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'C' ? 'selected' : '' }}>C (Mulai Berkembang)</option>
                                <option value="D" {{ old('nilai_sikap.'.$rapor->id, $nilai ? $nilai->nilai_sikap : 'B') == 'D' ? 'selected' : '' }}>D (Perlu Bimbingan)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-muted-500 mb-1">Deskripsi Capaian Pembelajaran</label>
                            <textarea
                                name="deskripsi_capaian[{{ $rapor->id }}]"
                                rows="2"
                                placeholder="Tuliskan narasi capaian tertinggi atau hal yang perlu ditingkatkan..."
                                class="w-full px-3 py-2 border border-surface-border rounded-xl text-xs text-ink-900"
                            >{{ old('deskripsi_capaian.'.$rapor->id, $nilai ? $nilai->deskripsi_capaian : '') }}</textarea>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-muted-400">
                        Belum ada murid terdaftar.
                    </div>
                @endforelse
            </fieldset>

            {{-- Tombol Aksi Simpan --}}
            <div class="pt-4 border-t border-surface-border flex flex-col sm:flex-row items-center justify-end gap-3">
                <a href="{{ route('tutor.nilai') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors text-center min-h-[44px] flex items-center justify-center">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-xs font-semibold bg-[#1B3A78] hover:bg-navy-900 text-white shadow-2xs transition-colors flex items-center justify-center gap-2 min-h-[44px]">
                    <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                    <span>Simpan Nilai Asesmen</span>
                </button>
            </div>
        </form>
    </div>
@endsection
