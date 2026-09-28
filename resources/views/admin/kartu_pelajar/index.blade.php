@extends('layouts.admin')

@section('judul_halaman', 'Kartu Pelajar Digital')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Kartu Pelajar</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Kartu Pelajar Digital
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Penerbitan kartu identitas resmi peserta didik PKBM Pintar Berbakat.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.kartu_pelajar.cetak_massal') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-ink-900 hover:bg-ink-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" /> Cetak Massal
            </a>
            @if($siswaTanpaKartu->count() > 0)
            <form method="POST" action="{{ route('admin.kartu_pelajar.terbitkan_massal') }}" class="inline"
                  onsubmit="return confirm('Terbitkan kartu untuk semua {{ $siswaTanpaKartu->count() }} siswa yang belum memiliki kartu?')">
                @csrf
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-status-success-bg hover:bg-emerald-200 text-status-success border border-status-success-border rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                    + Terbitkan Semua ({{ $siswaTanpaKartu->count() }})
                </button>
            </form>
            @endif
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Form Penerbitan --}}
    @if($siswaTanpaKartu->count() > 0)
        <div class="bg-white rounded-lg border border-surface-border p-6 mb-8">
            <h3 class="font-bold text-ink-900 text-base mb-3">Terbitkan Kartu Pelajar Baru</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($siswaTanpaKartu as $s)
                    <form method="POST" action="{{ route('admin.kartu_pelajar.terbitkan', $s->id) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 bg-status-success-bg hover:bg-emerald-200 text-status-success border border-status-success-border rounded-lg text-xs font-semibold transition-all duration-200">
                            + Terbitkan untuk {{ $s->nama_lengkap }} ({{ $s->nomor_register }})
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter & Pencarian Kartu Pelajar --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.kartu_pelajar.index'),
        'nilaiCari' => $cari,
        'labelCari' => 'Cari nama, nomor register, atau nomor kartu...',
        'totalHasil' => $kartu->total(),
        'filterAktif' => !empty($cari),
    ])

    {{-- Tabel & Kartu Mobile Kartu Pelajar --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs">
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Nomor Kartu</th>
                        <th class="px-6 py-3.5">Nama Peserta Didik</th>
                        <th class="px-6 py-3.5">Program Pendidikan</th>
                        <th class="px-6 py-3.5">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($kartu as $k)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-ink-900 text-xs">{{ $k->nomor_kartu }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($k->pesertaDidik && $k->pesertaDidik->pasfoto_url)
                                        <img src="{{ asset('storage/' . $k->pesertaDidik->pasfoto_url) }}" alt="Pasfoto" class="w-8 h-8 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                                    @else
                                        <div class="w-8 h-8 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-slate-400">
                                            👤
                                        </div>
                                    @endif
                                    <div>
                                        <span class="font-semibold text-ink-900 block">{{ $k->pesertaDidik->nama_lengkap ?? '-' }}</span>
                                        <span class="text-[11px] text-muted-400 font-mono">{{ $k->pesertaDidik->nomor_register ?? '' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-ink-900">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-status-info-bg text-status-info border border-sky-200">
                                    {{ $k->pesertaDidik->program_pendidikan ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-muted-600">{{ $k->tanggal_terbit->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $k->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-muted-400 font-medium">Tidak ada kartu pelajar digital yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($kartu as $k)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($k->pesertaDidik && $k->pesertaDidik->pasfoto_url)
                                <img src="{{ asset('storage/' . $k->pesertaDidik->pasfoto_url) }}" alt="Pasfoto" class="w-10 h-10 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                            @else
                                <div class="w-10 h-10 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-slate-400">
                                    👤
                                </div>
                            @endif
                            <div>
                                <h3 class="text-sm font-semibold text-ink-900 leading-tight">
                                    {{ $k->pesertaDidik->nama_lengkap ?? '-' }}
                                </h3>
                                <p class="text-[11px] font-mono font-medium text-muted-600 mt-0.5">
                                    {{ $k->nomor_kartu }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ $k->status }}
                            </span>
                        </div>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-lg border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Program</span>
                            <span class="text-ink-900 font-medium">{{ $k->pesertaDidik->program_pendidikan ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Tanggal Terbit</span>
                            <span class="font-mono text-ink-900 font-medium">{{ $k->tanggal_terbit->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400 font-medium text-xs">
                    Tidak ada kartu pelajar digital yang cocok.
                </div>
            @endforelse
        </div>

        @if($kartu->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $kartu->links() }}
            </div>
        @endif
    </div>
@endsection
