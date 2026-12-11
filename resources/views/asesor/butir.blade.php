@extends('layouts.admin')

@section('judul_halaman', 'Matriks 72 Butir & Repositori Bukti Fisik')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Portal Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Matriks 72 Butir</span>
    </nav>
@endsection

@section('konten')
@php
    $persenGlobal = $totalButir > 0 ? round($totalTerpenuhi / $totalButir * 100) : 0;
@endphp

<div class="space-y-6" x-data="{
    filterStatus: 'semua',
    filterTipe: 'semua',
    filterStandar: 'semua',
    cariTeks: '',
    standarTerbuka: { 1: true, 2: true, 3: false, 4: false, 5: false, 6: false, 7: false, 8: false },
    cocokButir(butir, standar, statusOk, perluUpload, teks) {
        if (this.filterStandar !== 'semua' && String(standar) !== String(this.filterStandar)) return false;
        if (this.filterStatus === 'lengkap' && !statusOk) return false;
        if (this.filterStatus === 'belum' && statusOk) return false;
        if (this.filterTipe === 'upload' && !perluUpload) return false;
        if (this.filterTipe === 'otomatis' && perluUpload) return false;
        const q = this.cariTeks.trim().toLowerCase();
        if (q !== '' && !teks.includes(q) && !String(butir).includes(q)) return false;
        return true;
    },
    bukaSemua() {
        for (let i = 1; i <= 8; i++) this.standarTerbuka[i] = true;
    },
    tutupSemua() {
        for (let i = 1; i <= 8; i++) this.standarTerbuka[i] = false;
    }
}">
    {{-- Header Halaman --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200 mb-2">
                <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                Verifikasi Instrumen Read-Only
            </div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">Matriks 72 Butir Akreditasi BAN-PDM</h1>
            <p class="text-xs text-muted-600 mt-1">
                Kesiapan aktual {{ $totalTerpenuhi }}/{{ $totalButir }} butir ({{ $persenGlobal }}%) meliputi {{ $totalButirUpload }} butir unggahan bukti fisik dan {{ $totalButirOtomatis }} butir validasi otomatis basis data.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tipe="button" @click="bukaSemua()" varian="secondary" ukuran="sm" ikon="chevron-down" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Buka Semua Standar
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tipe="button" @click="tutupSemua()" varian="secondary" ukuran="sm" ikon="chevron-up" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Ringkas Semua
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.cetak_audit') }}" varian="primary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Cetak Audit A4
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Toolbar Penyaringan Klien (Tanpa Form Mutasi & Tanpa Select Polos) --}}
    <div class="rounded-2xl bg-white border border-slate-200 p-4 sm:p-5 space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-center">
            <div class="lg:col-span-5 relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-500 pointer-events-none">
                    <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                </span>
                <input
                    type="search"
                    x-model="cariTeks"
                    placeholder="Cari nomor butir, judul indikator, atau kata kunci bukti..."
                    class="w-full pl-10 pr-4 py-2.5 min-h-[44px] text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none"
                >
            </div>

            <div class="lg:col-span-4 flex flex-wrap gap-1.5">
                <button type="button" @click="filterStatus = 'semua'" :class="filterStatus === 'semua' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="px-3 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors">
                    Semua ({{ $totalButir }})
                </button>
                <button type="button" @click="filterStatus = 'lengkap'" :class="filterStatus === 'lengkap' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="px-3 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors">
                    Terpenuhi ({{ $totalTerpenuhi }})
                </button>
                <button type="button" @click="filterStatus = 'belum'" :class="filterStatus === 'belum' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="px-3 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors">
                    Belum ({{ $totalBelumLengkap }})
                </button>
            </div>

            <div class="lg:col-span-3 flex flex-wrap gap-1.5 lg:justify-end">
                <button type="button" @click="filterTipe = 'semua'" :class="filterTipe === 'semua' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="px-3 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors">
                    Semua Tipe
                </button>
                <button type="button" @click="filterTipe = 'upload'" :class="filterTipe === 'upload' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="px-3 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors">
                    Upload ({{ $totalButirUpload }})
                </button>
                <button type="button" @click="filterTipe = 'otomatis'" :class="filterTipe === 'otomatis' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'" class="px-3 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors">
                    Sistem ({{ $totalButirOtomatis }})
                </button>
            </div>
        </div>

        {{-- Filter Cepat Per Standar 1-8 --}}
        <div class="flex flex-wrap gap-1.5 pt-2 border-t border-slate-100">
            <button type="button" @click="filterStandar = 'semua'" :class="filterStandar === 'semua' ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 min-h-[38px] rounded-lg text-[11px] font-bold border transition-colors">
                Semua Standar
            </button>
            @foreach($progressStandar as $no => $st)
                <button type="button" @click="filterStandar = '{{ $no }}'; standarTerbuka[{{ $no }}] = true" :class="filterStandar === '{{ $no }}' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 min-h-[38px] rounded-lg text-[11px] font-bold border transition-colors">
                    S{{ $no }} ({{ $st['terpenuhi'] }}/{{ $st['total'] }})
                </button>
            @endforeach
        </div>
    </div>

    {{-- Accordion 8 Standar (72 Butir Lengkap) --}}
    <div class="space-y-4">
        @foreach($progressStandar as $noStandar => $info)
            <div x-show="filterStandar === 'semua' || filterStandar === '{{ $noStandar }}'" class="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                <button
                    type="button"
                    @click="standarTerbuka[{{ $noStandar }}] = !standarTerbuka[{{ $noStandar }}]"
                    class="w-full px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/70 hover:bg-slate-50 text-left transition-colors"
                >
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-slate-900 text-white font-mono text-xs font-bold flex items-center justify-center shrink-0">
                            S{{ $noStandar }}
                        </span>
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-ink-900">Standar {{ $noStandar }}: {{ $info['label'] }}</h2>
                            <p class="text-[11px] text-muted-600 mt-0.5">
                                Terpenuhi {{ $info['terpenuhi'] }}/{{ $info['total'] }} butir ({{ $info['persen'] }}%) | Upload: {{ $info['upload_terunggah'] }}/{{ $info['jumlah_upload'] }} | Data Sistem: {{ $info['otomatis_terpenuhi'] }}/{{ $info['jumlah_otomatis'] }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 self-end sm:self-auto">
                        <div class="w-28 h-2 rounded-full bg-slate-200 overflow-hidden hidden sm:block">
                            <div class="h-full rounded-full {{ $info['persen'] >= 80 ? 'bg-emerald-500' : ($info['persen'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ min(100, max(0, (int) $info['persen'])) }}%"></div>
                        </div>
                        <span class="font-mono text-xs font-bold text-ink-900">{{ $info['persen'] }}%</span>
                        <span class="text-muted-500 transition-transform" :class="standarTerbuka[{{ $noStandar }}] ? 'rotate-180' : ''">
                            <x-komponen.ikon nama="chevron-down" kelas="w-4 h-4" />
                        </span>
                    </div>
                </button>

                <div x-show="standarTerbuka[{{ $noStandar }}]" x-collapse class="border-t border-slate-200 divide-y divide-slate-100">
                    @foreach($info['butir_list'] as $b)
                        @php
                            $cfg = $konfigurasiButir[$b] ?? [];
                            $perluUpload = (bool) ($cfg['perlu_upload'] ?? false);
                            $dokumen = $dokumenPerButir[$b] ?? null;
                            $adaDokumen = $dokumen && ! empty($dokumen->file_url);
                            $dataSistemAda = (bool) ($cekData[$b] ?? false);
                            $statusOk = $dataSistemAda || $adaDokumen;
                            $labelButir = $butirLabel[$b] ?? ('Butir '.$b);
                            $sub = $subModulMap[$b] ?? null;
                            $teksCari = strtolower($b.' '.$labelButir.' '.($cfg['contoh_bukti'] ?? '').' '.($cfg['sumber_otomatis'] ?? '').' '.($dokumen->judul ?? ''));
                        @endphp
                        <div
                            x-show="cocokButir({{ $b }}, {{ $noStandar }}, {{ $statusOk ? 'true' : 'false' }}, {{ $perluUpload ? 'true' : 'false' }}, @js($teksCari))"
                            class="p-4 sm:px-5 sm:py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-slate-50/40"
                        >
                            <div class="space-y-1.5 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-lg bg-slate-100 text-ink-900 border border-slate-200">
                                        Butir #{{ $b }}
                                    </span>
                                    @if($statusOk)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                                            Terpenuhi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            <x-komponen.ikon nama="alert" kelas="w-3 h-3" />
                                            Belum Lengkap
                                        </span>
                                    @endif

                                    @if($perluUpload)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            {{ $cfg['label_profil'] ?? 'Upload Bukti Fisik' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            Validasi Otomatis Sistem
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-sm font-bold text-ink-900">{{ $labelButir }}</h3>

                                <p class="text-xs text-muted-600 leading-relaxed">
                                    @if($perluUpload && !empty($cfg['contoh_bukti']))
                                        <span class="font-semibold text-ink-700">Bukti fisik acuan:</span> {{ $cfg['contoh_bukti'] }}
                                    @elseif(!empty($cfg['sumber_otomatis']))
                                        <span class="font-semibold text-ink-700">Sumber sistem:</span> {{ $cfg['sumber_otomatis'] }}
                                    @else
                                        {{ $syaratButir[$b] ?? '' }}
                                    @endif
                                </p>

                                @if($adaDokumen)
                                    <div class="inline-flex flex-wrap items-center gap-2 pt-1 text-[11px] text-emerald-800">
                                        <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5 text-emerald-600" />
                                        <span class="font-semibold">{{ $dokumen->judul ?: 'Dokumen Bukti Fisik Butir #'.$b }}</span>
                                        @if($dokumen->updated_at)
                                            <span class="text-muted-500">({{ $dokumen->updated_at->format('d M Y') }})</span>
                                        @endif
                                    </div>
                                @elseif(!$statusOk)
                                    <div class="text-[11px] text-amber-800 font-medium">
                                        Catatan audit: {{ $syaratButir[$b] ?? 'Belum ada bukti.' }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto shrink-0">
                                @if($adaDokumen)
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.dokumen.buka', $dokumen->id) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                        Pratinjau
                                    </x-komponen.ui.tombol>
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.dokumen.unduh', $dokumen->id) }}" varian="action-download" ukuran="sm" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                        Unduh
                                    </x-komponen.ui.tombol>
                                @endif

                                @if(!empty($sub['url']))
                                    <x-komponen.ui.tombol tipe="link" href="{{ $sub['url'] }}" varian="secondary" ukuran="sm" ikon="external-link" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                        {{ $sub['modul'] ?? 'Sub-Modul' }}
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- Repositori Dokumen Bukti Fisik Terunggah --}}
    <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-ink-900">Repositori Dokumen Bukti Fisik Terunggah ({{ $dokumenList->count() }})</h2>
                <p class="text-xs text-muted-600 mt-0.5">Seluruh berkas resmi bukti fisik yang telah diunggah oleh lembaga dan dapat dipratinjau atau diunduh langsung.</p>
            </div>
        </div>

        @if($dokumenList->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-6 text-center text-xs text-muted-600">
                Belum ada dokumen bukti fisik terunggah pada repositori akreditasi saat ini.
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-muted-500 bg-slate-50/70">
                            <th class="py-3 px-3">Butir</th>
                            <th class="py-3 px-3">Judul Dokumen</th>
                            <th class="py-3 px-3">Pengunggah</th>
                            <th class="py-3 px-3">Pembaruan</th>
                            <th class="py-3 px-3 text-right">Aksi Read-Only</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($dokumenList as $dok)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-3 font-mono font-bold text-indigo-700 whitespace-nowrap">Butir #{{ $dok->butir_ke }}</td>
                                <td class="py-3 px-3">
                                    <div class="font-bold text-ink-900">{{ $dok->judul ?: ($butirLabel[$dok->butir_ke] ?? 'Bukti Akreditasi') }}</div>
                                    @if(!empty($dok->deskripsi))
                                        <div class="text-[11px] text-muted-500 mt-0.5">{{ $dok->deskripsi }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-muted-600">{{ $dok->pengunggah?->nama ?? 'Administrator' }}</td>
                                <td class="py-3 px-3 font-mono text-muted-600 whitespace-nowrap">{{ $dok->updated_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.dokumen.buka', $dok->id) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                            Pratinjau
                                        </x-komponen.ui.tombol>
                                        <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.dokumen.unduh', $dok->id) }}" varian="action-download" ukuran="xs" ikon="download">
                                            Unduh
                                        </x-komponen.ui.tombol>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card --}}
            <div class="block md:hidden space-y-3">
                @foreach($dokumenList as $dok)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="font-mono text-xs font-bold text-indigo-700">Butir #{{ $dok->butir_ke }}</span>
                                <h3 class="text-sm font-bold text-ink-900 mt-0.5">{{ $dok->judul ?: ($butirLabel[$dok->butir_ke] ?? 'Bukti Akreditasi') }}</h3>
                            </div>
                            <span class="font-mono text-[10px] text-muted-500 shrink-0">{{ $dok->updated_at?->format('d/m/Y') ?? '-' }}</span>
                        </div>
                        @if(!empty($dok->deskripsi))
                            <p class="text-xs text-muted-600">{{ $dok->deskripsi }}</p>
                        @endif
                        <div class="text-[11px] text-muted-500">Pengunggah: {{ $dok->pengunggah?->nama ?? 'Administrator' }}</div>
                        <div class="flex flex-col sm:flex-row gap-2 pt-1">
                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.dokumen.buka', $dok->id) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                Pratinjau Berkas
                            </x-komponen.ui.tombol>
                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.dokumen.unduh', $dok->id) }}" varian="action-download" ukuran="sm" ikon="download" kelas="w-full justify-center min-h-[44px]">
                                Unduh Berkas
                            </x-komponen.ui.tombol>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
