@extends('layouts.admin')

@section('judul_halaman', 'Standar 7 & 8: Pembiayaan, BOSP, Penilaian & Prestasi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Portal Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Standar 7 &amp; 8 (Pembiayaan &amp; Penilaian)</span>
    </nav>
@endsection

@section('konten')
@php
    $tabs = [
        'pembiayaan' => ['label' => 'Pembiayaan & LPJ BOSP (B55-62)', 'count' => $bundelBosp->count() + $sumberDana->count()],
        'penilaian' => ['label' => 'Penilaian, KKM & Lulusan (B63-68)', 'count' => $daftarMapel->count()],
        'penghargaan' => ['label' => 'Penghargaan & Prestasi (B69-72)', 'count' => $penghargaan->count()],
    ];
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200 mb-2">
                <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                Audit Standar 7 &amp; 8 (Butir 55 s.d. 72)
            </div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">Pembiayaan, BOSP, Penilaian &amp; Prestasi</h1>
            <p class="text-xs text-muted-600 mt-1">
                Ringkasan akuntabilitas keuangan, bundel LPJ BOSP, kriteria penilaian (KKM), statistik agregat e-Rapor dan lulusan (bebas PII), serta piagam penghargaan.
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
                href="{{ route('asesor.pembiayaan_penilaian', ['tab' => $kode]) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors {{ $tabAktif === $kode ? 'bg-slate-900 text-white border-slate-900 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
            >
                <span>{{ $t['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-md font-mono text-[10px] {{ $tabAktif === $kode ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $t['count'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- TAB 1: PEMBIAYAAN & BOSP --}}
    @if($tabAktif === 'pembiayaan')
        <div class="space-y-6">
            {{-- Ringkasan Makro Keuangan SSOT --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">Saldo Kas &amp; Bank Likuid</div>
                    <div class="mt-1.5 text-lg font-mono font-bold text-ink-900">Rp {{ number_format((float) ($ringkasanKeuangan['saldo_kas_bank'] ?? 0), 0, ',', '.') }}</div>
                    <div class="text-[11px] text-muted-500 mt-0.5">Tahun {{ $ringkasanKeuangan['tahun'] ?? date('Y') }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">Total Kas Masuk (Tahun Berjalan)</div>
                    <div class="mt-1.5 text-lg font-mono font-bold text-emerald-700">Rp {{ number_format((float) ($ringkasanKeuangan['kas_masuk_tahun_ini'] ?? 0), 0, ',', '.') }}</div>
                    <div class="text-[11px] text-muted-500 mt-0.5">{{ (int) ($ringkasanKeuangan['jumlah_trx_masuk'] ?? 0) }} transaksi tercatat</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">Total Kas Keluar (Tahun Berjalan)</div>
                    <div class="mt-1.5 text-lg font-mono font-bold text-rose-700">Rp {{ number_format((float) ($ringkasanKeuangan['kas_keluar_tahun_ini'] ?? 0), 0, ',', '.') }}</div>
                    <div class="text-[11px] text-muted-500 mt-0.5">{{ (int) ($ringkasanKeuangan['jumlah_trx_keluar'] ?? 0) }} transaksi tercatat</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">Bundel LPJ BOSP Disahkan</div>
                    <div class="mt-1.5 text-lg font-mono font-bold text-indigo-700">{{ (int) ($ringkasanKeuangan['bosp']['disahkan'] ?? 0) }} / {{ (int) ($ringkasanKeuangan['bosp']['total_bundel'] ?? 0) }}</div>
                    <div class="text-[11px] text-muted-500 mt-0.5">Tervalidasi Kepala Sekolah</div>
                </div>
            </div>

            {{-- Sumber Dana (Butir 58-60) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Rekam Sumber Dana Pendidikan (Butir 58, 59, 60)</h2>
                @if($sumberDana->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada catatan sumber dana pendidikan.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Tahun</th>
                                    <th class="py-3 px-3">Nama Sumber Dana</th>
                                    <th class="py-3 px-3">Jenis</th>
                                    <th class="py-3 px-3 text-right">Nominal</th>
                                    <th class="py-3 px-3 text-right">Dokumen</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($sumberDana as $sd)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3 font-mono font-bold">{{ $sd->tahun }}</td>
                                        <td class="py-3 px-3">
                                            <div class="font-bold text-ink-900">{{ $sd->nama_sumber }}</div>
                                            @if(!empty($sd->keterangan))
                                                <div class="text-[11px] text-muted-500">{{ $sd->keterangan }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">{{ ucfirst(str_replace('_', ' ', (string) ($sd->jenis ?? '-'))) }}</span></td>
                                        <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700">Rp {{ number_format((float) ($sd->jumlah ?? 0), 0, ',', '.') }}</td>
                                        <td class="py-3 px-3 text-right">
                                            @if(!empty($sd->dokumen_url))
                                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'sumber-dana', 'id' => $sd->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                        @foreach($sumberDana as $sd)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-ink-900">{{ $sd->nama_sumber }}</span>
                                    <span class="font-mono text-xs font-bold text-muted-600">{{ $sd->tahun }}</span>
                                </div>
                                <div class="text-xs font-mono font-bold text-emerald-700">Rp {{ number_format((float) ($sd->jumlah ?? 0), 0, ',', '.') }}</div>
                                @if(!empty($sd->dokumen_url))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'sumber-dana', 'id' => $sd->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Dokumen Sumber Dana
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Bundel LPJ BOSP Tahunan (Butir 56-57) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Bundel Kompilasi LPJ BOSP Tahunan (Butir 56 &amp; 57)</h2>
                @if($bundelBosp->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada bundel LPJ BOSP terkompilasi.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Tahun &amp; Tahap</th>
                                    <th class="py-3 px-3">Nama Bundel</th>
                                    <th class="py-3 px-3 text-right">Halaman / Lampiran</th>
                                    <th class="py-3 px-3">Pengesahan Kepsek</th>
                                    <th class="py-3 px-3 text-right">Berkas PDF</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($bundelBosp as $bb)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3 font-mono font-bold whitespace-nowrap">{{ $bb->tahun_anggaran }} (Tahap {{ $bb->tahap }})</td>
                                        <td class="py-3 px-3 font-bold text-ink-900">{{ $bb->nama_bundel ?: 'Bundel LPJ BOSP '.$bb->tahun_anggaran }}</td>
                                        <td class="py-3 px-3 text-right font-mono">{{ (int) $bb->total_halaman }} hal / {{ (int) $bb->total_lampiran_digabung }} berkas</td>
                                        <td class="py-3 px-3">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $bb->badge_class_pengesahan }}">
                                                {{ $bb->label_pengesahan_kepsek }}
                                            </span>
                                            @if($bb->pengesahKepsek)
                                                <div class="text-[10px] text-muted-500 mt-0.5">Oleh: {{ $bb->pengesahKepsek->nama }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            @if(!empty($bb->file_bundel_pdf_path))
                                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'bosp-bundel', 'id' => $bb->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                    Pratinjau PDF
                                                </x-komponen.ui.tombol>
                                            @else
                                                <span class="text-muted-400">Belum ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="block md:hidden space-y-3">
                        @foreach($bundelBosp as $bb)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="font-bold text-sm text-ink-900">{{ $bb->nama_bundel ?: 'Bundel LPJ BOSP '.$bb->tahun_anggaran }}</div>
                                    <span class="font-mono text-xs font-bold text-indigo-700">{{ $bb->tahun_anggaran }}</span>
                                </div>
                                <div class="text-xs text-muted-600">Tahap {{ $bb->tahap }} | {{ (int) $bb->total_halaman }} hal ({{ (int) $bb->total_lampiran_digabung }} berkas)</div>
                                <div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $bb->badge_class_pengesahan }}">{{ $bb->label_pengesahan_kepsek }}</span>
                                </div>
                                @if(!empty($bb->file_bundel_pdf_path))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'bosp-bundel', 'id' => $bb->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Bundel PDF
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Lampiran PDF BOSP --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Daftar Lampiran Arsip BOSP &amp; RKAS ({{ $lampiranBosp->total() }})</h2>
                @if($lampiranBosp->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada lampiran BOSP terunggah.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Tahun / Kategori</th>
                                    <th class="py-3 px-3">Judul Dokumen &amp; Nomor</th>
                                    <th class="py-3 px-3">Tanggal Berkas</th>
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($lampiranBosp as $lb)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3">
                                            <div class="font-mono font-bold text-ink-900">{{ $lb->tahun_anggaran }} (T{{ $lb->tahap }})</div>
                                            <div class="text-[11px] text-indigo-700 font-semibold">{{ $lb->label_kategori }}</div>
                                        </td>
                                        <td class="py-3 px-3">
                                            <div class="font-bold text-ink-900">{{ $lb->judul_dokumen }}</div>
                                            <div class="text-[11px] font-mono text-muted-500">No: {{ $lb->nomor_surat_berkas ?: '-' }}</div>
                                        </td>
                                        <td class="py-3 px-3 font-mono whitespace-nowrap">{{ $lb->tanggal_berkas?->format('d/m/Y') ?? '-' }}</td>
                                        <td class="py-3 px-3 text-right">
                                            @if(!empty($lb->file_pdf_path))
                                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'bosp-lampiran', 'id' => $lb->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                    Pratinjau
                                                </x-komponen.ui.tombol>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="block md:hidden space-y-3">
                        @foreach($lampiranBosp as $lb)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="font-bold text-sm text-ink-900">{{ $lb->judul_dokumen }}</div>
                                <div class="text-xs text-indigo-700 font-semibold">{{ $lb->label_kategori }} ({{ $lb->tahun_anggaran }})</div>
                                <div class="text-xs font-mono text-muted-500">No: {{ $lb->nomor_surat_berkas ?: '-' }} | {{ $lb->tanggal_berkas?->format('d/m/Y') ?? '-' }}</div>
                                @if(!empty($lb->file_pdf_path))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'bosp-lampiran', 'id' => $lb->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Lampiran PDF
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2">{{ $lampiranBosp->links() }}</div>
                @endif
            </div>
        </div>
    @endif

    {{-- TAB 2: PENILAIAN, KKM, ANBK & LULUSAN AGREGAT --}}
    @if($tabAktif === 'penilaian')
        <div class="space-y-6">
            {{-- Statistik Penilaian Agregat --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">Mapel Ber-KKM (B63)</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $statistikPenilaian['mapel_ber_kkm'] }}/{{ $statistikPenilaian['total_mapel'] }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">Entri Nilai Akademik (B64)</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ number_format($statistikPenilaian['total_entri_nilai']) }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">e-Rapor Terbit / Sah (B67)</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-emerald-700">{{ $statistikPenilaian['rapor_terbit'] }} / {{ $statistikPenilaian['rapor_disahkan_kepsek'] }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <div class="text-[11px] font-semibold text-muted-500">Murid Aktif / Lulusan (B68)</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-indigo-700">{{ $statistikPenilaian['murid_aktif'] }} / {{ $statistikPenilaian['murid_lulus'] }}</div>
                </div>
            </div>

            {{-- Rekap Kelulusan Per Program (Agregat Bebas PII) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Rekap Agregat Murid Aktif &amp; Lulusan Per Program (Butir 66 &amp; 68)</h2>
                @if($rekapLulusanPerProgram->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-muted-600">Belum ada rekap data murid per program.</div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($rekapLulusanPerProgram as $rp)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                                <div class="font-bold text-sm text-ink-900">{{ $rp->program_pendidikan ?: 'Program Kesetaraan' }}</div>
                                <div class="mt-2 grid grid-cols-2 gap-2 text-xs font-mono">
                                    <div class="rounded-lg bg-white p-2 border border-slate-100">Aktif: <strong>{{ (int) $rp->aktif }}</strong></div>
                                    <div class="rounded-lg bg-emerald-50 p-2 border border-emerald-200 text-emerald-800">Lulus: <strong>{{ (int) $rp->lulus }}</strong></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Keikutsertaan ANBK / UPK (Butir 65) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Keikutsertaan ANBK / Ujian Pendidikan Kesetaraan (Butir 65)</h2>
                @if($ujianNasional->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada rekam keikutsertaan ANBK atau UPK.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Tahun Ajaran &amp; Jenis</th>
                                    <th class="py-3 px-3">Program</th>
                                    <th class="py-3 px-3 text-right">Peserta / Lulus</th>
                                    <th class="py-3 px-3 text-right">Kelulusan</th>
                                    <th class="py-3 px-3 text-right">Bukti</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($ujianNasional as $un)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3">
                                            <div class="font-bold text-ink-900">{{ $un->jenis ?: 'UPK / ANBK' }}</div>
                                            <div class="text-[11px] text-muted-500">{{ $un->tahunAjaran?->nama ?? '-' }}</div>
                                        </td>
                                        <td class="py-3 px-3 text-muted-700">{{ $un->program_pendidikan ?: '-' }}</td>
                                        <td class="py-3 px-3 text-right font-mono">{{ (int) $un->jumlah_peserta }} / {{ (int) $un->jumlah_lulus }}</td>
                                        <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700">{{ number_format((float) ($un->persentase_kelulusan ?? 0), 1) }}%</td>
                                        <td class="py-3 px-3 text-right">
                                            @if(!empty($un->dokumen_url))
                                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'ujian', 'id' => $un->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                        @foreach($ujianNasional as $un)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="font-bold text-sm text-ink-900">{{ $un->jenis ?: 'UPK / ANBK' }} ({{ $un->program_pendidikan ?: '-' }})</div>
                                <div class="text-xs font-mono text-emerald-700 font-bold">Lulus: {{ (int) $un->jumlah_lulus }}/{{ (int) $un->jumlah_peserta }} ({{ number_format((float) ($un->persentase_kelulusan ?? 0), 1) }}%)</div>
                                @if(!empty($un->dokumen_url))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'ujian', 'id' => $un->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Dokumen Ujian
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Pedoman KKM Mata Pelajaran (Butir 63) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Daftar Mata Pelajaran &amp; Kriteria Ketuntasan / KKM (Butir 63)</h2>
                @if($daftarMapel->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada mata pelajaran tercatat.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Kode</th>
                                    <th class="py-3 px-3">Mata Pelajaran</th>
                                    <th class="py-3 px-3">Program</th>
                                    <th class="py-3 px-3 text-right">KKM / KKTP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($daftarMapel as $mp)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-2.5 px-3 font-mono text-muted-600">{{ $mp->kode_mapel ?: '-' }}</td>
                                        <td class="py-2.5 px-3 font-bold text-ink-900">{{ $mp->nama_mapel }}</td>
                                        <td class="py-2.5 px-3 text-muted-700">{{ $mp->program ?: '-' }}</td>
                                        <td class="py-2.5 px-3 text-right font-mono font-bold text-indigo-700">{{ (int) ($mp->kkm ?? 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="block md:hidden space-y-2.5">
                        @foreach($daftarMapel as $mp)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 flex items-center justify-between gap-2">
                                <div>
                                    <div class="font-bold text-sm text-ink-900">{{ $mp->nama_mapel }}</div>
                                    <div class="text-xs text-muted-500">{{ $mp->kode_mapel ?: '-' }} | {{ $mp->program ?: '-' }}</div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-800 border border-indigo-200 font-mono text-xs font-bold">KKM {{ (int) ($mp->kkm ?? 0) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- TAB 3: PENGHARGAAN & PRESTASI --}}
    @if($tabAktif === 'penghargaan')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Rekam Penghargaan &amp; Prestasi Pendidik, Murid, Tendik, dan Lembaga (Butir 69 s.d. 72)</h2>
            @if($penghargaan->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada piagam penghargaan atau prestasi tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Kategori &amp; Penerima</th>
                                <th class="py-3 px-3">Nama Penghargaan</th>
                                <th class="py-3 px-3">Pemberi &amp; Tingkat</th>
                                <th class="py-3 px-3">Tahun</th>
                                <th class="py-3 px-3 text-right">Piagam</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($penghargaan as $pg)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">{{ ucfirst(str_replace('_', ' ', (string) ($pg->penerima_tipe ?? '-'))) }}</span>
                                        <div class="font-bold text-ink-900 mt-1">{{ $pg->nama_penerima ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-ink-900">{{ $pg->nama_penghargaan }}</td>
                                    <td class="py-3 px-3 text-muted-600">{{ $pg->pemberi ?: '-' }} ({{ ucfirst((string) ($pg->tingkat ?? '-')) }})</td>
                                    <td class="py-3 px-3 font-mono font-bold">{{ $pg->tahun ?: '-' }}</td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($pg->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'penghargaan', 'id' => $pg->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                    @foreach($penghargaan as $pg)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">{{ ucfirst(str_replace('_', ' ', (string) ($pg->penerima_tipe ?? '-'))) }}</span>
                                <span class="font-mono text-xs font-bold text-muted-600">{{ $pg->tahun ?: '-' }}</span>
                            </div>
                            <div class="font-bold text-sm text-ink-900">{{ $pg->nama_penghargaan }}</div>
                            <div class="text-xs text-muted-600">Penerima: {{ $pg->nama_penerima ?: '-' }} | {{ $pg->pemberi ?: '-' }} ({{ ucfirst((string) ($pg->tingkat ?? '-')) }})</div>
                            @if(!empty($pg->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'penghargaan', 'id' => $pg->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Piagam
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
