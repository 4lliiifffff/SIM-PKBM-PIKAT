@extends('layouts.admin')

@section('judul_halaman', 'Inspeksi Buku Induk — ' . $siswa->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.beranda') }}" class="hover:text-[#111111] transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-[#111111] transition-colors">Buku Induk</a>
        <span>/</span>
        <span class="font-semibold text-[#111111]">Inspeksi</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-[#111111] tracking-tight">
                Inspeksi Berkas Register Abadi
            </h1>
            <p class="text-xs sm:text-sm text-[#787774] font-medium mt-1">
                Pemeriksaan detail siswa {{ $siswa->nama_lengkap }} ({{ $siswa->nomor_register }}).
            </p>
        </div>
        <div>
            <a href="{{ route('admin.buku_induk.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-[#F5F5F4] border border-[#EAEAEA] rounded-lg text-xs font-semibold uppercase tracking-wider text-[#787774] hover:text-[#111111] transition-all duration-200">
                ← Kembali ke Buku Induk
            </a>
        </div>
    </div>

    {{-- Detail Register Abadi --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] p-6 mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#EAEAEA] pb-5 mb-6">
            <div>
                <span class="text-[10px] font-bold text-[#346538] uppercase tracking-wider bg-[#EDF3EC] px-2.5 py-0.5 rounded-full border border-[#A7F3D0]">
                    Nomor Register Abadi
                </span>
                <h2 class="text-2xl font-bold text-[#111111] tracking-tight mt-2">{{ $siswa->nomor_register }}</h2>
            </div>
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#EDF3EC] text-[#346538] border border-[#A7F3D0]">
                    Status: {{ strtoupper($siswa->status_siswa) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Nama Lengkap</p>
                <p class="font-semibold text-[#111111]">{{ $siswa->nama_lengkap }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">NISN / NIK</p>
                <p class="font-mono font-semibold text-[#111111]">{{ $siswa->nisn ?? $siswa->nik ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Program Pendidikan</p>
                <p class="font-semibold text-[#1F6C9F]">{{ $siswa->program_pendidikan }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-[#A09F9C] uppercase tracking-wider mb-1">Nomor WhatsApp</p>
                <p class="font-mono font-semibold text-[#111111]">{{ $siswa->nomor_wa }}</p>
            </div>
        </div>
    </div>

    {{-- Form Catat Inspeksi --}}
    <div class="bg-white rounded-lg border border-[#EAEAEA] p-6">
        <h3 class="font-bold text-[#111111] text-base mb-4">Catat Log Inspeksi / Pemeriksaan Berkas</h3>
        <form method="POST" action="{{ route('admin.buku_induk.inspek', $siswa->id) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-[10px] font-bold text-[#787774] uppercase tracking-wider mb-1.5">Jabatan Pemeriksa</label>
                <input type="text" name="jabatan_pemeriksa" value="Petugas Admin PKBM"
                       class="w-full px-3 py-2 text-xs border border-[#EAEAEA] rounded-lg bg-white text-[#111111] focus:outline-none focus:border-[#111111] focus:ring-1 focus:ring-[#111111]" required>
            </div>
            <div class="mb-5">
                <label class="block text-[10px] font-bold text-[#787774] uppercase tracking-wider mb-1.5">Catatan Inspeksi</label>
                <textarea name="catatan_pemeriksaan" rows="3"
                          class="w-full px-3 py-2 text-xs border border-[#EAEAEA] rounded-lg bg-white text-[#111111] focus:outline-none focus:border-[#111111] focus:ring-1 focus:ring-[#111111] resize-none"
                          placeholder="Contoh: Berkas KK, Ijazah Terakhir, dan Akta Lahir sesuai..." required></textarea>
            </div>
            <button type="submit"
                    class="px-4 py-2 bg-[#111111] hover:bg-[#333333] text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                Simpan Log Inspeksi
            </button>
        </form>
    </div>
@endsection
