@extends('layouts.admin')

@section('judul_halaman', 'Standar 4 & 5: PTK dan Sarana Prasarana')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Portal Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Standar 4 &amp; 5 (PTK &amp; Sarpras)</span>
    </nav>
@endsection

@section('konten')
@php
    $tabs = [
        'pendidik' => ['label' => 'Pendidik / Tutor (B18-20)', 'count' => $statistik['total_pendidik']],
        'tendik' => ['label' => 'Tenaga Kependidikan (B21-23)', 'count' => $statistik['total_tendik']],
        'inventaris' => ['label' => 'Inventaris & Lab IT (B24,27)', 'count' => $statistik['total_inventaris']],
        'bahan' => ['label' => 'Katalog Bahan Ajar (B25-26)', 'count' => $statistik['total_bahan_ajar']],
        'ruangan' => ['label' => 'Ruangan & Gedung (B28-29)', 'count' => $statistik['total_ruangan']],
    ];
    $formatDaftarArray = static function ($nilai): string {
        if (empty($nilai)) {
            return '-';
        }
        if (is_string($nilai)) {
            return trim($nilai) !== '' ? $nilai : '-';
        }
        if (is_array($nilai)) {
            $hasil = [];
            foreach ($nilai as $item) {
                if (is_scalar($item) && trim((string) $item) !== '') {
                    $hasil[] = trim((string) $item);
                } elseif (is_array($item)) {
                    $bagian = array_filter(array_map(fn ($v) => is_scalar($v) ? trim((string) $v) : '', $item));
                    if (! empty($bagian)) {
                        $hasil[] = implode(' - ', $bagian);
                    }
                }
            }
            return ! empty($hasil) ? implode('; ', $hasil) : '-';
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
                Audit Standar 4 &amp; 5 (Butir 18 s.d. 29)
            </div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">Pendidik, Tendik &amp; Sarana Prasarana</h1>
            <p class="text-xs text-muted-600 mt-1">
                Kualifikasi akademik, sertifikasi, dan pengalaman PTK (tanpa paparan email pribadi) serta daftar inventaris, modul ajar, ruangan, dan legalitas gedung.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.butir') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Matriks 72 Butir
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Statistik Ringkas --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Total Pendidik</div>
            <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $statistik['total_pendidik'] }}</div>
            <div class="text-[11px] text-emerald-700">S1/D4+: {{ $statistik['pendidik_s1_plus'] }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Total Tendik</div>
            <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $statistik['total_tendik'] }}</div>
            <div class="text-[11px] text-muted-500">Admin &amp; Kepsek</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Inventaris Alat</div>
            <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $statistik['total_inventaris'] }}</div>
            <div class="text-[11px] text-muted-500">Pembelajaran &amp; IT</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Judul Bahan Ajar</div>
            <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $statistik['total_bahan_ajar'] }}</div>
            <div class="text-[11px] text-muted-500">Syarat min. 5 judul</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Jumlah Ruangan</div>
            <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $statistik['total_ruangan'] }}</div>
            <div class="text-[11px] text-muted-500">Ruang &amp; Lab</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-[11px] font-semibold text-muted-500">Total Luas Ruang</div>
            <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ number_format($statistik['total_luas_m2'], 1, ',', '.') }}</div>
            <div class="text-[11px] text-muted-500">Meter persegi (m2)</div>
        </div>
    </div>

    {{-- Navigasi Tab GET --}}
    <div class="flex flex-wrap gap-2">
        @foreach($tabs as $kode => $t)
            <a
                href="{{ route('asesor.ptk_sarpras', ['tab' => $kode]) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 min-h-[44px] rounded-xl text-xs font-bold border transition-colors {{ $tabAktif === $kode ? 'bg-slate-900 text-white border-slate-900 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
            >
                <span>{{ $t['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-md font-mono text-[10px] {{ $tabAktif === $kode ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $t['count'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- TAB 1 & TAB 2: PENDIDIK & TENDIK --}}
    @if($tabAktif === 'pendidik' || $tabAktif === 'tendik')
        @php
            $daftarPtk = $tabAktif === 'pendidik' ? $pendidik : $tendik;
            $judulPtk = $tabAktif === 'pendidik' ? 'Daftar Kualifikasi Pendidik / Tutor (Butir 18, 19, 20)' : 'Daftar Kualifikasi Tenaga Kependidikan / Tendik (Butir 21, 22, 23)';
        @endphp
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">{{ $judulPtk }}</h2>
            @if($daftarPtk->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data personel pada kategori ini.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Nama &amp; NUPTK</th>
                                <th class="py-3 px-3">Kualifikasi Akademik</th>
                                <th class="py-3 px-3">Pengalaman</th>
                                <th class="py-3 px-3">Sertifikasi &amp; Diklat</th>
                                <th class="py-3 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($daftarPtk as $ptk)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $ptk->nama }} {{ $ptk->gelar_akademik ? ', '.$ptk->gelar_akademik : '' }}</div>
                                        <div class="text-[11px] font-mono text-muted-500">NUPTK: {{ $ptk->nomor_nuptk ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="font-semibold text-ink-800">{{ $ptk->pendidikan_terakhir ?: '-' }}</div>
                                        <div class="text-[11px] text-muted-500">{{ $ptk->institusi_pendidikan ?: '-' }} {{ $ptk->tahun_lulus_pendidikan ? '('.$ptk->tahun_lulus_pendidikan.')' : '' }}</div>
                                    </td>
                                    <td class="py-3 px-3 font-mono whitespace-nowrap">{{ (int) ($ptk->pengalaman_tahun ?? 0) }} tahun</td>
                                    <td class="py-3 px-3 text-muted-600 max-w-md space-y-1">
                                        <div><strong>Sertifikasi:</strong> {{ $formatDaftarArray($ptk->riwayat_sertifikasi) }}</div>
                                        <div><strong>Diklat:</strong> {{ $formatDaftarArray($ptk->riwayat_diklat) }}</div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $ptk->status === 'aktif' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                            {{ ucfirst((string) $ptk->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="block md:hidden space-y-3">
                    @foreach($daftarPtk as $ptk)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="font-bold text-sm text-ink-900">{{ $ptk->nama }}</div>
                                    <div class="text-[11px] font-mono text-muted-500">NUPTK: {{ $ptk->nomor_nuptk ?: '-' }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $ptk->status === 'aktif' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">{{ ucfirst((string) $ptk->status) }}</span>
                            </div>
                            <div class="text-xs text-ink-800"><strong>Pendidikan:</strong> {{ $ptk->pendidikan_terakhir ?: '-' }} ({{ $ptk->institusi_pendidikan ?: '-' }}) | <strong>Pengalaman:</strong> {{ (int) ($ptk->pengalaman_tahun ?? 0) }} thn</div>
                            <div class="text-xs text-muted-600"><strong>Sertifikasi:</strong> {{ $formatDaftarArray($ptk->riwayat_sertifikasi) }}</div>
                            <div class="text-xs text-muted-600"><strong>Diklat:</strong> {{ $formatDaftarArray($ptk->riwayat_diklat) }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- TAB 3: INVENTARIS --}}
    @if($tabAktif === 'inventaris')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Inventaris Peralatan Pembelajaran &amp; Praktik Lab IT (Butir 24 &amp; 27)</h2>
            @if($inventaris->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data inventaris peralatan tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Nama &amp; Kode Alat</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3 text-right">Jumlah</th>
                                <th class="py-3 px-3">Kondisi</th>
                                <th class="py-3 px-3">Pengadaan</th>
                                <th class="py-3 px-3 text-right">Bukti / Foto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($inventaris as $inv)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $inv->nama_alat }}</div>
                                        <div class="text-[11px] font-mono text-muted-500">{{ $inv->kode_alat ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">{{ ucfirst((string) ($inv->jenis ?? 'umum')) }}</span></td>
                                    <td class="py-3 px-3 text-right font-mono font-bold">{{ (int) ($inv->jumlah ?? 0) }}</td>
                                    <td class="py-3 px-3">{{ ucfirst(str_replace('_', ' ', (string) ($inv->kondisi ?? '-'))) }}</td>
                                    <td class="py-3 px-3 text-muted-600">{{ $inv->tahun_pengadaan ?: '-' }} ({{ $inv->sumber_pengadaan ?: '-' }})</td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($inv->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'inventaris', 'id' => $inv->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                    @foreach($inventaris as $inv)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="font-bold text-sm text-ink-900">{{ $inv->nama_alat }}</div>
                                <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-lg bg-white border border-slate-200">{{ (int) ($inv->jumlah ?? 0) }} unit</span>
                            </div>
                            <div class="text-xs text-muted-600">Kode: {{ $inv->kode_alat ?: '-' }} | Kategori: {{ ucfirst((string) ($inv->jenis ?? '-')) }}</div>
                            <div class="text-xs text-muted-600">Kondisi: {{ ucfirst(str_replace('_', ' ', (string) ($inv->kondisi ?? '-'))) }} | Pengadaan: {{ $inv->tahun_pengadaan ?: '-' }}</div>
                            @if(!empty($inv->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'inventaris', 'id' => $inv->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Bukti Inventaris
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="pt-2">{{ $inventaris->links() }}</div>
            @endif
        </div>
    @endif

    {{-- TAB 4: BAHAN AJAR --}}
    @if($tabAktif === 'bahan')
        <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
            <h2 class="text-base font-bold text-ink-900">Katalog Bahan Ajar, Buku &amp; Modul Teks (Butir 25 &amp; 26)</h2>
            @if($bahanAjar->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada katalog bahan ajar tercatat.</div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Judul Bahan Ajar</th>
                                <th class="py-3 px-3">Mata Pelajaran</th>
                                <th class="py-3 px-3">Pengarang / Penerbit</th>
                                <th class="py-3 px-3 text-right">Eksemplar</th>
                                <th class="py-3 px-3 text-right">Berkas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($bahanAjar as $ba)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $ba->judul }}</div>
                                        <div class="text-[11px] text-muted-500">{{ ucfirst((string) ($ba->jenis ?? 'modul')) }} | ISBN: {{ $ba->isbn ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-muted-700">{{ $ba->mataPelajaran?->nama_mapel ?? '-' }}</td>
                                    <td class="py-3 px-3 text-muted-600">{{ $ba->pengarang ?: '-' }} / {{ $ba->penerbit ?: '-' }} ({{ $ba->tahun_terbit ?: '-' }})</td>
                                    <td class="py-3 px-3 text-right font-mono font-bold">{{ (int) ($ba->jumlah_eksemplar ?? 0) }}</td>
                                    <td class="py-3 px-3 text-right">
                                        @if(!empty($ba->dokumen_url))
                                            <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'bahan-ajar', 'id' => $ba->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
                                                Pratinjau
                                            </x-komponen.ui.tombol>
                                        @else
                                            <span class="text-muted-400">Fisik / Non-PDF</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="block md:hidden space-y-3">
                    @foreach($bahanAjar as $ba)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="font-bold text-sm text-ink-900">{{ $ba->judul }}</div>
                            <div class="text-xs text-indigo-700 font-semibold">{{ $ba->mataPelajaran?->nama_mapel ?? '-' }} ({{ (int) ($ba->jumlah_eksemplar ?? 0) }} eks.)</div>
                            <div class="text-xs text-muted-600">{{ $ba->pengarang ?: '-' }} / {{ $ba->penerbit ?: '-' }} ({{ $ba->tahun_terbit ?: '-' }})</div>
                            @if(!empty($ba->dokumen_url))
                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'bahan-ajar', 'id' => $ba->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau Bahan Ajar
                                </x-komponen.ui.tombol>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="pt-2">{{ $bahanAjar->links() }}</div>
            @endif
        </div>
    @endif

    {{-- TAB 5: RUANGAN & GEDUNG --}}
    @if($tabAktif === 'ruangan')
        <div class="space-y-6">
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Daftar Ruangan Belajar &amp; Fasilitas Pendukung (Butir 28)</h2>
                @if($ruangan->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada data ruangan tercatat.</div>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                    <th class="py-3 px-3">Nama Ruangan</th>
                                    <th class="py-3 px-3">Jenis</th>
                                    <th class="py-3 px-3 text-right">Luas (m2)</th>
                                    <th class="py-3 px-3 text-right">Kapasitas</th>
                                    <th class="py-3 px-3">Kondisi</th>
                                    <th class="py-3 px-3 text-right">Bukti / Foto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($ruangan as $rg)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="py-3 px-3 font-bold text-ink-900">{{ $rg->nama_ruangan }}</td>
                                        <td class="py-3 px-3">{{ ucfirst(str_replace('_', ' ', (string) ($rg->jenis ?? '-'))) }}</td>
                                        <td class="py-3 px-3 text-right font-mono">{{ number_format((float) ($rg->luas_m2 ?? 0), 1, ',', '.') }}</td>
                                        <td class="py-3 px-3 text-right font-mono">{{ (int) ($rg->kapasitas ?? 0) }} orang</td>
                                        <td class="py-3 px-3">{{ ucfirst((string) ($rg->kondisi ?? '-')) }}</td>
                                        <td class="py-3 px-3 text-right">
                                            @if(!empty($rg->dokumen_url))
                                                <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'ruangan', 'id' => $rg->id]) }}" target="_blank" rel="noopener" varian="action-view" ukuran="xs" ikon="eye">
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
                        @foreach($ruangan as $rg)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="font-bold text-sm text-ink-900">{{ $rg->nama_ruangan }}</div>
                                <div class="text-xs text-muted-600">Jenis: {{ ucfirst(str_replace('_', ' ', (string) ($rg->jenis ?? '-'))) }} | Kondisi: {{ ucfirst((string) ($rg->kondisi ?? '-')) }}</div>
                                <div class="text-xs font-mono text-indigo-700">Luas: {{ number_format((float) ($rg->luas_m2 ?? 0), 1, ',', '.') }} m2 | Kapasitas: {{ (int) ($rg->kapasitas ?? 0) }} orang</div>
                                @if(!empty($rg->dokumen_url))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'ruangan', 'id' => $rg->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                        Pratinjau Foto / Denah Ruangan
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-ink-900">Status Kepemilikan &amp; Legalitas Gedung (Butir 29)</h2>
                @if($gedung->isEmpty())
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-6 text-center text-xs text-muted-600">Belum ada catatan kepemilikan gedung.</div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($gedung as $gd)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-sm font-bold text-ink-900">{{ $gd->nama_gedung }}</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">{{ ucfirst(str_replace('_', ' ', (string) ($gd->status ?? '-'))) }}</span>
                                </div>
                                <p class="text-xs text-muted-600">{{ $gd->alamat ?: '-' }}</p>
                                <div class="grid grid-cols-2 gap-2 text-[11px] font-mono bg-white rounded-lg p-2.5 border border-slate-100">
                                    <div>Tanah: {{ number_format((float) ($gd->luas_tanah_m2 ?? 0), 1, ',', '.') }} m2</div>
                                    <div>Bangunan: {{ number_format((float) ($gd->luas_bangunan_m2 ?? 0), 1, ',', '.') }} m2</div>
                                    <div class="col-span-2">No. Sertifikat/Sewa: {{ $gd->nomor_sertifikat ?: '-' }}</div>
                                </div>
                                @if(!empty($gd->dokumen_url))
                                    <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.berkas.buka', ['modul' => 'gedung', 'id' => $gd->id]) }}" target="_blank" rel="noopener" varian="primary" ukuran="sm" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                                        Pratinjau Bukti Kepemilikan
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
