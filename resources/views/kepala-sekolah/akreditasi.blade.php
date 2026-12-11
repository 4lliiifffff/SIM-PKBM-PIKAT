@extends('layouts.admin')

@section('judul_halaman', 'Kesiapan 8 Standar Akreditasi BAN-PDM')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kesiapan Akreditasi (72 Butir)</span>
    </nav>
@endsection

@section('konten')
@php
    $konfigurasiButir = $konfigurasiButir ?? \App\Services\Akreditasi\KonfigurasiButirAkreditasi::semua();
    $totalButirUpload = $totalButirUpload ?? count(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirUpload());
    $totalButirOtomatis = $totalButirOtomatis ?? count(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirOtomatis());
    $totalButirUploadTerunggah = $totalButirUploadTerunggah ?? $dokumenPerButir->filter(fn ($d) => ! empty($d->file_url) && ($konfigurasiButir[$d->butir_ke]['perlu_upload'] ?? false))->count();
    $totalButirOtomatisTerpenuhi = $totalButirOtomatisTerpenuhi ?? collect(\App\Services\Akreditasi\KonfigurasiButirAkreditasi::daftarButirOtomatis())->filter(fn ($bt) => (bool) ($cekData[$bt] ?? false))->count();
    $persenGlobal = $totalButir > 0 ? round($totalTerpenuhi / $totalButir * 100) : 0;
@endphp

