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
                Penerbitan dan pengelolaan kartu identitas resmi murid PKBM Pintar Berbakat format standar ID-1.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 w-full sm:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.kartu_pelajar.cetak_massal') }}" target="_blank" varian="primary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Cetak Massal Duplex A4
            </x-komponen.ui.tombol>
            @if($muridTanpaKartu->count() > 0)
            <form method="POST" action="{{ route('admin.kartu_pelajar.terbitkan_massal') }}" class="w-full sm:w-auto"
                  onsubmit="return confirm('Terbitkan kartu untuk semua {{ $muridTanpaKartu->count() }} murid yang belum memiliki kartu?')">
                @csrf
                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terbitkan Semua ({{ $muridTanpaKartu->count() }})
                </x-komponen.ui.tombol>
            </form>
            @endif
        </div>
    </div>

    {{-- Form Penerbitan Murid yang Belum Punya Kartu --}}
    @if($muridTanpaKartu->count() > 0)
        <div class="bg-white rounded-lg border border-surface-border p-5 sm:p-6 mb-8 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-ink-900 text-sm sm:text-base">
                    Murid Belum Memiliki Kartu ({{ $muridTanpaKartu->count() }})
                </h3>
                <span class="text-xs text-muted-500 font-medium">Klik nama murid untuk menerbitkan</span>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach($muridTanpaKartu as $s)
                    <form method="POST" action="{{ route('admin.kartu_pelajar.terbitkan', $s->id) }}" class="inline">
                        @csrf
                        <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="xs" ikon="plus">
                            {{ $s->nama_lengkap }} (NIS: {{ $s->nomor_induk ?? '-' }})
                        </x-komponen.ui.tombol>
                    </form>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filter & Pencarian Kartu Pelajar --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.kartu_pelajar.index'),
        'nilaiCari' => $cari,
        'labelCari' => 'Cari nama, NIS, NISN, no register, atau nomor kartu',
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
                        <th class="px-5 py-3.5">Nomor Kartu</th>
                        <th class="px-5 py-3.5">Nama Murid</th>
                        <th class="px-5 py-3.5">NIS / NISN</th>
                        <th class="px-5 py-3.5">Program</th>
                        <th class="px-5 py-3.5">Tanggal Terbit</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($kartu as $k)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-5 py-4 font-mono font-bold text-navy-800 text-xs">
                                {{ $k->nomor_kartu }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($k->murid && $k->murid->pasfoto_url)
                                        <img src="{{ asset('storage/' . $k->murid->pasfoto_url) }}" alt="Pasfoto" class="w-8 h-8 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                                    @else
                                        <div class="w-8 h-8 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-slate-400">
                                            <x-komponen.ikon nama="user" kelas="w-4 h-4" />
                                        </div>
                                    @endif
                                    <div>
                                        <span class="font-bold text-ink-900 block text-xs">{{ $k->murid->nama_lengkap ?? '-' }}</span>
                                        <span class="text-[11px] text-muted-500 font-mono">Reg: {{ $k->murid->nomor_register ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs font-mono">
                                <div class="text-ink-900 font-bold">
                                    NIS: {{ $k->murid->nomor_induk ?? '-' }}
                                </div>
                                <div class="text-[11px] text-muted-500">
                                    NISN: {{ $k->murid->nisn ?? '-' }}
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs font-medium text-ink-900">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-navy-50 text-navy-800 border border-navy-200">
                                    {{ $k->murid->program_pendidikan ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs font-medium text-muted-600">
                                {{ $k->tanggal_terbit->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $k->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <x-komponen.ui.tombol 
                                    tipe="button" 
                                    varian="secondary" 
                                    ukuran="xs" 
                                    ikon="eye" 
                                    onclick="document.getElementById('modal-kartu-{{ $k->id }}').classList.remove('hidden')">
                                    Lihat Kartu
                                </x-komponen.ui.tombol>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-muted-400 font-medium">
                                Tidak ada kartu pelajar digital yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked Sesuai Standar Proyek) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($kartu as $k)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu Mobile --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($k->murid && $k->murid->pasfoto_url)
                                <img src="{{ asset('storage/' . $k->murid->pasfoto_url) }}" alt="Pasfoto" class="w-10 h-10 object-cover rounded-full border border-surface-border flex-shrink-0 shadow-3xs">
                            @else
                                <div class="w-10 h-10 rounded-full border border-surface-border bg-surface-muted flex items-center justify-center text-xs flex-shrink-0 text-slate-400">
                                    <x-komponen.ikon nama="user" kelas="w-5 h-5" />
                                </div>
                            @endif
                            <div>
                                <h3 class="text-sm font-bold text-ink-900 leading-tight">
                                    {{ $k->murid->nama_lengkap ?? '-' }}
                                </h3>
                                <p class="text-[11px] font-mono font-bold text-navy-800 mt-0.5">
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

                    {{-- Info Grid Mobile --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-lg border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">NIS / NISN</span>
                            <span class="font-mono text-ink-900 font-bold block">{{ $k->murid->nomor_induk ?? '-' }}</span>
                            <span class="font-mono text-[11px] text-muted-500 block">{{ $k->murid->nisn ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Program & Terbit</span>
                            <span class="text-navy-800 font-bold block">{{ $k->murid->program_pendidikan ?? '-' }}</span>
                            <span class="font-mono text-[11px] text-muted-500 block">{{ $k->tanggal_terbit->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    {{-- Tombol Aksi Mobile --}}
                    <div>
                        <x-komponen.ui.tombol 
                            tipe="button" 
                            varian="secondary" 
                            ukuran="sm" 
                            ikon="eye" 
                            kelas="w-full justify-center min-h-[44px]"
                            onclick="document.getElementById('modal-kartu-{{ $k->id }}').classList.remove('hidden')">
                            Lihat Kartu Pelajar (3D Flip)
                        </x-komponen.ui.tombol>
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

    {{-- Modal Pratinjau Kartu Pelajar (Satu per baris kartu dengan 3D Flip yang sama dengan Murid) --}}
    @foreach($kartu as $k)
        <div id="modal-kartu-{{ $k->id }}" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 hidden">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden border border-surface-border flex flex-col max-h-[90vh]">
                {{-- Header Modal --}}
                <div class="px-5 py-4 border-b border-surface-border flex items-center justify-between bg-surface-base">
                    <div>
                        <h3 class="text-base font-bold text-ink-900 leading-tight">
                            Pratinjau Kartu Pelajar Digital
                        </h3>
                        <p class="text-xs text-muted-500 mt-0.5">
                            {{ $k->murid->nama_lengkap ?? '-' }} ({{ $k->nomor_kartu }})
                        </p>
                    </div>
                    <button type="button" 
                            class="p-2 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition-colors"
                            onclick="document.getElementById('modal-kartu-{{ $k->id }}').classList.add('hidden')">
                        <x-komponen.ikon nama="x" kelas="w-5 h-5" />
                    </button>
                </div>

                {{-- Konten Modal: Kartu 3D Flip Identik --}}
                <div class="p-4 sm:p-6 overflow-y-auto flex flex-col items-center justify-center bg-slate-50">
                    <p class="text-xs text-muted-600 mb-4 text-center">
                        Ketuk kartu di bawah untuk membalik sisi kartu (Tampak Depan & Belakang).
                    </p>

                    <div class="w-full flex justify-center">
                        <x-komponen.kartu-pelajar-id1 :kartu="$k" :murid="$k->murid" mode="flip" idWrapper="admin-modal-card-{{ $k->id }}" />
                    </div>

                    <div class="mt-4 flex items-center gap-2">
                        <x-komponen.ui.tombol 
                            tipe="button" 
                            varian="secondary" 
                            ukuran="sm" 
                            ikon="refresh"
                            onclick="document.getElementById('admin-modal-card-{{ $k->id }}-rotator').classList.toggle('flipped')">
                            Putar Sisi Kartu
                        </x-komponen.ui.tombol>
                    </div>
                </div>

                {{-- Footer Modal --}}
                <div class="px-5 py-3 border-t border-surface-border bg-white flex justify-end">
                    <x-komponen.ui.tombol 
                        tipe="button" 
                        varian="secondary" 
                        ukuran="sm" 
                        onclick="document.getElementById('modal-kartu-{{ $k->id }}').classList.add('hidden')">
                        Tutup
                    </x-komponen.ui.tombol>
                </div>
            </div>
        </div>
    @endforeach
@endsection
