@extends('layouts.admin')

@section('judul_halaman', 'Kartu Pelajar Digital & Validator QR')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Kartu Pelajar</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Kartu Pelajar Digital & Validator QR
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Penerbitan kartu identitas digital dengan verifikasi QR Code abadi.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Form Penerbitan --}}
    @if($siswaTanpaKartu->count() > 0)
        <div class="bg-white rounded-lg border border-[#EAEAEA] p-6 mb-8">
            <h3 class="font-bold text-[#111111] text-base mb-3">Terbitkan Kartu Pelajar Baru</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($siswaTanpaKartu as $s)
                    <form method="POST" action="{{ route('admin.kartu_pelajar.terbitkan', $s->id) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 bg-[#EDF3EC] hover:bg-[#D5EAD5] text-[#346538] border border-[#A7F3D0] rounded-lg text-xs font-semibold transition-all duration-200">
                            + Terbitkan untuk {{ $s->nama_lengkap }} ({{ $s->nomor_register }})
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter & Pencarian Kartu Pelajar --}}
    @include('komponen.search-filter', [
        'actionUrl' => route('admin.kartu_pelajar.index'),
        'nilaiCari' => $cari,
        'labelCari' => 'Cari nama, nomor register, atau nomor kartu...',
        'totalHasil' => $kartu->total(),
        'filterAktif' => !empty($cari),
    ])

    {{-- Tabel Kartu Diterbitkan --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">Nomor Kartu</th>
                        <th class="px-6 py-3.5">Nama Peserta Didik</th>
                        <th class="px-6 py-3.5">Token QR Hash</th>
                        <th class="px-6 py-3.5">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 text-right">Validator QR</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($kartu as $k)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-[#111111] text-xs">{{ $k->nomor_kartu }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($k->pesertaDidik && $k->pesertaDidik->pasfoto_url)
                                        <img src="{{ asset('storage/' . $k->pesertaDidik->pasfoto_url) }}" alt="Pasfoto" class="w-8 h-8 object-cover rounded-full border border-[#EAEAEA] flex-shrink-0 shadow-3xs">
                                    @else
                                        <div class="w-8 h-8 rounded-full border border-[#EAEAEA] bg-[#F5F5F4] flex items-center justify-center text-xs flex-shrink-0 text-slate-400">
                                            👤
                                        </div>
                                    @endif
                                    <span class="font-semibold text-[#111111]">{{ $k->pesertaDidik->nama_lengkap ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-[#787774]">{{ substr($k->token_qr, 0, 16) }}...</td>
                            <td class="px-6 py-4 text-xs font-medium text-[#787774]">{{ $k->tanggal_terbit->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('verifikasi.kartu', $k->token_qr) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#F5F5F4] hover:bg-[#EAEAEA] border border-[#EAEAEA] text-[#787774] hover:text-[#111111] rounded-lg text-xs font-semibold transition-all duration-200">
                                    Uji Validator QR ↗
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Tidak ada kartu pelajar digital yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kartu->hasPages())
            <div class="px-6 py-4 border-t border-[#EAEAEA] bg-[#FBFBFA]">
                {{ $kartu->links() }}
            </div>
        @endif
    </div>
@endsection
