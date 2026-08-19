@extends('layouts.admin')

@section('judul_halaman', 'Buat Rapor Baru — ' . $siswa->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}#rapor" class="hover:text-ink-900 transition-colors">{{ $siswa->nama_lengkap }}</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Buat Rapor</span>
    </nav>
@endsection

@section('konten')
    <div class="max-w-xl mx-auto">
        {{-- Header --}}
        <div class="flex items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-serif italic text-ink-900 tracking-tight">
                    Buat Lembar Rapor Baru
                </h1>
                <p class="text-xs text-muted-600 font-medium mt-1">
                    Buat lembar rapor baru untuk siswa {{ $siswa->nama_lengkap }}.
                </p>
            </div>
            <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}?tab=rapor"
               class="inline-flex items-center justify-center gap-2 px-3 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                ← Kembali
            </a>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.buku_induk.rapor.simpan', $siswa->id) }}" class="bg-white rounded-xl border border-surface-border p-6 space-y-6 shadow-2xs">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-muted-600 mb-1.5">Tahun Ajaran & Semester*</label>
                <select name="tahun_ajaran_id" required class="w-full px-3 py-2.5 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    @foreach($tahunAjaran as $ta)
                        <option value="{{ $ta->id }}" {{ $ta->is_aktif ? 'selected' : '' }}>
                            T.A. {{ $ta->nama }} — Semester {{ ucfirst($ta->semester) }} @if($ta->is_aktif) (Aktif Global) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-muted-600 mb-1.5">Rombongan Belajar / Kelas*</label>
                <select name="rombel_id" required class="w-full px-3 py-2.5 text-xs border border-surface-border rounded-lg bg-surface-base focus:outline-none focus:border-ink-900">
                    @foreach($rombel as $r)
                        <option value="{{ $r->id }}">
                            {{ $r->nama_rombel }} (Tingkat {{ $r->tingkat }} - {{ $r->program }})
                        </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-muted-400 mt-1.5">Daftar kelas difilter berdasarkan program pendidikan siswa ({{ $siswa->program_pendidikan }}).</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-surface-border">
                <button type="submit" class="w-full py-2.5 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs">
                    Buat Lembar Rapor & Enroll Mapel
                </button>
            </div>
        </form>
    </div>
@endsection
