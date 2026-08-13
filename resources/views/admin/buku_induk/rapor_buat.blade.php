@extends('layouts.admin')

@section('judul_halaman', 'Buat Rapor Baru — ' . $siswa->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-[#111111] transition-colors">Buku Induk</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}#rapor" class="hover:text-[#111111] transition-colors">{{ $siswa->nama_lengkap }}</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Buat Rapor</span>
    </nav>
@endsection

@section('konten')
    <div class="max-w-xl mx-auto">
        {{-- Header --}}
        <div class="flex items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-serif italic text-[#111111] tracking-tight">
                    Buat Lembar Rapor Baru
                </h1>
                <p class="text-xs text-[#787774] font-medium mt-1">
                    Buat lembar rapor baru untuk siswa {{ $siswa->nama_lengkap }}.
                </p>
            </div>
            <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}?tab=rapor"
               class="inline-flex items-center justify-center gap-2 px-3 py-2 bg-white hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                ← Kembali
            </a>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.buku_induk.rapor.simpan', $siswa->id) }}" class="bg-white rounded-xl border border-[#EAEAEA] p-6 space-y-6 shadow-2xs">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-[#787774] mb-1.5">Tahun Ajaran & Semester*</label>
                <select name="tahun_ajaran_id" required class="w-full px-3 py-2.5 text-xs border border-[#EAEAEA] rounded-lg bg-[#FBFBFA] focus:outline-none focus:border-[#111111]">
                    @foreach($tahunAjaran as $ta)
                        <option value="{{ $ta->id }}" {{ $ta->is_aktif ? 'selected' : '' }}>
                            T.A. {{ $ta->nama }} — Semester {{ ucfirst($ta->semester) }} @if($ta->is_aktif) (Aktif Global) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#787774] mb-1.5">Rombongan Belajar / Kelas*</label>
                <select name="rombel_id" required class="w-full px-3 py-2.5 text-xs border border-[#EAEAEA] rounded-lg bg-[#FBFBFA] focus:outline-none focus:border-[#111111]">
                    @foreach($rombel as $r)
                        <option value="{{ $r->id }}">
                            {{ $r->nama_rombel }} (Tingkat {{ $r->tingkat }} - {{ $r->program }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-[#A09F9C] mt-1.5">Daftar kelas difilter berdasarkan program pendidikan siswa ({{ $siswa->program_pendidikan }}).</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#EAEAEA]">
                <button type="submit" class="w-full py-2.5 bg-[#111111] hover:bg-[#222222] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                    Buat Lembar Rapor & Enroll Mapel
                </button>
            </div>
        </form>
    </div>
@endsection
