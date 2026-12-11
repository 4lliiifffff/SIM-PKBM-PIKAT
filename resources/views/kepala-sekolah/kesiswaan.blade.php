@extends('layouts.admin')

@section('judul_halaman', 'Pemantauan Kesiswaan, PMB & Dapodik')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Kesiswaan &amp; PMB</span>
    </nav>
@endsection

@section('konten')
@php
    $opsiProgram = ['' => 'Semua Program Kesetaraan'];
    foreach ($daftarProgram as $prog) {
        $opsiProgram[$prog->nama] = $prog->nama;
    }
    $opsiStatusMurid = [
        '' => 'Semua Status Murid',
        'aktif' => 'Aktif',
        'lulus' => 'Lulus',
        'keluar' => 'Keluar',
        'mutasi' => 'Mutasi',
    ];
    $opsiStatusPmb = [
        '' => 'Semua Status PMB',
        'baru' => 'Baru',
        'menunggu' => 'Menunggu Verifikasi',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];
@endphp

    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-ink-900">Pemantauan Kesiswaan, PMB &amp; Dapodik</h1>
            <p class="text-xs text-muted-600 mt-1">
                Pengawasan Buku Induk Register Abadi Murid (Paket A, B, dan C), pendaftar PMB Online, dan status konfirmasi Dapodik murid pindahan.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.akademik') }}" varian="secondary" ukuran="sm" ikon="academic" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Lihat Rombongan Belajar
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Grid KPI Kesiswaan (SSOT identik Admin) --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4 mb-6">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Murid Aktif',
            'nilai'   => number_format((int) ($ringkasanMurid['murid_aktif'] ?? 0), 0, ',', '.'),
            'subteks' => 'Total ' . ($ringkasanMurid['total_murid'] ?? 0) . ' terdaftar',
            'warna'   => 'sky',
            'icon'    => 'users',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Lulusan / Alumni',
            'nilai'   => number_format((int) ($ringkasanMurid['murid_lulus'] ?? 0), 0, ',', '.'),
            'subteks' => ($ringkasanMurid['murid_dikunci'] ?? 0) . ' berkas terkunci',
            'warna'   => 'emerald',
            'icon'    => 'badge-check',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Belum Masuk Rombel',
            'nilai'   => number_format((int) ($ringkasanMurid['murid_belum_rombel'] ?? 0), 0, ',', '.'),
            'subteks' => 'Murid aktif perlu penempatan',
            'warna'   => ((int) ($ringkasanMurid['murid_belum_rombel'] ?? 0)) > 0 ? 'rose' : 'emerald',
            'icon'    => 'alert',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Antrean PMB Baru',
            'nilai'   => number_format((int) ($ringkasanPmbDapodik['pmb_menunggu'] ?? 0), 0, ',', '.'),
            'subteks' => 'Total ' . ($ringkasanPmbDapodik['pmb_total'] ?? 0) . ' pendaftar',
            'warna'   => 'indigo',
            'icon'    => 'user-plus',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Dapodik Menunggu',
            'nilai'   => number_format((int) ($ringkasanPmbDapodik['dapodik_menunggu'] ?? 0), 0, ',', '.'),
            'subteks' => ($ringkasanPmbDapodik['dapodik_terkonfirmasi'] ?? 0) . ' terkonfirmasi',
            'warna'   => 'amber',
            'icon'    => 'shield',
        ])
    </div>

    {{-- Navigasi 3 Tab Kesiswaan --}}
    <div class="bg-white border border-surface-border rounded-2xl p-2 mb-6 shadow-xs flex flex-wrap gap-1.5">
        <a href="{{ route('kepala_sekolah.kesiswaan.index', ['tab' => 'buku_induk']) }}"
           class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'buku_induk' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="book" kelas="w-4 h-4" />
            <span>Buku Induk Murid</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'buku_induk' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $ringkasanMurid['total_murid'] ?? 0 }}</span>
        </a>
        <a href="{{ route('kepala_sekolah.kesiswaan.index', ['tab' => 'pmb']) }}"
           class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'pmb' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="user-plus" kelas="w-4 h-4" />
            <span>Pendaftaran PMB</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'pmb' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $ringkasanPmbDapodik['pmb_total'] ?? 0 }}</span>
        </a>
        <a href="{{ route('kepala_sekolah.kesiswaan.index', ['tab' => 'dapodik']) }}"
           class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'dapodik' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="shield" kelas="w-4 h-4" />
            <span>Verifikasi Dapodik</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'dapodik' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $ringkasanPmbDapodik['dapodik_total_pindahan'] ?? 0 }}</span>
        </a>
    </div>

    {{-- TAB 1: BUKU INDUK MURID --}}
    @if($tab === 'buku_induk')
        {{-- Filter Pencarian --}}
        <form action="{{ route('kepala_sekolah.kesiswaan.index') }}" method="GET" class="bg-white border border-surface-border rounded-2xl p-4 mb-6 shadow-xs">
            <input type="hidden" name="tab" value="buku_induk">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Cari Murid</label>
                    <div class="relative">
                        <x-komponen.ikon nama="search" kelas="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input type="text" name="q" value="{{ $q }}" placeholder="Nama lengkap, NISN, NIS, NIK, atau Nomor Register..."
                               class="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:border-slate-900 focus:outline-none min-h-[40px]">
                    </div>
                </div>
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="program"
                        label="Program Kesetaraan"
                        :opsi="$opsiProgram"
                        :value="$program"
                        placeholder="Semua Program"
                    />
                </div>
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="status"
                        label="Status Murid"
                        :opsi="$opsiStatusMurid"
                        :value="$statusMurid"
                        placeholder="Semua Status"
                    />
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-end gap-2 mt-3 pt-3 border-t border-slate-100">
                @if($q !== '' || $program !== '' || $statusMurid !== '')
                    <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.index', ['tab' => 'buku_induk']) }}" varian="secondary" ukuran="sm" ikon="refresh" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Reset Filter
                    </x-komponen.ui.tombol>
                @endif
                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="filter" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Terapkan Filter
                </x-komponen.ui.tombol>
            </div>
        </form>

        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-ink-900">Daftar Buku Induk Register Abadi Murid</h2>
                <span class="text-xs font-mono font-bold text-slate-500">{{ $daftarMurid->total() }} Murid</span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Identitas Murid</th>
                            <th class="py-3 px-4">No. Register / NISN / NIS</th>
                            <th class="py-3 px-4">Program &amp; Tingkat</th>
                            <th class="py-3 px-4">Wali Murid</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($daftarMurid as $m)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-ink-900">{{ $m->nama_lengkap }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $m->dokumen->count() }} Berkas | {{ $m->rapor->count() }} Rapor</div>
                                </td>
                                <td class="py-3 px-4 font-mono text-[11px]">
                                    <div class="font-bold text-ink-900">{{ $m->nomor_register ?? '-' }}</div>
                                    <div class="text-muted-500">NISN: {{ $m->nisn ?: '-' }} | NIS: {{ $m->nomor_induk ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-ink-900">{{ $m->program_pendidikan ?: '-' }}</div>
                                    <div class="text-[11px] text-muted-500">Tingkat {{ $m->tingkat_kelas ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-4 text-slate-700">{{ $m->wali?->nama ?? ($m->nama_ayah ?: ($m->nama_ibu ?: '-')) }}</td>
                                <td class="py-3 px-4 text-center">
                                    @php
                                        $badgeStatus = match ($m->status_murid) {
                                            'aktif' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                            'lulus' => 'bg-sky-50 text-sky-800 border-sky-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border uppercase {{ $badgeStatus }}">
                                        {{ $m->status_murid ?? 'aktif' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.detail', $m->id) }}" varian="action-view" ukuran="xs" ikon="eye">
                                            Detail
                                        </x-komponen.ui.tombol>
                                        <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.cetak', $m->id) }}" target="_blank" varian="action-print" ukuran="xs" ikon="printer">
                                            Cetak A4
                                        </x-komponen.ui.tombol>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-muted-500">Tidak ada data murid yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($daftarMurid as $m)
                    @php
                        $badgeStatus = match ($m->status_murid) {
                            'aktif' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'lulus' => 'bg-sky-50 text-sky-800 border-sky-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <div class="p-4 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-ink-900 truncate">{{ $m->nama_lengkap }}</div>
                                <div class="text-[11px] font-mono text-muted-500">{{ $m->nomor_register ?? '-' }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border uppercase shrink-0 {{ $badgeStatus }}">
                                {{ $m->status_murid ?? 'aktif' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <div>Program: <strong class="text-ink-900">{{ $m->program_pendidikan ?: '-' }}</strong> (Tingkat {{ $m->tingkat_kelas ?: '-' }})</div>
                            <div>NISN / NIS: <span class="font-mono text-ink-900">{{ $m->nisn ?: '-' }} / {{ $m->nomor_induk ?: '-' }}</span></div>
                            <div>Wali: <span class="text-ink-900">{{ $m->wali?->nama ?? ($m->nama_ayah ?: '-') }}</span></div>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-slate-200">
                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.detail', $m->id) }}" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                Detail Buku Induk
                            </x-komponen.ui.tombol>
                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.cetak', $m->id) }}" target="_blank" varian="primary" ukuran="sm" ikon="printer" kelas="w-full justify-center min-h-[44px]">
                                Cetak A4
                            </x-komponen.ui.tombol>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Tidak ada data murid yang sesuai dengan filter.
                    </div>
                @endforelse
            </div>

            @if($daftarMurid->hasPages())
                <div class="mt-4">{{ $daftarMurid->links() }}</div>
            @endif
        </div>

    {{-- TAB 2: PENDAFTARAN PMB ONLINE --}}
    @elseif($tab === 'pmb')
        <form action="{{ route('kepala_sekolah.kesiswaan.index') }}" method="GET" class="bg-white border border-surface-border rounded-2xl p-4 mb-6 shadow-xs">
            <input type="hidden" name="tab" value="pmb">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 mb-1">Cari Calon Murid</label>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Nama calon murid atau nomor PMB..."
                           class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:border-slate-900 min-h-[40px]">
                </div>
                <div>
                    <x-komponen.ui.dropdown-searchable
                        name="status_pmb"
                        label="Status Pendaftaran"
                        :opsi="$opsiStatusPmb"
                        :value="$statusPmb"
                        placeholder="Semua Status PMB"
                    />
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="filter" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Saring PMB
                    </x-komponen.ui.tombol>
                </div>
            </div>
        </form>

        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-ink-900">Monitoring Pendaftar Penerimaan Murid Baru (PMB)</h2>
                <span class="text-xs font-mono font-bold text-slate-500">{{ $daftarPmb->total() }} Pendaftar</span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">No. Pendaftaran</th>
                            <th class="py-3 px-4">Nama Calon Murid</th>
                            <th class="py-3 px-4">Program Tujuan</th>
                            <th class="py-3 px-4">Kontak / Domisili</th>
                            <th class="py-3 px-4 text-center">Tanggal Daftar</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($daftarPmb as $pmb)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-4 font-mono font-bold text-ink-900">{{ $pmb->nomor_pendaftaran }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-ink-900">{{ $pmb->nama_lengkap }}</div>
                                    <div class="text-[11px] text-muted-500 font-mono">NIK: {{ $pmb->nik ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-4 font-semibold text-ink-900">{{ $pmb->tujuan_program ?: '-' }}</td>
                                <td class="py-3 px-4 text-slate-600">
                                    <div>{{ $pmb->nomor_wa ?: '-' }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $pmb->domisili_saat_ini ?: ($pmb->daerah_asal ?: '-') }}</div>
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-slate-500">{{ $pmb->created_at ? $pmb->created_at->format('d/m/Y') : '-' }}</td>
                                <td class="py-3 px-4 text-center">
                                    @php
                                        $badgePmb = match ($pmb->status) {
                                            'diterima' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                            'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                                            default => 'bg-amber-50 text-amber-800 border-amber-200',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border uppercase {{ $badgePmb }}">{{ $pmb->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-muted-500">Belum ada data pendaftar PMB.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($daftarPmb as $pmb)
                    @php
                        $badgePmb = match ($pmb->status) {
                            'diterima' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                            default => 'bg-amber-50 text-amber-800 border-amber-200',
                        };
                    @endphp
                    <div class="p-4 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-bold text-ink-900">{{ $pmb->nama_lengkap }}</div>
                                <div class="text-[11px] font-mono text-muted-500">{{ $pmb->nomor_pendaftaran }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border uppercase {{ $badgePmb }}">{{ $pmb->status }}</span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <div>Program Tujuan: <strong class="text-ink-900">{{ $pmb->tujuan_program ?: '-' }}</strong></div>
                            <div>WA / Domisili: <span class="text-ink-900">{{ $pmb->nomor_wa ?: '-' }} | {{ $pmb->domisili_saat_ini ?: '-' }}</span></div>
                            <div>Tanggal Daftar: <span class="font-mono text-ink-900">{{ $pmb->created_at ? $pmb->created_at->format('d/m/Y') : '-' }}</span></div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada data pendaftar PMB.
                    </div>
                @endforelse
            </div>

            @if($daftarPmb->hasPages())
                <div class="mt-4">{{ $daftarPmb->links() }}</div>
            @endif
        </div>

    {{-- TAB 3: MONITORING DAPODIK MURID PINDAHAN --}}
    @else
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Monitoring Verifikasi Dapodik Murid Pindahan</h2>
                    <p class="text-xs text-muted-500 mt-0.5">Memantau status penarikan dan konfirmasi data Dapodik dari satuan pendidikan asal.</p>
                </div>
                <span class="text-xs font-mono font-bold text-slate-500">{{ $daftarDapodik->total() }} Data</span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Nama Murid</th>
                            <th class="py-3 px-4">NISN / Register</th>
                            <th class="py-3 px-4">Asal Sekolah Pindahan</th>
                            <th class="py-3 px-4">Program &amp; Tingkat</th>
                            <th class="py-3 px-4 text-center">Status Dapodik</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($daftarDapodik as $dp)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-4 font-bold text-ink-900">{{ $dp->nama_lengkap }}</td>
                                <td class="py-3 px-4 font-mono text-[11px]">{{ $dp->nisn ?: '-' }} / {{ $dp->nomor_register }}</td>
                                <td class="py-3 px-4 text-slate-700">{{ $dp->pindahan_dari_sekolah ?: '-' }}</td>
                                <td class="py-3 px-4">{{ $dp->program_pendidikan }} (Kelas {{ $dp->tingkat_kelas }})</td>
                                <td class="py-3 px-4 text-center">
                                    @php
                                        $badgeDp = $dp->status_konfirmasi_dapodik === 'terkonfirmasi'
                                            ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                                            : 'bg-amber-50 text-amber-800 border-amber-200';
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border uppercase {{ $badgeDp }}">
                                        {{ str_replace('_', ' ', (string) $dp->status_konfirmasi_dapodik) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.detail', $dp->id) }}" varian="action-view" ukuran="xs" ikon="eye">
                                        Lihat Profil
                                    </x-komponen.ui.tombol>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-muted-500">Tidak ada data murid pindahan yang memerlukan verifikasi Dapodik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($daftarDapodik as $dp)
                    @php
                        $badgeDp = $dp->status_konfirmasi_dapodik === 'terkonfirmasi'
                            ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                            : 'bg-amber-50 text-amber-800 border-amber-200';
                    @endphp
                    <div class="p-4 rounded-2xl border border-surface-border bg-slate-50/70 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="text-sm font-bold text-ink-900">{{ $dp->nama_lengkap }}</div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border uppercase shrink-0 {{ $badgeDp }}">
                                {{ str_replace('_', ' ', (string) $dp->status_konfirmasi_dapodik) }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <div>Asal Sekolah: <strong class="text-ink-900">{{ $dp->pindahan_dari_sekolah ?: '-' }}</strong></div>
                            <div>NISN: <span class="font-mono text-ink-900">{{ $dp->nisn ?: '-' }}</span></div>
                        </div>
                        <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.detail', $dp->id) }}" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                            Buka Detail Buku Induk
                        </x-komponen.ui.tombol>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Tidak ada data murid pindahan yang memerlukan verifikasi Dapodik.
                    </div>
                @endforelse
            </div>

            @if($daftarDapodik->hasPages())
                <div class="mt-4">{{ $daftarDapodik->links() }}</div>
            @endif
        </div>
    @endif
@endsection
