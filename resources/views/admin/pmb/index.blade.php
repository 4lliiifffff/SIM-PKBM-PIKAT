@extends('layouts.admin')

@section('judul_halaman', 'Penerimaan Murid Baru (PMB)')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">PMB Online</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Penerimaan Murid Baru (PMB)
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Kelola pendaftaran calon warga belajar dan registrasi ke Buku Induk Abadi.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Quick Stats (Bento Style) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-[#EAEAEA] p-6 transition-all duration-200 hover:border-[#D5D5D5]">
            <div class="text-3xl font-bold font-mono text-[#111111] tracking-tight">{{ $jumlahStat['semua'] }}</div>
            <div class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mt-1.5">Total Pendaftar</div>
        </div>
        <div class="bg-white rounded-lg border border-[#EAEAEA] p-6 transition-all duration-200 hover:border-[#D5D5D5]">
            <div class="text-3xl font-bold font-mono text-[#956400] tracking-tight">{{ $jumlahStat['baru'] }}</div>
            <div class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mt-1.5">Pendaftar Baru</div>
        </div>
        <div class="bg-white rounded-lg border border-[#EAEAEA] p-6 transition-all duration-200 hover:border-[#D5D5D5]">
            <div class="text-3xl font-bold font-mono text-[#1F6C9F] tracking-tight">{{ $jumlahStat['diproses'] }}</div>
            <div class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mt-1.5">Sedang Diproses</div>
        </div>
        <div class="bg-white rounded-lg border border-[#EAEAEA] p-6 transition-all duration-200 hover:border-[#D5D5D5]">
            <div class="text-3xl font-bold font-mono text-[#346538] tracking-tight">{{ $jumlahStat['diterima'] }}</div>
            <div class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mt-1.5">Resmi Diterima</div>
        </div>
    </div>

    {{-- Filter & Pencarian PMB --}}
    @include('komponen.search-filter', [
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
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">No. Pendaftaran</th>
                        <th class="px-6 py-3.5">Nama Pendaftar</th>
                        <th class="px-6 py-3.5">Program</th>
                        <th class="px-6 py-3.5">Nomor WA</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($pendaftarPmb as $p)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-[#111111] text-xs">{{ $p->nomor_pendaftaran }}</td>
                            <td class="px-6 py-4 font-semibold text-[#111111]">{{ $p->nama_lengkap }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F]">{{ $p->tujuan_program }}</span>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-[#787774]">{{ $p->nomor_wa }}</td>
                            <td class="px-6 py-4">
                                @if($p->status === 'diterima')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDF3EC] text-[#346538] border border-[#A7F3D0]">Diterima</span>
                                @elseif($p->status === 'diproses')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F] border border-[#BFDBFE]">Diproses</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#FBF3DB] text-[#956400] border border-[#FDE68A]">Baru</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($p->status !== 'diterima')
                                    <form method="POST" action="{{ route('admin.pmb.terima', $p->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-[#111111] hover:bg-[#333333] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                                            Terima & Register Siswa
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold text-[#A09F9C]">Terdaftar di Buku Induk</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Belum ada pendaftaran PMB masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pendaftarPmb->hasPages())
            <div class="px-6 py-4 border-t border-[#EAEAEA] bg-[#FBFBFA]">
                {{ $pendaftarPmb->links() }}
            </div>
        @endif
    </div>
@endsection
