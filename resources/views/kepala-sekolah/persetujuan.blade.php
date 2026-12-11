@extends('layouts.admin')

@section('judul_halaman', 'Pusat Persetujuan & Pengesahan Digital')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Pusat Persetujuan</span>
    </nav>
@endsection

@section('konten')
    @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 flex items-start gap-3">
            <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
            <div class="space-y-1">
                <div class="font-bold">Validasi tindakan pengesahan gagal:</div>
                <ul class="list-disc list-inside space-y-0.5 text-rose-800">
                    @foreach($errors->all() as $pesanError)
                        <li>{{ $pesanError }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-ink-900">Pusat Pengesahan &amp; Persetujuan Digital Pimpinan</h1>
            <p class="text-xs text-muted-600 mt-1">
                Otoritas resmi Kepala Sekolah untuk memeriksa, mengesahkan, atau mengembalikan e-Rapor, Slip Honorarium Tutor, dan Bundel LPJ BOSP dengan notifikasi dua arah.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.dashboard') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Dashboard
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Navigasi 4 Tab Persetujuan --}}
    <div class="bg-white border border-surface-border rounded-2xl p-2 mb-6 shadow-xs flex flex-wrap gap-1.5">
        @php
            $tabs = [
                'rapor'      => ['label' => 'Pengesahan e-Rapor', 'badge' => (int) ($badgePersetujuan['rapor'] ?? 0), 'ikon' => 'book'],
                'penggajian' => ['label' => 'Honorarium Tutor',   'badge' => (int) ($badgePersetujuan['penggajian'] ?? 0), 'ikon' => 'cash'],
                'bosp'       => ['label' => 'Bundel LPJ BOSP',    'badge' => (int) ($badgePersetujuan['bosp'] ?? 0), 'ikon' => 'bosp'],
                'riwayat'    => ['label' => 'Riwayat Pengesahan', 'badge' => null, 'ikon' => 'clock'],
            ];
        @endphp
        @foreach($tabs as $kodeTab => $infoTab)
            <a href="{{ route('kepala_sekolah.persetujuan.index', ['tab' => $kodeTab]) }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === $kodeTab ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                <x-komponen.ikon :nama="$infoTab['ikon']" kelas="w-4 h-4 shrink-0" />
                <span>{{ $infoTab['label'] }}</span>
                @if($infoTab['badge'] !== null)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold {{ $tab === $kodeTab ? 'bg-white/20 text-white' : ($infoTab['badge'] > 0 ? 'bg-rose-100 text-rose-800' : 'bg-slate-200 text-slate-700') }}">
                        {{ $infoTab['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- TAB 1: PENGESAHAN e-RAPOR --}}
    @if($tab === 'rapor')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Antrean e-Rapor Menunggu Pengesahan Kepala Sekolah</h2>
                    <p class="text-xs text-muted-500 mt-0.5">Pratinjau nilai akademik dan kehadiran murid sebelum mengesahkan dokumen rapor cetak resmi.</p>
                </div>
                <span class="text-xs font-bold font-mono px-3 py-1 rounded-full bg-indigo-50 text-indigo-800 border border-indigo-200 self-start sm:self-auto">
                    {{ $raporAntrean->total() }} Menunggu
                </span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Murid &amp; Identitas</th>
                            <th class="py-3 px-4">Rombel / Tahun Ajaran</th>
                            <th class="py-3 px-4">Wali Kelas</th>
                            <th class="py-3 px-4 text-center">Kehadiran</th>
                            <th class="py-3 px-4 text-right">Aksi Pimpinan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($raporAntrean as $rapor)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-ink-900">{{ $rapor->murid?->nama_lengkap ?? 'Murid' }}</div>
                                    <div class="text-[11px] font-mono text-muted-500">
                                        {{ $rapor->murid?->nomor_register ?? '-' }} | NISN: {{ $rapor->murid?->nisn ?? '-' }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-ink-900">{{ $rapor->rombel?->nama_rombel ?? '-' }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $rapor->tahunAjaran?->nama ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700">{{ $rapor->rombel?->waliTutor?->nama ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-center font-mono">
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 font-bold">{{ $rapor->persentase_kehadiran }}%</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col items-end gap-2">
                                        <div class="flex items-center gap-2">
                                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.rapor.pratinjau', $rapor->id) }}" varian="secondary" ukuran="xs" ikon="eye">
                                                Pratinjau
                                            </x-komponen.ui.tombol>
                                            <form action="{{ route('kepala_sekolah.persetujuan.rapor.sahkan', $rapor->id) }}" method="POST">
                                                @csrf
                                                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="xs" ikon="check">
                                                    Sahkan
                                                </x-komponen.ui.tombol>
                                            </form>
                                        </div>
                                        <form action="{{ route('kepala_sekolah.persetujuan.rapor.revisi', $rapor->id) }}" method="POST" class="flex items-center gap-1.5 w-full max-w-xs">
                                            @csrf
                                            <input type="text" name="catatan_kepsek" required placeholder="Alasan revisi rapor..." class="flex-1 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 bg-slate-50">
                                            <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="xs">
                                                Revisi
                                            </x-komponen.ui.tombol>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-muted-500">Tidak ada e-Rapor yang menunggu pengesahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($raporAntrean as $rapor)
                    <div class="p-4 rounded-2xl border border-surface-border bg-slate-50/70 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-bold text-ink-900">{{ $rapor->murid?->nama_lengkap ?? 'Murid' }}</div>
                                <div class="text-[11px] font-mono text-muted-500">{{ $rapor->murid?->nomor_register ?? '-' }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold font-mono bg-white border border-slate-200">
                                Hadir {{ $rapor->persentase_kehadiran }}%
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <div>Rombel: <strong class="text-ink-900">{{ $rapor->rombel?->nama_rombel ?? '-' }}</strong></div>
                            <div>Tahun Ajaran: <span class="text-ink-900">{{ $rapor->tahunAjaran?->nama ?? '-' }}</span></div>
                            <div>Wali Kelas: <span class="text-ink-900">{{ $rapor->rombel?->waliTutor?->nama ?? '-' }}</span></div>
                        </div>
                        <div class="flex flex-col gap-2 pt-2 border-t border-slate-200">
                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.rapor.pratinjau', $rapor->id) }}" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                Pratinjau Isi Rapor
                            </x-komponen.ui.tombol>
                            <form action="{{ route('kepala_sekolah.persetujuan.rapor.sahkan', $rapor->id) }}" method="POST" class="w-full">
                                @csrf
                                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="sm" ikon="check" kelas="w-full justify-center min-h-[44px]">
                                    Sahkan Rapor
                                </x-komponen.ui.tombol>
                            </form>
                            <form action="{{ route('kepala_sekolah.persetujuan.rapor.revisi', $rapor->id) }}" method="POST" class="w-full space-y-2 pt-1">
                                @csrf
                                <input type="text" name="catatan_kepsek" required placeholder="Tulis alasan revisi untuk Admin & Wali Kelas..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white min-h-[44px]">
                                <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="sm" kelas="w-full justify-center min-h-[44px]">
                                    Kirim Permintaan Revisi
                                </x-komponen.ui.tombol>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Tidak ada e-Rapor yang menunggu pengesahan.
                    </div>
                @endforelse
            </div>

            @if($raporAntrean->hasPages())
                <div class="mt-4">{{ $raporAntrean->links() }}</div>
            @endif
        </div>

        {{-- Daftar e-Rapor Sedang Direvisi --}}
        @if($raporRevisi->isNotEmpty())
            <div class="bg-white border border-rose-200 rounded-3xl p-5 sm:p-6 shadow-xs">
                <h3 class="text-sm font-bold text-rose-900 mb-3">e-Rapor Sedang Menunggu Perbaikan Tim Akademik ({{ $raporRevisi->count() }})</h3>
                <div class="space-y-2.5">
                    @foreach($raporRevisi as $rev)
                        <div class="p-3.5 rounded-2xl bg-rose-50/70 border border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-ink-900">{{ $rev->murid?->nama_lengkap ?? 'Murid' }} ({{ $rev->rombel?->nama_rombel ?? '-' }})</div>
                                <div class="text-[11px] text-rose-800 mt-0.5">Catatan Kepsek: {{ $rev->catatan_kepsek }}</div>
                            </div>
                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.rapor.pratinjau', $rev->id) }}" varian="secondary" ukuran="xs" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[40px]">
                                Lihat Rapor
                            </x-komponen.ui.tombol>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    {{-- TAB 2: PERSETUJUAN PENGGAJIAN TUTOR --}}
    @elseif($tab === 'penggajian')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Antrean Slip Honorarium Tutor Menunggu Persetujuan</h2>
                    <p class="text-xs text-muted-500 mt-0.5">Menyetujui slip akan otomatis mencatat pengeluaran ke Buku Kas Umum dan mengirim notifikasi ke Tutor.</p>
                </div>
                <span class="text-xs font-bold font-mono px-3 py-1 rounded-full bg-amber-50 text-amber-900 border border-amber-200 self-start sm:self-auto">
                    {{ $gajiAntrean->total() }} Menunggu
                </span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">No. Slip &amp; Periode</th>
                            <th class="py-3 px-4">Nama Tutor</th>
                            <th class="py-3 px-4 text-right">Honor Mengajar</th>
                            <th class="py-3 px-4 text-right">Tambahan / Potongan</th>
                            <th class="py-3 px-4 text-right">Grand Total</th>
                            <th class="py-3 px-4 text-right">Aksi Pimpinan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($gajiAntrean as $gaji)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4">
                                    <div class="font-mono font-bold text-ink-900">{{ $gaji->nomor_slip }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $gaji->nama_periode }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-ink-900">{{ $gaji->tutor?->nama ?? 'Tutor' }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $gaji->sk?->nomor_sk ?? 'SK Tarif Aktif' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono">Rp {{ number_format((float) $gaji->total_honor_tutorial, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-right font-mono text-[11px]">
                                    <div class="text-emerald-700">+ Rp {{ number_format((float) $gaji->total_honor_tambahan, 0, ',', '.') }}</div>
                                    <div class="text-rose-700">- Rp {{ number_format((float) $gaji->total_potongan, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700">
                                    Rp {{ number_format((float) $gaji->grand_total_diterima, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col items-end gap-2">
                                        <div class="flex items-center gap-2">
                                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.penggajian.pratinjau', $gaji->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="eye">
                                                Pratinjau Slip
                                            </x-komponen.ui.tombol>
                                            <form action="{{ route('kepala_sekolah.persetujuan.penggajian.setujui', $gaji->id) }}" method="POST">
                                                @csrf
                                                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="xs" ikon="check">
                                                    Setujui &amp; Catat Kas
                                                </x-komponen.ui.tombol>
                                            </form>
                                        </div>
                                        <form action="{{ route('kepala_sekolah.persetujuan.penggajian.revisi', $gaji->id) }}" method="POST" class="flex items-center gap-1.5 w-full max-w-xs">
                                            @csrf
                                            <input type="text" name="catatan_kepsek" required placeholder="Catatan koreksi untuk Admin..." class="flex-1 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 bg-slate-50">
                                            <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="xs">
                                                Revisi
                                            </x-komponen.ui.tombol>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-muted-500">Tidak ada draf slip gaji yang menunggu persetujuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($gajiAntrean as $gaji)
                    <div class="p-4 rounded-2xl border border-surface-border bg-slate-50/70 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-bold text-ink-900">{{ $gaji->tutor?->nama ?? 'Tutor' }}</div>
                                <div class="text-[11px] font-mono text-muted-500">{{ $gaji->nomor_slip }} | {{ $gaji->nama_periode }}</div>
                            </div>
                            <span class="text-sm font-mono font-bold text-emerald-700">Rp {{ number_format((float) $gaji->grand_total_diterima, 0, ',', '.') }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 text-[11px] bg-white p-2.5 rounded-xl border border-slate-200">
                            <div>
                                <span class="text-slate-500 block">Tutorial</span>
                                <span class="font-mono font-bold text-slate-900">Rp {{ number_format((float) $gaji->total_honor_tutorial, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Tambahan</span>
                                <span class="font-mono font-bold text-emerald-700">+{{ number_format((float) $gaji->total_honor_tambahan, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Potongan</span>
                                <span class="font-mono font-bold text-rose-700">-{{ number_format((float) $gaji->total_potongan, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2 pt-2 border-t border-slate-200">
                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.penggajian.pratinjau', $gaji->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                Pratinjau Slip Gaji
                            </x-komponen.ui.tombol>
                            <form action="{{ route('kepala_sekolah.persetujuan.penggajian.setujui', $gaji->id) }}" method="POST" class="w-full">
                                @csrf
                                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full justify-center min-h-[44px]">
                                    Setujui &amp; Catat ke Buku Kas
                                </x-komponen.ui.tombol>
                            </form>
                            <form action="{{ route('kepala_sekolah.persetujuan.penggajian.revisi', $gaji->id) }}" method="POST" class="w-full space-y-2 pt-1">
                                @csrf
                                <input type="text" name="catatan_kepsek" required placeholder="Catatan koreksi untuk Admin Keuangan..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white min-h-[44px]">
                                <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="sm" kelas="w-full justify-center min-h-[44px]">
                                    Kembalikan untuk Revisi
                                </x-komponen.ui.tombol>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Tidak ada draf slip gaji yang menunggu persetujuan.
                    </div>
                @endforelse
            </div>

            @if($gajiAntrean->hasPages())
                <div class="mt-4">{{ $gajiAntrean->links() }}</div>
            @endif
        </div>

        {{-- Daftar Slip Gaji Sedang Direvisi oleh Admin --}}
        @if($gajiRevisi->isNotEmpty())
            <div class="bg-white border border-amber-200 rounded-3xl p-5 sm:p-6 shadow-xs">
                <h3 class="text-sm font-bold text-amber-900 mb-3">Slip Gaji Sedang Menunggu Perbaikan Admin Keuangan ({{ $gajiRevisi->count() }})</h3>
                <div class="space-y-2.5">
                    @foreach($gajiRevisi as $revGaji)
                        <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-ink-900">{{ $revGaji->tutor?->nama ?? 'Tutor' }} ({{ $revGaji->nomor_slip }} - {{ $revGaji->nama_periode }})</div>
                                <div class="text-[11px] text-amber-900 mt-0.5">Catatan Kepsek: {{ $revGaji->catatan_revisi_kepsek }}</div>
                            </div>
                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.penggajian.pratinjau', $revGaji->id) }}" target="_blank" varian="secondary" ukuran="xs" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[40px]">
                                Pratinjau Draf
                            </x-komponen.ui.tombol>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    {{-- TAB 3: PENGESAHAN BUNDEL LPJ BOSP --}}
    @elseif($tab === 'bosp')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-ink-900">Antrean Bundel LPJ BOSP Menunggu Pengesahan</h2>
                    <p class="text-xs text-muted-500 mt-0.5">Periksa kelengkapan berkas kompilasi PDF LPJ BOSP sebelum disahkan untuk pelaporan resmi.</p>
                </div>
                <span class="text-xs font-bold font-mono px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 self-start sm:self-auto">
                    {{ $bospAntrean->total() }} Menunggu
                </span>
            </div>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Nama Bundel LPJ</th>
                            <th class="py-3 px-4 text-center">Tahun / Tahap</th>
                            <th class="py-3 px-4 text-center">Halaman &amp; Ukuran</th>
                            <th class="py-3 px-4">Dikompilasi Oleh</th>
                            <th class="py-3 px-4 text-right">Aksi Pimpinan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($bospAntrean as $bosp)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3.5 px-4 font-bold text-ink-900">{{ $bosp->nama_bundel ?: ('LPJ BOSP ' . $bosp->tahun_anggaran) }}</td>
                                <td class="py-3.5 px-4 text-center font-mono">{{ $bosp->tahun_anggaran }} ({{ strtoupper((string) $bosp->tahap) }})</td>
                                <td class="py-3.5 px-4 text-center font-mono">{{ $bosp->total_halaman }} Hal | {{ $bosp->ukuran_formatted }}</td>
                                <td class="py-3.5 px-4 text-slate-700">{{ $bosp->kompilator?->nama ?? 'Sistem' }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col items-end gap-2">
                                        <div class="flex items-center gap-2">
                                            @if(!empty($bosp->file_bundel_pdf_path))
                                                <x-komponen.ui.tombol tautan="{{ $bosp->url_download }}" target="_blank" varian="secondary" ukuran="xs" ikon="eye">
                                                    Pratinjau PDF
                                                </x-komponen.ui.tombol>
                                            @endif
                                            <form action="{{ route('kepala_sekolah.persetujuan.bosp.sahkan', $bosp->id) }}" method="POST">
                                                @csrf
                                                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="xs" ikon="check">
                                                    Sahkan LPJ
                                                </x-komponen.ui.tombol>
                                            </form>
                                        </div>
                                        <form action="{{ route('kepala_sekolah.persetujuan.bosp.revisi', $bosp->id) }}" method="POST" class="flex items-center gap-1.5 w-full max-w-xs">
                                            @csrf
                                            <input type="text" name="catatan_kepsek" required placeholder="Alasan revisi bundel LPJ..." class="flex-1 px-2.5 py-1.5 text-[11px] rounded-lg border border-slate-200 bg-slate-50">
                                            <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="xs">
                                                Revisi
                                            </x-komponen.ui.tombol>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-muted-500">Tidak ada bundel LPJ BOSP yang menunggu pengesahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($bospAntrean as $bosp)
                    <div class="p-4 rounded-2xl border border-surface-border bg-slate-50/70 space-y-3">
                        <div>
                            <div class="text-sm font-bold text-ink-900">{{ $bosp->nama_bundel ?: ('LPJ BOSP ' . $bosp->tahun_anggaran) }}</div>
                            <div class="text-[11px] font-mono text-muted-500 mt-0.5">
                                Tahun {{ $bosp->tahun_anggaran }} | {{ $bosp->total_halaman }} Hal | {{ $bosp->ukuran_formatted }}
                            </div>
                        </div>
                        <div class="flex flex-col gap-2 pt-2 border-t border-slate-200">
                            @if(!empty($bosp->file_bundel_pdf_path))
                                <x-komponen.ui.tombol tautan="{{ $bosp->url_download }}" target="_blank" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Pratinjau PDF LPJ
                                </x-komponen.ui.tombol>
                            @endif
                            <form action="{{ route('kepala_sekolah.persetujuan.bosp.sahkan', $bosp->id) }}" method="POST" class="w-full">
                                @csrf
                                <x-komponen.ui.tombol tipe="submit" varian="emerald" ukuran="sm" ikon="check" kelas="w-full justify-center min-h-[44px]">
                                    Sahkan Bundel LPJ
                                </x-komponen.ui.tombol>
                            </form>
                            <form action="{{ route('kepala_sekolah.persetujuan.bosp.revisi', $bosp->id) }}" method="POST" class="w-full space-y-2 pt-1">
                                @csrf
                                <input type="text" name="catatan_kepsek" required placeholder="Catatan revisi LPJ BOSP untuk Admin..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white min-h-[44px]">
                                <x-komponen.ui.tombol tipe="submit" varian="amber" ukuran="sm" kelas="w-full justify-center min-h-[44px]">
                                    Minta Revisi Bundel
                                </x-komponen.ui.tombol>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Tidak ada bundel LPJ BOSP yang menunggu pengesahan.
                    </div>
                @endforelse
            </div>

            @if($bospAntrean->hasPages())
                <div class="mt-4">{{ $bospAntrean->links() }}</div>
            @endif
        </div>

        @if($bospRevisi->isNotEmpty())
            <div class="bg-white border border-rose-200 rounded-3xl p-5 sm:p-6 shadow-xs">
                <h3 class="text-sm font-bold text-rose-900 mb-3">Bundel LPJ BOSP Sedang Menunggu Revisi Admin ({{ $bospRevisi->count() }})</h3>
                <div class="space-y-2.5">
                    @foreach($bospRevisi as $revBosp)
                        <div class="p-3.5 rounded-2xl bg-rose-50/70 border border-rose-200">
                            <div class="text-xs font-bold text-ink-900">{{ $revBosp->nama_bundel ?: ('LPJ BOSP ' . $revBosp->tahun_anggaran) }}</div>
                            <div class="text-[11px] text-rose-800 mt-0.5">Catatan Kepsek: {{ $revBosp->catatan_kepsek }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    {{-- TAB 4: RIWAYAT PENGESAHAN & REVISI --}}
    @else
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4">Riwayat Keputusan Pengesahan &amp; Revisi Kepala Sekolah</h2>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Aktor Pimpinan</th>
                            <th class="py-3 px-4">Tindakan</th>
                            <th class="py-3 px-4">Modul</th>
                            <th class="py-3 px-4 text-center">Target ID</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($riwayatLog as $log)
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-4 font-mono text-slate-600">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td class="py-3 px-4 font-bold text-ink-900">{{ $log->pengguna?->nama ?? 'Kepala Sekolah' }}</td>
                                <td class="py-3 px-4">
                                    @php
                                        $isRevisi = str_contains((string) $log->tindakan, 'revisi');
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $isRevisi ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }}">
                                        {{ strtoupper(str_replace('_', ' ', (string) $log->tindakan)) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 uppercase font-mono text-[11px] text-slate-600">{{ $log->modul }}</td>
                                <td class="py-3 px-4 text-center font-mono text-slate-500">#{{ $log->target_id ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-muted-500">Belum ada riwayat pengesahan Kepala Sekolah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-2.5">
                @forelse($riwayatLog as $log)
                    @php $isRevisi = str_contains((string) $log->tindakan, 'revisi'); @endphp
                    <div class="p-3.5 rounded-2xl border border-surface-border bg-slate-50/70 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $isRevisi ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }}">
                                {{ strtoupper(str_replace('_', ' ', (string) $log->tindakan)) }}
                            </span>
                            <span class="text-[11px] font-mono text-slate-500">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}</span>
                        </div>
                        <div class="text-xs font-bold text-ink-900">{{ $log->pengguna?->nama ?? 'Kepala Sekolah' }}</div>
                        <div class="text-[11px] text-slate-500 font-mono">Modul: {{ $log->modul }} | Target #{{ $log->target_id ?? '-' }}</div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada riwayat pengesahan Kepala Sekolah.
                    </div>
                @endforelse
            </div>

            @if($riwayatLog->hasPages())
                <div class="mt-4">{{ $riwayatLog->links() }}</div>
            @endif
        </div>
    @endif
@endsection
