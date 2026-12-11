@extends('layouts.admin')

@section('judul_halaman', 'Kehadiran & Presensi Anak')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kehadiran</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            Rekapitulasi Kehadiran
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Pantau riwayat presensi dan persentase kehadiran belajar putra/putri Anda secara konsisten dengan standar e-Rapor (Butir 16 BAN-PDM).
        </p>
    </div>

    {{-- Child Selector (Jika Ada Lebih Dari 1 Anak) --}}
    @if($anakList->count() > 1)
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs mb-8 flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold text-muted-400 uppercase tracking-wider">Pilih Anak:</span>
            <div class="flex flex-wrap gap-2">
                @foreach($anakList as $a)
                    <a href="{{ route('orangtua.kehadiran', ['anak_id' => $a->id]) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all min-h-[40px] inline-flex items-center {{ ($selectedAnak && $selectedAnak->id === $a->id) ? 'bg-ink-900 text-white shadow-xs' : 'bg-surface-base text-ink-900 hover:bg-surface-muted border border-surface-border' }}">
                        {{ $a->nama_lengkap }} ({{ $a->program_pendidikan }})
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if(!$selectedAnak)
        <div class="bg-white rounded-2xl border border-surface-border p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-4 text-muted-400">
                <x-komponen.ikon nama="users" kelas="w-8 h-8" />
            </div>
            <h2 class="text-lg font-bold text-ink-900 mb-2">Belum Ada Data Anak</h2>
            <p class="text-xs text-muted-600 leading-relaxed mb-6">
                Belum ada data anak aktif yang terhubung dengan akun Anda.
            </p>
            <x-komponen.ui.tombol tautan="{{ route('orangtua.pendaftaran') }}" varian="primary" ukuran="md" ikon="plus" label="Daftarkan Anak Baru" kelas="w-full justify-center min-h-[44px]" />
        </div>
    @else
        @php
            $totalHadir = (int) $raporList->sum('hadir');
            $totalSakit = (int) $raporList->sum('sakit');
            $totalIzin  = (int) $raporList->sum('izin');
            $totalAlpa  = (int) $raporList->sum('alpa');
            $totalHari  = $totalHadir + $totalSakit + $totalIzin + $totalAlpa;
            // SSOT konsisten dengan RaporAkademik::persentase_kehadiran (0.0% bila belum ada hari efektif tercatat)
            $persentase = $totalHari > 0 ? round(($totalHadir / $totalHari) * 100, 1) : 0.0;
        @endphp

        {{-- Kartu Ringkasan Metrik Presensi --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-8">
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Tingkat Kehadiran',
                'nilai'   => $persentase . '%',
                'subteks' => $totalHari > 0 ? "Dari {$totalHari} hari efektif" : 'Belum ada catatan presensi',
                'warna'   => $totalHari === 0 ? 'slate' : ($persentase >= 85 ? 'emerald' : ($persentase >= 70 ? 'amber' : 'rose')),
                'icon'    => 'clipboard-check',
            ])
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Total Hari Hadir',
                'nilai'   => number_format($totalHadir, 0, ',', '.'),
                'subteks' => 'Kehadiran pembelajaran aktif',
                'warna'   => 'emerald',
                'icon'    => 'check-circle',
            ])
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Izin & Sakit',
                'nilai'   => number_format($totalIzin + $totalSakit, 0, ',', '.'),
                'subteks' => "{$totalSakit} Sakit | {$totalIzin} Izin",
                'warna'   => 'amber',
                'icon'    => 'info',
            ])
            @include('komponen.ui.kartu-statistik', [
                'judul'   => 'Tanpa Keterangan',
                'nilai'   => number_format($totalAlpa, 0, ',', '.'),
                'subteks' => 'Catatan ketidakhadiran (Alpa)',
                'warna'   => $totalAlpa > 0 ? 'rose' : 'slate',
                'icon'    => 'alert',
            ])
        </div>

        {{-- Tabel & Kartu Mobile Riwayat Kehadiran per Semester --}}
        <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
            <div class="px-6 py-5 border-b border-surface-border flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-ink-900 text-base">Riwayat Presensi per Semester</h3>
                    <p class="text-xs text-muted-600 mt-0.5">Murid: {{ $selectedAnak->nama_lengkap }} ({{ $selectedAnak->program_pendidikan }})</p>
                </div>
            </div>

            {{-- Tampilan Desktop (Tabel Standar) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm text-muted-600 border-collapse">
                    <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                        <tr>
                            <th class="px-6 py-3.5">Tahun Ajaran</th>
                            <th class="px-6 py-3.5">Semester</th>
                            <th class="px-6 py-3.5 text-center">Hadir</th>
                            <th class="px-6 py-3.5 text-center">Sakit</th>
                            <th class="px-6 py-3.5 text-center">Izin</th>
                            <th class="px-6 py-3.5 text-center">Alpa</th>
                            <th class="px-6 py-3.5 text-right">Persentase &amp; Predikat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($raporList as $r)
                            @php
                                $subTotal = $r->total_hari_efektif;
                                $subPct   = $r->persentase_kehadiran;
                            @endphp
                            <tr class="hover:bg-surface-subtle transition-colors">
                                <td class="px-6 py-4 font-bold text-ink-900">
                                    {{ $r->tahunAjaran->nama ?? '-' }}
                                </td>
                                <td class="px-6 py-4 capitalize font-medium text-ink-900">
                                    {{ $r->tahunAjaran->semester ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold font-mono text-emerald-600">
                                    {{ $r->hadir ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold font-mono text-amber-600">
                                    {{ $r->sakit ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold font-mono text-blue-600">
                                    {{ $r->izin ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold font-mono text-rose-600">
                                    {{ $r->alpa ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($subTotal > 0)
                                        <span class="inline-flex items-center gap-1.5 font-bold text-ink-900 font-mono text-xs">
                                            {{ $subPct }}%
                                        </span>
                                        <span class="block text-[10px] text-muted-500 font-semibold">{{ $r->predikat_kehadiran }}</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            Belum Tercatat (0%)
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-muted-400 font-medium">
                                    Belum ada catatan presensi semester untuk murid ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Mobile (Kartu Stacked) --}}
            <div class="block md:hidden divide-y divide-surface-border">
                @forelse($raporList as $r)
                    @php
                        $subTotal = $r->total_hari_efektif;
                        $subPct   = $r->persentase_kehadiran;
                    @endphp
                    <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-bold text-ink-900">
                                    {{ $r->tahunAjaran->nama ?? '-' }}
                                </h4>
                                <p class="text-[11px] font-medium text-muted-500 capitalize mt-0.5">
                                    Semester {{ $r->tahunAjaran->semester ?? '-' }}
                                </p>
                            </div>
                            @if($subTotal > 0)
                                <span class="px-2.5 py-1 rounded-full text-xs font-black font-mono bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                    {{ $subPct }}%
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 shrink-0">
                                    Belum Tercatat (0%)
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-4 gap-2 text-center bg-surface-base p-2.5 rounded-xl border border-surface-border">
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Hadir</span>
                                <span class="text-sm font-black text-emerald-600 font-mono">{{ $r->hadir ?? 0 }}</span>
                            </div>
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Sakit</span>
                                <span class="text-sm font-bold text-amber-600 font-mono">{{ $r->sakit ?? 0 }}</span>
                            </div>
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Izin</span>
                                <span class="text-sm font-bold text-blue-600 font-mono">{{ $r->izin ?? 0 }}</span>
                            </div>
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Alpa</span>
                                <span class="text-sm font-bold text-rose-600 font-mono">{{ $r->alpa ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-muted-400 font-medium text-xs">
                        Belum ada catatan presensi semester untuk murid ini.
                    </div>
                @endforelse
            </div>
        </div>
    @endif
@endsection
