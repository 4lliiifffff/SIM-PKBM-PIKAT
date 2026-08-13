@extends('layouts.admin')

@section('judul_halaman', 'CMS Berita & Pengumuman')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">CMS Berita</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Kelola Berita & Pengumuman
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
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
    @include('komponen.search-filter', [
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
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Judul Postingan</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($postingan as $p)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4 font-bold text-[#111111]">{{ $p->judul }}</td>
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
                            <td class="px-6 py-4 text-xs font-medium text-[#787774] font-mono">{{ $p->dipublikasikan_pada ? $p->dipublikasikan_pada->format('d/m/Y') : $p->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.cms.postingan.edit', $p->id) }}"
                                       class="px-2.5 py-1.5 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] text-[#787774] hover:text-[#111111] rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.cms.postingan.hapus', $p->id) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-transparent hover:bg-[#FDEBEC] border border-[#EAEAEA] hover:border-[#FCD2D4] text-[#787774] hover:text-[#9F2F2D] rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all"
                                                onclick="return confirm('Hapus berita ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Tidak ada postingan berita yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($postingan->hasPages())
            <div class="px-6 py-4 border-t border-[#EAEAEA] bg-[#FBFBFA]">
                {{ $postingan->links() }}
            </div>
        @endif
    </div>
@endsection