<div x-data="{
    filterStatus: 'semua',
    filterTipe: 'semua',
    cariTeks: ''
}">
    {{-- Header Eksekutif --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-ink-900">Kesiapan 8 Standar Akreditasi BAN-PDM</h1>
            <p class="text-xs text-muted-600 mt-1">
                Pemantauan terpadu 72 butir instrumen SNP (identik SSOT dengan Admin): {{ $totalButirUpload }} butir bukti fisik unggahan dan {{ $totalButirOtomatis }} butir otomatis data sistem.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.akreditasi.cetak_audit') }}" target="_blank" varian="primary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Cetak Rekap Audit (A4)
            </x-komponen.ui.tombol>
            <div class="grid grid-cols-2 gap-2.5 sm:flex sm:items-center">
                <div class="bg-white border border-surface-border rounded-xl px-4 py-2 text-center shadow-xs">
                    <div class="text-lg font-bold font-mono text-ink-900">{{ $totalTerpenuhi }}<span class="text-xs text-muted-400 font-normal">/{{ $totalButir }}</span></div>
                    <div class="text-[9px] text-muted-600 font-bold uppercase tracking-wider">Terpenuhi</div>
                </div>
                <div class="bg-white border border-surface-border rounded-xl px-4 py-2 text-center shadow-xs">
                    <div class="text-lg font-bold font-mono {{ $persenGlobal >= 75 ? 'text-emerald-700' : ($persenGlobal >= 50 ? 'text-amber-700' : 'text-rose-700') }}">
                        {{ $persenGlobal }}%
                    </div>
                    <div class="text-[9px] text-muted-600 font-bold uppercase tracking-wider">Kepatuhan</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Progress Bar Global & Klasifikasi 40 Upload vs 32 Otomatis --}}
    <div class="bg-white border border-surface-border rounded-2xl p-5 sm:p-6 mb-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full {{ $persenGlobal >= 80 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                <span class="text-xs font-bold text-ink-900 uppercase tracking-wider">Tingkat Kesiapan Akreditasi Nasional (8 Standar SNP)</span>
            </div>
            <span class="text-xs font-semibold text-muted-600">{{ $totalTerpenuhi }} dari {{ $totalButir }} Indikator Terpenuhi ({{ $persenGlobal }}%)</span>
        </div>
        <div class="w-full bg-surface-alt rounded-full h-3.5 overflow-hidden p-0.5">
            <div class="h-full rounded-full transition-all duration-700 {{ $persenGlobal >= 75 ? 'bg-emerald-600' : ($persenGlobal >= 50 ? 'bg-amber-500' : 'bg-rose-600') }}"
                 style="width: {{ $persenGlobal }}%"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-4 pt-4 border-t border-slate-100">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-sky-50/70 border border-sky-200/80">
                <div class="w-9 h-9 rounded-xl bg-white border border-sky-200 text-sky-700 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="upload" kelas="w-4 h-4" />
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-sky-800">Butir Upload Bukti Fisik</div>
                    <div class="text-sm font-bold font-mono text-ink-900">
                        {{ $totalButirUploadTerunggah }} <span class="text-xs font-normal text-muted-500">/ {{ $totalButirUpload }} Berkas</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80">
                <div class="w-9 h-9 rounded-xl bg-white border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="shield" kelas="w-4 h-4" />
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-800">Butir Otomatis Data Sistem</div>
                    <div class="text-sm font-bold font-mono text-ink-900">
                        {{ $totalButirOtomatisTerpenuhi }} <span class="text-xs font-normal text-muted-500">/ {{ $totalButirOtomatis }} Terverifikasi</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-rose-50/70 border border-rose-200/80">
                <div class="w-9 h-9 rounded-xl bg-white border border-rose-200 text-rose-700 flex items-center justify-center shrink-0">
                    <x-komponen.ikon nama="alert" kelas="w-4 h-4" />
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-rose-800">Tindak Lanjut Admin</div>
                    <div class="text-sm font-bold font-mono text-ink-900">
                        {{ $totalBelumLengkap }} <span class="text-xs font-normal text-muted-500">Butir Belum Lengkap</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Ringkasan 8 Standar --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach($progressStandar as $nomor => $standar)
            @php
                $persen = $standar['persen'];
                $warna = $persen >= 75 ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                       : ($persen >= 40 ? 'bg-amber-50 text-amber-800 border-amber-200'
                       : 'bg-rose-50 text-rose-800 border-rose-200');
                $warnaBar = $persen >= 75 ? 'bg-emerald-600' : ($persen >= 40 ? 'bg-amber-500' : 'bg-rose-500');
            @endphp
            <div class="bg-white border border-surface-border rounded-xl p-4 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400">Standar {{ $nomor }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $warna }}">{{ $persen }}%</span>
                    </div>
                    <h3 class="text-xs font-bold text-ink-900 leading-tight mb-2">{{ $standar['label'] }}</h3>
                    <div class="w-full bg-surface-alt rounded-full h-1.5 mb-2.5">
                        <div class="h-1.5 rounded-full {{ $warnaBar }}" style="width: {{ $persen }}%"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[10px]">
                    <span class="text-slate-600 font-semibold">{{ $standar['terpenuhi'] }}/{{ $standar['total'] }} Butir</span>
                    <span class="text-sky-700 font-bold">{{ $standar['upload_terunggah'] ?? 0 }}/{{ $standar['jumlah_upload'] ?? 0 }} Berkas</span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Toolbar Filter Cepat --}}
    <div class="bg-white border border-surface-border rounded-2xl p-4 mb-6 shadow-xs space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="filterStatus = 'semua'"
                        :class="filterStatus === 'semua' ? 'bg-slate-900 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200'"
                        class="px-3 py-1.5 rounded-lg text-xs transition-colors min-h-[38px]">
                    Semua Butir ({{ $totalButir }})
                </button>
                <button type="button" @click="filterStatus = 'belum'"
                        :class="filterStatus === 'belum' ? 'bg-rose-700 text-white font-bold' : 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200'"
                        class="px-3 py-1.5 rounded-lg text-xs transition-colors min-h-[38px]">
                    Belum Lengkap ({{ $totalBelumLengkap }})
                </button>
                <button type="button" @click="filterStatus = 'lengkap'"
                        :class="filterStatus === 'lengkap' ? 'bg-emerald-700 text-white font-bold' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200'"
                        class="px-3 py-1.5 rounded-lg text-xs transition-colors min-h-[38px]">
                    Sudah Lengkap ({{ $totalTerpenuhi }})
                </button>
            </div>
            <div class="relative w-full lg:w-72">
                <x-komponen.ikon nama="search" kelas="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input type="text" x-model="cariTeks" placeholder="Cari nomor butir atau indikator..."
                       class="w-full pl-9 pr-8 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-slate-900 bg-slate-50 focus:bg-white min-h-[38px]">
                <button type="button" x-show="cariTeks !== ''" x-cloak @click="cariTeks = ''" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1">
                    <x-komponen.ikon nama="x" kelas="w-3.5 h-3.5" />
                </button>
            </div>
        </div>
        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2">
            <button type="button" @click="filterTipe = 'semua'"
                    :class="filterTipe === 'semua' ? 'bg-slate-900 text-white font-bold' : 'bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors min-h-[36px]">
                Semua Tipe ({{ $totalButir }})
            </button>
            <button type="button" @click="filterTipe = 'upload'"
                    :class="filterTipe === 'upload' ? 'bg-sky-700 text-white font-bold' : 'bg-sky-50 text-sky-800 hover:bg-sky-100 border border-sky-200'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors min-h-[36px]">
                Perlu Upload File ({{ $totalButirUpload }})
            </button>
            <button type="button" @click="filterTipe = 'otomatis'"
                    :class="filterTipe === 'otomatis' ? 'bg-slate-800 text-white font-bold' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs transition-colors min-h-[36px]">
                Otomatis Sistem ({{ $totalButirOtomatis }})
            </button>
        </div>
    </div>

    {{-- Accordion Detail 72 Butir per Standar (Read-Only Pengawasan Pimpinan) --}}
    <div class="space-y-4 mb-8">
        @foreach($progressStandar as $nomor => $standar)
            @php
                $kurangSt = $standar['total'] - $standar['terpenuhi'];
                $uploadTotalSt = $standar['jumlah_upload'] ?? 0;
                $otomatisTotalSt = $standar['jumlah_otomatis'] ?? 0;
                $uploadTerunggahSt = $standar['upload_terunggah'] ?? 0;
            @endphp
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs"
                 x-data="{ buka: {{ $nomor <= 2 ? 'true' : 'false' }} }">
                <button type="button" @click="buka = !buka"
                        class="w-full flex items-center justify-between px-4 sm:px-6 py-4 hover:bg-slate-50 transition-colors text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-ink-900 text-white text-xs font-bold font-mono flex items-center justify-center shrink-0">{{ $nomor }}</span>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-ink-900">Standar {{ $nomor }}: {{ $standar['label'] }}</div>
                            <div class="text-xs text-muted-600 mt-0.5 flex flex-wrap items-center gap-x-2">
                                <span>{{ $standar['terpenuhi'] }}/{{ $standar['total'] }} terpenuhi</span>
                                <span>|</span>
                                <span class="text-sky-700 font-semibold">{{ $uploadTerunggahSt }}/{{ $uploadTotalSt }} berkas fisik</span>
                                <span>|</span>
                                <span class="text-slate-500">{{ $otomatisTotalSt }} otomatis</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0 ml-2">
                        <span class="text-xs font-bold font-mono px-2.5 py-1 rounded-full border {{ $standar['persen'] >= 75 ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : ($standar['persen'] >= 40 ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-rose-700 bg-rose-50 border-rose-200') }}">
                            {{ $standar['persen'] }}%
                        </span>
                        <x-komponen.ikon nama="chevron-down" kelas="w-4 h-4 text-slate-400 transition-transform" ::class="buka ? 'rotate-180' : ''" />
                    </div>
                </button>

                <div x-show="buka" x-collapse x-cloak class="border-t border-surface-border">
                    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-100">
                        @foreach($standar['butir_list'] as $butir)
                            @php
                                $cfgButir = $konfigurasiButir[$butir];
                                $perluUpload = (bool) ($cfgButir['perlu_upload'] ?? false);
                                $terpenuhi = (bool) ($cekData[$butir] ?? false);
                                $dokFisik = $dokumenPerButir[$butir] ?? null;
                                $adaFileFisik = $dokFisik !== null && ! empty($dokFisik->file_url);
                                $statusOk = $terpenuhi || $adaFileFisik;
                                $labelItem = $butirLabel[$butir] ?? "Butir {$butir}";
                                $syaratItem = $syaratButir[$butir] ?? 'Data belum terisi.';
                                $searchIndex = \Illuminate\Support\Str::lower(
                                    "butir {$butir} {$labelItem} {$syaratItem} " . ($cfgButir['contoh_bukti'] ?? '') . ' ' . ($cfgButir['sumber_otomatis'] ?? '')
                                );
                            @endphp
                            <div class="p-4 border-b border-slate-100 flex flex-col justify-between gap-2.5"
                                 data-search="{{ $searchIndex }}"
                                 x-show="
                                    (filterStatus === 'semua' || (filterStatus === 'belum' && !{{ $statusOk ? 'true' : 'false' }}) || (filterStatus === 'lengkap' && {{ $statusOk ? 'true' : 'false' }}))
                                    && (filterTipe === 'semua' || (filterTipe === 'upload' && {{ $perluUpload ? 'true' : 'false' }}) || (filterTipe === 'otomatis' && !{{ $perluUpload ? 'true' : 'false' }}))
                                    && (cariTeks.trim() === '' || ($el.dataset.search || '').includes(cariTeks.trim().toLowerCase()))
                                 ">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 {{ $statusOk ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                <x-komponen.ikon :nama="$statusOk ? 'check' : 'x'" kelas="w-3 h-3" />
                                            </span>
                                            <span class="text-xs font-bold font-mono text-ink-900">Butir {{ $butir }}</span>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-md border {{ $perluUpload ? 'bg-sky-50 text-sky-800 border-sky-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                                {{ $perluUpload ? 'Upload Bukti' : 'Otomatis Sistem' }}
                                            </span>
                                        </div>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md border {{ $statusOk ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                            {{ $statusOk ? 'Terpenuhi' : 'Belum Lengkap' }}
                                        </span>
                                    </div>
                                    <div class="text-xs font-bold text-ink-900 mb-1">{{ $labelItem }}</div>
                                    <p class="text-[11px] text-muted-600 leading-relaxed">{{ $syaratItem }}</p>
                                    @if($perluUpload && !empty($cfgButir['contoh_bukti']))
                                        <div class="text-[10px] text-sky-800 mt-1">Contoh bukti: {{ $cfgButir['contoh_bukti'] }}</div>
                                    @elseif(!$perluUpload && !empty($cfgButir['sumber_otomatis']))
                                        <div class="text-[10px] text-slate-500 mt-1">Sumber data otomatis: {{ $cfgButir['sumber_otomatis'] }}</div>
                                    @endif
                                </div>
                                @if($adaFileFisik)
                                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-semibold text-emerald-800 truncate">{{ $dokFisik->judul }}</span>
                                        <a href="{{ asset('storage/' . ltrim((string) $dokFisik->file_url, '/')) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[11px] font-bold shrink-0">
                                            <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                            <span>Lihat Berkas</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Repositori Berkas Bukti Fisik Terunggah --}}
    <div class="bg-white rounded-3xl border border-surface-border p-5 sm:p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-ink-900 flex items-center gap-2">
                <x-komponen.ikon nama="badge-check" kelas="w-4 h-4 text-gold-600" />
                <span>Repositori Dokumen Bukti Fisik Terunggah</span>
            </h2>
            <span class="text-xs font-mono font-bold text-slate-500">{{ $dokumenList->count() }} Berkas</span>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Standar / Butir</th>
                        <th class="py-3 px-4">Nama Dokumen</th>
                        <th class="py-3 px-4">Diunggah Oleh</th>
                        <th class="py-3 px-4 text-center">Tanggal</th>
                        <th class="py-3 px-4 text-right">Berkas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($dokumenList as $dok)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-ink-900 font-mono text-[11px] font-semibold">
                                    Standar {{ $dok->standar }} - Butir {{ $dok->butir_ke }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-bold text-ink-900">{{ $dok->judul }}</td>
                            <td class="py-3 px-4 text-muted-600">{{ $dok->pengunggah?->nama ?? 'Admin' }}</td>
                            <td class="py-3 px-4 text-center text-muted-500 font-mono">{{ $dok->updated_at ? $dok->updated_at->format('d/m/Y') : '-' }}</td>
                            <td class="py-3 px-4 text-right">
                                <x-komponen.ui.tombol tautan="{{ asset('storage/' . ltrim((string) $dok->file_url, '/')) }}" target="_blank" varian="action-download" ukuran="xs" ikon="eye">
                                    Buka Berkas
                                </x-komponen.ui.tombol>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-muted-500">Belum ada berkas bukti fisik akreditasi yang diunggah oleh Admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden space-y-2.5">
            @forelse($dokumenList as $dok)
                <div class="p-3.5 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-bold text-ink-900">{{ $dok->judul }}</span>
                        <span class="text-[10px] font-bold font-mono px-2 py-0.5 bg-white border border-slate-200 rounded shrink-0">
                            Std {{ $dok->standar }} - B{{ $dok->butir_ke }}
                        </span>
                    </div>
                    <div class="text-[11px] text-muted-500 flex items-center justify-between">
                        <span>Oleh: {{ $dok->pengunggah?->nama ?? 'Admin' }}</span>
                        <span class="font-mono">{{ $dok->updated_at ? $dok->updated_at->format('d/m/Y') : '-' }}</span>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ asset('storage/' . ltrim((string) $dok->file_url, '/')) }}" target="_blank" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                        Buka Dokumen Bukti
                    </x-komponen.ui.tombol>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    Belum ada berkas bukti fisik akreditasi yang diunggah oleh Admin.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
