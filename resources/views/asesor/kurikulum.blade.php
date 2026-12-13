@extends('layouts.admin')

@section('judul_halaman', 'Standar 1, 2 & 3: SKL, Isi, dan Proses')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Portal Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Standar 1, 2 &amp; 3 (Kurikulum &amp; Proses)</span>
    </nav>
@endsection

@section('konten')
@php
    $tabs = [
        'skl' => ['label' => 'SKL & Program (B1-3)', 'count' => $program->count()],
        'kurikulum' => ['label' => 'Struktur Kurikulum (B5-9)', 'count' => $kurikulum->count()],
        'silabus' => ['label' => 'Silabus (B11)', 'count' => $silabus->total()],
        'rpp' => ['label' => 'Modul Ajar / RPP (B12-13,15)', 'count' => $rpp->total()],
        'kalender' => ['label' => 'Kalender Pendidikan (B10)', 'count' => $kalender->count()],
        'desa' => ['label' => 'Desa Binaan (B4,37)', 'count' => $desaBinaan->count()],
        'kehadiran' => ['label' => 'Rombel & Kehadiran (B14,16-17)', 'count' => $rombelList->count()],
    ];
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200 mb-2">
                <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                Audit Standar 1, 2 &amp; 3 (Butir 1 s.d. 17)
            </div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">SKL, Isi Kurikulum &amp; Proses Pembelajaran</h1>
            <p class="text-xs text-muted-600 mt-1">
                Pemeriksaan Kurikulum Merdeka Kesetaraan (Paket A, B, dan C), regulasi acuan, perangkat ajar tutor, serta rekapitulasi agregat rombel dan kehadiran.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.butir') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Matriks 72 Butir
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Navigasi Tab GET --}}
    <div class="flex flex-wrap gap-2">
        @foreach($tabs as $kode => $t)
            <a
                href="{{ route('asesor.kurikulum', ['tab' => $kode]) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors {{ $tabAktif === $kode ? 'bg-slate-900 text-white border-slate-900 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
            >
                <span>{{ $t['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-md font-mono text-[10px] {{ $tabAktif === $kode ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $t['count'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- TAB 1: SKL & PROGRAM --}}
    @if($tabAktif === 'skl')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Program Kesetaraan, SKL &amp; Capaian Pembelajaran (Butir 1, 2, 3)</h2>
            @if($program->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data program pendidikan tercatat.</div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($program as $p)
                        @php
                            $cpTeks = is_array($p->capaian_pembelajaran)
                                ? implode('; ', array_map(fn ($v) => is_scalar($v) ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE), $p->capaian_pembelajaran))
                                : (string) ($p->capaian_pembelajaran ?? '');
                        @endphp
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/40 p-4 flex flex-col justify-between gap-3">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-800 border border-indigo-200">{{ $p->kode_program ?: 'PROG' }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $p->is_aktif ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $p->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-ink-900">{{ $p->judul }}</h3>
                                <div class="text-[11px] text-muted-500">Jenis Layanan: {{ $p->jenis_program ?: 'Pendidikan Kesetaraan' }}</div>

                                <div class="pt-2 border-t border-slate-200/70">
                                    <div class="text-[11px] font-bold text-ink-900">Standar Kompetensi Lulusan (SKL)</div>
                                    <p class="text-xs text-muted-600 mt-1 leading-relaxed">{{ $p->skl ?: 'Belum dirumuskan.' }}</p>
                                </div>

                                <div class="pt-2 border-t border-slate-200/70">
                                    <div class="text-[11px] font-bold text-ink-900">Capaian Pembelajaran (CP)</div>
                                    <p class="text-xs text-muted-600 mt-1 leading-relaxed">{{ trim($cpTeks) !== '' ? $cpTeks : 'Belum diisi.' }}</p>
                                </div>
                            </div>
                            @if(!empty($p->dokumen_skl_url))
                                <div class="pt-2 border-t border-slate-200/70">
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'skl', 'id' => $p->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Dokumen SKL / CP
                                    </x-komponen.ui.tombol>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 2: STRUKTUR KURIKULUM --}}
    @if($tabAktif === 'kurikulum')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Struktur Kurikulum, Regulasi &amp; Proporsi Jam Belajar (Butir 5 s.d. 9)</h2>
            @if($kurikulum->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada struktur kurikulum tercatat.</div>
            @else
                {{-- Desktop --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Kurikulum &amp; Program</th>
                                <th class="py-3 px-3">Acuan Regulasi</th>
                                <th class="py-3 px-3">Alokasi Jam (TM/Tut/Mdr)</th>
                                <th class="py-3 px-3">Teori / Praktik</th>
                                <th class="py-3 px-3">Penetapan / Revisi</th>
                                <th class="py-3 px-3 text-right">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($kurikulum as $k)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $k->nama_kurikulum }}</div>
                                        <div class="text-[11px] text-muted-500">{{ $k->programPendidikan?->judul ?? '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-muted-700">{{ $k->acuan_regulasi ?: '-' }}</td>
                                    <td class="py-3 px-3 font-mono">{{ (int) $k->jam_tatap_muka }} / {{ (int) $k->jam_tutorial }} / {{ (int) $k->jam_mandiri }} JP</td>
                                    <td class="py-3 px-3 font-mono">{{ (int) $k->persen_teori }}% / {{ (int) $k->persen_praktik }}%</td>
                                    <td class="py-3 px-3 font-mono text-[11px]">
                                        <div>Tetap: {{ $k->tanggal_penetapan?->format('d/m/Y') ?? '-' }}</div>
                                        <div class="text-muted-500">Revisi: {{ $k->tanggal_revisi?->format('d/m/Y') ?? '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($k->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'kurikulum', 'id' => $k->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                Pratinjau
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-muted-400">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile --}}
                <div class="block md:hidden space-y-3">
                    @foreach($kurikulum as $k)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="font-bold text-sm text-ink-900">{{ $k->nama_kurikulum }}</div>
                            <div class="text-xs text-indigo-700 font-semibold">{{ $k->programPendidikan?->judul ?? '-' }}</div>
                            <div class="text-xs text-muted-600">Regulasi: {{ $k->acuan_regulasi ?: '-' }}</div>
                            <div class="grid grid-cols-2 gap-2 text-[11px] font-mono bg-white rounded-lg p-2.5 border border-slate-100">
                                <div>Jam: {{ (int) $k->jam_tatap_muka }}/{{ (int) $k->jam_tutorial }}/{{ (int) $k->jam_mandiri }} JP</div>
                                <div>Proporsi: {{ (int) $k->persen_teori }}% / {{ (int) $k->persen_praktik }}%</div>
                                <div>Tetap: {{ $k->tanggal_penetapan?->format('d/m/Y') ?? '-' }}</div>
                                <div>Revisi: {{ $k->tanggal_revisi?->format('d/m/Y') ?? '-' }}</div>
                            </div>
                            @if(!empty($k->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'kurikulum', 'id' => $k->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Dokumen Kurikulum
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 3: SILABUS --}}
    @if($tabAktif === 'silabus')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Silabus Mata Pelajaran Kesetaraan (Butir 11)</h2>
            @if($silabus->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data silabus mata pelajaran tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Judul Silabus</th>
                                <th class="py-3 px-3">Mata Pelajaran</th>
                                <th class="py-3 px-3">Alokasi Waktu</th>
                                <th class="py-3 px-3">Kompetensi Inti / Dasar</th>
                                <th class="py-3 px-3 text-right">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($silabus as $s)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3 font-bold text-ink-900">{{ $s->judul_silabus }}</td>
                                    <td class="py-3 px-3 text-muted-700">{{ $s->mataPelajaran?->nama_mapel ?? '-' }}</td>
                                    <td class="py-3 px-3 font-mono">{{ $s->alokasi_waktu ?: '-' }}</td>
                                    <td class="py-3 px-3 text-muted-600 max-w-md">{{ \Illuminate\Support\Str::limit((string) ($s->kompetensi_inti ?: $s->kompetensi_dasar ?: '-'), 140) }}</td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($s->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'silabus', 'id' => $s->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                Pratinjau
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-muted-400">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="block md:hidden space-y-3">
                    @foreach($silabus as $s)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="font-bold text-sm text-ink-900">{{ $s->judul_silabus }}</div>
                            <div class="text-xs text-indigo-700 font-semibold">{{ $s->mataPelajaran?->nama_mapel ?? '-' }} | Alokasi: {{ $s->alokasi_waktu ?: '-' }}</div>
                            <p class="text-xs text-muted-600">{{ \Illuminate\Support\Str::limit((string) ($s->kompetensi_inti ?: $s->kompetensi_dasar ?: '-'), 160) }}</p>
                            @if(!empty($s->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'silabus', 'id' => $s->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Silabus
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="pt-2">{{ $silabus->links() }}</div>
            @endif
        </div>
    @endif

    {{-- TAB 4: MODUL AJAR / RPP --}}
    @if($tabAktif === 'rpp')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Modul Ajar / Rencana Pelaksanaan Pembelajaran (Butir 12, 13, 15)</h2>
            @if($rpp->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data RPP atau Modul Ajar tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Judul RPP / Modul Ajar</th>
                                <th class="py-3 px-3">Mapel &amp; Rombel</th>
                                <th class="py-3 px-3">Penyusun (Tutor)</th>
                                <th class="py-3 px-3">Metode Pembelajaran</th>
                                <th class="py-3 px-3 text-right">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($rpp as $item)
                                @php
                                    $metodeTeks = is_array($item->metode_pembelajaran)
                                        ? implode(', ', array_filter(array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $item->metode_pembelajaran)))
                                        : (string) ($item->metode_pembelajaran ?? '-');
                                @endphp
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $item->judul_rpp }}</div>
                                        <div class="text-[11px] text-muted-500">{{ \Illuminate\Support\Str::limit((string) ($item->materi_pokok ?? ''), 80) }}</div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="font-semibold text-ink-800">{{ $item->mataPelajaran?->nama_mapel ?? '-' }}</div>
                                        <div class="text-[11px] text-muted-500">{{ $item->rombel?->nama_rombel ?? '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-muted-700">{{ $item->tutor?->nama ?? '-' }}</td>
                                    <td class="py-3 px-3 text-muted-600">{{ $metodeTeks !== '' ? $metodeTeks : '-' }}</td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($item->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'rpp', 'id' => $item->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                Pratinjau
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-muted-400">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="block md:hidden space-y-3">
                    @foreach($rpp as $item)
                        @php
                            $metodeTeks = is_array($item->metode_pembelajaran)
                                ? implode(', ', array_filter(array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $item->metode_pembelajaran)))
                                : (string) ($item->metode_pembelajaran ?? '-');
                        @endphp
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="font-bold text-sm text-ink-900">{{ $item->judul_rpp }}</div>
                            <div class="text-xs text-indigo-700 font-semibold">{{ $item->mataPelajaran?->nama_mapel ?? '-' }} ({{ $item->rombel?->nama_rombel ?? '-' }})</div>
                            <div class="text-xs text-muted-600">Tutor: {{ $item->tutor?->nama ?? '-' }}</div>
                            <div class="text-xs text-muted-600">Metode: {{ $metodeTeks !== '' ? $metodeTeks : '-' }}</div>
                            @if(!empty($item->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'rpp', 'id' => $item->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Modul Ajar / RPP
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="pt-2">{{ $rpp->links() }}</div>
            @endif
        </div>
    @endif

    {{-- TAB 5: KALENDER PENDIDIKAN --}}
    @if($tabAktif === 'kalender')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Kalender Pendidikan Lembaga (Butir 10)</h2>
            @if($kalender->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada agenda kalender pendidikan tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Kegiatan</th>
                                <th class="py-3 px-3">Tahun Ajaran</th>
                                <th class="py-3 px-3">Jenis</th>
                                <th class="py-3 px-3">Rentang Tanggal</th>
                                <th class="py-3 px-3">Keterangan</th>
                                <th class="py-3 px-3 text-right">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($kalender as $kal)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3 font-bold text-ink-900">{{ $kal->nama_kegiatan }}</td>
                                    <td class="py-3 px-3 text-muted-700">{{ $kal->tahunAjaran?->nama ?? '-' }}</td>
                                    <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">{{ ucfirst((string) ($kal->jenis ?? 'umum')) }}</span></td>
                                    <td class="py-3 px-3 font-mono whitespace-nowrap">{{ $kal->tanggal_mulai?->format('d/m/Y') ?? '-' }} s.d. {{ $kal->tanggal_selesai?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="py-3 px-3 text-muted-600">{{ $kal->keterangan ?: '-' }}</td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($kal->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'kalender', 'id' => $kal->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                Pratinjau
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-muted-400">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="block md:hidden space-y-3">
                    @foreach($kalender as $kal)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="font-bold text-sm text-ink-900">{{ $kal->nama_kegiatan }}</div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">{{ ucfirst((string) ($kal->jenis ?? 'umum')) }}</span>
                            </div>
                            <div class="text-xs font-mono text-indigo-700">{{ $kal->tanggal_mulai?->format('d/m/Y') ?? '-' }} s.d. {{ $kal->tanggal_selesai?->format('d/m/Y') ?? '-' }}</div>
                            <div class="text-xs text-muted-600">TA: {{ $kal->tahunAjaran?->nama ?? '-' }}</div>
                            @if(!empty($kal->keterangan))
                                <p class="text-xs text-muted-600">{{ $kal->keterangan }}</p>
                            @endif
                            @if(!empty($kal->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'kalender', 'id' => $kal->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Dokumen Kalender
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 6: DESA BINAAN --}}
    @if($tabAktif === 'desa')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Desa / Komunitas Binaan Lembaga (Butir 4 &amp; 37)</h2>
            @if($desaBinaan->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data desa binaan tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Desa / Wilayah</th>
                                <th class="py-3 px-3">Program Fokus</th>
                                <th class="py-3 px-3">Keterkaitan Visi &amp; Misi</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3 text-right">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($desaBinaan as $d)
                                @php
                                    $fokusTeks = is_array($d->program_fokus)
                                        ? implode(', ', array_filter(array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $d->program_fokus)))
                                        : (string) ($d->program_fokus ?? '');
                                @endphp
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $d->nama_desa }}</div>
                                        <div class="text-[11px] text-muted-500">{{ implode(', ', array_filter([$d->kecamatan, $d->kabupaten, $d->provinsi])) }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-muted-700">{{ trim($fokusTeks) !== '' ? $fokusTeks : '-' }}</td>
                                    <td class="py-3 px-3 text-muted-600 max-w-md">{{ $d->keterkaitan_visi_misi ?: '-' }}</td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $d->is_aktif ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                            {{ $d->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($d->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'desa-binaan', 'id' => $d->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                Pratinjau
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-muted-400">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="block md:hidden space-y-3">
                    @foreach($desaBinaan as $d)
                        @php
                            $fokusTeks = is_array($d->program_fokus)
                                ? implode(', ', array_filter(array_map(fn ($v) => is_scalar($v) ? (string) $v : '', $d->program_fokus)))
                                : (string) ($d->program_fokus ?? '');
                        @endphp
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="font-bold text-sm text-ink-900">{{ $d->nama_desa }}</div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $d->is_aktif ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">{{ $d->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <div class="text-xs text-muted-500">{{ implode(', ', array_filter([$d->kecamatan, $d->kabupaten, $d->provinsi])) }}</div>
                            <div class="text-xs text-ink-800"><strong>Fokus:</strong> {{ trim($fokusTeks) !== '' ? $fokusTeks : '-' }}</div>
                            <p class="text-xs text-muted-600"><strong>Keterkaitan Visi-Misi:</strong> {{ $d->keterkaitan_visi_misi ?: '-' }}</p>
                            @if(!empty($d->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'desa-binaan', 'id' => $d->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Bukti Desa Binaan
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 7: ROMBEL & REKAP KEHADIRAN AGREGAT --}}
    @if($tabAktif === 'kehadiran')
        <div class="space-y-6">
            {{-- Pola Rombel & Kehadiran Agregat Murid (Butir 14 & 16 - Bebas PII) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-ink-900">Pola Rombongan Belajar &amp; Rekap Agregat Kehadiran Murid (Butir 14 &amp; 16)</h2>
                    <p class="text-xs text-muted-600 mt-0.5">Disajikan secara agregat per rombongan belajar untuk melindungi privasi data pribadi (PII) individu murid.</p>
                </div>

                @if($rombelList->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data rombongan belajar tercatat.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Rombel &amp; Program</th>
                                    <th class="py-3 px-3">Pola Kelas</th>
                                    <th class="py-3 px-3">Wali Tutor</th>
                                    <th class="py-3 px-3 text-right">Murid</th>
                                    <th class="py-3 px-3 text-right">Hadir</th>
                                    <th class="py-3 px-3 text-right">Sakit / Izin / Alpa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($rombelList as $r)
                                    @php $rek = $rekapKehadiranRombel[$r->id] ?? null; @endphp
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3">
                                            <div class="font-bold text-ink-900">{{ $r->nama_rombel }}</div>
                                            <div class="text-[11px] text-muted-500">{{ $r->program }} | Tingkat {{ $r->tingkat }} ({{ $r->tahunAjaran?->nama ?? '-' }})</div>
                                        </td>
                                        <td class="py-3 px-3 text-muted-700">{{ $r->pola_kelas ?: '-' }}</td>
                                        <td class="py-3 px-3 text-muted-700">{{ $r->waliTutor?->nama ?? '-' }}</td>
                                        <td class="py-3 px-3 text-right font-mono font-bold">{{ (int) ($rek->jumlah_murid ?? 0) }}</td>
                                        <td class="py-3 px-3 text-right font-mono text-emerald-700 font-bold">{{ (int) ($rek->total_hadir ?? 0) }}</td>
                                        <td class="py-3 px-3 text-right font-mono text-muted-600">{{ (int) ($rek->total_sakit ?? 0) }} / {{ (int) ($rek->total_izin ?? 0) }} / {{ (int) ($rek->total_alpa ?? 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="block md:hidden space-y-3">
                        @foreach($rombelList as $r)
                            @php $rek = $rekapKehadiranRombel[$r->id] ?? null; @endphp
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="font-bold text-sm text-ink-900">{{ $r->nama_rombel }}</div>
                                <div class="text-xs text-indigo-700 font-semibold">{{ $r->program }} | Tingkat {{ $r->tingkat }}</div>
                                <div class="text-xs text-muted-600">Pola Kelas: {{ $r->pola_kelas ?: '-' }} | Wali: {{ $r->waliTutor?->nama ?? '-' }}</div>
                                <div class="grid grid-cols-2 gap-2 text-[11px] font-mono bg-white rounded-lg p-2.5 border border-slate-100">
                                    <div>Murid: {{ (int) ($rek->jumlah_murid ?? 0) }}</div>
                                    <div class="text-emerald-700 font-bold">Hadir: {{ (int) ($rek->total_hadir ?? 0) }}</div>
                                    <div class="col-span-2 text-muted-600">S/I/A: {{ (int) ($rek->total_sakit ?? 0) }} / {{ (int) ($rek->total_izin ?? 0) }} / {{ (int) ($rek->total_alpa ?? 0) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Presensi Pendidik / Tutor (Butir 17) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Rekam Presensi Kehadiran Pendidik / Tutor (Butir 17)</h2>
                @if($presensiPendidik->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada catatan presensi pendidik di basis data.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Tanggal</th>
                                    <th class="py-3 px-3">Pendidik (Tutor)</th>
                                    <th class="py-3 px-3">Rombel &amp; Mapel</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($presensiPendidik as $pp)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3 font-mono whitespace-nowrap">{{ $pp->tanggal?->format('d/m/Y') ?? '-' }}</td>
                                        <td class="py-3 px-3 font-bold text-ink-900">{{ $pp->tutor?->nama ?? '-' }}</td>
                                        <td class="py-3 px-3 text-muted-700">{{ $pp->rombel?->nama_rombel ?? '-' }} | {{ $pp->mataPelajaran?->nama_mapel ?? '-' }}</td>
                                        <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ ucfirst((string) ($pp->status ?? '-')) }}</span></td>
                                        <td class="py-3 px-3 text-muted-600">{{ $pp->keterangan ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="block md:hidden space-y-3">
                        @foreach($presensiPendidik as $pp)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-ink-900">{{ $pp->tutor?->nama ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ ucfirst((string) ($pp->status ?? '-')) }}</span>
                                </div>
                                <div class="text-xs font-mono text-muted-500">{{ $pp->tanggal?->format('d/m/Y') ?? '-' }}</div>
                                <div class="text-xs text-muted-600">{{ $pp->rombel?->nama_rombel ?? '-' }} | {{ $pp->mataPelajaran?->nama_mapel ?? '-' }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2">{{ $presensiPendidik->links() }}</div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
