@extends('layouts.admin')

@section('judul_halaman', 'Pemantauan Akademik, Rombel & PTK')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('kepala_sekolah.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Akademik, Rombel &amp; PTK</span>
    </nav>
@endsection

@section('konten')
@php
    $muridBelumRombel = (int) ($ringkasanMurid['murid_belum_rombel'] ?? 0);
@endphp

    <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-ink-900">Pemantauan Akademik, Rombel &amp; Tenaga Pendidik</h1>
            <p class="text-xs text-muted-600 mt-1">
                Tahun Ajaran Aktif: <strong class="text-ink-900">{{ $tahunAjaranAktif?->nama ?? 'Belum Ditentukan' }}</strong> | Pendidikan Kesetaraan Paket A, Paket B, dan Paket C (Kurikulum Merdeka).
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.index', ['tab' => 'rapor']) }}" varian="primary" ukuran="sm" ikon="badge-check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Antrean Pengesahan e-Rapor ({{ $ringkasanRapor['menunggu_kepsek'] ?? 0 }})
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Peringatan Jika Ada Murid Aktif Belum Masuk Rombel --}}
    @if($muridBelumRombel > 0)
        <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
                <div>
                    <div class="font-bold">Perhatian Kesiswaan: {{ $muridBelumRombel }} Murid Aktif Belum Ditempatkan ke Rombel</div>
                    <p class="text-amber-800 mt-0.5">
                        Total murid aktif tercatat {{ $ringkasanMurid['murid_aktif'] ?? 0 }} orang, namun {{ $muridBelumRombel }} murid belum memiliki entri rombel/e-Rapor. Koordinasikan dengan Admin Akademik untuk penempatan kelas.
                    </p>
                </div>
            </div>
            <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.kesiswaan.index', ['status' => 'aktif']) }}" varian="secondary" ukuran="xs" kelas="w-full sm:w-auto justify-center shrink-0 min-h-[40px]">
                Cek Buku Induk
            </x-komponen.ui.tombol>
        </div>
    @endif

    {{-- KPI Akademik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-6">
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Rombongan Belajar',
            'nilai'   => number_format($rombelList->count(), 0, ',', '.'),
            'subteks' => $daftarMapel->count() . ' Mata Pelajaran terdaftar',
            'warna'   => 'indigo',
            'icon'    => 'academic',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Total Murid Aktif',
            'nilai'   => number_format((int) ($ringkasanMurid['murid_aktif'] ?? 0), 0, ',', '.'),
            'subteks' => "Dari {$totalMurid} total murid",
            'warna'   => 'sky',
            'icon'    => 'users',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Pendidik / Tutor',
            'nilai'   => number_format((int) ($ringkasanPtk['total_tutor'] ?? 0), 0, ',', '.'),
            'subteks' => ($ringkasanPtk['tutor_s1_keatas'] ?? 0) . ' Kualifikasi S1/D4 ke atas',
            'warna'   => 'emerald',
            'icon'    => 'user-group',
        ])
        @include('komponen.ui.kartu-statistik', [
            'judul'   => 'Progres e-Rapor',
            'nilai'   => ($ringkasanRapor['disahkan'] ?? 0) . '/' . ($ringkasanRapor['total'] ?? 0),
            'subteks' => ($ringkasanRapor['menunggu_kepsek'] ?? 0) . ' menunggu pengesahan',
            'warna'   => 'amber',
            'icon'    => 'book',
        ])
    </div>

    {{-- Navigasi 3 Tab Akademik --}}
    <div class="bg-white border border-surface-border rounded-2xl p-2 mb-6 shadow-xs flex flex-wrap gap-1.5">
        <a href="{{ route('kepala_sekolah.akademik', ['tab' => 'rombel']) }}"
           class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'rombel' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="academic" kelas="w-4 h-4" />
            <span>Rombongan Belajar</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'rombel' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $rombelList->count() }}</span>
        </a>
        <a href="{{ route('kepala_sekolah.akademik', ['tab' => 'ptk']) }}"
           class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'ptk' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="user-group" kelas="w-4 h-4" />
            <span>Pendidik &amp; Tenaga Kependidikan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'ptk' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $daftarPtk->count() }}</span>
        </a>
        <a href="{{ route('kepala_sekolah.akademik', ['tab' => 'rapor']) }}"
           class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors {{ $tab === 'rapor' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <x-komponen.ikon nama="book" kelas="w-4 h-4" />
            <span>Status e-Rapor</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono {{ $tab === 'rapor' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $daftarRapor->total() }}</span>
        </a>
    </div>

    {{-- TAB 1: ROMBONGAN BELAJAR --}}
    @if($tab === 'rombel')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4">Daftar Rombongan Belajar &amp; Distribusi Murid Unik</h2>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-surface-border bg-slate-50 text-muted-500 font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-4">Nama Rombel</th>
                            <th class="py-3.5 px-4">Program Kesetaraan</th>
                            <th class="py-3.5 px-4">Tingkat</th>
                            <th class="py-3.5 px-4">Wali Kelas / Tutor</th>
                            <th class="py-3.5 px-4 text-center">Mapel</th>
                            <th class="py-3.5 px-4 text-center">Murid Unik</th>
                            <th class="py-3.5 px-4 text-center">Rapor Disahkan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($rombelList as $rombel)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-ink-900">{{ $rombel->nama_rombel }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $rombel->tahunAjaran?->nama ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-ink-900">{{ $rombel->program ?: '-' }}</td>
                                <td class="py-3.5 px-4 font-mono font-medium">Kelas {{ $rombel->tingkat ?: '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-700">{{ $rombel->waliTutor?->nama ?? 'Belum Ditunjuk' }}</td>
                                <td class="py-3.5 px-4 text-center font-mono">{{ $rombel->mataPelajaran->count() }}</td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-ink-900 font-mono">
                                        {{ (int) ($rombel->jumlah_murid_unik ?? 0) }} Murid
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center font-mono text-xs">
                                    <span class="font-bold text-emerald-700">{{ (int) ($rombel->jumlah_rapor_disahkan ?? 0) }}</span>
                                    <span class="text-slate-400">/ {{ (int) ($rombel->jumlah_rapor_terbit ?? 0) }} terbit</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-muted-500">Belum ada data rombongan belajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($rombelList as $rombel)
                    <div class="p-4 bg-slate-50/70 border border-surface-border rounded-2xl space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="font-bold text-ink-900 text-sm block">{{ $rombel->nama_rombel }}</span>
                                <span class="text-[11px] text-muted-500">{{ $rombel->tahunAjaran?->nama ?? '-' }}</span>
                            </div>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-ink-900 font-mono shrink-0">
                                {{ (int) ($rombel->jumlah_murid_unik ?? 0) }} Murid
                            </span>
                        </div>
                        <div class="text-xs text-muted-600 space-y-1">
                            <div>Program: <strong class="text-ink-900">{{ $rombel->program ?: '-' }}</strong> (Kelas {{ $rombel->tingkat ?: '-' }})</div>
                            <div>Wali Kelas: <span class="text-ink-900 font-medium">{{ $rombel->waliTutor?->nama ?? 'Belum Ditunjuk' }}</span></div>
                            <div>Mapel / Rapor Sah: <span class="font-mono text-ink-900">{{ $rombel->mataPelajaran->count() }} Mapel | {{ (int) ($rombel->jumlah_rapor_disahkan ?? 0) }}/{{ (int) ($rombel->jumlah_rapor_terbit ?? 0) }} Rapor</span></div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center bg-slate-50 border border-dashed border-slate-200 rounded-2xl text-xs text-muted-500">
                        Belum ada data rombongan belajar.
                    </div>
                @endforelse
            </div>
        </div>

    {{-- TAB 2: PTK & TUTOR --}}
    @elseif($tab === 'ptk')
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4">Daftar Pendidik &amp; Tenaga Kependidikan (Standar 4 BAN-PDM)</h2>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Nama &amp; Email</th>
                            <th class="py-3 px-4">Peran / Jabatan</th>
                            <th class="py-3 px-4">NIP / NUPTK</th>
                            <th class="py-3 px-4">Kualifikasi Pendidikan</th>
                            <th class="py-3 px-4 text-center">Wali Rombel</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($daftarPtk as $ptk)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-ink-900">{{ $ptk->nama }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $ptk->email ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-4 uppercase font-mono text-[11px]">{{ str_replace('_', ' ', (string) $ptk->peran) }}</td>
                                <td class="py-3 px-4 font-mono text-[11px]">{{ $ptk->nuptk ?: ($ptk->nip ?: '-') }}</td>
                                <td class="py-3 px-4 text-slate-700">
                                    <div class="font-semibold">{{ $ptk->pendidikan_terakhir ?: '-' }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $ptk->institusi_pendidikan ?: '' }}</div>
                                </td>
                                <td class="py-3 px-4 text-center font-mono font-bold">{{ (int) ($ptk->rombel_wali_count ?? 0) }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $ptk->status === 'aktif' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ $ptk->status ?? 'aktif' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-muted-500">Belum ada data PTK terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($daftarPtk as $ptk)
                    <div class="p-4 rounded-2xl bg-slate-50/70 border border-surface-border space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-bold text-ink-900">{{ $ptk->nama }}</div>
                                <div class="text-[11px] uppercase font-mono text-indigo-700 font-bold">{{ str_replace('_', ' ', (string) $ptk->peran) }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $ptk->status === 'aktif' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ $ptk->status ?? 'aktif' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <div>NIP / NUPTK: <span class="font-mono text-ink-900">{{ $ptk->nuptk ?: ($ptk->nip ?: '-') }}</span></div>
                            <div>Pendidikan: <span class="text-ink-900">{{ $ptk->pendidikan_terakhir ?: '-' }} {{ $ptk->institusi_pendidikan ? '(' . $ptk->institusi_pendidikan . ')' : '' }}</span></div>
                            <div>Wali Rombel: <span class="font-mono font-bold text-ink-900">{{ (int) ($ptk->rombel_wali_count ?? 0) }} Kelas</span></div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada data PTK terdaftar.
                    </div>
                @endforelse
            </div>
        </div>

    {{-- TAB 3: STATUS e-RAPOR --}}
    @else
        <div class="bg-white border border-surface-border rounded-3xl p-5 sm:p-6 shadow-xs">
            <h2 class="text-sm font-bold text-ink-900 mb-4">Pemantauan Status Penerbitan &amp; Pengesahan e-Rapor</h2>

            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto border border-surface-border rounded-2xl">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-surface-border text-muted-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4">Murid</th>
                            <th class="py-3 px-4">Rombel &amp; Tahun Ajaran</th>
                            <th class="py-3 px-4 text-center">Kehadiran</th>
                            <th class="py-3 px-4 text-center">Status Pengesahan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @forelse($daftarRapor as $rp)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-ink-900">{{ $rp->murid?->nama_lengkap ?? 'Murid' }}</div>
                                    <div class="text-[11px] font-mono text-muted-500">{{ $rp->murid?->nomor_register ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-ink-900">{{ $rp->rombel?->nama_rombel ?? '-' }}</div>
                                    <div class="text-[11px] text-muted-500">{{ $rp->tahunAjaran?->nama ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4 text-center font-mono font-bold">{{ $rp->persentase_kehadiran }}%</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $rp->badge_class_pengesahan }}">
                                        {{ $rp->label_pengesahan_kepsek }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.rapor.pratinjau', $rp->id) }}" varian="action-view" ukuran="xs" ikon="eye">
                                        Pratinjau
                                    </x-komponen.ui.tombol>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-muted-500">Belum ada data e-Rapor tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="block md:hidden space-y-3">
                @forelse($daftarRapor as $rp)
                    <div class="p-4 rounded-2xl bg-slate-50/70 border border-surface-border space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-bold text-ink-900">{{ $rp->murid?->nama_lengkap ?? 'Murid' }}</div>
                                <div class="text-[11px] text-muted-500">{{ $rp->rombel?->nama_rombel ?? '-' }} | {{ $rp->tahunAjaran?->nama ?? '-' }}</div>
                            </div>
                            <span class="text-[11px] font-mono font-bold text-slate-700 shrink-0">{{ $rp->persentase_kehadiran }}%</span>
                        </div>
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $rp->badge_class_pengesahan }}">
                                {{ $rp->label_pengesahan_kepsek }}
                            </span>
                        </div>
                        <x-komponen.ui.tombol tautan="{{ route('kepala_sekolah.persetujuan.rapor.pratinjau', $rp->id) }}" varian="secondary" ukuran="sm" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                            Pratinjau e-Rapor
                        </x-komponen.ui.tombol>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-muted-500 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        Belum ada data e-Rapor tercatat.
                    </div>
                @endforelse
            </div>

            @if($daftarRapor->hasPages())
                <div class="mt-4">{{ $daftarRapor->links() }}</div>
            @endif
        </div>
    @endif
@endsection
