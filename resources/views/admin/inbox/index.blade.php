@extends('layouts.admin')

@section('judul_halaman', 'Inbox Pesan Masuk')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Inbox Pesan</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Inbox Pesan Masuk
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola pesan, konsultasi, dan pertanyaan warga belajar.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Filter & Pencarian Inbox --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.inbox.index'),
        'nameCari' => 'q',
        'nilaiCari' => request('q'),
        'nilaiKategori' => request('status'),
        'nameKategori' => 'status',
        'labelCari' => 'Cari nama, nomor WA, isi pesan...',
        'opsiKategori' => [
            'belum_dibalas' => 'Belum Dibalas',
            'sudah_dibalas' => 'Sudah Dibalas',
            'diarsipkan' => 'Diarsipkan',
        ],
        'labelKategori' => 'Semua Status',
        'totalHasil' => $pesanMasuk->total(),
        'filterAktif' => (request('q') !== null && request('q') !== '') || (request('status') !== null && request('status') !== ''),
    ])

    {{-- Tabel & Kartu Mobile Inbox --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs">
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Pengirim</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Isi Pesan / Tujuan</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($pesanMasuk as $p)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-ink-900">{{ $p->nama_pengirim }}</div>
                                <div class="text-xs font-mono text-muted-600">{{ $p->nomor_wa }}</div>
                                @if($p->daerah_asal)
                                    <div class="text-xs text-muted-600 flex items-center gap-1 mt-0.5"><x-komponen.ikon nama="location" kelas="w-3.5 h-3.5 inline-block text-muted-500" /> <span>{{ $p->daerah_asal }}</span></div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info">{{ $p->label_kategori }}</span>
                            </td>
                            <td class="px-6 py-4 max-w-xs text-xs text-muted-600">
                                @if($p->tujuan_program)
                                    <div class="text-xs font-bold text-status-info mb-0.5">Program: {{ $p->tujuan_program }}</div>
                                @endif
                                <div class="text-xs text-muted-600 line-clamp-2">{{ $p->isi_pesan ?? 'Tanpa pesan teks' }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-muted-400">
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
                                       class="px-3 py-1.5 bg-surface-muted hover:bg-surface-border border border-surface-border text-muted-600 hover:text-ink-900 rounded-lg text-xs font-semibold transition-all duration-200">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.inbox.balas_wa', $p->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-status-success-bg hover:bg-emerald-200 text-status-success border border-status-success-border rounded-lg text-xs font-semibold transition-all duration-200">
                                        Balas WA ↗
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Tidak ada pesan masuk yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($pesanMasuk as $p)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-ink-900 leading-tight">
                                {{ $p->nama_pengirim }}
                            </h3>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info">
                                    {{ $p->label_kategori }}
                                </span>
                                <span class="text-[11px] font-mono text-muted-500">
                                    {{ $p->created_at->translatedFormat('d M, H:i') }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <span class="{{ $p->kelas_lencana }} text-[10px] font-bold uppercase tracking-wider">
                                {{ $p->label_status }}
                            </span>
                        </div>
                    </div>

                    {{-- Isi Pesan --}}
                    <div class="bg-surface-base p-3 rounded-lg border border-surface-border text-xs text-muted-700">
                        @if($p->tujuan_program)
                            <div class="text-[11px] font-bold text-status-info mb-1">
                                Minat Program: {{ $p->tujuan_program }}
                            </div>
                        @endif
                        <p class="line-clamp-3 text-ink-800 leading-relaxed">
                            {{ $p->isi_pesan ?? 'Tanpa pesan teks' }}
                        </p>
                        @if($p->daerah_asal)
                            <div class="text-[11px] text-muted-500 flex items-center gap-1 mt-2 pt-2 border-t border-surface-border">
                                <x-komponen.ikon nama="location" kelas="w-3.5 h-3.5 text-muted-400" />
                                <span>{{ $p->daerah_asal }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Aksi Mobile: Tombol 44px --}}
                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('admin.inbox.tampil', $p->id) }}"
                           class="flex-1 min-h-[44px] flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-ink-800 bg-surface-muted hover:bg-surface-border rounded-lg border border-surface-border transition-colors">
                            <x-komponen.ikon nama="eye" kelas="w-4 h-4" />
                            <span>Detail</span>
                        </a>
                        <a href="{{ route('admin.inbox.balas_wa', $p->id) }}" target="_blank"
                           class="flex-1 min-h-[44px] flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-status-success bg-status-success-bg hover:bg-emerald-100 rounded-lg border border-status-success-border transition-colors">
                            <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                            <span>Balas WA</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400 font-medium text-xs">
                    Tidak ada pesan masuk yang sesuai dengan filter.
                </div>
            @endforelse
        </div>

        @if($pesanMasuk->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $pesanMasuk->links() }}
            </div>
        @endif
    </div>
@endsection
