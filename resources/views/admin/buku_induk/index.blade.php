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
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.buku_induk.buat') }}"
               class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Siswa Baru</span>
            </a>
            <a href="{{ route('beranda') }}" target="_blank"
               class="btn-secondary">
                <span>Lihat Website</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    @php
        $opsiProgram = [];
        foreach($programList as $prog) {
            $opsiProgram[$prog->judul] = $prog->judul;
        }
    @endphp

    @include('komponen.search-filter', [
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

    {{-- Tabel Buku Induk --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">No. Register Abadi</th>
                        <th class="px-6 py-3.5">NISN / NIK</th>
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
                            <td class="px-6 py-4 font-mono text-xs text-muted-600">{{ $s->nisn ?? $s->nik ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($s->pasfoto_url)
                                        <img src="{{ asset('storage/' . $s->pasfoto_url) }}" alt="Pasfoto" class="w-8 h-8 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                                    @else
                                        <div class="w-8 h-8 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-muted-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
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
                                        <span class="inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> Dikunci & Sah</span>
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border">
                                        <span class="inline-flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Draft</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end items-center gap-2">
                                <a href="{{ route('admin.buku_induk.tampil', $s->id) }}"
                                   class="btn-action-detail">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Detail</span>
                                </a>
                                <a href="{{ route('admin.buku_induk.edit', $s->id) }}"
                                   class="btn-action-edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Edit</span>
                                </a>
                                <form method="POST" action="{{ route('admin.buku_induk.hapus', $s->id) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini secara permanen dari Buku Induk?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-action-delete">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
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
        @if($pesertaDidik->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $pesertaDidik->links() }}
            </div>
        @endif
    </div>
@endsection
