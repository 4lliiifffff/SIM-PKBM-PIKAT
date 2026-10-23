@extends('layouts.admin')

@section('judul_halaman', 'Buku Induk Register Abadi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Buku Induk</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Buku Induk Register Abadi
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Arsip data abadi peserta didik, penguncian berkas sah, dan nilai hasil belajar (e-Raport).
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 w-full sm:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.buat') }}" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto">
                Tambah Siswa Baru
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('beranda') }}" target="_blank" varian="secondary" ukuran="sm" ikon="external-link" posisiIkon="kanan" kelas="w-full sm:w-auto">
                Lihat Website
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    @php
        $opsiProgram = [];
        foreach($programList as $prog) {
            $opsiProgram[$prog->judul] = $prog->judul;
        }
    @endphp

    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.buku_induk.index'),
        'nameCari' => 'q',
        'nilaiCari' => request('q'),
        'nilaiKategori' => request('program'),
        'nameKategori' => 'program',
        'labelCari' => 'Cari Nama, No. Register, atau NISN...',
        'opsiKategori' => $opsiProgram,
        'labelKategori' => 'Semua Program',
        'totalHasil' => $pesertaDidik->total(),
        'filterAktif' => (request('q') !== null && request('q') !== '') || (request('program') !== null && request('program') !== ''),
    ])

    {{-- Tabel & Kartu Mobile Buku Induk --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs">
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">No. Register Abadi</th>
                        <th class="px-6 py-3.5">Identitas (NIS / NIK / NISN)</th>
                        <th class="px-6 py-3.5">Nama Lengkap</th>
                        <th class="px-6 py-3.5">Program</th>
                        <th class="px-6 py-3.5">Status Penguncian</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($pesertaDidik as $s)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-ink-900 text-xs">
                                <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="hover:underline">
                                    {{ $s->nomor_register }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div class="font-mono text-ink-900 font-semibold flex items-center gap-1.5">
                                    <span class="text-[10px] font-sans uppercase font-bold text-muted-500">NIS:</span>
                                    <span>{{ $s->nomor_induk ?: '-' }}</span>
                                </div>
                                <div class="font-mono text-[11px] text-muted-600 mt-0.5 flex items-center gap-1.5">
                                    <span class="text-[10px] font-sans uppercase font-bold text-muted-400">NIK:</span>
                                    <span>{{ $s->nik ?: '-' }}</span>
                                </div>
                                <div class="mt-1">
                                    @if($s->nisn)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            NISN: {{ $s->nisn }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            Belum Ada NISN
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($s->pasfoto_url)
                                        <img src="{{ asset('storage/' . $s->pasfoto_url) }}" alt="Pasfoto" class="w-8 h-8 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                                    @else
                                        <div class="w-8 h-8 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-muted-400">
                                            <x-komponen.ikon nama="user" kelas="w-4 h-4" />
                                        </div>
                                    @endif
                                    <span class="font-semibold text-ink-900">{{ $s->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info">
                                    {{ $s->program_pendidikan }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($s->is_dikunci)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">
                                        <span class="inline-flex items-center gap-1"><x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" /> Dikunci & Sah</span>
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border">
                                        <span class="inline-flex items-center gap-1"><x-komponen.ikon nama="edit" kelas="w-3 h-3" /> Draft</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.cetak', $s->id) }}" target="_blank" varian="action-print" ukuran="xs" hanyaIkon title="Cetak Lembar Buku Induk" />
                                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $s->id) }}" varian="action-view" ukuran="xs" hanyaIkon title="Detail Siswa" />
                                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.edit', $s->id) }}" varian="action-edit" ukuran="xs" hanyaIkon title="Edit Data" />
                                    <form method="POST" action="{{ route('admin.buku_induk.hapus', $s->id) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini secara permanen dari Buku Induk?')"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" hanyaIkon title="Hapus Data" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada peserta didik terdaftar di Buku Induk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($pesertaDidik as $s)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu: Pasfoto, Nama, No. Register --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($s->pasfoto_url)
                                <img src="{{ asset('storage/' . $s->pasfoto_url) }}" alt="Pasfoto" class="w-10 h-10 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                            @else
                                <div class="w-10 h-10 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-muted-400">
                                    <x-komponen.ikon nama="user" kelas="w-5 h-5" />
                                </div>
                            @endif
                            <div>
                                <h3 class="text-sm font-semibold text-ink-900 leading-tight">
                                    <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="hover:underline">
                                        {{ $s->nama_lengkap }}
                                    </a>
                                </h3>
                                <p class="text-[11px] font-mono font-medium text-muted-600 mt-0.5">
                                    {{ $s->nomor_register }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @if($s->is_dikunci)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="lock" kelas="w-3 h-3" /> Sah
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border inline-flex items-center gap-1">
                                    <x-komponen.ikon nama="edit" kelas="w-2.5 h-2.5" /> Draft
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-lg border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">NIS Lokal PKBM</span>
                            <span class="font-mono text-ink-900 font-bold">{{ $s->nomor_induk ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Program Pendidikan</span>
                            <span class="text-ink-900 font-medium">{{ $s->program_pendidikan }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">NIK 16 Digit</span>
                            <span class="font-mono text-ink-900 font-medium">{{ $s->nik ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Status NISN</span>
                            @if($s->nisn)
                                <span class="font-mono font-bold text-emerald-700 text-[11px]">{{ $s->nisn }}</span>
                            @else
                                <span class="text-amber-700 font-semibold text-[10px]">Antrean Approval</span>
                            @endif
                        </div>
                    </div>

                    {{-- Aksi Mobile: Tombol Ramah Sentuh --}}
                    <div class="flex items-center gap-2 pt-1 border-t border-slate-100">
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.cetak', $s->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="printer">
                            Cetak
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $s->id) }}" varian="secondary" ukuran="sm" ikon="eye" kelas="flex-1">
                            Detail
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.edit', $s->id) }}" varian="secondary" ukuran="sm" ikon="edit" kelas="flex-1">
                            Edit
                        </x-komponen.ui.tombol>
                        <form method="POST" action="{{ route('admin.buku_induk.hapus', $s->id) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini secara permanen dari Buku Induk?')"
                              class="inline-block">
                            @csrf
                            @method('DELETE')
                            <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="sm" ikon="trash" hanyaIkon title="Hapus" />
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400 font-medium text-xs">
                    Belum ada peserta didik terdaftar di Buku Induk.
                </div>
            @endforelse
        </div>

        @if($pesertaDidik->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $pesertaDidik->links() }}
            </div>
        @endif
    </div>
@endsection
