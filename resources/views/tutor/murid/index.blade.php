@extends('layouts.admin')

@section('judul_halaman', 'Murid Binaan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Murid Binaan</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Murid Binaan
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Direktori murid di bawah perwalian, pembimbingan langsung, dan mata pelajaran yang Anda ampu.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold font-mono">
                Total: {{ $totalBimbingan }} Murid
            </span>
            @if(isset($totalPindahan) && $totalPindahan > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold font-mono">
                    {{ $totalPindahan }} Pindahan
                </span>
            @endif
            @if($totalAbk > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold font-mono">
                    {{ $totalAbk }} Inklusi (ABK)
                </span>
            @endif
            <x-komponen.ui.tombol tautan="{{ route('tutor.murid.tagihan') }}" varian="secondary" ukuran="sm" ikon="wallet" kelas="w-full sm:w-auto">
                Pantau Tagihan Murid
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Filter & Pencarian Bar Terpadu --}}
    <div class="bg-white rounded-2xl border border-surface-border p-4 mb-6 shadow-xs">
        <form method="GET" action="{{ route('tutor.murid.index') }}" class="space-y-3">
            {{-- Baris 1: Pencarian Cepat & Tombol Aksi --}}
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-8 lg:col-span-9 relative">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4" />
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama murid, NISN, NIK, NIS, atau nomor register..."
                        class="w-full pl-9 pr-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 placeholder-muted-400 min-h-[44px]"
                    />
                </div>
                <div class="sm:col-span-4 lg:col-span-3 flex flex-col sm:flex-row items-center gap-2">
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="search" kelas="w-full sm:flex-1 justify-center min-h-[44px]">
                        Terapkan Filter
                    </x-komponen.ui.tombol>
                    @if(request()->hasAny(['q', 'tahun_ajaran_id', 'semester', 'tingkat_kelas', 'tipe_masuk', 'program', 'status_abk']))
                        <x-komponen.ui.tombol tautan="{{ route('tutor.murid.index') }}" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                            Reset
                        </x-komponen.ui.tombol>
                    @endif
                </div>
            </div>

            {{-- Baris 2: Filter Periode & Kategori (Searchable Dropdown Standar Kontrak Resmi) --}}
            @php
                $opsiTahun = ['' => 'Semua Periode'];
                if (isset($daftarTahunAjaran)) {
                    foreach ($daftarTahunAjaran as $ta) {
                        $opsiTahun[(string) $ta->id] = $ta->nama.($ta->is_aktif ? ' (Aktif)' : '');
                    }
                }

                $opsiSemester = [
                    '' => 'Semua Semester',
                    'ganjil' => 'Semester Ganjil',
                    'genap' => 'Semester Genap',
                ];

                $opsiKelas = ['' => 'Semua Kelas'];
                for ($k = 1; $k <= 12; $k++) {
                    $opsiKelas[(string) $k] = 'Kelas '.$k;
                }

                $opsiTipeMasuk = [
                    '' => 'Semua Status Murid',
                    'baru' => 'Murid Baru (Tingkat Awal)',
                    'lanjutan' => 'Murid Berjalan (Tingkat Lanjutan)',
                    'pindahan' => 'Pindahan dari Sekolah Lain',
                ];

                $opsiProgram = [
                    '' => 'Semua Program',
                    'Paket A' => 'Paket A (Setara SD)',
                    'Paket B' => 'Paket B (Setara SMP)',
                    'Paket C' => 'Paket C (Setara SMA)',
                ];

                $opsiAbk = [
                    '' => 'Semua Murid',
                    'ya' => 'Khusus Inklusi (ABK)',
                    'tidak' => 'Murid Reguler',
                ];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun Ajaran</label>
                    <x-komponen.ui.dropdown-searchable
                        name="tahun_ajaran_id"
                        :opsi="$opsiTahun"
                        placeholder="Pilih Tahun Ajaran..."
                        :value="request('tahun_ajaran_id', '')"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Semester</label>
                    <x-komponen.ui.dropdown-searchable
                        name="semester"
                        :opsi="$opsiSemester"
                        placeholder="Pilih Semester..."
                        :value="request('semester', '')"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tingkat Kelas</label>
                    <x-komponen.ui.dropdown-searchable
                        name="tingkat_kelas"
                        :opsi="$opsiKelas"
                        placeholder="Pilih Kelas..."
                        :value="request('tingkat_kelas', '')"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Kategori Masuk</label>
                    <x-komponen.ui.dropdown-searchable
                        name="tipe_masuk"
                        :opsi="$opsiTipeMasuk"
                        placeholder="Pilih Kategori..."
                        :value="request('tipe_masuk', '')"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Program</label>
                    <x-komponen.ui.dropdown-searchable
                        name="program"
                        :opsi="$opsiProgram"
                        placeholder="Pilih Program..."
                        :value="request('program', '')"
                    />
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Kebutuhan Khusus</label>
                    <x-komponen.ui.dropdown-searchable
                        name="status_abk"
                        :opsi="$opsiAbk"
                        placeholder="Pilih Status..."
                        :value="request('status_abk', '')"
                    />
                </div>
            </div>
        </form>
    </div>

    {{-- Daftar Murid --}}
    <div class="bg-white rounded-2xl border border-surface-border overflow-hidden shadow-xs">
        {{-- 1. Tampilan Desktop (Tabel Tabular) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-muted-600 border-collapse">
                <thead class="bg-surface-base text-[10px] font-bold uppercase tracking-wider text-muted-600 border-b border-surface-border">
                    <tr>
                        <th class="px-6 py-3.5">Nama & Identitas Induk</th>
                        <th class="px-6 py-3.5">Program & Rombel</th>
                        <th class="px-6 py-3.5">Kategori Masuk</th>
                        <th class="px-6 py-3.5">Status Tagihan</th>
                        <th class="px-6 py-3.5">Kontak Wali / Orang Tua</th>
                        <th class="px-6 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($daftarMurid as $m)
                        @php
                            $rombelMurid = $m->rombelAktif();
                            $nomorWaEfektif = $m->nomor_wa_wali_efektif;
                            $nomorWaInternasional = $m->nomor_wa_wali_internasional;
                            $infoTagihan = $statusTagihanPerMurid[$m->id] ?? ['status' => 'belum_ada', 'sisa' => 0, 'tunggakan' => 0];
                            $badgeTagihan = match ($infoTagihan['status']) {
                                'ditangguhkan' => ['label' => 'Ditangguhkan', 'kelas' => 'bg-rose-50 text-rose-700 border-rose-200'],
                                'menunggak' => ['label' => 'Menunggak', 'kelas' => 'bg-amber-50 text-amber-800 border-amber-200'],
                                'lunas' => ['label' => 'Lunas', 'kelas' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                'dicicil' => ['label' => 'Diangsur', 'kelas' => 'bg-sky-50 text-sky-700 border-sky-200'],
                                'belum_dibayar' => ['label' => 'Belum Bayar', 'kelas' => 'bg-slate-100 text-slate-700 border-slate-200'],
                                default => ['label' => 'Belum Ada', 'kelas' => 'bg-slate-50 text-slate-400 border-slate-200'],
                            };
                        @endphp
                        <tr class="hover:bg-surface-subtle transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-ink-900">{{ $m->nama_lengkap }}</div>
                                <div class="text-[11px] text-muted-400 font-mono mt-0.5">
                                    NISN: {{ $m->nisn ?? '-' }} · Reg: {{ $m->nomor_induk ?? $m->nomor_register ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $m->program_pendidikan ?? '-' }} (Kelas {{ $m->tingkat_kelas ?? '-' }})
                                    </span>
                                    @if($m->is_abk)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            Inklusi (ABK)
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-muted-500">
                                    {{ $rombelMurid ? $rombelMurid->nama_rombel : 'Belum Terdaftar di Rombel' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if(!empty($m->pindahan_dari_sekolah))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                        Pindahan
                                    </span>
                                    <div class="text-[11px] text-muted-500 mt-1 max-w-xs truncate" title="{{ $m->pindahan_dari_sekolah }}">
                                        Asal: {{ $m->pindahan_dari_sekolah }}
                                    </div>
                                @elseif($m->is_tingkat_awal)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Murid Baru Pemula
                                    </span>
                                    <div class="text-[11px] text-muted-500 mt-1">
                                        Mulai dari Tingkat Awal
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                        Murid Berjalan
                                    </span>
                                    <div class="text-[11px] text-muted-500 mt-1">
                                        Melanjutkan (Kelas {{ $m->tingkat_kelas ?? '-' }})
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeTagihan['kelas'] }}">
                                    {{ $badgeTagihan['label'] }}
                                </span>
                                @if($infoTagihan['sisa'] > 0)
                                    <div class="text-[11px] font-mono text-muted-500 mt-1">
                                        Sisa Rp {{ number_format($infoTagihan['sisa'], 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-ink-900 font-medium">
                                    {{ $m->nama_kontak_wali }}
                                </div>
                                <div class="text-[11px] text-muted-500 font-mono mt-0.5 flex items-center gap-2">
                                    <span>{{ $nomorWaEfektif ?? 'Tanpa nomor' }}</span>
                                    @if(!empty($nomorWaInternasional))
                                        <a href="https://wa.me/{{ $nomorWaInternasional }}?text={{ urlencode('Halo Bapak/Ibu '.$m->nama_kontak_wali.' dari '.$m->nama_lengkap.', saya tutor pembimbing di '.setting('nama_lembaga', 'PKBM Pintar Berbakat').'.') }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white transition-all border border-emerald-200"
                                           title="Kirim Pesan WhatsApp">
                                            <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5" />
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <x-komponen.ui.tombol tautan="{{ route('tutor.murid.detail', ['murid' => $m->id, 'tab' => 'tagihan']) }}" varian="secondary" ukuran="xs" ikon="wallet">
                                        Tagihan
                                    </x-komponen.ui.tombol>
                                    <x-komponen.ui.tombol tautan="{{ route('tutor.murid.detail', $m->id) }}" varian="secondary" ukuran="xs" ikon="user">
                                        Profil &amp; Nilai
                                    </x-komponen.ui.tombol>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-muted-400">
                                <x-komponen.ikon nama="users" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                                Tidak ada data murid binaan yang cocok dengan kriteria filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 2. Tampilan Mobile (Kartu Stacked / Table-to-Card Pattern) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($daftarMurid as $m)
                @php
                    $rombelMurid = $m->rombelAktif();
                    $nomorWaEfektif = $m->nomor_wa_wali_efektif;
                    $nomorWaInternasional = $m->nomor_wa_wali_internasional;
                @endphp
                <div class="p-4 flex flex-col gap-3 hover:bg-surface-subtle transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-ink-900 leading-tight">
                                {{ $m->nama_lengkap }}
                            </h4>
                            <p class="text-[11px] font-mono text-muted-500 mt-0.5">
                                NISN: {{ $m->nisn ?? '-' }} · Reg: {{ $m->nomor_induk ?? $m->nomor_register ?? '-' }}
                            </p>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            @if(!empty($m->pindahan_dari_sekolah))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">
                                    Pindahan
                                </span>
                            @elseif($m->is_tingkat_awal)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Murid Baru
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                    Murid Berjalan
                                </span>
                            @endif
                            @if($m->is_abk)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                    Inklusi
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="px-2 py-0.5 bg-slate-100 text-slate-800 font-semibold rounded-md border border-slate-200 text-[11px]">
                            {{ $m->program_pendidikan ?? '-' }} (Kelas {{ $m->tingkat_kelas ?? '-' }})
                        </span>
                        <span class="text-muted-500 text-[11px]">
                            {{ $rombelMurid ? $rombelMurid->nama_rombel : 'Belum Ada Rombel' }}
                        </span>
                    </div>

                    @if(!empty($m->pindahan_dari_sekolah))
                        <div class="text-[11px] text-purple-700 bg-purple-50/60 p-2 rounded-lg border border-purple-100">
                            <span class="font-bold">Asal Sekolah:</span> {{ $m->pindahan_dari_sekolah }}
                        </div>
                    @endif

                    <div class="p-3 bg-surface-base rounded-xl border border-surface-border flex items-center justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <span class="text-[10px] text-muted-400 uppercase font-bold block">Orang Tua / Wali:</span>
                            <span class="font-medium text-ink-900 block truncate">
                                {{ $m->nama_kontak_wali }}
                            </span>
                            <span class="text-[11px] text-muted-500 font-mono block mt-0.5">
                                {{ $nomorWaEfektif ?? 'Tanpa nomor' }}
                            </span>
                        </div>

                        @if(!empty($nomorWaInternasional))
                            <a href="https://wa.me/{{ $nomorWaInternasional }}?text={{ urlencode('Halo Bapak/Ibu '.$m->nama_kontak_wali.' dari '.$m->nama_lengkap.', saya tutor pembimbing di '.setting('nama_lembaga', 'PKBM Pintar Berbakat').'.') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-2xs transition-colors min-h-[44px] shrink-0">
                                <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                                <span>Hubungi WA</span>
                            </a>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <x-komponen.ui.tombol tautan="{{ route('tutor.murid.detail', ['murid' => $m->id, 'tab' => 'tagihan']) }}" varian="secondary" ukuran="sm" ikon="wallet" kelas="w-full justify-center min-h-[44px]">
                            Detail Tagihan
                        </x-komponen.ui.tombol>
                        <x-komponen.ui.tombol tautan="{{ route('tutor.murid.detail', $m->id) }}" varian="primary" ukuran="sm" ikon="user" kelas="w-full justify-center min-h-[44px]">
                            Profil &amp; Nilai
                        </x-komponen.ui.tombol>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-muted-400">
                    <x-komponen.ikon nama="users" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                    Tidak ada data murid binaan yang cocok dengan kriteria filter pencarian.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    @if($daftarMurid->hasPages())
        <div class="mt-6 px-6 py-4 bg-white rounded-2xl border border-surface-border shadow-xs">
            {{ $daftarMurid->links() }}
        </div>
    @endif
@endsection
