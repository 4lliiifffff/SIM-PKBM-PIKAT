@extends('layouts.admin')

@section('judul_halaman', 'Rombongan Belajar & Tutor Pengampu')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('murid.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Rombongan Belajar</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Rombongan Belajar &amp; Tutor Pengampu
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Informasi kelas pembelajaran, wali rombel pendamping, daftar mata pelajaran, KKM aktual, dan rekan murid sekelas.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full md:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.index') }}" varian="secondary" ukuran="md" ikon="book" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Lihat Modul Belajar
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('murid.raport') }}" varian="primary" ukuran="md" ikon="document" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                e-Rapor Rombel
            </x-komponen.ui.tombol>
        </div>
    </div>

    @if(!$rombel)
        <div class="bg-white rounded-3xl border border-surface-border p-12 text-center shadow-xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-full bg-surface-muted flex items-center justify-center mx-auto mb-4 text-muted-400">
                <x-komponen.ikon nama="academic" kelas="w-8 h-8" />
            </div>
            <h2 class="text-lg font-bold text-ink-900 mb-2">Belum Terdaftar di Rombel</h2>
            <p class="text-xs text-muted-600 leading-relaxed mb-6">
                Data penempatan rombongan belajar Anda sedang dipersiapkan oleh bagian tata usaha. Silakan koordinasi dengan pihak sekolah atau hubungi admin tata usaha.
            </p>
            <x-komponen.ui.tombol tautan="{{ route('murid.dashboard') }}" varian="secondary" ukuran="md" kelas="w-full justify-center min-h-[44px]">
                Kembali ke Dashboard
            </x-komponen.ui.tombol>
        </div>
    @else
        @php
            $waLembaga = preg_replace('/[^0-9]/', '', (string) (setting('whatsapp_lembaga') ?: setting('site_phone', '')));
            if (str_starts_with($waLembaga, '0')) {
                $waLembaga = '62' . substr($waLembaga, 1);
            }
        @endphp

        {{-- Banner Rombongan Belajar Aktif --}}
        <div class="bg-white rounded-3xl border border-surface-border p-6 sm:p-8 shadow-xs mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 pb-6 border-b border-surface-border">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-navy-950 text-white flex items-center justify-center flex-shrink-0 shadow-xs">
                        <x-komponen.ikon nama="academic" kelas="w-7 h-7" />
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-navy-50 text-navy-950 border border-navy-100 mb-1.5">
                            {{ $rombel->program }} : Kelas {{ $rombel->tingkat }}
                        </div>
                        <h2 class="text-2xl font-bold text-ink-900">
                            {{ $rombel->nama_rombel }}
                        </h2>
                        <span class="text-xs text-muted-500 font-medium block mt-0.5">
                            Tahun Ajaran: {{ $rombel->tahunAjaran?->nama ?? 'Tahun Ajaran Aktif' }} (Semester {{ ucfirst((string) ($rombel->tahunAjaran?->semester ?? 'Ganjil')) }})
                        </span>
                    </div>
                </div>

                {{-- Informasi Wali Rombel & Bantuan Layanan --}}
                <div class="bg-surface-muted/60 border border-surface-border rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-4 max-w-md w-full">
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">
                            Wali Kelas / Tutor Pendamping
                        </span>
                        <span class="text-sm font-bold text-ink-900 block mt-0.5 truncate">
                            {{ $rombel->waliTutor ? $rombel->waliTutor->nama : 'Belum Ditugaskan' }}
                        </span>
                        @if($rombel->waliTutor && $rombel->waliTutor->email)
                            <a href="mailto:{{ $rombel->waliTutor->email }}" class="text-[11px] text-navy-700 hover:underline block mt-0.5 truncate">
                                {{ $rombel->waliTutor->email }}
                            </a>
                        @endif
                    </div>
                    @if($waLembaga !== '')
                        <a
                            href="https://wa.me/{{ $waLembaga }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition-colors shadow-xs flex-shrink-0"
                            title="Hubungi Layanan Akademik PKBM via WhatsApp"
                        >
                            <x-komponen.ikon nama="whatsapp" kelas="w-5 h-5" />
                        </a>
                    @endif
                </div>
            </div>

            {{-- Statistik Ringkas Rombel (100% Data Aktual) --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6">
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Total Mata Pelajaran</span>
                    <span class="text-lg font-bold text-ink-900 font-mono block mt-0.5">{{ $daftarMataPelajaran->count() }} Mapel</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Rekan Sekelas</span>
                    <span class="text-lg font-bold text-ink-900 font-mono block mt-0.5">{{ $temanSekelas->count() }} Murid</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Fase Kurikulum</span>
                    <span class="text-lg font-bold text-ink-900 block mt-0.5">{{ $faseKurikulum }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-wider block">Standar KKM</span>
                    <span class="text-lg font-bold text-ink-900 font-mono block mt-0.5">{{ $standarKkmLabel }}</span>
                </div>
            </div>
        </div>

        {{-- Bagian 1: Daftar Mata Pelajaran & Tutor Pengampu --}}
        <div class="mb-10">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-ink-900">
                        Mata Pelajaran &amp; Tutor Pengampu
                    </h3>
                    <p class="text-xs text-muted-600 mt-0.5">
                        Daftar kompetensi mata pelajaran Kurikulum Merdeka yang dipelajari pada rombel ini.
                    </p>
                </div>
                <span class="text-xs font-bold font-mono px-3 py-1 bg-surface-muted text-muted-600 rounded-full border border-surface-border">
                    {{ $daftarMataPelajaran->count() }} Mapel Aktif
                </span>
            </div>

            @if($daftarMataPelajaran->isEmpty())
                <div class="bg-white rounded-2xl border border-surface-border p-8 text-center text-xs text-muted-500 shadow-xs">
                    Mata pelajaran untuk rombel ini belum dikonfigurasi dalam sistem akademik.
                </div>
            @else
                {{-- Desktop Table --}}
                <div class="hidden md:block bg-white rounded-3xl border border-surface-border shadow-xs overflow-hidden mb-8">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-surface-border bg-surface-muted/50 text-[10px] font-bold text-muted-400 uppercase tracking-wider">
                                <th class="py-4 px-6">Kode</th>
                                <th class="py-4 px-6">Nama Mata Pelajaran</th>
                                <th class="py-4 px-6">KKM</th>
                                <th class="py-4 px-6">Tutor Pengampu</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border text-xs">
                            @foreach($daftarMataPelajaran as $mapel)
                                <tr class="hover:bg-surface-muted/30 transition-colors">
                                    <td class="py-4 px-6 font-mono font-bold text-ink-900">
                                        {{ $mapel->kode_mapel }}
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-ink-900 text-sm">
                                        {{ $mapel->nama_mapel }}
                                    </td>
                                    <td class="py-4 px-6 font-mono font-bold text-emerald-700">
                                        {{ $mapel->kkm }}
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($mapel->nama_tutor)
                                            <div class="flex items-center gap-2">
                                                <div class="w-7 h-7 rounded-full bg-navy-50 text-navy-950 font-bold flex items-center justify-center text-[11px]">
                                                    {{ mb_substr($mapel->nama_tutor, 0, 1, 'UTF-8') }}
                                                </div>
                                                <div>
                                                    <span class="font-bold text-ink-900 block leading-tight">{{ $mapel->nama_tutor }}</span>
                                                    @if($mapel->email_tutor)
                                                        <span class="text-[10px] text-muted-500 block leading-tight">{{ $mapel->email_tutor }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-[11px] text-muted-400 italic">Belum ditentukan</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.index', ['mapel_id' => $mapel->mapel_id]) }}" varian="secondary" ukuran="sm" ikon="book">
                                            Bahan Ajar
                                        </x-komponen.ui.tombol>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="block md:hidden flex flex-col gap-3 mb-8">
                    @foreach($daftarMataPelajaran as $mapel)
                        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded-full bg-surface-muted text-muted-600 border border-surface-border">
                                    {{ $mapel->kode_mapel }}
                                </span>
                                <span class="text-[10px] font-bold font-mono text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                    KKM: {{ $mapel->kkm }}
                                </span>
                            </div>
                            <h4 class="text-sm font-bold text-ink-900 mb-2">
                                {{ $mapel->nama_mapel }}
                            </h4>
                            <div class="text-xs text-muted-600 mb-3 bg-surface-muted/50 p-2.5 rounded-xl">
                                <span class="text-muted-400 text-[10px] uppercase font-bold block mb-0.5">Tutor Pengampu:</span>
                                <span class="font-semibold text-ink-900 block">{{ $mapel->nama_tutor ?: 'Belum ditentukan' }}</span>
                            </div>
                            <x-komponen.ui.tombol tautan="{{ route('murid.bahan_ajar.index', ['mapel_id' => $mapel->mapel_id]) }}" varian="secondary" ukuran="md" ikon="book" kelas="w-full justify-center min-h-[44px]">
                                Buka Modul Mapel
                            </x-komponen.ui.tombol>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Bagian 2: Rekan Murid Sekelas --}}
        @if($temanSekelas->isNotEmpty())
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-ink-900">
                            Rekan Murid Sekelas
                        </h3>
                        <p class="text-xs text-muted-600 mt-0.5">
                            Teman belajar dalam satu kelompok rombel kesetaraan {{ $rombel->nama_rombel }}.
                        </p>
                    </div>
                    <span class="text-xs font-bold font-mono px-3 py-1 bg-surface-muted text-muted-600 rounded-full border border-surface-border">
                        {{ $temanSekelas->count() }} Murid
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                    @foreach($temanSekelas as $teman)
                        @php
                            $statusTeman = strtolower((string) ($teman->status_murid ?? 'aktif'));
                            $badgeStatusTeman = match ($statusTeman) {
                                'aktif' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'lulus' => 'bg-sky-50 text-sky-700 border-sky-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($teman->pasfoto_url)
                                    <img src="{{ asset('storage/' . $teman->pasfoto_url) }}" alt="{{ $teman->nama_lengkap }}" class="w-10 h-10 rounded-full object-cover border border-surface-border flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-navy-50 text-navy-950 font-bold flex items-center justify-center text-xs flex-shrink-0">
                                        {{ mb_substr($teman->nama_lengkap, 0, 1, 'UTF-8') }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="text-xs font-bold text-ink-900 block leading-tight truncate">
                                        {{ $teman->nama_lengkap }}
                                        @if($murid && $teman->id === $murid->id)
                                            <span class="text-[10px] text-indigo-700 font-bold ml-1">(Saya)</span>
                                        @endif
                                    </span>
                                    <span class="text-[10px] text-muted-500 font-mono block mt-0.5 leading-tight">
                                        {{ $teman->nomor_register }}
                                    </span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 {{ $badgeStatusTeman }}">
                                {{ ucfirst($statusTeman) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
@endsection
