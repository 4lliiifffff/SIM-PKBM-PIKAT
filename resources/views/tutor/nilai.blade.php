@extends('layouts.admin')

@section('judul_halaman', 'Penilaian Murid')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Penilaian Murid</span>
    </nav>
@endsection

@section('konten')
    @php
        $perTugas = $progressPenilaian['per_tugas'] ?? [];
        $persentaseTotal = (float) ($progressPenilaian['persentase'] ?? 0);
        $terisiTotal = (int) ($progressPenilaian['terisi_entri'] ?? 0);
        $targetTotal = (int) ($progressPenilaian['target_entri'] ?? 0);
    @endphp

    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Penilaian Murid
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Daftar rombongan belajar dan mata pelajaran yang Anda ampu beserta progres pengisian nilai.
            </p>
        </div>
        <div class="bg-white border border-surface-border rounded-2xl px-4 py-3 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center border border-amber-200 shrink-0">
                <x-komponen.ikon nama="check-circle" kelas="w-5 h-5" />
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-muted-500">Progres Pengisian Nilai</p>
                <p class="text-sm font-bold text-ink-900 font-mono">
                    {{ number_format($persentaseTotal, 1) }}% <span class="text-xs font-normal text-muted-500">({{ $terisiTotal }}/{{ $targetTotal }} entri)</span>
                </p>
            </div>
        </div>
    </div>

    {{-- Daftar Tugas Mengajar --}}
    <div x-data="{ nilaiSearch: '' }" class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
        <div class="px-6 py-5 border-b border-surface-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h3 class="font-bold text-ink-900 text-base">Jadwal & Tugas Mengajar Anda</h3>
            <div class="relative w-full sm:max-w-xs">
                <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" strokeWidth="2.5" />
                </span>
                <input
                    type="text"
                    x-model="nilaiSearch"
                    placeholder="Cari rombel atau mapel..."
                    class="w-full pl-9 pr-4 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400 min-h-[42px]"
                />
            </div>
        </div>

        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600 border-collapse">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Nama Rombel / Kelas</th>
                        <th class="px-6 py-3.5">Mata Pelajaran</th>
                        <th class="px-6 py-3.5">Semester / Tahun Ajaran</th>
                        <th class="px-6 py-3.5">Progres Penilaian</th>
                        <th class="px-6 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($tugasMengajar as $t)
                        @php
                            $kunciCari = mb_strtolower(trim(($t->nama_rombel ?? '').' '.($t->nama_mapel ?? '').' '.($t->kode_mapel ?? '')));
                            $stat = $perTugas[$t->rombel_id.'_'.$t->mapel_id] ?? ['total' => 0, 'terisi' => 0];
                            $selesai = $stat['total'] > 0 && $stat['terisi'] >= $stat['total'];
                        @endphp
                        <tr x-show="(@js($kunciCari)).includes(nilaiSearch.toLowerCase())"
                            class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-ink-900">{{ $t->nama_rombel }}</div>
                                <div class="text-[10px] text-muted-400 font-mono mt-0.5">Kelas {{ $t->tingkat }} · {{ $t->program }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-ink-900">{{ $t->nama_mapel }}</div>
                                <div class="text-[10px] text-muted-400 font-mono mt-0.5">{{ $t->kode_mapel }} · KKM: {{ $t->kkm }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-muted-600">
                                <div>{{ $t->tahun_ajaran_nama ?? '-' }}</div>
                                <div class="text-[10px] text-muted-400 uppercase font-mono mt-0.5">{{ $t->tahun_ajaran_semester ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-mono font-bold border {{ $selesai ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-50 text-slate-700 border-slate-200' }}">
                                    {{ $stat['terisi'] }}/{{ $stat['total'] }} Murid
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <x-komponen.ui.tombol tautan="{{ route('tutor.nilai.input', [$t->rombel_id, $t->mapel_id]) }}" varian="primary" ukuran="xs" ikon="edit">
                                    Beri Nilai
                                </x-komponen.ui.tombol>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-muted-400 font-medium">
                                <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-400">
                                    <x-komponen.ikon nama="calendar" kelas="w-6 h-6" />
                                </div>
                                Belum ada mata pelajaran rombel yang ditugaskan kepada Anda semester ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($tugasMengajar as $t)
                @php
                    $kunciCari = mb_strtolower(trim(($t->nama_rombel ?? '').' '.($t->nama_mapel ?? '').' '.($t->kode_mapel ?? '')));
                    $stat = $perTugas[$t->rombel_id.'_'.$t->mapel_id] ?? ['total' => 0, 'terisi' => 0];
                    $selesai = $stat['total'] > 0 && $stat['terisi'] >= $stat['total'];
                @endphp
                <div x-show="(@js($kunciCari)).includes(nilaiSearch.toLowerCase())"
                     class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-ink-900 leading-tight">
                                {{ $t->nama_mapel }}
                            </h4>
                            <p class="text-[11px] font-medium text-muted-500 mt-0.5 font-mono">
                                {{ $t->kode_mapel }} · KKM: {{ $t->kkm }}
                            </p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold font-mono shrink-0 border {{ $selesai ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-surface-base text-ink-800 border-surface-border' }}">
                            {{ $stat['terisi'] }}/{{ $stat['total'] }} dinilai
                        </span>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-xl border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Rombel / Kelas</span>
                            <span class="font-semibold text-ink-900 block">{{ $t->nama_rombel }}</span>
                            <span class="text-[10px] text-muted-500">Kelas {{ $t->tingkat }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Tahun Ajaran</span>
                            <span class="text-ink-900 font-medium block">{{ $t->tahun_ajaran_nama ?? '-' }}</span>
                            <span class="text-[10px] text-muted-500 uppercase font-mono">{{ $t->tahun_ajaran_semester ?? '-' }} · {{ $t->program }}</span>
                        </div>
                    </div>

                    {{-- Tombol Aksi Mobile Ramah Sentuh --}}
                    <div class="pt-1 border-t border-slate-100">
                        <x-komponen.ui.tombol tautan="{{ route('tutor.nilai.input', [$t->rombel_id, $t->mapel_id]) }}" varian="primary" ukuran="md" ikon="edit" kelas="w-full justify-center min-h-[44px]">
                            Beri & Kelola Nilai
                        </x-komponen.ui.tombol>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400 font-medium text-xs">
                    Belum ada mata pelajaran rombel yang ditugaskan kepada Anda semester ini.
                </div>
            @endforelse
        </div>
    </div>
@endsection
