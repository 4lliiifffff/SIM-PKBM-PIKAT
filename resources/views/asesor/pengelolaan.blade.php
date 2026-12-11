@extends('layouts.admin')

@section('judul_halaman', 'Standar 6: Pengelolaan Satuan Pendidikan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Portal Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Standar 6 (Pengelolaan)</span>
    </nav>
@endsection

@section('konten')
@php
    $tabs = [
        'pimpinan' => ['label' => 'Pimpinan & Diklat (B30-31)', 'count' => $pimpinan->count()],
        'struktur' => ['label' => 'Struktur & Tupoksi (B45-46)', 'count' => $struktur->count()],
        'rencana' => ['label' => 'Visi, Renstra & RKT (B34-40)', 'count' => $rencanaKerja->count()],
        'forum' => ['label' => 'Forum Masyarakat (B32-33)', 'count' => $forumMasyarakat->count()],
        'ikbm' => ['label' => 'Survei IKBM (B41-43)', 'count' => $ikbm->count()],
        'mitra' => ['label' => 'Mitra & MoU (B47)', 'count' => $mitra->count()],
        'monev' => ['label' => 'Jadwal & Monev (B48-54)', 'count' => $monev->count()],
    ];

    $formatArray = static function ($nilai): string {
        if (empty($nilai)) {
            return '-';
        }
        if (is_string($nilai)) {
            return trim($nilai) !== '' ? $nilai : '-';
        }
        if (is_array($nilai)) {
            $baris = [];
            foreach ($nilai as $item) {
                if (is_scalar($item) && trim((string) $item) !== '') {
                    $baris[] = trim((string) $item);
                } elseif (is_array($item)) {
                    $bagian = array_filter(array_map(fn ($v) => is_scalar($v) ? trim((string) $v) : '', $item));
                    if (! empty($bagian)) {
                        $baris[] = implode(' - ', $bagian);
                    }
                }
            }
            return ! empty($baris) ? implode('; ', $baris) : '-';
        }
        return '-';
    };
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200 mb-2">
                <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                Audit Standar 6 (Butir 30 s.d. 54)
            </div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">Tata Kelola &amp; Pengelolaan Lembaga</h1>
            <p class="text-xs text-muted-600 mt-1">
                Verifikasi profil pimpinan, tata organisasi, perencanaan strategis, partisipasi masyarakat (Forum &amp; IKBM), kemitraan MoU, serta monitoring evaluasi internal (TPMI).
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
                href="{{ route('asesor.pengelolaan', ['tab' => $kode]) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors {{ $tabAktif === $kode ? 'bg-slate-900 text-white border-slate-900 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
            >
                <span>{{ $t['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-md font-mono text-[10px] {{ $tabAktif === $kode ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $t['count'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- TAB 1: PIMPINAN --}}
    @if($tabAktif === 'pimpinan')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Profil Pimpinan &amp; Riwayat Diklat Kepemimpinan (Butir 30 &amp; 31)</h2>
            @if($pimpinan->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data profil pimpinan tercatat.</div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($pimpinan as $pim)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="text-sm font-bold text-ink-900">{{ $pim->nama }}{{ $pim->gelar_akademik ? ', '.$pim->gelar_akademik : '' }}</h3>
                                    <div class="text-xs font-semibold text-indigo-700">{{ $pim->jabatan ?: 'Pimpinan Lembaga' }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $pim->is_aktif ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ $pim->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="text-xs text-ink-800">
                                <strong>Pendidikan:</strong> {{ $pim->pendidikan_terakhir ?: '-' }} ({{ $pim->institusi_pendidikan ?: '-' }}{{ $pim->tahun_lulus ? ', '.$pim->tahun_lulus : '' }})
                            </div>
                            <div class="text-xs text-muted-600">
                                <strong>Riwayat Diklat Kepemimpinan:</strong> {{ $formatArray($pim->riwayat_diklat) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 2: STRUKTUR ORGANISASI --}}
    @if($tabAktif === 'struktur')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Struktur Organisasi &amp; Uraian Tugas Pokok / Tupoksi (Butir 45 &amp; 46)</h2>
            @if($struktur->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada struktur organisasi tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Urutan</th>
                                <th class="py-3 px-3">Nama Personel</th>
                                <th class="py-3 px-3">Jabatan</th>
                                <th class="py-3 px-3">Uraian Tugas (Tupoksi)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($struktur as $st)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3 font-mono font-bold">#{{ (int) ($st->urutan ?? $loop->iteration) }}</td>
                                    <td class="py-3 px-3 font-bold text-ink-900">{{ $st->nama }}</td>
                                    <td class="py-3 px-3 font-semibold text-indigo-700">{{ $st->jabatan }}</td>
                                    <td class="py-3 px-3 text-muted-600 max-w-lg">{{ $st->uraian_tugas ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="block md:hidden space-y-3">
                    @foreach($struktur as $st)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-1.5">
                            <div class="font-bold text-sm text-ink-900">{{ $st->nama }}</div>
                            <div class="text-xs font-semibold text-indigo-700">{{ $st->jabatan }}</div>
                            <p class="text-xs text-muted-600">{{ $st->uraian_tugas ?: '-' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 3: VISI, MISI, TUJUAN, RENSTRA & RKT/RKJM --}}
    @if($tabAktif === 'rencana')
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white border border-slate-200 p-5 space-y-2">
                    <h2 class="text-sm font-bold text-ink-900">Visi Lembaga (Butir 34)</h2>
                    <p class="text-xs text-muted-700 leading-relaxed whitespace-pre-line">{{ $visiMisi['visi'] !== '' ? $visiMisi['visi'] : 'Belum diisi pada Pengaturan CMS.' }}</p>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 space-y-2">
                    <h2 class="text-sm font-bold text-ink-900">Misi Lembaga (Butir 35)</h2>
                    <p class="text-xs text-muted-700 leading-relaxed whitespace-pre-line">{{ $visiMisi['misi'] !== '' ? $visiMisi['misi'] : 'Belum diisi pada Pengaturan CMS.' }}</p>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 space-y-2">
                    <h2 class="text-sm font-bold text-ink-900">Tujuan Lembaga (Butir 36)</h2>
                    <p class="text-xs text-muted-700 leading-relaxed whitespace-pre-line">{{ $visiMisi['tujuan_lembaga'] !== '' ? $visiMisi['tujuan_lembaga'] : 'Belum diisi pada Pengaturan CMS.' }}</p>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 space-y-2">
                    <h2 class="text-sm font-bold text-ink-900">Ringkasan Renstra 5 Tahun (Butir 38)</h2>
                    <p class="text-xs text-muted-700 leading-relaxed whitespace-pre-line">{{ $visiMisi['renstra_ringkasan'] !== '' ? $visiMisi['renstra_ringkasan'] : 'Belum diisi pada Pengaturan CMS.' }}</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Dokumen RKT &amp; RKJM / Renstra 5 Tahun (Butir 38, 39, 40)</h2>
                @if($rencanaKerja->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada dokumen rencana kerja tercatat.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Tahun &amp; Jenis</th>
                                    <th class="py-3 px-3">Judul Rencana Kerja</th>
                                    <th class="py-3 px-3 text-right">Estimasi Anggaran</th>
                                    <th class="py-3 px-3 text-right">Lampiran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($rencanaKerja as $rk)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <span class="font-mono font-bold text-ink-900">{{ $rk->tahun }}</span>
                                            <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">{{ $rk->jenis === '5_tahun' ? 'RKJM 5 Tahun' : 'RKT Tahunan' }}</span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <div class="font-bold text-ink-900">{{ $rk->judul }}</div>
                                            <div class="text-[11px] text-muted-500">{{ \Illuminate\Support\Str::limit((string) ($rk->isi_rencana ?? ''), 120) }}</div>
                                        </td>
                                        <td class="py-3 px-3 text-right font-mono font-bold">Rp {{ number_format((float) ($rk->anggaran_total ?? 0), 0, ',', '.') }}</td>
                                        <td class="py-3 px-3 text-right">
                                            @if(!empty($rk->dokumen_url))
                                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'rencana-kerja', 'id' => $rk->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                        @foreach($rencanaKerja as $rk)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-bold text-ink-900">{{ $rk->tahun }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">{{ $rk->jenis === '5_tahun' ? 'RKJM 5 Tahun' : 'RKT Tahunan' }}</span>
                                </div>
                                <div class="font-bold text-sm text-ink-900">{{ $rk->judul }}</div>
                                <div class="text-xs font-mono text-emerald-700 font-bold">Anggaran: Rp {{ number_format((float) ($rk->anggaran_total ?? 0), 0, ',', '.') }}</div>
                                @if(!empty($rk->dokumen_url))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'rencana-kerja', 'id' => $rk->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Dokumen
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- TAB 4: FORUM MASYARAKAT --}}
    @if($tabAktif === 'forum')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Forum Konsultasi &amp; Komite Masyarakat (Butir 32 &amp; 33)</h2>
            @if($forumMasyarakat->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data forum masyarakat tercatat.</div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($forumMasyarakat as $fm)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-sm font-bold text-ink-900">{{ $fm->nama_forum }}</h3>
                                <span class="font-mono text-[11px] text-muted-500">{{ $fm->tanggal_pembentukan?->format('d/m/Y') ?? '-' }}</span>
                            </div>
                            <div class="text-xs text-muted-600"><strong>Susunan Anggota:</strong> {{ $formatArray($fm->anggota) }}</div>
                            @if(!empty($fm->keterangan))
                                <p class="text-xs text-muted-600">{{ $fm->keterangan }}</p>
                            @endif
                            @if(!empty($fm->dokumen_sk_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'forum', 'id' => $fm->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                    Pratinjau SK Forum
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 5: SURVEI IKBM --}}
    @if($tabAktif === 'ikbm')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Identifikasi Kebutuhan Belajar Masyarakat / IKBM (Butir 41, 42, 43)</h2>
            @if($ikbm->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data survei IKBM tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Tanggal &amp; Wilayah</th>
                                <th class="py-3 px-3">Metode</th>
                                <th class="py-3 px-3 text-right">Responden</th>
                                <th class="py-3 px-3">Hasil &amp; Program Ditetapkan</th>
                                <th class="py-3 px-3 text-right">Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($ikbm as $row)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $row->wilayah }}</div>
                                        <div class="text-[11px] font-mono text-muted-500">{{ $row->tanggal_pelaksanaan?->format('d/m/Y') ?? '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-muted-700">{{ $row->metode ?: '-' }}</td>
                                    <td class="py-3 px-3 text-right font-mono font-bold">{{ (int) ($row->jumlah_peserta_masyarakat ?? 0) }} orang</td>
                                    <td class="py-3 px-3 text-muted-600 max-w-md space-y-1">
                                        <div>{{ \Illuminate\Support\Str::limit((string) ($row->hasil_identifikasi ?? '-'), 110) }}</div>
                                        <div class="text-[11px] text-indigo-700 font-semibold">Program: {{ $formatArray($row->program_ditetapkan) }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($row->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'ikbm', 'id' => $row->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                    @foreach($ikbm as $row)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="font-bold text-sm text-ink-900">{{ $row->wilayah }}</div>
                                <span class="font-mono text-xs font-bold text-indigo-700">{{ (int) ($row->jumlah_peserta_masyarakat ?? 0) }} org</span>
                            </div>
                            <div class="text-xs text-muted-500">{{ $row->tanggal_pelaksanaan?->format('d/m/Y') ?? '-' }} | Metode: {{ $row->metode ?: '-' }}</div>
                            <p class="text-xs text-muted-600">{{ $row->hasil_identifikasi ?: '-' }}</p>
                            <div class="text-xs text-indigo-700 font-semibold">Program: {{ $formatArray($row->program_ditetapkan) }}</div>
                            @if(!empty($row->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'ikbm', 'id' => $row->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Laporan IKBM
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 6: MITRA KERJASAMA --}}
    @if($tabAktif === 'mitra')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Kerjasama Kemitraan &amp; Naskah MoU (Butir 47)</h2>
            @if($mitra->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data kemitraan atau MoU tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Mitra &amp; No. MoU</th>
                                <th class="py-3 px-3">Jenis Kerjasama</th>
                                <th class="py-3 px-3">Masa Berlaku</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3 text-right">Naskah MoU</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($mitra as $m)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $m->nama_mitra }}</div>
                                        <div class="text-[11px] font-mono text-muted-500">{{ $m->nomor_mou ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-muted-700">{{ $m->jenis_kerjasama ?: '-' }}</td>
                                    <td class="py-3 px-3 font-mono whitespace-nowrap">{{ $m->tanggal_mou?->format('d/m/Y') ?? '-' }} s.d. {{ $m->tanggal_berakhir?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ ucfirst((string) ($m->status ?? 'aktif')) }}</span></td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($m->dokumen_mou_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'mitra', 'id' => $m->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                Pratinjau MoU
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
                    @foreach($mitra as $m)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="font-bold text-sm text-ink-900">{{ $m->nama_mitra }}</div>
                            <div class="text-xs font-mono text-muted-500">No. MoU: {{ $m->nomor_mou ?: '-' }}</div>
                            <div class="text-xs text-muted-600">{{ $m->jenis_kerjasama ?: '-' }} ({{ $m->tanggal_mou?->format('d/m/Y') ?? '-' }} s.d. {{ $m->tanggal_berakhir?->format('d/m/Y') ?? '-' }})</div>
                            @if(!empty($m->dokumen_mou_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'mitra', 'id' => $m->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Naskah MoU
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 7: JADWAL, TAHUN AJARAN & MONEV INTERNAL --}}
    @if($tabAktif === 'monev')
        <div class="space-y-6">
            {{-- Monev Internal (Butir 51-54) --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Monitoring &amp; Evaluasi Internal / TPMI (Butir 51, 52, 53, 54)</h2>
                @if($monev->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada laporan monev internal tercatat.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Tanggal &amp; Petugas</th>
                                    <th class="py-3 px-3">Aspek &amp; Metode</th>
                                    <th class="py-3 px-3">Temuan &amp; Rekomendasi</th>
                                    <th class="py-3 px-3 text-right">Laporan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($monev as $mv)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <div class="font-mono font-bold text-ink-900">{{ $mv->tanggal?->format('d/m/Y') ?? '-' }}</div>
                                            <div class="text-[11px] text-muted-500">{{ $mv->petugas_monev ?: '-' }}</div>
                                        </td>
                                        <td class="py-3 px-3">
                                            <div class="font-bold text-ink-900">{{ $formatArray($mv->aspek_dinilai) }}</div>
                                            <div class="text-[11px] text-indigo-700">Metode: {{ $mv->metode ?: '-' }}</div>
                                        </td>
                                        <td class="py-3 px-3 text-muted-600 max-w-md space-y-1">
                                            <div><strong>Temuan:</strong> {{ $mv->temuan ?: '-' }}</div>
                                            <div><strong>Rekomendasi:</strong> {{ $mv->rekomendasi ?: '-' }}</div>
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            @if(!empty($mv->laporan_url))
                                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'monev', 'id' => $mv->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                        @foreach($monev as $mv)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-bold text-ink-900">{{ $mv->tanggal?->format('d/m/Y') ?? '-' }}</span>
                                    <span class="text-[11px] text-muted-500">{{ $mv->petugas_monev ?: '-' }}</span>
                                </div>
                                <div class="font-bold text-sm text-ink-900">{{ $formatArray($mv->aspek_dinilai) }}</div>
                                <div class="text-xs text-indigo-700 font-semibold">Metode: {{ $mv->metode ?: '-' }}</div>
                                <div class="text-xs text-muted-600"><strong>Temuan:</strong> {{ $mv->temuan ?: '-' }}</div>
                                <div class="text-xs text-muted-600"><strong>Rekomendasi:</strong> {{ $mv->rekomendasi ?: '-' }}</div>
                                @if(!empty($mv->laporan_url))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'monev', 'id' => $mv->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Laporan Monev
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Jadwal Kegiatan & Kesinambungan Tahun Ajaran (Butir 48 & 50) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-2xl bg-white border border-slate-200 p-5 space-y-3">
                    <h2 class="text-base font-bold text-ink-900">Jadwal Kegiatan Rutin Lembaga (Butir 48)</h2>
                    @if($jadwal->isEmpty())
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-muted-600">Belum ada jadwal kegiatan tercatat.</div>
                    @else
                        <div class="space-y-2.5">
                            @foreach($jadwal as $j)
                                <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <div class="font-bold text-xs sm:text-sm text-ink-900">{{ $j->nama_kegiatan }}</div>
                                        <div class="text-[11px] text-muted-500">PJ: {{ $j->penanggung_jawab ?: '-' }} | Lokasi: {{ $j->lokasi ?: '-' }}</div>
                                        <div class="text-[11px] font-mono text-indigo-700">{{ $j->tanggal_mulai?->format('d/m/Y') ?? '-' }} s.d. {{ $j->tanggal_selesai?->format('d/m/Y') ?? '-' }}</div>
                                    </div>
                                    @if(!empty($j->dokumentasi_url))
                                        <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'jadwal', 'id' => $j->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[40px]">
                                            Bukti
                                        </x-komponen.ui.tombol>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 p-5 space-y-3">
                    <h2 class="text-base font-bold text-ink-900">Kesinambungan Tahun Ajaran (Butir 50)</h2>
                    @if($tahunAjaran->isEmpty())
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-muted-600">Belum ada data tahun ajaran tercatat.</div>
                    @else
                        <div class="space-y-2.5">
                            @foreach($tahunAjaran as $ta)
                                <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 flex items-center justify-between gap-2">
                                    <div>
                                        <div class="font-bold text-xs sm:text-sm text-ink-900">{{ $ta->nama }}</div>
                                        <div class="text-[11px] text-muted-500">Semester {{ ucfirst((string) ($ta->semester ?? '-')) }}</div>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ta->is_aktif ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $ta->is_aktif ? 'Aktif' : 'Arsip' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
