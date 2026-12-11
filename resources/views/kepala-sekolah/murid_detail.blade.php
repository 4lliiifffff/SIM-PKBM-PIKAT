@extends('layouts.admin')

@section('judul_halaman', 'Detail Buku Induk Murid')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <a href="{{ route('kepala_sekolah.kesiswaan.index') }}" class="hover:text-ink-900 transition-colors">Kesiswaan</a>
        <span>/</span>
        <span class="font-medium text-ink-900 truncate max-w-[180px] sm:max-w-xs">{{ $murid->nama_lengkap }}</span>
    </nav>
@endsection

@section('konten')
@php
    $persenLengkap = (int) ($kelengkapan['persentase'] ?? 0);
    $rincianBagian = $kelengkapan['rincian_bagian'] ?? [];
@endphp

    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                @if(!empty($murid->pasfoto_url))
                    <img src="{{ asset('storage/' . ltrim((string) $murid->pasfoto_url, '/')) }}" alt="Pasfoto {{ $murid->nama_lengkap }}" class="w-full h-full object-cover">
                @else
                    <x-komponen.ikon nama="user" kelas="w-8 h-8 text-slate-400" />
                @endif
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold text-ink-900 truncate">{{ $murid->nama_lengkap }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $murid->status_murid === 'aktif' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                        {{ $murid->status_murid ?? 'aktif' }}
                    </span>
                    @if($murid->is_dikunci)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                            Data Terkunci Permanen
                        </span>
                    @endif
                </div>
                <p class="text-xs font-mono text-muted-600 mt-1">
                    Register: {{ $murid->nomor_register }} | NISN: {{ $murid->nisn ?: '-' }} | NIS: {{ $murid->nomor_induk ?: '-' }}
                </p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.index') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Daftar
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.cetak', $murid->id) }}" target="_blank" varian="primary" ukuran="sm" ikon="printer" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Cetak Buku Induk (A4)
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Bar Skor Kelengkapan Buku Induk A s.d. L --}}
    <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
            <div>
                <h2 class="text-sm font-bold text-ink-900">Kelengkapan Buku Induk Register Abadi (Bagian A s.d. L)</h2>
                <p class="text-xs text-muted-500 mt-0.5">{{ $kelengkapan['terisi'] ?? 0 }} dari {{ $kelengkapan['total_kolom'] ?? 0 }} indikator data utama terisi.</p>
            </div>
            <span class="text-sm font-mono font-black {{ $persenLengkap >= 75 ? 'text-emerald-700' : 'text-amber-700' }}">{{ $persenLengkap }}%</span>
        </div>
        <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden mb-4">
            <div class="h-full rounded-full {{ $persenLengkap >= 75 ? 'bg-emerald-500' : 'bg-amber-500' }}" style="width: {{ $persenLengkap }}%"></div>
        </div>
        @if(!empty($rincianBagian))
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2">
                @foreach($rincianBagian as $kodeBag => $infoBag)
                    <div class="p-2 rounded-xl border text-[11px] {{ $infoBag['lengkap'] ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                        <div class="font-bold font-mono">Bag. {{ $kodeBag }} ({{ $infoBag['persentase'] }}%)</div>
                        <div class="truncate text-[10px]">{{ $infoBag['nama'] }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Grid Profil Data Pribadi, Orang Tua, & Akademik --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4 flex items-center gap-2">
                <x-komponen.ikon nama="user" kelas="w-4 h-4 text-sky-600" />
                <span>Data Pribadi &amp; Kependudukan</span>
            </h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div><dt class="text-slate-500">NIK</dt><dd class="font-mono font-bold text-ink-900">{{ $murid->nik ?: '-' }}</dd></div>
                <div><dt class="text-slate-500">Jenis Kelamin</dt><dd class="font-semibold text-ink-900">{{ $murid->jenis_kelamin === 'L' ? 'Laki-laki' : ($murid->jenis_kelamin === 'P' ? 'Perempuan' : ($murid->jenis_kelamin ?: '-')) }}</dd></div>
                <div><dt class="text-slate-500">Tempat, Tanggal Lahir</dt><dd class="font-semibold text-ink-900">{{ $murid->tempat_lahir ?: '-' }}, {{ $murid->tanggal_lahir ? \Illuminate\Support\Carbon::parse($murid->tanggal_lahir)->format('d/m/Y') : '-' }}</dd></div>
                <div><dt class="text-slate-500">Agama / Kewarganegaraan</dt><dd class="font-semibold text-ink-900">{{ $murid->agama ?: '-' }} / {{ $murid->kewarganegaraan ?: 'WNI' }}</dd></div>
                <div><dt class="text-slate-500">Program &amp; Tingkat</dt><dd class="font-bold text-ink-900">{{ $murid->program_pendidikan ?: '-' }} (Tingkat {{ $murid->tingkat_kelas ?: '-' }})</dd></div>
                <div><dt class="text-slate-500">Kontak WhatsApp / Email</dt><dd class="font-mono text-ink-900">{{ $murid->nomor_wa ?: '-' }} | {{ $murid->email ?: '-' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-slate-500">Alamat Lengkap</dt><dd class="text-ink-900">{{ $murid->alamat_lengkap ?: '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4 flex items-center gap-2">
                <x-komponen.ikon nama="users" kelas="w-4 h-4 text-indigo-600" />
                <span>Data Orang Tua, Wali &amp; Pendidikan Asal</span>
            </h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div><dt class="text-slate-500">Nama Ayah / Pekerjaan</dt><dd class="font-semibold text-ink-900">{{ $murid->nama_ayah ?: '-' }} ({{ $murid->pekerjaan_ayah ?: '-' }})</dd></div>
                <div><dt class="text-slate-500">Nama Ibu / Pekerjaan</dt><dd class="font-semibold text-ink-900">{{ $murid->nama_ibu ?: '-' }} ({{ $murid->pekerjaan_ibu ?: '-' }})</dd></div>
                <div><dt class="text-slate-500">Akun Orang Tua / Wali Tertaut</dt><dd class="font-bold text-ink-900">{{ $murid->wali?->nama ?? ($murid->nama_wali ?: 'Belum Tertaut') }}</dd></div>
                <div><dt class="text-slate-500">Status Dapodik</dt><dd class="font-semibold text-ink-900 uppercase">{{ str_replace('_', ' ', (string) ($murid->status_konfirmasi_dapodik ?: 'bukan_pindahan')) }}</dd></div>
                <div><dt class="text-slate-500">Lulusan / Sekolah Asal</dt><dd class="font-semibold text-ink-900">{{ $murid->pendidikan_sebelumnya_lulusan ?: ($murid->pindahan_dari_sekolah ?: '-') }}</dd></div>
                <div><dt class="text-slate-500">Nomor STTB / Ijazah Asal</dt><dd class="font-mono text-ink-900">{{ $murid->pendidikan_sebelumnya_nomor_sttb ?: '-' }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Grid Dokumen Kesiswaan & Riwayat e-Rapor --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Dokumen Kesiswaan --}}
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-ink-900">Arsip Berkas Kesiswaan</h2>
                <span class="text-xs font-mono font-bold text-slate-500">{{ $murid->dokumen->count() }} Berkas</span>
            </div>
            @if($murid->dokumen->isNotEmpty())
                <div class="space-y-2.5">
                    @foreach($murid->dokumen as $dok)
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-ink-900 truncate">{{ $dok->label_jenis_dokumen }}</div>
                                <div class="text-[11px] text-muted-500 truncate">{{ $dok->nama_berkas }}</div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <x-komponen.ui.tombol tautan="{{ route('dokumen_kesiswaan.buka', $dok->id) }}" target="_blank" varian="action-view" ukuran="xs" ikon="eye">
                                    Buka
                                </x-komponen.ui.tombol>
                                <x-komponen.ui.tombol tautan="{{ route('dokumen_kesiswaan.unduh', $dok->id) }}" varian="action-download" ukuran="xs" ikon="download">
                                    Unduh
                                </x-komponen.ui.tombol>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    Belum ada dokumen kesiswaan terunggah.
                </div>
            @endif
        </div>

        {{-- Riwayat e-Rapor Murid --}}
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-ink-900">Riwayat e-Rapor Akademik</h2>
                <span class="text-xs font-mono font-bold text-slate-500">{{ $murid->rapor->count() }} Rapor</span>
            </div>
            @if($murid->rapor->isNotEmpty())
                <div class="space-y-2.5">
                    @foreach($murid->rapor as $r)
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-ink-900">{{ $r->rombel?->nama_rombel ?? 'Rombel' }} - {{ $r->tahunAjaran?->nama ?? '-' }}</div>
                                <div class="mt-1">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $r->badge_class_pengesahan }}">
                                        {{ $r->label_pengesahan_kepsek }}
                                    </span>
                                </div>
                            </div>
                            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.rapor.pratinjau', $r->id) }}" varian="secondary" ukuran="xs" ikon="eye" kelas="w-full sm:w-auto justify-center min-h-[38px]">
                                Pratinjau Rapor
                            </x-komponen.ui.tombol>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    Murid ini belum memiliki catatan e-Rapor atau belum ditempatkan ke rombel.
                </div>
            @endif
        </div>
    </div>

    {{-- Ringkasan Tagihan SPP Murid --}}
    <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-ink-900">Riwayat Tagihan Pendidikan Murid</h2>
            <span class="text-xs font-mono font-bold text-slate-500">{{ $tagihanMurid->count() }} Tagihan</span>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">No. Tagihan</th>
                        <th class="py-3 px-4">Uraian Tagihan</th>
                        <th class="py-3 px-4 text-right">Nominal</th>
                        <th class="py-3 px-4 text-right">Terbayar</th>
                        <th class="py-3 px-4 text-right">Sisa</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse($tagihanMurid as $tg)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3 px-4 font-mono font-bold text-ink-900">{{ $tg->nomor_tagihan }}</td>
                            <td class="py-3 px-4 font-medium text-ink-900">{{ $tg->judul_tagihan ?: ($tg->kategoriLabel?->nama_label ?? 'Tagihan SPP') }}</td>
                            <td class="py-3 px-4 text-right font-mono">Rp {{ number_format((float) $tg->nominal_tagihan, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right font-mono text-emerald-700">Rp {{ number_format((float) $tg->total_terbayar, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-rose-700">Rp {{ number_format((float) $tg->sisa_tagihan, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800 border border-slate-200">{{ $tg->label_status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-muted-500">Belum ada tagihan pendidikan tercatat untuk murid ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="block md:hidden space-y-2.5">
            @forelse($tagihanMurid as $tg)
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-mono font-bold text-ink-900">{{ $tg->nomor_tagihan }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white border border-slate-200">{{ $tg->label_status }}</span>
                    </div>
                    <div class="text-xs font-semibold text-ink-900">{{ $tg->judul_tagihan ?: ($tg->kategoriLabel?->nama_label ?? 'Tagihan SPP') }}</div>
                    <div class="flex items-center justify-between text-[11px] font-mono">
                        <span class="text-slate-600">Total: Rp {{ number_format((float) $tg->nominal_tagihan, 0, ',', '.') }}</span>
                        <span class="font-bold text-rose-700">Sisa: Rp {{ number_format((float) $tg->sisa_tagihan, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    Belum ada tagihan pendidikan tercatat untuk murid ini.
                </div>
            @endforelse
        </div>
    </div>
@endsection
