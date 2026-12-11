@extends('layouts.admin')

@section('judul_halaman', 'e-Rapor Hasil Belajar')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('murid.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">e-Rapor</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8 no-print">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                e-Rapor Hasil Belajar
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Laporan capaian kompetensi akademis, kehadiran, dan perkembangan belajar digital Anda.
            </p>
        </div>
        @if($rapor)
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full md:w-auto">
                @if($rapor->boleh_cetak_resmi)
                    <x-komponen.ui.tombol tautan="{{ route('murid.raport.cetak', $rapor->id) }}" varian="primary" ukuran="md" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Cetak e-Rapor Resmi (A4)
                    </x-komponen.ui.tombol>
                @else
                    <span class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold border min-h-[44px] {{ $rapor->badge_class_pengesahan }}">
                        <x-komponen.ikon nama="clock" kelas="w-4 h-4" />
                        {{ $rapor->label_pengesahan_kepsek }}
                    </span>
                @endif
            </div>
        @endif
    </div>

    {{-- Pemilih Semester Rapor (Multi-Semester) --}}
    @if(isset($daftarRapor) && $daftarRapor->count() > 1)
        <div class="bg-white rounded-2xl border border-surface-border p-4 sm:p-5 shadow-xs mb-8 no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-navy-50 text-navy-950 flex items-center justify-center flex-shrink-0">
                    <x-komponen.ikon nama="document" kelas="w-5 h-5" />
                </div>
                <div>
                    <span class="text-xs font-bold text-ink-900 block">Pilih Riwayat Semester:</span>
                    <span class="text-[11px] text-muted-500">Tersedia {{ $daftarRapor->count() }} lembar e-Rapor akademik terdaftar</span>
                </div>
            </div>
            <div class="w-full sm:w-80">
                <form method="GET" action="{{ route('murid.raport') }}">
                    @php
                        $opsiRapor = [];
                        foreach ($daftarRapor as $r) {
                            $labelRapor = ($r->tahunAjaran?->nama ?? 'Tahun Ajaran') . ' : Semester ' . ucfirst((string) ($r->tahunAjaran?->semester ?? '')) . ' (' . ($r->rombel?->nama_rombel ?? 'Rombel') . ')';
                            $opsiRapor[$r->id] = $labelRapor;
                        }
                    @endphp
                    <x-komponen.ui.dropdown-searchable
                        name="rapor_id"
                        :opsi="$opsiRapor"
                        :value="$rapor ? $rapor->id : null"
                        placeholder="Pilih Semester..."
                        searchPlaceholder="Cari semester atau tahun ajaran..."
                        :autoSubmit="true"
                    />
                </form>
            </div>
        </div>
    @endif

    @if(!$rapor)
        <div class="bg-white rounded-2xl border border-surface-border p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-4 text-muted-400">
                <x-komponen.ikon nama="document" kelas="w-8 h-8" />
            </div>
            <h2 class="text-lg font-bold text-ink-900 mb-2">Belum Ada Rapor</h2>
            <p class="text-xs text-muted-600 leading-relaxed mb-6">
                Rapor digital hasil belajar Anda belum diterbitkan atau Anda belum terdaftar di Rombongan Belajar aktif semester ini. Silakan hubungi wali kelas Anda untuk informasi lebih lanjut.
            </p>
            <x-komponen.ui.tombol tautan="{{ route('murid.dashboard') }}" varian="secondary" ukuran="md" kelas="w-full justify-center min-h-[44px]">
                Kembali ke Dashboard
            </x-komponen.ui.tombol>
        </div>
    @else
        {{-- Banner Notifikasi Status Semester Berjalan --}}
        @if($rapor->status_rapor === 'semester_berjalan')
            <div class="bg-sky-50 border border-sky-200 rounded-2xl p-4 sm:p-5 mb-8 flex items-start gap-3.5 text-sky-950 no-print">
                <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <x-komponen.ikon nama="document" kelas="w-5 h-5" />
                </div>
                <div class="flex-1 text-xs sm:text-sm">
                    <h4 class="font-bold text-sky-900 text-sm sm:text-base">Proses Pembelajaran Aktif Berjalan</h4>
                    <p class="text-sky-800/90 mt-1 leading-relaxed">
                        Anda terdaftar aktif pada Rombel <strong>{{ $rapor->rombel?->nama_rombel ?? '-' }}</strong> untuk Tahun Ajaran <strong>{{ $rapor->tahunAjaran?->nama ?? '-' }}</strong>. Penilaian capaian kompetensi dan lembar e-Rapor resmi dapat dicetak setelah pelaksanaan Asesmen Sumatif selesai dan disahkan oleh Kepala Sekolah PKBM Pintar Berbakat.
                    </p>
                </div>
            </div>
        @endif

        {{-- Card Biodata & Rapor Header --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6 sm:p-8 shadow-xs mb-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-surface-border pb-6 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-ink-900 mt-1">Tahun Ajaran {{ $rapor->tahunAjaran?->nama ?? '-' }}</h2>
                    <span class="text-xs text-muted-600 font-semibold mt-1 block capitalize">Semester: {{ $rapor->tahunAjaran?->semester ?? '-' }}</span>
                </div>
                <div class="text-left sm:text-right">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $rapor->badge_class_pengesahan }}">
                        Status: {{ $rapor->label_pengesahan_kepsek }}
                    </span>
                    @if($rapor->boleh_cetak_resmi && $rapor->disahkan_kepsek_pada)
                        <span class="block text-[10px] text-emerald-700 font-semibold mt-1">
                            Disahkan: {{ $rapor->disahkan_kepsek_pada->translatedFormat('d F Y') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-6">
                @if($murid && $murid->pasfoto_url)
                    <div class="w-24 h-32 rounded-xl border border-surface-border p-0.5 bg-white flex-shrink-0 mx-auto sm:mx-0 shadow-xs">
                        <img src="{{ asset('storage/' . $murid->pasfoto_url) }}" alt="Pasfoto" class="w-full h-full object-cover rounded-lg">
                    </div>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 flex-1">
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Nama Lengkap Murid</span>
                        <span class="text-sm font-semibold text-ink-900">{{ $murid?->nama_lengkap ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">NISN / Nomor Register</span>
                        <span class="text-sm font-semibold text-ink-900 font-mono">{{ $murid?->nisn ?? '-' }} / {{ $murid?->nomor_register ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Rombel / Kelas</span>
                        <span class="text-sm font-semibold text-ink-900">{{ $rapor->rombel?->nama_rombel ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Program Pendidikan</span>
                        <span class="text-sm font-semibold text-ink-900">{{ $rapor->rombel?->program ?? \App\Models\Murid::normalisasiProgramDasar($murid?->program_pendidikan) }}</span>
                    </div>
                    @if($rapor->rombel?->waliTutor)
                        <div>
                            <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Wali Kelas</span>
                            <span class="text-sm font-semibold text-ink-900">{{ $rapor->rombel->waliTutor->nama }}</span>
                        </div>
                    @endif
                    <div>
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Keputusan Akhir Semester</span>
                        <span class="text-sm font-bold text-navy-800">{{ $rapor->kenaikan_keputusan ?? 'Sedang Berjalan' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Capaian Nilai --}}
        <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs mb-8">
            <div class="px-6 py-5 border-b border-surface-border flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-bold text-ink-900 text-base">Capaian Kompetensi Mata Pelajaran</h3>
                @if($rapor->status_rapor === 'semester_berjalan')
                    <span class="text-[11px] font-semibold text-sky-700 bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200">
                        Periode Pembelajaran Aktif
                    </span>
                @endif
            </div>
            {{-- Tampilan Desktop (Tabel Standar) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs text-muted-600 border-collapse">
                    <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                        <tr>
                            <th class="px-6 py-3.5 w-60" rowspan="2">Mata Pelajaran</th>
                            <th class="px-3 py-3.5 text-center w-16" rowspan="2">KKM</th>
                            <th class="px-3 py-3.5 text-center w-40" colspan="2">Pengetahuan</th>
                            <th class="px-3 py-3.5 text-center w-40" colspan="2">Keterampilan</th>
                            <th class="px-3 py-3.5 text-center w-36" colspan="2">Sikap KI-1 &amp; KI-2</th>
                            <th class="px-6 py-3.5" rowspan="2">Deskripsi Capaian Kompetensi</th>
                        </tr>
                        <tr class="border-t border-surface-border text-[9px] bg-surface-base">
                            <th class="px-3 py-2 text-center">Angka</th>
                            <th class="px-3 py-2 text-center">Predikat</th>
                            <th class="px-3 py-2 text-center">Angka</th>
                            <th class="px-3 py-2 text-center">Predikat</th>
                            <th class="px-3 py-2 text-center">Dalam Mapel</th>
                            <th class="px-3 py-2 text-center">Antar Mapel</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($rapor->nilaiAkademik as $nilai)
                            @php
                                $kkmMapel = (int) ($nilai->mataPelajaran?->kkm ?? 75);
                                $belumDinilai = ($nilai->nilai_pengetahuan == 0 && $nilai->nilai_keterampilan == 0 && $rapor->status_rapor === 'semester_berjalan');
                            @endphp
                            <tr class="hover:bg-surface-subtle transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-ink-900">{{ $nilai->mataPelajaran?->nama_mapel ?? 'Mata Pelajaran' }}</div>
                                    <div class="text-[10px] text-muted-400 font-mono mt-0.5">Kode: {{ $nilai->mataPelajaran?->kode_mapel ?? '-' }}</div>
                                </td>
                                <td class="px-3 py-4 text-center font-bold text-ink-900 bg-surface-base/50">
                                    {{ $kkmMapel }}
                                </td>
                                @if($belumDinilai)
                                    <td class="px-3 py-4 text-center text-muted-400 font-mono italic">-</td>
                                    <td class="px-3 py-4 text-center text-[10px] font-semibold text-muted-400">Menunggu UAS</td>
                                    <td class="px-3 py-4 text-center text-muted-400 font-mono italic">-</td>
                                    <td class="px-3 py-4 text-center text-[10px] font-semibold text-muted-400">Menunggu UAS</td>
                                    <td class="px-3 py-4 text-center text-muted-400 font-medium">-</td>
                                    <td class="px-3 py-4 text-center text-muted-400 font-medium">-</td>
                                    <td class="px-6 py-4 text-xs font-medium text-muted-400 italic">
                                        Sedang menempuh materi pembelajaran semester aktif.
                                    </td>
                                @else
                                    <td class="px-3 py-4 text-center font-bold font-mono {{ $nilai->nilai_pengetahuan >= $kkmMapel ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $nilai->nilai_pengetahuan }}
                                    </td>
                                    <td class="px-3 py-4 text-center font-bold text-slate-800">
                                        {{ $nilai->predikat_pengetahuan ?? '-' }}
                                    </td>
                                    <td class="px-3 py-4 text-center font-bold font-mono {{ $nilai->nilai_keterampilan >= $kkmMapel ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $nilai->nilai_keterampilan }}
                                    </td>
                                    <td class="px-3 py-4 text-center font-bold text-slate-800">
                                        {{ $nilai->predikat_keterampilan ?? '-' }}
                                    </td>
                                    <td class="px-3 py-4 text-center font-bold text-ink-900">
                                        {{ $nilai->sikap_dalam_mapel_efektif }}
                                    </td>
                                    <td class="px-3 py-4 text-center font-bold text-ink-900">
                                        {{ $nilai->sikap_antar_mapel_efektif }}
                                    </td>
                                    <td class="px-6 py-4 text-xs font-medium text-slate-600 leading-relaxed">
                                        {{ $nilai->deskripsi_capaian ?: '-' }}
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-muted-400 font-medium">
                                    <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-3 text-muted-600">
                                        <x-komponen.ikon nama="document" kelas="w-6 h-6" />
                                    </div>
                                    Belum ada nilai mata pelajaran yang diinputkan untuk semester ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tampilan Mobile (Kartu Nilai Mapel) --}}
            <div class="block md:hidden divide-y divide-surface-border">
                @forelse($rapor->nilaiAkademik as $nilai)
                    @php
                        $kkmMapel = (int) ($nilai->mataPelajaran?->kkm ?? 75);
                        $belumDinilai = ($nilai->nilai_pengetahuan == 0 && $nilai->nilai_keterampilan == 0 && $rapor->status_rapor === 'semester_berjalan');
                    @endphp
                    <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-bold text-ink-900">
                                    {{ $nilai->mataPelajaran?->nama_mapel ?? 'Mata Pelajaran' }}
                                </h4>
                                <span class="text-[10px] font-mono text-muted-500">
                                    {{ $nilai->mataPelajaran?->kode_mapel ?? '-' }} | KKM: {{ $kkmMapel }}
                                </span>
                            </div>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded text-[10px] font-bold bg-surface-base text-ink-900 border border-surface-border">
                                Sikap: {{ $belumDinilai ? '-' : $nilai->sikap_dalam_mapel_efektif }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-center bg-surface-base p-2.5 rounded-xl border border-surface-border">
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Pengetahuan</span>
                                @if($belumDinilai)
                                    <span class="text-xs font-semibold text-muted-400 block py-1">Menunggu UAS</span>
                                @else
                                    <span class="text-base font-black font-mono {{ $nilai->nilai_pengetahuan >= $kkmMapel ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $nilai->nilai_pengetahuan }}
                                    </span>
                                    <span class="text-[9px] font-bold text-muted-500 block">Predikat: {{ $nilai->predikat_pengetahuan ?? '-' }}</span>
                                @endif
                            </div>
                            <div class="p-1">
                                <span class="text-[9px] uppercase font-bold text-muted-500 block">Keterampilan</span>
                                @if($belumDinilai)
                                    <span class="text-xs font-semibold text-muted-400 block py-1">Menunggu UAS</span>
                                @else
                                    <span class="text-base font-black font-mono {{ $nilai->nilai_keterampilan >= $kkmMapel ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $nilai->nilai_keterampilan }}
                                    </span>
                                    <span class="text-[9px] font-bold text-muted-500 block">Predikat: {{ $nilai->predikat_keterampilan ?? '-' }}</span>
                                @endif
                            </div>
                        </div>

                        @if($belumDinilai)
                            <div class="text-[11px] text-muted-500 bg-surface-base/50 p-2.5 rounded-lg border border-surface-border italic">
                                Sedang menempuh materi pembelajaran semester aktif.
                            </div>
                        @elseif($nilai->deskripsi_capaian)
                            <div class="text-[11px] text-muted-600 bg-surface-base/50 p-2.5 rounded-lg border border-surface-border">
                                <span class="font-bold text-ink-900 block text-[10px] uppercase mb-0.5">Capaian:</span>
                                {{ $nilai->deskripsi_capaian }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-muted-400 font-medium text-xs">
                        Belum ada nilai mata pelajaran yang diinputkan untuk semester ini.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Ekstrakurikuler & Prestasi (Mandatory Table-to-Card Mobile) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            {{-- Ekstrakurikuler --}}
            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-surface-border bg-surface-base">
                    <h3 class="font-bold text-ink-900 text-sm uppercase tracking-wider">Kegiatan Ekstrakurikuler</h3>
                </div>
                <div class="hidden md:block p-6">
                    <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                        <thead class="bg-slate-50">
                            <tr class="divide-x divide-slate-300 border-b border-slate-300 font-bold text-slate-700">
                                <th class="px-3 py-2 text-center w-8">No</th>
                                <th class="px-4 py-2 w-48">Ekstrakurikuler</th>
                                <th class="px-3 py-2 text-center w-16">Nilai</th>
                                <th class="px-4 py-2">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-300">
                            @if($rapor->ekstrakurikuler && is_array($rapor->ekstrakurikuler) && count($rapor->ekstrakurikuler) > 0)
                                @foreach($rapor->ekstrakurikuler as $idx => $ek)
                                    <tr class="divide-x divide-slate-300">
                                        <td class="px-3 py-2 text-center font-mono">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-2 font-semibold text-ink-900">{{ $ek['nama'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center font-bold">{{ $ek['nilai'] ?? '-' }}</td>
                                        <td class="px-4 py-2 text-muted-600">{{ $ek['keterangan'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-muted-400 font-medium">Tidak mengikuti kegiatan ekstrakurikuler.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="block md:hidden divide-y divide-surface-border">
                    @if($rapor->ekstrakurikuler && is_array($rapor->ekstrakurikuler) && count($rapor->ekstrakurikuler) > 0)
                        @foreach($rapor->ekstrakurikuler as $ek)
                            <div class="p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-ink-900">{{ $ek['nama'] ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-surface-base border border-surface-border text-ink-900">
                                        Nilai: {{ $ek['nilai'] ?? '-' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-muted-600 leading-relaxed">{{ $ek['keterangan'] ?? '-' }}</p>
                            </div>
                        @endforeach
                    @else
                        <div class="p-6 text-center text-xs text-muted-400 font-medium">
                            Tidak mengikuti kegiatan ekstrakurikuler.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Prestasi --}}
            <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-surface-border bg-surface-base">
                    <h3 class="font-bold text-ink-900 text-sm uppercase tracking-wider">Prestasi yang Pernah Diraih</h3>
                </div>
                <div class="hidden md:block p-6">
                    <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                        <thead class="bg-slate-50">
                            <tr class="divide-x divide-slate-300 border-b border-slate-300 font-bold text-slate-700">
                                <th class="px-3 py-2 text-center w-8">No</th>
                                <th class="px-4 py-2 w-48">Prestasi yang Diraih</th>
                                <th class="px-3 py-2 text-center w-16">Nilai</th>
                                <th class="px-4 py-2">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-300">
                            @if($rapor->prestasi && is_array($rapor->prestasi) && count($rapor->prestasi) > 0)
                                @foreach($rapor->prestasi as $idx => $pr)
                                    <tr class="divide-x divide-slate-300">
                                        <td class="px-3 py-2 text-center font-mono">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-2 font-semibold text-ink-900">{{ $pr['nama'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center font-bold">{{ $pr['nilai'] ?? '-' }}</td>
                                        <td class="px-4 py-2 text-muted-600">{{ $pr['keterangan'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-muted-400 font-medium">Belum ada catatan prestasi.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="block md:hidden divide-y divide-surface-border">
                    @if($rapor->prestasi && is_array($rapor->prestasi) && count($rapor->prestasi) > 0)
                        @foreach($rapor->prestasi as $pr)
                            <div class="p-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-ink-900">{{ $pr['nama'] ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-surface-base border border-surface-border text-ink-900">
                                        Nilai: {{ $pr['nilai'] ?? '-' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-muted-600 leading-relaxed">{{ $pr['keterangan'] ?? '-' }}</p>
                            </div>
                        @endforeach
                    @else
                        <div class="p-6 text-center text-xs text-muted-400 font-medium">
                            Belum ada catatan prestasi.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sikap Mandiri & Kehadiran SSOT Butir 16 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            {{-- Karakter & Sikap Mandiri --}}
            <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    Karakter &amp; Sikap Mandiri (Non-Akademis)
                </h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-ink-900">1. Akhlak Mulia:</span>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full font-bold text-[10px] bg-slate-100 text-slate-800 border border-slate-200">
                                {{ $rapor->akhlak_nilai ?? 'B' }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-600 mt-1 leading-relaxed">{{ $rapor->akhlak_keterangan ?? 'Menunjukkan perilaku terpuji di lingkungan belajar.' }}</p>
                    </div>
                    <div class="pt-3 border-t border-surface-muted">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-ink-900">2. Keterampilan Kreatif:</span>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full font-bold text-[10px] bg-slate-100 text-slate-800 border border-slate-200">
                                {{ $rapor->keterampilan_nilai ?? 'B' }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-600 mt-1 leading-relaxed">{{ $rapor->keterampilan_keterangan ?? 'Menunjukkan inisiatif yang baik dalam keterampilan praktis.' }}</p>
                    </div>
                </div>
            </div>

            {{-- Rekap Kehadiran Lengkap (SSOT Butir 16 BAN-PDM) --}}
            <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-surface-border pb-3 mb-4">
                    <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider">
                        Rekapitulasi Kehadiran
                    </h3>
                    @if($rapor->total_hari_efektif > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 font-mono">
                            {{ $rapor->persentase_kehadiran }}% ({{ $rapor->predikat_kehadiran }})
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                            Belum Tercatat (0%)
                        </span>
                    @endif
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                    <div class="p-3 bg-emerald-50/50 border border-emerald-100 rounded-xl">
                        <span class="text-lg font-bold font-mono text-emerald-700 block">{{ (int) ($rapor->hadir ?? 0) }}</span>
                        <span class="text-[9px] font-bold text-muted-500 uppercase tracking-wider block mt-1">Hadir</span>
                    </div>
                    <div class="p-3 bg-amber-50/50 border border-amber-100 rounded-xl">
                        <span class="text-lg font-bold font-mono text-amber-600 block">{{ (int) ($rapor->sakit ?? 0) }}</span>
                        <span class="text-[9px] font-bold text-muted-500 uppercase tracking-wider block mt-1">Sakit</span>
                    </div>
                    <div class="p-3 bg-blue-50/50 border border-blue-100 rounded-xl">
                        <span class="text-lg font-bold font-mono text-blue-600 block">{{ (int) ($rapor->izin ?? 0) }}</span>
                        <span class="text-[9px] font-bold text-muted-500 uppercase tracking-wider block mt-1">Izin</span>
                    </div>
                    <div class="p-3 bg-rose-50/50 border border-rose-100 rounded-xl">
                        <span class="text-lg font-bold font-mono text-rose-600 block">{{ (int) ($rapor->alpa ?? 0) }}</span>
                        <span class="text-[9px] font-bold text-muted-500 uppercase tracking-wider block mt-1">Alpa</span>
                    </div>
                </div>
                <p class="text-[11px] text-muted-500 mt-3">
                    Total hari efektif tercatat semester ini: <span class="font-bold text-ink-900 font-mono">{{ $rapor->total_hari_efektif }} hari</span>.
                </p>
            </div>
        </div>

        {{-- Catatan Wali Kelas & Keputusan Akhir --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-4">
                    Catatan Wali Kelas
                </h3>
                <p class="text-sm font-medium text-slate-600 leading-relaxed italic">
                    "{{ $rapor->catatan_wali ?? 'Pertahankan prestasi belajar Anda, tetap tekun, dan aktif berdiskusi di kelas pembelajaran.' }}"
                </p>
            </div>

            @if($rapor->kenaikan_keputusan)
                <div class="bg-white rounded-2xl border border-slate-900 p-6 shadow-xs flex flex-col justify-between">
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider border-b border-slate-200 pb-3 mb-4">
                            Keputusan Kenaikan / Kelulusan
                        </h3>
                        <p class="text-base font-bold text-slate-800">
                            {{ $rapor->kenaikan_keputusan }}
                            @if($rapor->kenaikan_kelas_tujuan)
                                <span class="underline">{{ $rapor->kenaikan_kelas_tujuan }}</span>
                            @endif
                        </p>
                    </div>
                    @if($rapor->kenaikan_tanggal)
                        <div class="text-[10px] text-muted-600 font-medium mt-4 pt-2 border-t border-slate-100">
                            Ditetapkan Tanggal: {{ $rapor->kenaikan_tanggal->translatedFormat('d F Y') }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif
@endsection
