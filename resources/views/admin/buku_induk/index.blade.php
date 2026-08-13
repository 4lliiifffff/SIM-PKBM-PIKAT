@extends('layouts.admin')

@section('judul_halaman', 'Buku Induk Register Abadi')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Buku Induk</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Buku Induk Register Abadi
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Arsip data abadi peserta didik, penguncian berkas sah, dan nilai hasil belajar (e-Raport).
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.buku_induk.buat') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                + Tambah Siswa Baru
            </a>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-white hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white rounded-xl border border-[#EAEAEA] p-4 mb-6">
        <form method="GET" action="{{ route('admin.buku_induk.index') }}" class="flex flex-col sm:flex-row items-center gap-4">
            <div class="w-full sm:w-1/3">
                <label class="block text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Cari Nama / No. Register / NISN</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..."
                       class="w-full px-3 py-2 text-xs border border-[#EAEAEA] rounded-lg bg-[#FBFBFA] focus:outline-none focus:border-[#111111]">
            </div>
            <div class="w-full sm:w-1/3">
                <label class="block text-[9px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Program Pendidikan</label>
                <select name="program" class="w-full px-3 py-2 text-xs border border-[#EAEAEA] rounded-lg bg-[#FBFBFA] focus:outline-none focus:border-[#111111]">
                    <option value="">Semua Program</option>
                    @foreach($programList as $prog)
                        <option value="{{ $prog->judul }}" {{ request('program') === $prog->judul ? 'selected' : '' }}>
                            {{ $prog->judul }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-1/3 flex items-end gap-2 pt-4 sm:pt-0">
                <button type="submit" class="w-full py-2 bg-[#F5F5F4] hover:bg-[#EAEAEA] text-[#111111] font-semibold rounded-lg text-xs transition-colors">
                    Terapkan Filter
                </button>
                @if(request()->has('q') || request()->has('program'))
                    <a href="{{ route('admin.buku_induk.index') }}" class="px-3 py-2 bg-rose-50 text-rose-600 rounded-lg text-xs font-semibold hover:bg-rose-100 transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Buku Induk --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#787774]">
                <thead class="bg-[#FBFBFA] text-[10px] font-bold uppercase tracking-wider text-[#787774] border-b border-[#EAEAEA]">
                    <tr>
                        <th class="px-6 py-3.5">No. Register Abadi</th>
                        <th class="px-6 py-3.5">NISN / NIK</th>
                        <th class="px-6 py-3.5">Nama Lengkap</th>
                        <th class="px-6 py-3.5">Program</th>
                        <th class="px-6 py-3.5">Status Penguncian</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAEAEA]">
                    @forelse($pesertaDidik as $s)
                        <tr class="hover:bg-[#F9F9F8] transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-[#111111] text-xs">
                                <a href="{{ route('admin.buku_induk.tampil', $s->id) }}" class="hover:underline">
                                    {{ $s->nomor_register }}
                                </a>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-[#787774]">{{ $s->nisn ?? $s->nik ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    @if($s->pasfoto_url)
                                        <img src="{{ asset('storage/' . $s->pasfoto_url) }}" alt="Pasfoto" class="w-8 h-8 object-cover rounded-full border border-[#EAEAEA] flex-shrink-0 shadow-3xs">
                                    @else
                                        <div class="w-8 h-8 rounded-full border border-[#EAEAEA] bg-[#F5F5F4] flex items-center justify-center text-xs flex-shrink-0 text-slate-400">
                                            👤
                                        </div>
                                    @endif
                                    <span class="font-semibold text-[#111111]">{{ $s->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#E1F3FE] text-[#1F6C9F]">
                                    {{ $s->program_pendidikan }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($s->is_dikunci)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDF3EC] text-[#346538] border border-[#A7F3D0]">
                                        🔒 Dikunci & Sah
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#FBF3DB] text-[#956400] border border-[#FDE68A]">
                                        ✏️ Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end items-center gap-2">
                                <a href="{{ route('admin.buku_induk.tampil', $s->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#F5F5F4] hover:bg-[#EAEAEA] border border-[#EAEAEA] text-[#111111] rounded-lg text-xs font-semibold transition-all duration-200">
                                    Detail
                                </a>
                                <a href="{{ route('admin.buku_induk.edit', $s->id) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-white hover:bg-[#F5F5F4] border border-[#EAEAEA] text-[#787774] hover:text-[#111111] rounded-lg text-xs font-semibold transition-all duration-200">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.buku_induk.hapus', $s->id) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini secara permanen dari Buku Induk?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 border border-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition-all duration-200">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-[#A09F9C] font-medium">Belum ada peserta didik terdaftar di Buku Induk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pesertaDidik->hasPages())
            <div class="px-6 py-4 border-t border-[#EAEAEA] bg-[#FBFBFA]">
                {{ $pesertaDidik->links() }}
            </div>
        @endif
    </div>
@endsection
