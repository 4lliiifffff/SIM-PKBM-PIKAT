@extends('layouts.admin')

@section('judul_halaman', 'Buat Berita Baru')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.cms.postingan.index') }}" class="hover:text-ink-900 transition-colors">CMS Berita</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Buat Baru</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Tulis Berita / Pengumuman Baru
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Tulis artikel atau berita kegiatan kesetaraan PKBM Pintar Berbakat.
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
        <form method="POST" action="{{ route('admin.cms.postingan.simpan') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-5">
                <label class="label-form">Judul Berita / Pengumuman</label>
                <input type="text" name="judul" class="input-form" placeholder="Judul postingan..." required>
            </div>

            <div class="mb-5">
                <label class="label-form">Kategori</label>
                <select name="kategori" class="input-form" required>
                    <option value="berita">Berita</option>
                    <option value="pengumuman">Pengumuman PMB</option>
                    <option value="artikel">Artikel Edukasi</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="label-form">Isi Konten Berita</label>
                <textarea name="konten" rows="8" class="input-form resize-y" placeholder="Tulis isi berita di sini..." required></textarea>
            </div>

            <div class="mb-6">
                <label class="label-form">Gambar Sampul (WebP auto-optimized)</label>
                <input type="file" name="gambar" class="w-full text-xs text-muted-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-surface-border file:bg-surface-base file:text-ink-900 file:text-xs file:font-semibold hover:file:bg-surface-muted file:cursor-pointer" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primer btn-md">
                Terbitkan Berita Sekarang
            </button>
        </form>
    </div>
@endsection
