@extends('layouts.admin')

@section('judul_halaman', 'Penerimaan Murid Baru (PMB)')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">PMB Online</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Penerimaan Murid Baru (PMB)
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola pendaftaran calon murid dan registrasi ke Buku Induk Murid Lengkap.
            </p>
        </div>
        <div class="w-full sm:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('beranda') }}" target="_blank" varian="secondary" ukuran="sm" ikon="external-link" posisiIkon="kanan" kelas="w-full sm:w-auto">
                Lihat Website
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Quick Stats (Bento Style) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6 mb-8">
        <div class="bg-white rounded-lg border border-surface-border p-5 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-ink-900 tracking-tight">{{ $jumlahStat['semua'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Total Pendaftar</div>
        </div>
        <div class="bg-white rounded-lg border border-surface-border p-5 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-status-warning tracking-tight">{{ $jumlahStat['baru'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Pendaftar Baru</div>
        </div>
        <div class="bg-white rounded-lg border border-surface-border p-5 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-status-info tracking-tight">{{ $jumlahStat['diproses'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Sedang Diproses</div>
        </div>
        <div class="bg-white rounded-lg border border-surface-border p-5 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-status-success tracking-tight">{{ $jumlahStat['diterima'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Resmi Diterima</div>
        </div>
        <div class="bg-white rounded-lg border border-surface-border p-5 transition-all duration-200 hover:border-surface-border-strong col-span-2 sm:col-span-1">
            <div class="text-3xl font-bold font-mono text-rose-600 tracking-tight">{{ $jumlahStat['ditolak'] ?? 0 }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Ditolak</div>
        </div>
    </div>

    {{-- Filter & Pencarian PMB --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.pmb.index'),
        'nameCari' => 'q',
        'nilaiCari' => request('q'),
        'nilaiKategori' => request('status'),
        'nameKategori' => 'status',
        'labelCari' => 'Cari Nama, NIK, NISN, No. Pendaftaran, atau WA...',
        'opsiKategori' => [
            'baru' => 'Baru',
            'diproses' => 'Sedang Diproses',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
        ],
        'labelKategori' => 'Semua Status',
        'totalHasil' => $pendaftarPmb->total(),
        'filterAktif' => request()->filled('q') || request()->filled('status'),
    ])

    {{-- Tabel & Kartu Mobile PMB --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden shadow-xs">
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">No. Pendaftaran</th>
                        <th class="px-6 py-3.5">Nama Pendaftar</th>
                        <th class="px-6 py-3.5">Program</th>
                        <th class="px-6 py-3.5">Nomor WA</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($pendaftarPmb as $p)
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-ink-900 text-xs">{{ $p->nomor_pendaftaran }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.pmb.tampil', $p->id) }}" class="font-semibold text-ink-900 hover:text-navy-800 hover:underline block">{{ $p->nama_lengkap }}</a>
                                @if($p->dokumen && $p->dokumen->count() > 0)
                                    <div class="flex flex-wrap gap-1.5 mt-1.5">
                                        @foreach($p->dokumen as $doc)
                                            <a href="{{ $doc->urlBuka() }}" target="_blank"
                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-navy-50 hover:text-navy-800 transition-colors"
                                               title="{{ $doc->nama_berkas }}">
                                                 {{ strtoupper(str_replace('_', ' ', $doc->jenis_dokumen)) }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-[10px] text-slate-400 italic block mt-0.5">Belum ada berkas</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info">{{ $p->tujuan_program }}</span>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-muted-600">{{ $p->nomor_wa }}</td>
                            <td class="px-6 py-4">
                                @if($p->status === 'diterima')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">Diterima</span>
                                @elseif($p->status === 'diproses')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info border border-blue-200">Diproses</span>
                                @elseif($p->status === 'ditolak')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border">Baru</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <x-komponen.ui.tombol tautan="{{ route('admin.pmb.tampil', $p->id) }}" varian="secondary" ukuran="xs" ikon="eye" label="Detail" />
                                    @if($p->status !== 'diterima')
                                        <form method="POST" action="{{ route('admin.pmb.terima', $p->id) }}" class="inline">
                                            @csrf
                                            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="xs" ikon="check" label="Terima" />
                                        </form>
                                    @elseif($p->murid)
                                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $p->murid->id) }}" varian="secondary" ukuran="xs" ikon="external-link" label="Buku Induk" />
                                    @else
                                        <span class="px-2 py-1 rounded text-[10px] font-semibold bg-slate-100 text-slate-500">Arsip Murid Tidak Ditemukan</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada pendaftaran PMB masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($pendaftarPmb as $p)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-ink-900 leading-tight">
                                {{ $p->nama_lengkap }}
                            </h3>
                            <p class="text-[11px] font-mono font-medium text-muted-600 mt-0.5">
                                {{ $p->nomor_pendaftaran }}
                            </p>
                        </div>
                        <div>
                            @if($p->status === 'diterima')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">Diterima</span>
                            @elseif($p->status === 'diproses')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-info-bg text-status-info border border-blue-200">Diproses</span>
                            @elseif($p->status === 'ditolak')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border">Baru</span>
                            @endif
                        </div>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-lg border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Program</span>
                            <span class="text-ink-900 font-medium">{{ $p->tujuan_program }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Nomor WhatsApp</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $p->nomor_wa) }}" target="_blank" class="font-mono text-status-info font-medium hover:underline flex items-center gap-1 mt-0.5">
                                <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5 text-emerald-600" />
                                <span>{{ $p->nomor_wa }}</span>
                            </a>
                        </div>
                    </div>

                    {{-- Lampiran Berkas Mobile --}}
                    @if($p->dokumen && $p->dokumen->count() > 0)
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block mb-1">Lampiran Berkas:</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($p->dokumen as $doc)
                                    <a href="{{ $doc->urlBuka() }}" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-navy-50 hover:text-navy-800 transition-colors">
                                         {{ strtoupper(str_replace('_', ' ', $doc->jenis_dokumen)) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Aksi Mobile: Tombol Ramah Sentuh --}}
                    <div class="pt-2 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2">
                        <x-komponen.ui.tombol tautan="{{ route('admin.pmb.tampil', $p->id) }}" varian="secondary" ukuran="md" ikon="eye" label="Lihat Detail" kelas="w-full sm:flex-1 justify-center min-h-[44px]" />
                        @if($p->status !== 'diterima')
                            <form method="POST" action="{{ route('admin.pmb.terima', $p->id) }}" class="w-full sm:flex-1">
                                @csrf
                                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" label="Terima Murid" kelas="w-full justify-center min-h-[44px]" />
                            </form>
                        @elseif($p->murid)
                            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $p->murid->id) }}" varian="secondary" ukuran="md" ikon="external-link" label="Buku Induk" kelas="w-full sm:flex-1 justify-center min-h-[44px]" />
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400 font-medium text-xs">
                    Belum ada pendaftaran PMB masuk.
                </div>
            @endforelse
        </div>

        @if($pendaftarPmb->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $pendaftarPmb->links() }}
            </div>
        @endif
    </div>
@endsection
