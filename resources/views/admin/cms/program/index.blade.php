@extends('layouts.admin')

@section('judul_halaman', 'Kelola Program & Kurikulum')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Program & Kurikulum</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">
                Kelola Program Pendidikan & Kurikulum
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Pusat master program Pendidikan Kesetaraan (Paket A, Paket B, dan Paket C) yang terintegrasi antara CMS publik, kurikulum akreditasi, dan rombel akademik.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.akreditasi.kurikulum.index') }}" varian="secondary" ukuran="sm" ikon="book" kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-0">
                Akreditasi Kurikulum (Butir 1-15)
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('admin.akademik.index') }}" varian="secondary" ukuran="sm" ikon="academic" kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-0">
                Master Akademik & Rombel
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('program.index') }}" target="_blank" varian="primary" ukuran="sm" ikon="external-link" posisiIkon="kanan" kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-0">
                Lihat di Website
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Bento Grid Statistik Integrasi Sistem --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600">Total Program</span>
                <span class="w-7 h-7 rounded-lg bg-navy-800/10 text-navy-800 flex items-center justify-center">
                    <x-komponen.ikon nama="book" kelas="w-4 h-4" />
                </span>
            </div>
            <div class="text-2xl font-mono font-bold text-ink-900">{{ $totalProgram }}</div>
            <p class="text-[11px] text-muted-600 mt-1">Paket A, Paket B, & Paket C</p>
        </div>

        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600">Kurikulum Aktif</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-700 flex items-center justify-center">
                    <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                </span>
            </div>
            <div class="text-2xl font-mono font-bold text-emerald-700">{{ $totalKurikulum }}/{{ $totalProgram }}</div>
            <p class="text-[11px] text-muted-600 mt-1">Standar 2 Kurikulum BAN-PDM</p>
        </div>

        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600">SKL & Capaian</span>
                <span class="w-7 h-7 rounded-lg bg-sky-500/10 text-sky-700 flex items-center justify-center">
                    <x-komponen.ikon nama="academic" kelas="w-4 h-4" />
                </span>
            </div>
            <div class="text-2xl font-mono font-bold text-sky-700">{{ $totalSkl }}/{{ $totalProgram }}</div>
            <p class="text-[11px] text-muted-600 mt-1">Standar 1 Kompetensi Lulusan</p>
        </div>

        <div class="bg-white rounded-2xl border border-surface-border p-4 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600">Regulasi Acuan</span>
                <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-700 flex items-center justify-center">
                    <x-komponen.ikon nama="document" kelas="w-4 h-4" />
                </span>
            </div>
            <div class="text-sm font-bold text-ink-900 truncate">Kurikulum Merdeka</div>
            <p class="text-[11px] text-muted-600 mt-1">Permendikbudristek No. 12/2024</p>
        </div>
    </div>

    {{-- Banner Integrasi Sistem --}}
    <div class="bg-gradient-to-r from-navy-800/5 via-sky-500/5 to-emerald-500/5 border border-navy-800/15 rounded-2xl p-4 sm:p-5 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-navy-800 text-white flex items-center justify-center shrink-0 mt-0.5">
                    <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                </div>
                <div>
                    <h3 class="text-sm font-bold text-ink-900">Arsitektur Terintegrasi Satu Pintu</h3>
                    <p class="text-xs text-muted-600 mt-0.5 leading-relaxed">
                        Data program di bawah ini berfungsi sebagai Master Terpusat. Setiap perubahan judul dan deskripsi otomatis terhubung ke tampilan publik, dokumen kurikulum akreditasi BAN-PDM, dan rombongan belajar akademik.
                    </p>
                </div>
            </div>
            <div class="shrink-0">
                <a href="{{ route('admin.akreditasi.kurikulum.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-navy-800 hover:text-navy-900 underline">
                    Kelola Rincian Kurikulum & SKL &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- Form Tambah Program Baru --}}
    <div class="bg-white rounded-2xl border border-surface-border p-5 sm:p-6 mb-6 shadow-xs">
        <h3 class="font-bold text-ink-900 text-sm sm:text-base mb-3 flex items-center gap-2">
            <x-komponen.ikon nama="plus" kelas="w-4 h-4 text-navy-800" />
            Tambah Program Kesetaraan Baru
        </h3>
        <form method="POST" action="{{ route('admin.cms.program.simpan') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="label-form">Judul Program</label>
                    <input type="text" name="judul" class="input-form" placeholder="Contoh: Paket A (Setara SD)" required>
                </div>
                <div class="md:col-span-2">
                    <label class="label-form">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi_singkat" class="input-form" placeholder="Ringkasan singkat program untuk halaman depan..." required>
                </div>
            </div>
            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-0">
                Simpan Program Baru
            </x-komponen.ui.tombol>
        </form>
    </div>

    {{-- Pencarian Program --}}
    @include('komponen.ui.search-filter', [
        'actionUrl' => route('admin.cms.program.index'),
        'nilaiCari' => $cari,
        'labelCari' => 'Cari judul atau deskripsi program...',
        'totalHasil' => count($program),
        'filterAktif' => !empty($cari),
    ])

    {{-- Container Data Program --}}
    <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs mt-6" x-data="{
        editModalTerbuka: false,
        programId: null,
        programJudul: '',
        programDeskripsi: '',
        bukaEdit(item) {
            this.programId = item.id;
            this.programJudul = item.judul;
            this.programDeskripsi = item.deskripsi_singkat;
            this.editModalTerbuka = true;
        }
    }">
        {{-- TAMPILAN DESKTOP (TABEL) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-5 py-3.5">Program & Kode</th>
                        <th class="px-5 py-3.5">Deskripsi Ringkas</th>
                        <th class="px-5 py-3.5">Kurikulum Akreditasi</th>
                        <th class="px-5 py-3.5 text-center">Status SKL</th>
                        <th class="px-5 py-3.5 text-center">Rombel Aktif</th>
                        <th class="px-5 py-3.5 text-right">Aksi Terintegrasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($program as $prog)
                        @php
                            $kurikulumAktif = $prog->kurikulumProgram->first();
                        @endphp
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-bold text-ink-900">{{ $prog->judul }}</div>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $prog->kode_program }}
                                    </span>
                                    <span class="lencana lencana-emerald text-[10px]">Aktif</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs text-muted-600 max-w-xs leading-relaxed">
                                {{ $prog->deskripsi_singkat }}
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if($kurikulumAktif)
                                    <div class="font-bold text-navy-800">{{ $kurikulumAktif->nama_kurikulum }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $kurikulumAktif->acuan_regulasi ?? 'Permendikbudristek No. 12/2024' }}</div>
                                    <div class="text-[10px] font-mono font-semibold text-slate-600 mt-1">
                                        Jam: {{ $kurikulumAktif->jam_tatap_muka }} TM / {{ $kurikulumAktif->jam_tutorial }} Tut / {{ $kurikulumAktif->jam_mandiri }} Man
                                    </div>
                                @else
                                    <span class="text-amber-700 text-xs font-semibold">Belum disetel di Akreditasi</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if(!empty($prog->skl) && !empty($prog->capaian_pembelajaran))
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <x-komponen.ikon nama="check" kelas="w-3 h-3 text-emerald-600" />
                                        Lengkap
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <x-komponen.ikon nama="warning" kelas="w-3 h-3 text-amber-600" />
                                        Perlu SKL
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="font-mono text-xs font-bold text-ink-900 bg-slate-50 px-2 py-1 rounded-md border border-slate-200">
                                    {{ $prog->rombel->count() }} Kelas
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" @click="bukaEdit({{ json_encode($prog) }})"
                                            class="p-2 rounded-lg text-slate-600 hover:text-navy-800 hover:bg-slate-100 transition-colors"
                                            title="Edit Judul & Deskripsi">
                                        <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                    </button>
                                    <a href="{{ route('admin.akreditasi.kurikulum.index') }}"
                                       class="p-2 rounded-lg text-slate-600 hover:text-emerald-700 hover:bg-slate-100 transition-colors"
                                       title="Kelola Kurikulum & SKL di Akreditasi">
                                        <x-komponen.ikon nama="book" kelas="w-4 h-4" />
                                    </a>
                                    <a href="{{ route('program.tampil', $prog->slug) }}" target="_blank"
                                       class="p-2 rounded-lg text-slate-600 hover:text-sky-700 hover:bg-slate-100 transition-colors"
                                       title="Lihat Tampilan Publik">
                                        <x-komponen.ikon nama="external-link" kelas="w-4 h-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.cms.program.hapus', $prog->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program {{ $prog->judul }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Hapus Program">
                                            <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-muted-400 font-medium">Belum ada program pendidikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- TAMPILAN MOBILE (KARTU MANDATORI) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($program as $prog)
                @php
                    $kurikulumAktif = $prog->kurikulumProgram->first();
                @endphp
                <div class="p-4 space-y-3.5 bg-white hover:bg-slate-50/60 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h4 class="font-bold text-sm text-ink-900 leading-tight">{{ $prog->judul }}</h4>
                            <div class="flex items-center gap-1.5 mt-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $prog->kode_program }}
                                </span>
                                <span class="text-[10px] text-muted-500 font-medium">{{ $prog->rombel->count() }} Kelas Aktif</span>
                            </div>
                        </div>
                        <span class="lencana lencana-emerald text-[10px] shrink-0">Aktif</span>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed">{{ $prog->deskripsi_singkat }}</p>

                    {{-- Metadata Kurikulum Terintegrasi --}}
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-500">Kurikulum:</span>
                            @if($kurikulumAktif)
                                <span class="font-bold text-navy-800 text-[11px] truncate max-w-[180px]">{{ $kurikulumAktif->nama_kurikulum }}</span>
                            @else
                                <span class="text-amber-700 text-[10px] font-semibold">Belum Disetel</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-500">Status SKL:</span>
                            @if(!empty($prog->skl) && !empty($prog->capaian_pembelajaran))
                                <span class="text-emerald-700 font-bold text-[10px]">Lengkap</span>
                            @else
                                <span class="text-amber-700 font-bold text-[10px]">Perlu SKL</span>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol Aksi Mobile Adaptif --}}
                    <div class="flex flex-col gap-2 pt-1 w-full">
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" @click="bukaEdit({{ json_encode($prog) }})"
                                    class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 text-slate-800 hover:bg-slate-200 rounded-xl text-xs font-bold border border-slate-200 transition-colors">
                                <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                                <span>Edit CMS</span>
                            </button>
                            <a href="{{ route('admin.akreditasi.kurikulum.index') }}"
                               class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-navy-50 text-navy-800 hover:bg-navy-100 rounded-xl text-xs font-bold border border-navy-200 transition-colors">
                                <x-komponen.ikon nama="book" kelas="w-4 h-4" />
                                <span>Kurikulum</span>
                            </a>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('program.tampil', $prog->slug) }}" target="_blank"
                               class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-white text-slate-700 hover:bg-slate-50 rounded-xl text-xs font-bold border border-slate-200 transition-colors">
                                <x-komponen.ikon nama="external-link" kelas="w-4 h-4" />
                                <span>Web Publik</span>
                            </a>
                            <form method="POST" action="{{ route('admin.cms.program.hapus', $prog->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program {{ $prog->judul }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-muted-400 text-xs font-medium">Belum ada program pendidikan.</div>
            @endforelse
        </div>

        {{-- Modal Operasional Edit CMS Program --}}
        <div x-show="editModalTerbuka" x-cloak class="relative z-50">
            <div class="fixed inset-0 bg-black/60 transition-opacity" @click="editModalTerbuka = false"></div>
            <div class="fixed inset-0 z-10 overflow-y-auto flex items-end sm:items-center justify-center p-0 sm:p-4">
                <div class="bg-white rounded-t-2xl sm:rounded-2xl w-full max-w-lg p-5 sm:p-6 shadow-xl border border-surface-border" @click.stop>
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-surface-border">
                        <h3 class="font-bold text-base text-ink-900">Edit Profil Program (CMS)</h3>
                        <button type="button" @click="editModalTerbuka = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <x-komponen.ikon nama="x" kelas="w-5 h-5" />
                        </button>
                    </div>

                    <form :action="'/admin/cms/program/' + programId" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4 mb-5">
                            <div>
                                <label class="label-form">Judul Program</label>
                                <input type="text" name="judul" x-model="programJudul" class="input-form" required>
                            </div>
                            <div>
                                <label class="label-form">Deskripsi Singkat</label>
                                <textarea name="deskripsi_singkat" x-model="programDeskripsi" rows="3" class="input-form" required></textarea>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                            <button type="button" @click="editModalTerbuka = false" class="min-h-[44px] w-full sm:w-auto px-4 py-2.5 rounded-xl border border-surface-border text-xs font-bold text-slate-600 hover:bg-slate-50">
                                Batal
                            </button>
                            <button type="submit" class="min-h-[44px] w-full sm:w-auto px-4 py-2.5 rounded-xl bg-navy-800 text-white text-xs font-bold hover:bg-navy-700">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
