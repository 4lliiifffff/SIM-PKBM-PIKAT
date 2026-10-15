@extends('layouts.admin')

@section('judul_halaman', 'CMS Program Pendidikan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">CMS Program</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Kelola Program Pendidikan (CMS)
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Atur program Paket A, B, C, dan Kursus Vokasi yang tampil pada landing page.
            </p>
        </div>
        <div>
            <x-komponen.ui.tombol tautan="{{ route('beranda') }}" target="_blank" varian="secondary" ukuran="sm" ikon="external-link" posisiIkon="kanan" kelas="w-full sm:w-auto">
                Lihat Website
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Form Tambah Program Baru --}}
    <div class="bg-white rounded-lg border border-surface-border p-5 sm:p-6 mb-8">
        <h3 class="font-bold text-ink-900 text-sm sm:text-base mb-4">Tambah Program Pendidikan Baru</h3>
        <form method="POST" action="{{ route('admin.cms.program.simpan') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="label-form">Judul Program</label>
                    <input type="text" name="judul" class="input-form" placeholder="Contoh: Paket A (Setara SD)" required>
                </div>
                <div class="md:col-span-2">
                    <label class="label-form">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi_singkat" class="input-form" placeholder="Ringkasan singkat program..." required>
                </div>
            </div>
            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto">
                Simpan Program Baru
            </x-komponen.ui.tombol>
        </form>
    </div>

    {{-- Pencarian Program --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.cms.program.index'),
        'nilaiCari' => $cari,
        'labelCari' => 'Cari judul atau deskripsi program...',
        'totalHasil' => count($program),
        'filterAktif' => !empty($cari),
    ])

    {{-- Tabel Program --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden">
        {{-- TAMPILAN DESKTOP (TABEL) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Judul Program</th>
                        <th class="px-6 py-3.5">Deskripsi Singkat</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($program as $prog)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4 font-bold text-ink-900">{{ $prog->judul }}</td>
                            <td class="px-6 py-4 text-xs text-muted-600 max-w-md">{{ $prog->deskripsi_singkat }}</td>
                            <td class="px-6 py-4">
                                <span class="lencana lencana-emerald">Aktif</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('admin.cms.program.hapus', $prog->id) }}" class="inline" onsubmit="return confirm('Hapus program ini?')">
                                    @csrf @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" hanyaIkon title="Hapus Program" />
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada program pendidikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- TAMPILAN MOBILE (CARD VIEW) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($program as $prog)
                <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="font-bold text-sm text-ink-900">{{ $prog->judul }}</h4>
                        <span class="lencana lencana-emerald text-[10px] shrink-0">Aktif</span>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed">{{ $prog->deskripsi_singkat }}</p>

                    <div class="flex items-center justify-end pt-1">
                        <form method="POST" action="{{ route('admin.cms.program.hapus', $prog->id) }}" class="w-full sm:w-auto" onsubmit="return confirm('Hapus program ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                <span>Hapus Program</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-muted-400 text-xs font-medium">Belum ada program pendidikan.</div>
            @endforelse
        </div>
    </div>
@endsection
