@extends('layouts.admin')

@section('judul_halaman', 'CMS Berita & Pengumuman')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">CMS Berita</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Kelola Berita & Pengumuman
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Manajemen artikel, berita kesetaraan, dan pengumuman lembaga.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.cms.postingan.buat') }}"
               class="btn btn-primer btn-md">
                + Buat Berita Baru
            </a>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.cms.postingan.index'),
        'nilaiCari' => $cari,
        'nilaiKategori' => $kategori,
        'nameKategori' => 'kategori',
        'labelCari' => 'Cari judul atau konten berita...',
        'opsiKategori' => [
            'berita' => 'Berita',
            'pengumuman' => 'Pengumuman',
            'artikel' => 'Artikel',
        ],
        'labelKategori' => 'Semua Kategori',
        'totalHasil' => $postingan->total(),
        'filterAktif' => !empty($cari) || !empty($kategori),
    ])

    {{-- Tabel Postingan --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Judul Postingan</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($postingan as $p)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4 font-bold text-ink-900">{{ $p->judul }}</td>
                            <td class="px-6 py-4">
                                @if($p->kategori === 'berita')
                                    <span class="lencana lencana-biru">{{ $p->label_kategori }}</span>
                                @elseif($p->kategori === 'pengumuman')
                                    <span class="lencana lencana-kuning">{{ $p->label_kategori }}</span>
                                @else
                                    <span class="lencana lencana-emerald">{{ $p->label_kategori }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="lencana lencana-emerald">Terbit</span>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-muted-600 font-mono">{{ $p->dipublikasikan_pada ? $p->dipublikasikan_pada->format('d/m/Y') : $p->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.cms.postingan.edit', $p->id) }}"
                                       class="px-2.5 py-1.5 bg-transparent hover:bg-surface-muted border border-surface-border text-muted-600 hover:text-ink-900 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.cms.postingan.hapus', $p->id) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-transparent hover:bg-status-crimson-bg border border-surface-border hover:border-rose-200 text-muted-600 hover:text-status-crimson rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all"
                                                onclick="return confirm('Hapus berita ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-muted-400 font-medium">Tidak ada postingan berita yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($postingan->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $postingan->links() }}
            </div>
        @endif
    </div>
@endsection
