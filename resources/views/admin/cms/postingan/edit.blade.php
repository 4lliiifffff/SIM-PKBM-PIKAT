@extends('layouts.admin')

@section('judul_halaman', 'Edit Berita — ' . $postingan->judul)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.cms.postingan.index') }}" class="hover:text-ink-900 transition-colors">CMS Berita</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Edit Berita</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Edit Berita / Pengumuman
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Perbarui postingan {{ $postingan->judul }}.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.cms.postingan.index') }}"
               class="btn btn-kaca btn-md">
                ← Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-surface-border p-6">
        <form method="POST" action="{{ route('admin.cms.postingan.update', $postingan->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-5">
                <label class="label-form">Judul Berita / Pengumuman</label>
                <input type="text" name="judul" value="{{ $postingan->judul }}" class="input-form" required>
            </div>

            <div class="mb-5">
                <label class="label-form">Kategori</label>
                <select name="kategori" class="input-form" required>
                    <option value="berita" {{ $postingan->kategori === 'berita' ? 'selected' : '' }}>Berita</option>
                    <option value="pengumuman" {{ $postingan->kategori === 'pengumuman' ? 'selected' : '' }}>Pengumuman PMB</option>
                    <option value="artikel" {{ $postingan->kategori === 'artikel' ? 'selected' : '' }}>Artikel Edukasi</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="label-form">Isi Konten Berita</label>
                <textarea name="konten" rows="8" class="input-form resize-y" required>{{ $postingan->konten }}</textarea>
            </div>

            <div class="mb-6">
                <label class="label-form">Gambar Sampul (Kosongkan jika tidak diubah)</label>
                <input type="file" name="gambar" class="w-full text-xs text-muted-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-surface-border file:bg-surface-base file:text-ink-900 file:text-xs file:font-semibold hover:file:bg-surface-muted file:cursor-pointer" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primer btn-md">
                Simpan Perubahan Berita
            </button>
        </form>
    </div>
@endsection
