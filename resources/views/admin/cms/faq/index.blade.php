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
            <a href="{{ route('beranda') }}" target="_blank"
               class="btn btn-kaca btn-md">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Form Tambah FAQ --}}
    <div class="bg-white rounded-lg border border-surface-border p-6 mb-8">
        <h3 class="font-bold text-ink-900 text-base mb-4">Tambah Pertanyaan FAQ Baru</h3>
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
            <button type="submit" class="btn btn-primer btn-md">
                + Simpan FAQ Baru
            </button>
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
    <div class="bg-white rounded-lg border border-surface-border p-6">
        <div class="space-y-4">
            @forelse($faq as $f)
                <div class="border-b border-surface-border pb-4 last:border-0 last:pb-0">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h4 class="font-bold text-ink-900 text-sm mb-1">{{ $f->pertanyaan }}</h4>
                            <p class="text-xs text-muted-600 leading-relaxed">{{ $f->jawaban }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.cms.faq.hapus', $f->id) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 bg-transparent hover:bg-status-crimson-bg border border-surface-border hover:border-rose-200 text-muted-600 hover:text-status-crimson rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all" onclick="return confirm('Hapus FAQ ini?')">
                                Hapus
                             </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted-400 py-8 text-xs font-medium">Belum ada pertanyaan FAQ ditambahkan.</p>
            @endforelse
        </div>
    </div>
@endsection
