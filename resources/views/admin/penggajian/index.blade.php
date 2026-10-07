@extends('layouts.admin')

@section('judul_halaman', 'Penggajian & Honorarium Tutor')

@section('konten')
<div class="space-y-6">

    {{-- Breadcrumb Navigation --}}
    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-navy-700 transition-colors">Dashboard</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <span class="text-slate-900 font-bold">Penggajian Tutor</span>
    </nav>

    {{-- Header Banner & Action Bar --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center p-2 rounded-xl bg-navy-50 text-navy-700 border border-navy-100">
                    <x-komponen.ikon nama="wallet" kelas="w-6 h-6" />
                </span>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Penggajian & Honorarium Tutor</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Integrasi durasi mengajar presensi, asesmen, e-rapor, dan SK Kepala Sekolah.</p>
                </div>
            </div>
            @if($skAktif)
                <div class="mt-3 flex items-center gap-2 text-xs text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200 inline-flex">
                    <x-komponen.ikon nama="document" kelas="w-4 h-4 text-emerald-600 flex-shrink-0" />
                    <span>Dasar Tarif: <strong>{{ $skAktif->nomor_sk }}</strong> (Berlaku per {{ $skAktif->berlaku_mulai->format('d M Y') }})</span>
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.penggajian.sk.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl transition-colors shadow-xs">
                <x-komponen.ikon nama="cog" kelas="w-4 h-4 text-slate-500" />
                <span>Master Tarif SK</span>
            </a>
            <button type="button" onclick="document.getElementById('modal-buat-draf').showModal()" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl transition-colors shadow-sm">
                <x-komponen.ikon nama="plus" kelas="w-4 h-4" />
                <span>Buat Penggajian Baru</span>
            </button>
        </div>
    </div>

    {{-- Filter Periode & Ringkasan Metrik (Bento Grid) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card Filter Periode --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Periode Terpilih</span>
                <form method="GET" action="{{ route('admin.penggajian.index') }}" class="mt-2 space-y-2">
                    <div class="grid grid-cols-2 gap-2">
                        <select name="bulan" onchange="this.form.submit()" class="w-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 focus:bg-white focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $bulan === $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create(2024, $m, 1)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                        <select name="tahun" onchange="this.form.submit()" class="w-full text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 focus:bg-white focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
                            @for($y = date('Y') + 1; $y >= 2022; $y--)
                                <option value="{{ $y }}" {{ $tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </form>
            </div>
            <span class="text-[11px] text-slate-400 mt-2">Menampilkan data periode aktif</span>
        </div>

        {{-- Metrik 1: Total Honor Periode Ini --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Penggajian</span>
                <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                    <x-komponen.ikon nama="banknotes" kelas="w-4 h-4" />
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl sm:text-2xl font-black text-slate-900">
                    Rp {{ number_format($totalHonorBulanIni, 0, ',', '.') }}
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Akumulasi seluruh tutor di periode ini</p>
            </div>
        </div>

        {{-- Metrik 2: Tutor Dibayar --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tutor Disetujui / Selesai</span>
                <span class="p-1.5 rounded-lg bg-navy-50 text-navy-600">
                    <x-komponen.ikon nama="check-circle" kelas="w-4 h-4" />
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl sm:text-2xl font-black text-slate-900">
                    {{ $totalTutorDibayar }} <span class="text-xs font-semibold text-slate-400">/ {{ $daftarTutor->count() }} Tutor</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Status payroll disetujui atau dibayarkan</p>
            </div>
        </div>

        {{-- Metrik 3: Draf Berjalan --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Draf / Menunggu Review</span>
                <span class="p-1.5 rounded-lg bg-amber-50 text-amber-600">
                    <x-komponen.ikon nama="clock" kelas="w-4 h-4" />
                </span>
            </div>
            <div class="mt-2">
                @php
                    $drafCount = $daftarPayroll->where('status', 'draf')->count();
                @endphp
                <div class="text-xl sm:text-2xl font-black text-amber-700">
                    {{ $drafCount }} <span class="text-xs font-semibold text-slate-400">Draf</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Perlu diverifikasi & difinalisasi</p>
            </div>
        </div>
    </div>

    {{-- Daftar Tutor & Status Penggajian --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Pendidik & Rekapitulasi Honor</h2>
                <p class="text-xs text-slate-500">Daftar seluruh tutor aktif untuk periode {{ \Carbon\Carbon::create(2024, $bulan, 1)->translatedFormat('F') }} {{ $tahun }}.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-white px-3 py-1.5 rounded-xl border border-slate-200">
                Total: {{ $daftarTutor->count() }} Pendidik
            </span>
        </div>

        {{-- Tampilan Desktop: Tabel Relasional --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Nama Tutor</th>
                        <th class="px-4 py-3.5">Status Penggajian</th>
                        <th class="px-4 py-3.5 text-right">Durasi Mengajar</th>
                        <th class="px-4 py-3.5 text-right">Honor Mengajar</th>
                        <th class="px-4 py-3.5 text-right">Honor Lain & Tugas</th>
                        <th class="px-4 py-3.5 text-right">Grand Total</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($daftarTutor as $tutor)
                        @php
                            $payroll = $daftarPayroll->get($tutor->id);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-navy-100 text-navy-800 font-bold flex items-center justify-center text-xs flex-shrink-0">
                                        {{ substr($tutor->nama, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $tutor->nama }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $tutor->email ?? $tutor->username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                @if($payroll)
                                    @if($payroll->status === 'draf')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Draf Rincian
                                        </span>
                                    @elseif($payroll->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <x-komponen.ikon nama="check" kelas="w-3 h-3 text-emerald-600" />
                                            Disetujui
                                        </span>
                                    @elseif($payroll->status === 'dibayarkan')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            <x-komponen.ikon nama="check-circle" kelas="w-3 h-3 text-blue-600" />
                                            Telah Dibayar
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                        Belum Dibuat
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right font-medium">
                                @if($payroll)
                                    <span class="text-slate-900 font-bold">{{ $payroll->total_menit_mengajar }}</span>
                                    <span class="text-slate-400 text-[10px]">mnt ({{ round($payroll->total_menit_mengajar / 60, 1) }} jam)</span>
                                @else
                                    <span class="text-slate-400">0 mnt</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right">
                                @if($payroll)
                                    <span class="font-semibold text-slate-800">Rp {{ number_format($payroll->total_honor_mengajar, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-slate-400">Rp 0</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right">
                                @if($payroll)
                                    <span class="font-semibold text-slate-800">Rp {{ number_format($payroll->total_tugas_tambahan, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-slate-400">Rp 0</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right">
                                @if($payroll)
                                    <div class="font-black text-slate-900 text-sm">
                                        Rp {{ number_format($payroll->grand_total_diterima, 0, ',', '.') }}
                                    </div>
                                    @if($payroll->total_potongan > 0)
                                        <div class="text-[10px] text-rose-500 font-medium">
                                            Potongan: -Rp {{ number_format($payroll->total_potongan, 0, ',', '.') }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-slate-400 font-semibold">Rp 0</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($payroll)
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.penggajian.detail', $payroll->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-navy-800 bg-navy-50 hover:bg-navy-100 border border-navy-200 rounded-lg transition-colors">
                                            <x-komponen.ikon nama="pencil-square" kelas="w-3.5 h-3.5" />
                                            <span>Rincian</span>
                                        </a>
                                        <a href="{{ route('admin.penggajian.cetak_slip', $payroll->id) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition-colors" title="Cetak Slip Gaji">
                                            <x-komponen.ikon nama="printer" kelas="w-3.5 h-3.5" />
                                        </a>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.penggajian.buat_draf') }}">
                                        @csrf
                                        <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">
                                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-lg transition-colors">
                                            <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" />
                                            <span>Buat Draf</span>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                Belum ada data pengguna dengan peran Tutor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile: Kartu Vertikal (Table-to-Card Pattern) --}}
        <div class="block md:hidden divide-y divide-slate-100">
            @forelse($daftarTutor as $tutor)
                @php
                    $payroll = $daftarPayroll->get($tutor->id);
                @endphp
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-navy-100 text-navy-800 font-bold flex items-center justify-center text-xs flex-shrink-0">
                                {{ substr($tutor->nama, 0, 2) }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $tutor->nama }}</div>
                                <div class="text-[11px] text-slate-400">{{ $tutor->email ?? $tutor->username }}</div>
                            </div>
                        </div>
                        @if($payroll)
                            @if($payroll->status === 'draf')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Draf</span>
                            @elseif($payroll->status === 'disetujui')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Dibayar</span>
                            @endif
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-500">Belum Ada</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-2 bg-slate-50 p-2.5 rounded-xl border border-slate-100 text-xs">
                        <div>
                            <span class="text-slate-400 text-[10px] block">Durasi Mengajar</span>
                            <span class="font-bold text-slate-800">{{ $payroll ? $payroll->total_menit_mengajar : 0 }} Menit</span>
                        </div>
                        <div>
                            <span class="text-slate-400 text-[10px] block">Total Diterima</span>
                            <span class="font-black text-navy-950 text-sm">
                                Rp {{ $payroll ? number_format($payroll->grand_total_diterima, 0, ',', '.') : 0 }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-1 flex items-center justify-end gap-2">
                        @if($payroll)
                            <a href="{{ route('admin.penggajian.cetak_slip', $payroll->id) }}" target="_blank" class="px-3 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors inline-flex items-center gap-1.5">
                                <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
                                <span>Cetak</span>
                            </a>
                            <a href="{{ route('admin.penggajian.detail', $payroll->id) }}" class="flex-1 text-center py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl transition-colors">
                                Buka Rincian Honor
                            </a>
                        @else
                            <form method="POST" action="{{ route('admin.penggajian.buat_draf') }}" class="w-full">
                                @csrf
                                <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">
                                <input type="hidden" name="bulan" value="{{ $bulan }}">
                                <input type="hidden" name="tahun" value="{{ $tahun }}">
                                <button type="submit" class="w-full text-center py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl transition-colors">
                                    + Buat Draf Penggajian
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">
                    Belum ada tutor terdaftar.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Modal Buat Penggajian Baru --}}
<dialog id="modal-buat-draf" class="rounded-2xl shadow-2xl p-0 w-full max-w-md backdrop:bg-black/60 border border-slate-200 m-auto">
    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
            <x-komponen.ikon nama="wallet" kelas="w-5 h-5 text-navy-700" />
            <span>Mulai Draf Penggajian Tutor</span>
        </h3>
        <button type="button" onclick="document.getElementById('modal-buat-draf').close()" class="text-slate-400 hover:text-slate-700">
            <x-komponen.ikon nama="x-mark" kelas="w-5 h-5" />
        </button>
    </div>
    <form method="POST" action="{{ route('admin.penggajian.buat_draf') }}" class="p-5 space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Tutor / Pendidik *</label>
            <select name="tutor_id" required class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
                <option value="">Pilih Nama Tutor</option>
                @foreach($daftarTutor as $tutor)
                    <option value="{{ $tutor->id }}">{{ $tutor->nama }} ({{ $tutor->email ?? $tutor->username }})</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Bulan *</label>
                <select name="bulan" required class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan === $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(2024, $m, 1)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tahun *</label>
                <select name="tahun" required class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
                    @for($y = date('Y') + 1; $y >= 2022; $y--)
                        <option value="{{ $y }}" {{ $tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
            <button type="button" onclick="document.getElementById('modal-buat-draf').close()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                Batal
            </button>
            <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl transition-colors shadow-sm">
                Buka Lembar Kerja
            </button>
        </div>
    </form>
</dialog>
@endsection
