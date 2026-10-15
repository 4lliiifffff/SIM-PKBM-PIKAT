@extends('layouts.admin')

@section('judul_halaman', 'Berita Acara & Laporan Hasil Asesmen Akreditasi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Laporan Hasil Asesmen</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-muted-400 mb-1">
                Evaluasi Keterpenuhan 8 Standar Nasional Pendidikan
            </div>
            <h1 class="text-2xl font-serif italic text-ink-900">
                Berita Acara & Rekapitulasi Penilaian Asesor
            </h1>
        </div>
        <div class="flex items-center gap-3">
            <x-komponen.ui.tombol tautan="{{ route('asesor.laporan.cetak') }}" target="_blank" varian="primary" ukuran="sm" ikon="printer" label="Cetak Lembar Berita Acara A4" />
        </div>
    </div>

    {{-- Ringkasan Statistik Asesor --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs">
            <span class="text-xs font-bold text-muted-600 uppercase tracking-wider block mb-1">Total Butir Dinilai</span>
            <div class="text-3xl font-extrabold text-ink-900">{{ $totalDinilai }} <span class="text-sm font-semibold text-muted-600">/ 72 Butir</span></div>
            <p class="text-[11px] text-muted-400 font-medium mt-1">Kelengkapan asesmen instrumen</p>
        </div>
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs">
            <span class="text-xs font-bold text-muted-600 uppercase tracking-wider block mb-1">Rerata Skor Akhir</span>
            <div class="text-3xl font-extrabold text-purple-700">{{ $rerataTotal }} <span class="text-sm font-semibold text-muted-600">/ 100</span></div>
            <p class="text-[11px] text-muted-400 font-medium mt-1">Nilai kumulatif kelayakan standar</p>
        </div>
        <div class="bg-white border border-surface-border p-6 rounded-3xl shadow-xs">
            <span class="text-xs font-bold text-muted-600 uppercase tracking-wider block mb-1">Asesor Penilai</span>
            <div class="text-base font-bold text-ink-900">{{ $asesor->nama }}</div>
            <p class="text-[11px] text-muted-400 font-medium mt-1">{{ $asesor->email }}</p>
        </div>
    </div>

    {{-- Tabel Ringkasan Per Standar --}}
    <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden mb-8">
        <div class="p-5 border-b border-surface-border">
            <h3 class="font-bold text-sm text-ink-900">Rekapitulasi Keterpenuhan per Standar</h3>
        </div>
        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-base border-b border-surface-border text-muted-600 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">No.</th>
                        <th class="py-3 px-4">Standar Nasional Pendidikan</th>
                        <th class="py-3 px-4 text-center">Jumlah Butir</th>
                        <th class="py-3 px-4 text-center">Sudah Dinilai</th>
                        <th class="py-3 px-4 text-center">Memenuhi</th>
                        <th class="py-3 px-4 text-center">Perlu Perbaikan</th>
                        <th class="py-3 px-4 text-center">Belum Memenuhi</th>
                        <th class="py-3 px-4 text-center">Rerata Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @foreach($ringkasan as $stdId => $r)
                        <tr class="hover:bg-surface-base/50">
                            <td class="py-3.5 px-4 font-mono font-bold">{{ $stdId }}</td>
                            <td class="py-3.5 px-4 font-bold text-ink-900">{{ $r['nama'] }}</td>
                            <td class="py-3.5 px-4 text-center font-bold">{{ $r['total'] }}</td>
                            <td class="py-3.5 px-4 text-center font-bold">{{ $r['dinilai'] }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-emerald-700">{{ $r['memenuhi'] }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-amber-700">{{ $r['perlu'] }}</td>
                            <td class="py-3.5 px-4 text-center font-bold text-rose-700">{{ $r['belum'] }}</td>
                            <td class="py-3.5 px-4 text-center font-extrabold text-ink-900">{{ $r['rerata'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Card View --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @foreach($ringkasan as $stdId => $r)
                <div class="p-4 space-y-3 bg-white">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-ink-900 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ $stdId }}
                            </span>
                            <h4 class="text-xs font-bold text-ink-900 leading-snug">{{ $r['nama'] }}</h4>
                        </div>
                        <span class="text-xs font-extrabold font-mono px-2 py-1 rounded bg-purple-50 text-purple-800 border border-purple-200 shrink-0">
                            {{ $r['rerata'] }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-xl border border-surface-border/60">
                        <div>
                            <span class="text-[10px] text-muted-400 block uppercase font-bold">Progres Penilaian</span>
                            <span class="font-bold text-ink-900 text-[11px]">{{ $r['dinilai'] }} / {{ $r['total'] }} Butir</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-muted-400 block uppercase font-bold">Kondisi Butir</span>
                            <span class="text-[11px] font-semibold text-emerald-700">{{ $r['memenuhi'] }} M</span> ·
                            <span class="text-[11px] font-semibold text-amber-700">{{ $r['perlu'] }} P</span> ·
                            <span class="text-[11px] font-semibold text-rose-700">{{ $r['belum'] }} B</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Detail 72 Butir & Catatan Rekomendasi --}}
    <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs">
        <h3 class="font-bold text-sm text-ink-900 mb-4 pb-3 border-b border-surface-border">
            Rincian Status & Catatan Rekomendasi 72 Butir
        </h3>

        <div class="space-y-4">
            @foreach($pemetaanStandar as $std => $butirs)
                <div class="mb-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800 bg-surface-base px-3 py-2 rounded-xl mb-3">
                        Standar {{ $std }}: {{ $labelStandar[$std] }}
                    </h4>
                    <div class="space-y-2.5">
                        @foreach($butirs as $b)
                            @php
                                $pen = $penilaian[$b] ?? null;
                            @endphp
                            <div class="p-3.5 border border-surface-border rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold text-[11px] shrink-0">
                                        {{ $b }}
                                    </span>
                                    <div>
                                        <span class="font-bold text-ink-900 block">{{ $judulButir[$b] ?? "Butir {$b}" }}</span>
                                        @if($pen && $pen->catatan_rekomendasi)
                                            <p class="text-[11px] text-muted-600 italic mt-0.5">
                                                "{{ $pen->catatan_rekomendasi }}"
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if($pen)
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $pen->status_kelayakan === 'memenuhi' ? 'bg-emerald-100 text-emerald-800' : ($pen->status_kelayakan === 'perlu_perbaikan' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                            {{ Str::headline($pen->status_kelayakan) }} (Skor: {{ $pen->skor ?? '-' }})
                                        </span>
                                    @else
                                        <span class="text-[10px] font-medium text-muted-400">Belum Dinilai</span>
                                    @endif
                                    <x-komponen.ui.tombol tautan="{{ route('asesor.butir.tampil', $b) }}" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
