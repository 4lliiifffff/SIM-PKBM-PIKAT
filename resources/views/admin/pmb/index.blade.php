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
                Kelola pendaftaran calon warga belajar dan registrasi ke Buku Induk Abadi.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Quick Stats (Bento Style) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-surface-border p-6 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-ink-900 tracking-tight">{{ $jumlahStat['semua'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Total Pendaftar</div>
        </div>
        <div class="bg-white rounded-lg border border-surface-border p-6 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-status-warning tracking-tight">{{ $jumlahStat['baru'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Pendaftar Baru</div>
        </div>
        <div class="bg-white rounded-lg border border-surface-border p-6 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-status-info tracking-tight">{{ $jumlahStat['diproses'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Sedang Diproses</div>
        </div>
        <div class="bg-white rounded-lg border border-surface-border p-6 transition-all duration-200 hover:border-surface-border-strong">
            <div class="text-3xl font-bold font-mono text-status-success tracking-tight">{{ $jumlahStat['diterima'] }}</div>
            <div class="text-[10px] font-bold text-muted-400 uppercase tracking-wider mt-1.5">Resmi Diterima</div>
        </div>
    </div>

    {{-- Filter & Pencarian PMB --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.pmb.index'),
        'nameCari' => 'q',
        'nilaiCari' => request('q'),
        'nilaiKategori' => request('status'),
        'nameKategori' => 'status',
        'labelCari' => 'Cari Nama, No. Pendaftaran, atau WA...',
        'opsiKategori' => [
            'baru' => 'Baru',
            'diproses' => 'Sedang Diproses',
            'diterima' => 'Diterima',
        ],
        'labelKategori' => 'Semua Status',
        'totalHasil' => $pendaftarPmb->total(),
        'filterAktif' => (request('q') !== null && request('q') !== '') || (request('status') !== null && request('status') !== ''),
    ])

    {{-- Tabel PMB --}}
    <div class="bg-white rounded-lg border border-surface-border overflow-hidden">
        <div class="overflow-x-auto">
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
                                <div class="font-semibold text-ink-900">{{ $p->nama_lengkap }}</div>
                                @if($p->dokumen && $p->dokumen->count() > 0)
                                    <div class="flex flex-wrap gap-1.5 mt-1.5">
                                        @foreach($p->dokumen as $doc)
                                            <a href="{{ asset('storage/' . $doc->path_berkas) }}" target="_blank"
                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-navy-50 hover:text-navy-800 transition-colors"
                                               title="{{ $doc->nama_berkas }}">
                                                📎 {{ strtoupper(str_replace('_', ' ', $doc->jenis_dokumen)) }}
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
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border">Baru</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($p->status !== 'diterima')
                                    <form method="POST" action="{{ route('admin.pmb.terima', $p->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-ink-900 hover:bg-ink-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                                            Terima & Register Siswa
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold text-muted-400">Terdaftar di Buku Induk</span>
                                @endif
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
        @if($pendaftarPmb->hasPages())
            <div class="px-6 py-4 border-t border-surface-border bg-surface-base">
                {{ $pendaftarPmb->links() }}
            </div>
        @endif
    </div>
@endsection
