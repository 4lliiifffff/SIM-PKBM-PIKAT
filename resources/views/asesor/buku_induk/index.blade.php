@extends('layouts.admin')

@section('judul_halaman', 'Buku Induk Warga Belajar (Audit Mode)')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Buku Induk</span>
    </nav>
@endsection

@section('konten')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-muted-400 mb-1">
                Audit Kearsipan Peserta Didik
            </div>
            <h1 class="text-2xl font-serif italic text-ink-900">
                Buku Induk Warga Belajar (Read-Only)
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-slate-900 text-white shadow-xs">
                🔒 Mode Audit Terkunci
            </span>
        </div>
    </div>

    {{-- Ringkasan Statistik Siswa --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-surface-border p-4 rounded-2xl shadow-xs">
            <span class="text-[11px] font-bold text-muted-600 uppercase tracking-wider block mb-1">Total Register</span>
            <div class="text-2xl font-extrabold text-ink-900">{{ $totalSiswa }} <span class="text-xs font-medium text-muted-600">Jiwa</span></div>
        </div>
        <div class="bg-white border border-surface-border p-4 rounded-2xl shadow-xs">
            <span class="text-[11px] font-bold text-muted-600 uppercase tracking-wider block mb-1">Siswa Aktif</span>
            <div class="text-2xl font-extrabold text-emerald-700">{{ $totalAktif }} <span class="text-xs font-medium text-muted-600">Aktif</span></div>
        </div>
        <div class="bg-white border border-surface-border p-4 rounded-2xl shadow-xs">
            <span class="text-[11px] font-bold text-muted-600 uppercase tracking-wider block mb-1">Alumni Lulus</span>
            <div class="text-2xl font-extrabold text-blue-700">{{ $totalLulus }} <span class="text-xs font-medium text-muted-600">Lulus</span></div>
        </div>
        <div class="bg-white border border-surface-border p-4 rounded-2xl shadow-xs">
            <span class="text-[11px] font-bold text-muted-600 uppercase tracking-wider block mb-1">Berkas Terkunci & Sah</span>
            <div class="text-2xl font-extrabold text-purple-700">{{ $totalTerkunci }} <span class="text-xs font-medium text-muted-600">Valid</span></div>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white border border-surface-border rounded-3xl p-6 shadow-xs mb-6">
        <form method="GET" action="{{ route('asesor.buku_induk.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Program</label>
                <select name="program" class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none">
                    <option value="">Semua Program</option>
                    <option value="Paket A" {{ $program === 'Paket A' ? 'selected' : '' }}>Paket A</option>
                    <option value="Paket B" {{ $program === 'Paket B' ? 'selected' : '' }}>Paket B</option>
                    <option value="Paket C" {{ $program === 'Paket C' ? 'selected' : '' }}>Paket C</option>
                    <option value="Kursus Vokasi" {{ $program === 'Kursus Vokasi' ? 'selected' : '' }}>Kursus Vokasi</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Status</label>
                <select name="status" class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="lulus" {{ $status === 'lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="mutasi" {{ $status === 'mutasi' ? 'selected' : '' }}>Mutasi</option>
                    <option value="keluar" {{ $status === 'keluar' ? 'selected' : '' }}>Keluar</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-muted-600 mb-1.5">Cari Siswa</label>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Nama / NISN / NIK..." class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary text-xs flex-1 justify-center">
                    Filter Data
                </button>
                <a href="{{ route('asesor.buku_induk.index') }}" class="btn-secondary text-xs">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel & Kartu Mobile Register Siswa --}}
    <div class="bg-white border border-surface-border rounded-3xl shadow-xs overflow-hidden">
        {{-- Tampilan Desktop (Tabel Standar) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-base border-b border-surface-border text-muted-600 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">No. Register</th>
                        <th class="py-3 px-4">Identitas Murid</th>
                        <th class="py-3 px-4">Program & Tingkat</th>
                        <th class="py-3 px-4">Status & Kunci</th>
                        <th class="py-3 px-4 text-center">Aksi Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($siswa as $s)
                        <tr class="hover:bg-surface-base/50 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-ink-900">
                                {{ $s->nomor_register }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-ink-900">{{ $s->nama_lengkap }}</div>
                                <div class="text-[11px] text-muted-600">NISN: {{ $s->nisn ?? '-' }} • NIK: {{ $s->nik ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-ink-900">{{ $s->program_pendidikan }}</span>
                                <span class="text-muted-600 block text-[11px]">Kelas {{ $s->tingkat_kelas }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($s->is_dikunci)
                                    <span class="text-[10px] font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200">
                                        🔒 Sah & Terkunci
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                                        Draf
                                    </span>
                                @endif
                                <span class="text-[10px] font-bold uppercase ml-1 {{ $s->status_siswa === 'aktif' ? 'text-emerald-700' : 'text-slate-600' }}">
                                    ({{ $s->status_siswa }})
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('asesor.buku_induk.tampil', $s->id) }}" class="btn-action-edit text-[11px]">
                                    <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                    Tinjau Lembar A-L
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-muted-600 font-medium">
                                Tidak ada data peserta didik yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile (Kartu Stacked) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($siswa as $s)
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-base/50 transition-colors">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-ink-900 leading-tight">
                                {{ $s->nama_lengkap }}
                            </h3>
                            <p class="text-[11px] font-mono font-medium text-muted-500 mt-0.5">
                                {{ $s->nomor_register }}
                            </p>
                        </div>
                        <div>
                            @if($s->is_dikunci)
                                <span class="text-[10px] font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200">
                                    🔒 Sah
                                </span>
                            @else
                                <span class="text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                                    Draf
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-2 text-xs bg-surface-base p-2.5 rounded-xl border border-surface-border">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Program / Tingkat</span>
                            <span class="font-medium text-ink-900 block">{{ $s->program_pendidikan }}</span>
                            <span class="text-[10px] text-muted-500">Kelas {{ $s->tingkat_kelas }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-muted-500 tracking-wider block">Status Siswa</span>
                            <span class="font-bold uppercase text-xs {{ $s->status_siswa === 'aktif' ? 'text-emerald-700' : 'text-slate-600' }}">
                                {{ $s->status_siswa }}
                            </span>
                            <span class="text-[10px] text-muted-500 block font-mono">NISN: {{ $s->nisn ?? '-' }}</span>
                        </div>
                    </div>

                    {{-- Tombol Aksi Mobile 44px --}}
                    <div class="pt-1">
                        <a href="{{ route('asesor.buku_induk.tampil', $s->id) }}"
                           class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 bg-ink-900 hover:bg-ink-800 text-white rounded-xl text-xs font-semibold uppercase tracking-wider transition-colors shadow-xs">
                            <x-komponen.ikon nama="eye" kelas="w-4 h-4" />
                            <span>Tinjau Lembar Kearsipan A-L</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-600 font-medium text-xs">
                    Tidak ada data peserta didik yang cocok.
                </div>
            @endforelse
        </div>

        @if($siswa->hasPages())
            <div class="p-4 border-t border-surface-border bg-surface-base">
                {{ $siswa->links() }}
            </div>
        @endif
    </div>
@endsection
