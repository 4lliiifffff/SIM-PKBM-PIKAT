@extends('layouts.admin')

@section('judul_halaman', 'CMS FAQ Pertanyaan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">CMS FAQ</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Kelola Pertanyaan FAQ Website
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola daftar pertanyaan umum dan jawaban resmi PKBM.
            </p>
        </div>
        <div>
            <x-komponen.ui.tombol tautan="{{ route('beranda') }}" target="_blank" varian="secondary" ukuran="sm" ikon="external-link" posisiIkon="kanan" kelas="w-full sm:w-auto">
                Lihat Website
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Form Tambah FAQ --}}
    <div class="bg-white rounded-lg border border-surface-border p-5 sm:p-6 mb-8">
        <h3 class="font-bold text-ink-900 text-sm sm:text-base mb-4">Tambah Pertanyaan FAQ Baru</h3>
        <form method="POST" action="{{ route('admin.cms.faq.simpan') }}">
            @csrf
            <div class="mb-4">
                <label class="label-form">Pertanyaan</label>
                <input type="text" name="pertanyaan" class="input-form" placeholder="Contoh: Apakah ijazah Paket C diakui masuk kuliah?" required>
            </div>
            <div class="mb-5">
                <label class="label-form">Jawaban</label>
                <textarea name="jawaban" rows="3" class="input-form resize-none" placeholder="Tulis jawaban lengkap..." required></textarea>
            </div>
            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto">
                Simpan FAQ Baru
            </x-komponen.ui.tombol>
        </form>
    </div>

    {{-- Pencarian FAQ --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.cms.faq.index'),
        'nilaiCari' => $cari,
        'labelCari' => 'Cari pertanyaan atau jawaban FAQ...',
        'totalHasil' => count($faq),
        'filterAktif' => !empty($cari),
    ])

    {{-- Daftar FAQ --}}
    <div class="bg-white rounded-lg border border-surface-border p-5 sm:p-6">
        <div class="space-y-4">
            @forelse($faq as $f)
                <div class="border-b border-surface-border pb-4 last:border-0 last:pb-0">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h4 class="font-bold text-ink-900 text-sm mb-1">{{ $f->pertanyaan }}</h4>
                            <p class="text-xs text-muted-600 leading-relaxed">{{ $f->jawaban }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.cms.faq.hapus', $f->id) }}" onsubmit="return confirm('Hapus FAQ ini?')">
                            @csrf @method('DELETE')
                            <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" hanyaIkon title="Hapus FAQ" />
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted-400 py-8 text-xs font-medium">Belum ada pertanyaan FAQ ditambahkan.</p>
            @endforelse
        </div>
    </div>
@endsection
