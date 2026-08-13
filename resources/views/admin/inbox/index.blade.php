@extends('layouts.admin')

@section('judul_halaman', 'Inbox Pesan Masuk')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Inbox Pesan</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Inbox Pesan Masuk
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Kelola pesan, konsultasi, dan pertanyaan warga belajar.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Filter & Search Header --}}
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.inbox.index') }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all border {{ !request('status') ? 'bg-[#F1F1F0] border-[#D5D5D5] text-[#111111]' : 'bg-transparent border-[#EAEAEA] text-[#787774] hover:bg-[#F5F5F4] hover:text-[#111111]' }}">
                Semua ({{ $jumlahStat['semua'] }})
            </a>
            <a href="{{ route('admin.inbox.index', ['status' => 'belum_dibalas']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all border {{ request('status') === 'belum_dibalas' ? 'bg-[#F1F1F0] border-[#D5D5D5] text-[#111111]' : 'bg-transparent border-[#EAEAEA] text-[#787774] hover:bg-[#F5F5F4] hover:text-[#111111]' }}">
                Belum Dibalas ({{ $jumlahStat['belum_dibalas'] }})
            </a>
            <a href="{{ route('admin.inbox.index', ['status' => 'sudah_dibalas']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all border {{ request('status') === 'sudah_dibalas' ? 'bg-[#F1F1F0] border-[#D5D5D5] text-[#111111]' : 'bg-transparent border-[#EAEAEA] text-[#787774] hover:bg-[#F5F5F4] hover:text-[#111111]' }}">
                Sudah Dibalas ({{ $jumlahStat['sudah_dibalas'] }})
            </a>
            <a href="{{ route('admin.inbox.index', ['status' => 'diarsipkan']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all border {{ request('status') === 'diarsipkan' ? 'bg-[#F1F1F0] border-[#D5D5D5] text-[#111111]' : 'bg-transparent border-[#EAEAEA] text-[#787774] hover:bg-[#F5F5F4] hover:text-[#111111]' }}">
                Diarsipkan ({{ $jumlahStat['diarsipkan'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.inbox.index') }}" class="flex items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pesan/nama/no WA..."
                   class="px-3 py-1.5 text-xs border border-[#EAEAEA] rounded-lg bg-white text-[#111111] focus:outline-none focus:border-[#111111] focus:ring-1 focus:ring-[#111111] w-full sm:w-64 placeholder-[#A09F9C]">
            <button type="submit" class="px-4 py-1.5 bg-[#111111] hover:bg-[#333333] text-white rounded-lg text-xs font-semibold transition-colors">
                Cari
            </button>
        </form>
    </div>

    {{-- Tabel Pesan Masuk --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Pengirim</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Isi Pesan / Tujuan</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($pesanMasuk as $p)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-[#111111]">{{ $p->nama_pengirim }}</div>
                                <div class="text-xs font-mono text-[#787774]">{{ $p->nomor_wa }}</div>
                                @if($p->daerah_asal)
                                    <div class="text-xs text-[#787774]">📍 {{ $p->daerah_asal }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F]">{{ $p->label_kategori }}</span>
                            </td>
                            <td class="px-6 py-4 max-w-xs text-xs text-[#787774]">
                                @if($p->tujuan_program)
                                    <div class="text-xs font-bold text-[#1F6C9F] mb-0.5">Program: {{ $p->tujuan_program }}</div>
                                @endif
                                <div class="text-xs text-[#787774] line-clamp-2">{{ $p->isi_pesan ?? 'Tanpa pesan teks' }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-[#A09F9C]">
                                {{ $p->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="{{ $p->kelas_lencana }} text-[10px] font-bold uppercase tracking-wider">
                                    {{ $p->label_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.inbox.tampil', $p->id) }}"
                                       class="px-3 py-1.5 bg-[#F5F5F4] hover:bg-[#EAEAEA] border border-[#EAEAEA] text-[#787774] hover:text-[#111111] rounded-lg text-xs font-semibold transition-all duration-200">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.inbox.balas_wa', $p->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#EDF3EC] hover:bg-[#D5EAD5] text-[#346538] border border-[#A7F3D0] rounded-lg text-xs font-semibold transition-all duration-200">
                                        Balas WA ↗
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Tidak ada pesan masuk yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pesanMasuk->hasPages())
            <div class="px-6 py-4 border-t border-[#EAEAEA] bg-[#FBFBFA]">
                {{ $pesanMasuk->links() }}
            </div>
        @endif
    </div>
@endsection
