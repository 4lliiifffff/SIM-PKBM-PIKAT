@extends('layouts.admin')

@section('judul_halaman', 'Input Nilai Rapor - ' . $murid->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}?tab=rapor" class="hover:text-ink-900 transition-colors">{{ $murid->nama_lengkap }}</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Input Rapor</span>
    </nav>
@endsection

@section('konten')
    <div class="max-w-5xl mx-auto" x-data="{ tab: 'nilai' }">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">
                    Input & Edit Nilai Rapor
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Isi nilai akademis, ekstrakurikuler, kehadiran, dan keputusan kenaikan kelas untuk <span class="font-semibold text-ink-900">{{ $murid->nama_lengkap }}</span>.
                </p>
                <div class="mt-2 text-xs text-muted-600">
                    T.A: <span class="font-semibold text-ink-900">{{ $rapor->tahunAjaran->nama }} ({{ ucfirst($rapor->tahunAjaran->semester) }})</span> | Kelas: <span class="font-semibold text-ink-900">{{ $rapor->rombel->nama_rombel }}</span>
                </div>
            </div>
            <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}?tab=rapor"
               class="inline-flex items-center justify-center gap-2 px-3.5 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                ← Detail Murid
            </a>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.buku_induk.rapor.update', [$murid->id, $rapor->id]) }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Tab --}}
            <div class="flex border-b border-surface-border gap-2 mb-6">
                <button type="button" @click="tab = 'nilai'" :class="tab === 'nilai' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    1. Nilai Mapel & Sikap
                </button>
                <button type="button" @click="tab = 'ekskul'" :class="tab === 'ekskul' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    2. Ekskul & Prestasi
                </button>
                <button type="button" @click="tab = 'perilaku'" :class="tab === 'perilaku' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    3. Sikap & Absensi
                </button>
                <button type="button" @click="tab = 'kenaikan'" :class="tab === 'kenaikan' ? 'border-ink-900 text-ink-900' : 'border-transparent text-muted-600 hover:text-ink-900'"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-wider border-b-2 transition-all">
                    4. Kenaikan & Terbit
                </button>
            </div>

            {{-- TAB 1: NILAI MAPEL & SIKAP --}}
            <div x-show="tab === 'nilai'" class="bg-white rounded-xl border border-surface-border overflow-hidden shadow-2xs" x-cloak>
                <div class="px-6 py-4 bg-surface-base border-b border-surface-border">
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">Laporan Capaian Nilai Akademik</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-muted-600 border-collapse block md:table">
                        <thead class="hidden md:table-header-group bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                            <tr>
                                <th class="px-5 py-3 w-60">Mata Pelajaran & Tutor</th>
                                <th class="px-5 py-3 text-center w-16">KKM</th>
                                <th class="px-5 py-3 text-center w-24">Pengetahuan (Angka)</th>
                                <th class="px-5 py-3 text-center w-24">Keterampilan (Angka)</th>
                                <th class="px-5 py-3 text-center w-36">Sikap KI-1 & KI-2 (Dalam / Antar)</th>
                                <th class="px-5 py-3">Deskripsi Capaian</th>
                            </tr>
                        </thead>
                        <tbody class="block md:table-row-group p-4 md:p-0 space-y-4 md:space-y-0 md:divide-y md:divide-surface-border">
                            @php
                                $nilaiMapped = $rapor->nilaiAkademik->keyBy('mata_pelajaran_id');
                                $daftarMapel = $rapor->rombel ? $rapor->rombel->mataPelajaran : collect();
                                if ($daftarMapel->isEmpty()) {
                                    $daftarMapel = \App\Models\MataPelajaran::where('program', $rapor->rombel?->program)->orderBy('urutan')->get();
                                    if ($daftarMapel->isEmpty()) {
                                        $daftarMapel = \App\Models\MataPelajaran::orderBy('urutan')->get();
                                    }
                                }
                            @endphp
                            @forelse($daftarMapel as $mapel)
                                @php
                                    $n = $nilaiMapped->get($mapel->id);
                                    $tutorTerpilihId = $n?->tutor_id ?? ($mapel->pivot?->tutor_id ?? $rapor->rombel?->tutor_id);
                                @endphp
                                <tr class="block md:table-row bg-white border border-surface-border rounded-2xl p-4 md:p-0 md:border-0 shadow-xs md:shadow-none space-y-3 md:space-y-0 hover:bg-surface-subtle transition-colors" x-data="{
                                    kkm: {{ $mapel->kkm }},
                                    pScore: {{ $n ? $n->nilai_pengetahuan : 0 }},
                                    kScore: {{ $n ? $n->nilai_keterampilan : 0 }},
                                    get pPred() {
                                        if (this.pScore >= 90) return 'A';
                                        if (this.pScore >= this.kkm) return 'B';
                                        if (this.pScore >= 60) return 'C';
                                        return 'D';
                                    },
                                    get kPred() {
                                        if (this.kScore >= 90) return 'A';
                                        if (this.kScore >= this.kkm) return 'B';
                                        if (this.kScore >= 60) return 'C';
                                        return 'D';
                                    }
                                }">
                                    <td class="block md:table-cell md:px-5 md:py-4">
                                        <div class="font-bold text-ink-900 text-sm md:text-xs">{{ $mapel->nama_mapel }}</div>
                                        <div class="text-[10px] font-mono text-muted-400 mt-0.5">{{ $mapel->kode_mapel }}</div>
                                        <div class="mt-2">
                                            <label class="block text-[9px] font-bold text-muted-400 uppercase tracking-wider mb-0.5">Tutor Pengampu</label>
                                            <select name="nilai[{{ $mapel->id }}][tutor_id]" class="w-full md:w-auto px-2 py-1.5 md:py-1 text-xs md:text-[10px] border border-surface-border rounded bg-white focus:outline-none min-h-[38px] md:min-h-0">
                                                <option value="">Pilih Tutor</option>
                                                @foreach($tutors as $t)
                                                    <option value="{{ $t->id }}" {{ $tutorTerpilihId == $t->id ? 'selected' : '' }}>
                                                        {{ $t->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>
                                    <td class="block md:table-cell md:px-5 md:py-4 text-left md:text-center font-bold text-ink-900 md:bg-surface-base/50">
                                        <span class="inline md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mr-1">KKM:</span>
                                        {{ $mapel->kkm }}
                                    </td>
                                    <td class="block md:table-cell md:px-5 md:py-4 text-left md:text-center">
                                        <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Nilai Pengetahuan (0-100)</div>
                                        <input type="number" name="nilai[{{ $mapel->id }}][pengetahuan]" x-model.number="pScore" min="0" max="100" required
                                               class="w-full md:w-16 px-3 md:px-2 py-2 md:py-1 text-center font-bold border border-surface-border rounded focus:outline-none focus:border-ink-900 min-h-[44px] md:min-h-0">
                                        <div class="text-[9px] font-bold uppercase tracking-wider mt-1 text-muted-600">
                                            Predikat: <span class="text-ink-900 font-bold" x-text="pPred"></span>
                                        </div>
                                    </td>
                                    <td class="block md:table-cell md:px-5 md:py-4 text-left md:text-center">
                                        <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Nilai Keterampilan (0-100)</div>
                                        <input type="number" name="nilai[{{ $mapel->id }}][keterampilan]" x-model.number="kScore" min="0" max="100" required
                                               class="w-full md:w-16 px-3 md:px-2 py-2 md:py-1 text-center font-bold border border-surface-border rounded focus:outline-none focus:border-ink-900 min-h-[44px] md:min-h-0">
                                        <div class="text-[9px] font-bold uppercase tracking-wider mt-1 text-muted-600">
                                            Predikat: <span class="text-ink-900 font-bold" x-text="kPred"></span>
                                        </div>
                                    </td>
                                    <td class="block md:table-cell md:px-5 md:py-4 text-left md:text-center">
                                        <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Sikap (Dalam / Antar Mapel)</div>
                                        <div class="flex items-center gap-1.5">
                                            <select name="nilai[{{ $mapel->id }}][sikap_dalam_mapel]" class="flex-1 md:flex-initial px-3 md:px-2 py-2 md:py-1 border border-surface-border rounded text-xs md:text-[10px] bg-white focus:outline-none min-h-[44px] md:min-h-0">
                                                <option value="SB" {{ $n && $n->sikap_dalam_mapel == 'SB' ? 'selected' : '' }}>SB</option>
                                                <option value="B" {{ ($n && $n->sikap_dalam_mapel == 'B') || !$n ? 'selected' : '' }}>B</option>
                                                <option value="C" {{ $n && $n->sikap_dalam_mapel == 'C' ? 'selected' : '' }}>C</option>
                                                <option value="K" {{ $n && $n->sikap_dalam_mapel == 'K' ? 'selected' : '' }}>K</option>
                                            </select>
                                            <span class="text-muted-400">/</span>
                                            <select name="nilai[{{ $mapel->id }}][sikap_antar_mapel]" class="flex-1 md:flex-initial px-3 md:px-2 py-2 md:py-1 border border-surface-border rounded text-xs md:text-[10px] bg-white focus:outline-none min-h-[44px] md:min-h-0">
                                                <option value="SB" {{ $n && $n->sikap_antar_mapel == 'SB' ? 'selected' : '' }}>SB</option>
                                                <option value="B" {{ ($n && $n->sikap_antar_mapel == 'B') || !$n ? 'selected' : '' }}>B</option>
                                                <option value="C" {{ $n && $n->sikap_antar_mapel == 'C' ? 'selected' : '' }}>C</option>
                                                <option value="K" {{ $n && $n->sikap_antar_mapel == 'K' ? 'selected' : '' }}>K</option>
                                            </select>
                                        </div>
                                        <div class="text-[8px] font-bold text-muted-400 uppercase tracking-wider mt-1 hidden md:block">Dalam / Antar Mapel</div>
                                    </td>
                                    <td class="block md:table-cell md:px-5 md:py-4">
                                        <div class="block md:hidden text-[10px] font-bold text-muted-400 uppercase tracking-wider mb-1">Deskripsi Capaian</div>
                                        <textarea name="nilai[{{ $mapel->id }}][deskripsi_capaian]" rows="2" placeholder="Tulis catatan perkembangan materi..."
                                                  class="w-full p-2.5 md:p-2 border border-surface-border rounded text-xs md:text-[10px] bg-white focus:outline-none resize-none min-h-[44px] md:min-h-0">{{ $n ? $n->deskripsi_capaian : 'Menunjukkan pemahaman yang baik.' }}</textarea>
                                    </td>
                                </tr>
                            @empty
                                <tr class="block md:table-row">
                                    <td colspan="6" class="block md:table-cell px-5 py-6 text-center text-muted-400 font-semibold">Tidak ada mata pelajaran yang di-enroll pada kelas/rombel ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 2: EKSKUL & PRESTASI --}}
            <div x-show="tab === 'ekskul'" class="space-y-6" x-cloak>
                {{-- Ekstrakurikuler --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">Kegiatan Ekstrakurikuler</h3>
                        <button type="button" onclick="tambahBarisEkskul()" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 inline-flex items-center gap-1">
                            <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" /> Tambah Kegiatan
                        </button>
                    </div>

                    <div id="wrapper-ekskul" class="space-y-3">
                        @if($rapor->ekstrakurikuler && is_array($rapor->ekstrakurikuler))
                            @foreach($rapor->ekstrakurikuler as $idx => $ek)
                                <div class="flex items-center gap-3 baris-ekskul border border-surface-border p-3 rounded-lg bg-surface-base">
                                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <input type="text" name="ekskul_nama[]" value="{{ $ek['nama'] ?? '' }}" placeholder="Nama Ekstrakurikuler" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                        <select name="ekskul_nilai[]" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                            <option value="A" {{ ($ek['nilai'] ?? '') == 'A' ? 'selected' : '' }}>Sangat Baik (A)</option>
                                            <option value="B" {{ ($ek['nilai'] ?? '') == 'B' ? 'selected' : '' }}>Baik (B)</option>
                                            <option value="C" {{ ($ek['nilai'] ?? '') == 'C' ? 'selected' : '' }}>Cukup (C)</option>
                                            <option value="D" {{ ($ek['nilai'] ?? '') == 'D' ? 'selected' : '' }}>Kurang (D)</option>
                                        </select>
                                        <input type="text" name="ekskul_keterangan[]" value="{{ $ek['keterangan'] ?? '' }}" placeholder="Keterangan / Keterlibatan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                    </div>
                                    <button type="button" onclick="hapusBarisEkskul(this)" class="text-rose-500 hover:text-rose-700 p-1.5 rounded hover:bg-rose-50 transition-colors" title="Hapus Baris">
                                        <x-komponen.ikon nama="silang" kelas="w-4 h-4" />
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-center gap-3 baris-ekskul border border-surface-border p-3 rounded-lg bg-surface-base">
                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    <input type="text" name="ekskul_nama[]" placeholder="Nama Ekstrakurikuler" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                    <select name="ekskul_nilai[]" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                        <option value="A">Sangat Baik (A)</option>
                                        <option value="B" selected>Baik (B)</option>
                                        <option value="C">Cukup (C)</option>
                                        <option value="D">Kurang (D)</option>
                                    </select>
                                    <input type="text" name="ekskul_keterangan[]" placeholder="Keterangan / Keterlibatan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                </div>
                                <button type="button" onclick="hapusBarisEkskul(this)" class="text-rose-500 hover:text-rose-700 p-1.5 rounded hover:bg-rose-50 transition-colors" title="Hapus Baris">
                                    <x-komponen.ikon nama="silang" kelas="w-4 h-4" />
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Prestasi Rapor --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs">
                    <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">Prestasi Yang Pernah Diraih (Semester Ini)</h3>
                        <button type="button" onclick="tambahBarisPrestasiRapor()" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 inline-flex items-center gap-1">
                            <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" /> Tambah Prestasi
                        </button>
                    </div>

                    <div id="wrapper-prestasi-rapor" class="space-y-3">
                        @if($rapor->prestasi && is_array($rapor->prestasi))
                            @foreach($rapor->prestasi as $idx => $pr)
                                <div class="flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base">
                                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <input type="text" name="prestasi_nama[]" value="{{ $pr['nama'] ?? '' }}" placeholder="Nama / Bidang Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                        <input type="text" name="prestasi_nilai[]" value="{{ $pr['nilai'] ?? '' }}" placeholder="Peringkat / Nilai (Juara 1, dll)" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                        <input type="text" name="prestasi_keterangan[]" value="{{ $pr['keterangan'] ?? '' }}" placeholder="Keterangan / Tingkat" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                    </div>
                                    <button type="button" onclick="hapusBarisPrestasiRapor(this)" class="text-rose-500 hover:text-rose-700 p-1.5 rounded hover:bg-rose-50 transition-colors" title="Hapus Baris">
                                        <x-komponen.ikon nama="silang" kelas="w-4 h-4" />
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base">
                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    <input type="text" name="prestasi_nama[]" placeholder="Nama / Bidang Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                    <input type="text" name="prestasi_nilai[]" placeholder="Peringkat / Nilai (Juara 1, dll)" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                    <input type="text" name="prestasi_keterangan[]" placeholder="Keterangan / Tingkat" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                                </div>
                                <button type="button" onclick="hapusBarisPrestasiRapor(this)" class="text-rose-500 hover:text-rose-700 p-1.5 rounded hover:bg-rose-50 transition-colors" title="Hapus Baris">
                                    <x-komponen.ikon nama="silang" kelas="w-4 h-4" />
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB 3: PERILAKU & ABSENSI --}}
            <div x-show="tab === 'perilaku'" class="grid grid-cols-1 md:grid-cols-2 gap-6" x-cloak>
                {{-- Akhlak dan Keterampilan --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs space-y-4">
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-2">
                        Catatan Akhlak & Keterampilan Non-Akademik
                    </h3>

                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1">Akhlak (Nilai)</label>
                        <select name="akhlak_nilai" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            <option value="SB" {{ $rapor->akhlak_nilai == 'SB' ? 'selected' : '' }}>Sangat Baik (SB)</option>
                            <option value="B" {{ $rapor->akhlak_nilai == 'B' || !$rapor->akhlak_nilai ? 'selected' : '' }}>Baik (B)</option>
                            <option value="C" {{ $rapor->akhlak_nilai == 'C' ? 'selected' : '' }}>Cukup (C)</option>
                            <option value="K" {{ $rapor->akhlak_nilai == 'K' ? 'selected' : '' }}>Kurang (K)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1">Akhlak (Keterangan)</label>
                        <textarea name="akhlak_keterangan" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ $rapor->akhlak_keterangan ?? 'Menunjukkan budi pekerti dan keteladanan yang baik.' }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-surface-border">
                        <label class="block text-xs font-semibold text-muted-600 mb-1">Keterampilan Mandiri (Nilai)</label>
                        <select name="keterampilan_nilai" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                            <option value="SB" {{ $rapor->keterampilan_nilai == 'SB' ? 'selected' : '' }}>Sangat Baik (SB)</option>
                            <option value="B" {{ $rapor->keterampilan_nilai == 'B' || !$rapor->keterampilan_nilai ? 'selected' : '' }}>Baik (B)</option>
                            <option value="C" {{ $rapor->keterampilan_nilai == 'C' ? 'selected' : '' }}>Cukup (C)</option>
                            <option value="K" {{ $rapor->keterampilan_nilai == 'K' ? 'selected' : '' }}>Kurang (K)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-muted-600 mb-1">Keterampilan Mandiri (Keterangan)</label>
                        <textarea name="keterampilan_keterangan" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ $rapor->keterampilan_keterangan ?? 'Sangat kreatif dan berpartisipasi aktif dalam kegiatan sosial.' }}</textarea>
                    </div>
                </div>

                {{-- Absensi & Catatan Wali (Standar Butir 16 BAN-PDM) --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs space-y-4"
                     x-data="{
                         hadir: {{ (int) old('hadir', $rapor->hadir) }},
                         sakit: {{ (int) old('sakit', $rapor->sakit) }},
                         izin: {{ (int) old('izin', $rapor->izin) }},
                         alpa: {{ (int) old('alpa', $rapor->alpa) }},
                         totalHari() {
                             return Number(this.hadir || 0) + Number(this.sakit || 0) + Number(this.izin || 0) + Number(this.alpa || 0);
                         },
                         persenHadir() {
                             const total = this.totalHari();
                             return total > 0 ? ((Number(this.hadir || 0) / total) * 100).toFixed(1) : '0.0';
                         }
                     }">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-surface-border pb-3 mb-2 gap-2">
                        <div>
                            <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider flex items-center gap-2">
                                Rekapitulasi Kehadiran & Catatan
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                    Standar Butir 16 BAN-PDM
                                </span>
                            </h3>
                            <p class="text-[11px] text-muted-500 mt-0.5">
                                Rekapitulasi kehadiran murid semester ini sebagai bukti instrumen akreditasi.
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-semibold text-muted-600">Tingkat Kehadiran:</span>
                            <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-md"
                                  :class="Number(persenHadir()) >= 85 ? 'bg-emerald-100 text-emerald-800' : (Number(persenHadir()) >= 70 ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800')">
                                <span x-text="persenHadir()"></span>%
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-200/80">
                            <label class="block text-[10px] font-bold text-emerald-800 uppercase tracking-wider mb-1">
                                Hadir (Hari/Sesi) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="hadir" x-model.number="hadir" value="{{ old('hadir', $rapor->hadir) }}" required min="0"
                                   class="w-full px-3 py-2 text-xs font-bold border border-emerald-300 rounded-lg bg-white text-emerald-900 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        </div>
                        <div class="p-3 bg-blue-50/60 rounded-xl border border-blue-200/80">
                            <label class="block text-[10px] font-bold text-blue-800 uppercase tracking-wider mb-1">
                                Sakit (Hari) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="sakit" x-model.number="sakit" value="{{ old('sakit', $rapor->sakit) }}" required min="0"
                                   class="w-full px-3 py-2 text-xs font-semibold border border-blue-300 rounded-lg bg-white text-blue-900 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>
                        <div class="p-3 bg-amber-50/60 rounded-xl border border-amber-200/80">
                            <label class="block text-[10px] font-bold text-amber-800 uppercase tracking-wider mb-1">
                                Izin (Hari) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="izin" x-model.number="izin" value="{{ old('izin', $rapor->izin) }}" required min="0"
                                   class="w-full px-3 py-2 text-xs font-semibold border border-amber-300 rounded-lg bg-white text-amber-900 focus:outline-none focus:ring-1 focus:ring-amber-500">
                        </div>
                        <div class="p-3 bg-rose-50/60 rounded-xl border border-rose-200/80">
                            <label class="block text-[10px] font-bold text-rose-800 uppercase tracking-wider mb-1">
                                Alpa (Hari) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="alpa" x-model.number="alpa" value="{{ old('alpa', $rapor->alpa) }}" required min="0"
                                   class="w-full px-3 py-2 text-xs font-semibold border border-rose-300 rounded-lg bg-white text-rose-900 focus:outline-none focus:ring-1 focus:ring-rose-500">
                        </div>
                    </div>

                    {{-- Live Indicator BAN-PDM Butir 16 --}}
                    <div class="p-3 bg-surface-base border border-surface-border rounded-xl flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="text-muted-500">Total Hari Efektif Belajar:</span>
                            <span class="font-bold text-ink-900 font-mono" x-text="totalHari() + ' Hari'"></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-muted-500">Status BAN-PDM:</span>
                            <template x-if="Number(persenHadir()) >= 85">
                                <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5" /> Sangat Baik / Unggul (≥ 85%)
                                </span>
                            </template>
                            <template x-if="Number(persenHadir()) >= 70 && Number(persenHadir()) < 85">
                                <span class="text-[11px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5" /> Baik / Memenuhi Standar (70% - 84%)
                                </span>
                            </template>
                            <template x-if="Number(persenHadir()) < 70 && totalHari() > 0">
                                <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="peringatan" kelas="w-3.5 h-3.5" /> Perlu Remedial Kehadiran (&lt; 70%)
                                </span>
                            </template>
                            <template x-if="totalHari() === 0">
                                <span class="text-[11px] font-medium text-muted-500 italic">
                                    (Belum ada data hari efektif yang dimasukkan)
                                </span>
                            </template>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-surface-border">
                        <label class="block text-xs font-semibold text-muted-600 mb-1">Catatan Wali Kelas</label>
                        <textarea name="catatan_wali" rows="4" placeholder="Tulis pesan penyemangat belajar untuk murid..."
                                  class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none resize-none">{{ $rapor->catatan_wali ?? 'Pertahankan prestasi belajar Anda. Terus giat belajar dan berkarya.' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- TAB 4: KENAIKAN & TERBIT --}}
            <div x-show="tab === 'kenaikan'" class="bg-white rounded-xl border border-surface-border p-6 shadow-2xs space-y-6" x-cloak>
                <div>
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                        Keputusan Kenaikan Kelas / Kelulusan
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1.5">Keputusan Hasil Belajar</label>
                            <select name="kenaikan_keputusan" class="w-full px-3 py-2.5 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                                <option value="" {{ $rapor->kenaikan_keputusan == '' ? 'selected' : '' }}>Belum Diputuskan</option>
                                <option value="Naik ke Kelas" {{ $rapor->kenaikan_keputusan == 'Naik ke Kelas' ? 'selected' : '' }}>Naik ke Kelas</option>
                                <option value="Tinggal di Kelas" {{ $rapor->kenaikan_keputusan == 'Tinggal di Kelas' ? 'selected' : '' }}>Tinggal di Kelas</option>
                                <option value="Lulus" {{ $rapor->kenaikan_keputusan == 'Lulus' ? 'selected' : '' }}>Lulus Dari Lembaga</option>
                                <option value="Belum Lulus" {{ $rapor->kenaikan_keputusan == 'Belum Lulus' ? 'selected' : '' }}>Belum Lulus</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1.5">Kelas / Rombel Tujuan (Bila naik/tinggal)</label>
                            <input type="text" name="kenaikan_kelas_tujuan" value="{{ old('kenaikan_kelas_tujuan', $rapor->kenaikan_kelas_tujuan) }}" placeholder="Contoh: XI (Sebelas)"
                                   class="w-full px-3 py-2.5 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tanggal Penetapan Keputusan</label>
                            <input type="date" name="kenaikan_tanggal" value="{{ old('kenaikan_tanggal', $rapor->kenaikan_tanggal ? $rapor->kenaikan_tanggal->toDateString() : '') }}"
                                   class="w-full px-3 py-2.5 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-surface-border space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">
                            Penerbitan Digital (Portal Murid)
                        </h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $rapor->status_rapor === 'terbit' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($rapor->status_rapor === 'semester_berjalan' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                            {{ $rapor->label_status_rapor }}
                        </span>
                    </div>

                    @if(! $rapor->memiliki_nilai_valid)
                        <div class="p-3.5 bg-sky-50 border border-sky-200 rounded-xl text-sky-950 text-xs flex items-start gap-3">
                            <x-komponen.ikon nama="informasi" kelas="w-5 h-5 text-sky-600 shrink-0 mt-0.5" />
                            <div class="leading-relaxed">
                                <strong class="font-bold text-sky-900 block">Status: Semester Berjalan (Menunggu UAS)</strong>
                                Rapor ini belum memiliki nilai Ujian Akhir Semester / Asesmen Sumatif (semua mata pelajaran bernilai 0). Rapor murid baru secara otomatis berstatus semester berjalan. Kotak centang penerbitan online hanya dapat diaktifkan setelah nilai asesmen mata pelajaran diinput.
                            </div>
                        </div>
                    @endif

                    <div class="flex items-start gap-3">
                        <input type="checkbox" name="is_terbit" id="is_terbit" {{ $rapor->is_terbit ? 'checked' : '' }}
                               class="mt-1 w-4 h-4 text-ink-900 border-surface-border rounded focus:ring-ink-900">
                        <div>
                            <label for="is_terbit" class="block text-xs font-bold text-ink-900">Terbitkan Rapor Secara Online</label>
                            <p class="text-[10px] text-muted-600">Jika dicentang, murid dan orang tua dapat langsung melihat dan mengunduh e-Raport dari akun portal mereka. Syarat: minimal salah satu nilai mata pelajaran sudah diinput.</p>
                        </div>
                    </div>

                    <div class="w-full sm:w-1/2">
                        <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tanggal Terbit Raport</label>
                        <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', $rapor->tanggal_terbit ? $rapor->tanggal_terbit->toDateString() : date('Y-m-d')) }}"
                               class="w-full px-3 py-2.5 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none">
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end gap-3 border-t border-surface-border pt-6">
                <a href="{{ route('admin.buku_induk.rapor.tampil', [$murid->id, $rapor->id]) }}" class="px-4 py-2 border border-surface-border rounded-lg text-xs font-bold uppercase tracking-wider text-muted-600 hover:bg-surface-muted transition-colors">
                    Batalkan
                </a>
                <button type="submit" class="px-6 py-2 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                    Simpan Nilai Rapor
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function tambahBarisEkskul() {
                const wrapper = document.getElementById('wrapper-ekskul');
                const row = document.createElement('div');
                row.className = 'flex items-center gap-3 baris-ekskul border border-surface-border p-3 rounded-lg bg-surface-base';
                row.innerHTML = `
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <input type="text" name="ekskul_nama[]" placeholder="Nama Ekstrakurikuler" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                        <select name="ekskul_nilai[]" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                            <option value="A">Sangat Baik (A)</option>
                            <option value="B" selected>Baik (B)</option>
                            <option value="C">Cukup (C)</option>
                            <option value="D">Kurang (D)</option>
                        </select>
                        <input type="text" name="ekskul_keterangan[]" placeholder="Keterangan / Keterlibatan" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                    </div>
                    <button type="button" onclick="hapusBarisEkskul(this)" class="text-rose-500 hover:text-rose-700 p-1.5 rounded hover:bg-rose-50 transition-colors" title="Hapus Baris">
                        <svg class="w-4 h-4 inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                `;
                wrapper.appendChild(row);
            }

            function hapusBarisEkskul(button) {
                const row = button.closest('.baris-ekskul');
                row.remove();
            }

            function tambahBarisPrestasiRapor() {
                const wrapper = document.getElementById('wrapper-prestasi-rapor');
                const row = document.createElement('div');
                row.className = 'flex items-center gap-3 baris-prestasi border border-surface-border p-3 rounded-lg bg-surface-base';
                row.innerHTML = `
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <input type="text" name="prestasi_nama[]" placeholder="Nama / Bidang Prestasi" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                        <input type="text" name="prestasi_nilai[]" placeholder="Peringkat / Nilai (Juara 1, dll)" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                        <input type="text" name="prestasi_keterangan[]" placeholder="Keterangan / Tingkat" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-md focus:outline-none bg-white">
                    </div>
                    <button type="button" onclick="hapusBarisPrestasiRapor(this)" class="text-rose-500 hover:text-rose-700 p-1.5 rounded hover:bg-rose-50 transition-colors" title="Hapus Baris">
                        <svg class="w-4 h-4 inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                `;
                wrapper.appendChild(row);
            }

            function hapusBarisPrestasiRapor(button) {
                const row = button.closest('.baris-prestasi');
                row.remove();
            }
        </script>
    @endpush
@endsection
