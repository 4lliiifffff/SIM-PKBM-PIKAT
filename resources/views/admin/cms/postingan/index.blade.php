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
            <x-komponen.ui.tombol tautan="{{ route('admin.cms.postingan.buat') }}" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto">
                Buat Berita Baru
            </x-komponen.ui.tombol>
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
        {{-- TAMPILAN DESKTOP (TABEL) --}}
        <div class="hidden md:block overflow-x-auto">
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
                                <div class="inline-flex items-center gap-1.5">
                                    <x-komponen.ui.tombol tautan="{{ route('admin.cms.postingan.edit', $p->id) }}" varian="action-edit" ukuran="xs" hanyaIkon title="Edit Berita" />
                                    <form method="POST" action="{{ route('admin.cms.postingan.hapus', $p->id) }}" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf @method('DELETE')
                                        <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" hanyaIkon title="Hapus Berita" />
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

        {{-- TAMPILAN MOBILE (CARD VIEW) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($postingan as $p)
                <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-sm text-ink-900 leading-snug">{{ $p->judul }}</h4>
                            <div class="flex items-center gap-2 mt-1.5">
                                @if($p->kategori === 'berita')
                                    <span class="lencana lencana-biru text-[10px]">{{ $p->label_kategori }}</span>
                                @elseif($p->kategori === 'pengumuman')
                                    <span class="lencana lencana-kuning text-[10px]">{{ $p->label_kategori }}</span>
                                @else
                                    <span class="lencana lencana-emerald text-[10px]">{{ $p->label_kategori }}</span>
                                @endif
                                <span class="lencana lencana-emerald text-[10px]">Terbit</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase text-muted-400">Tanggal Terbit</span>
                        <span class="font-mono font-medium text-slate-700">{{ $p->dipublikasikan_pada ? $p->dipublikasikan_pada->format('d/m/Y') : $p->created_at->format('d/m/Y') }}</span>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('admin.cms.postingan.edit', $p->id) }}"
                           class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                            <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                            <span>Edit Artikel</span>
                        </a>
                        <form method="POST" action="{{ route('admin.cms.postingan.hapus', $p->id) }}" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-muted-400 text-xs font-medium">Tidak ada postingan berita yang cocok.</div>
            @endforelse
        </div>
        @if($postingan->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $postingan->links() }}
            </div>
        @endif
    </div>
@endsection
