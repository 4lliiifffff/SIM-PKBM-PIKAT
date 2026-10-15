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
            <x-komponen.ui.tombol 
                tipe="link" 
                href="{{ route('admin.penggajian.sk.index') }}" 
                varian="secondary" 
                ukuran="sm" 
                ikon="cog" 
                kelas="w-full sm:w-auto"
            >
                Master Tarif SK
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol 
                tipe="button" 
                onclick="document.getElementById('modal-buat-draf').showModal()" 
                varian="primary" 
                ukuran="sm" 
                ikon="plus" 
                kelas="w-full sm:w-auto"
            >
                Buat Penggajian Baru
            </x-komponen.ui.tombol>
        </div>
    </div>

    @php
        $opsiBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $opsiBulan[(string)$m] = \Carbon\Carbon::create(2024, $m, 1)->translatedFormat('F');
        }

        $opsiTahun = [];
        for ($y = date('Y') + 1; $y >= 2022; $y--) {
            $opsiTahun[(string)$y] = (string)$y;
        }

        $opsiTutor = [];
        foreach ($daftarTutor as $t) {
            $opsiTutor[] = [
                'value' => (string) $t->id,
                'label' => $t->nama,
                'subtext' => $t->email ?? $t->username,
            ];
        }
    @endphp

    {{-- Filter Periode & Ringkasan Metrik (Bento Grid) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card Filter Periode --}}
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Periode Terpilih</span>
                <form method="GET" action="{{ route('admin.penggajian.index') }}" class="mt-2 space-y-2">
                    <div class="grid grid-cols-2 gap-2">
                        <x-komponen.ui.dropdown-searchable 
                            name="bulan" 
                            :opsi="$opsiBulan" 
                            :value="$bulan" 
                            :autoSubmit="true" 
                            ukuran="xs" 
                            placeholder="Pilih Bulan"
                        />
                        <x-komponen.ui.dropdown-searchable 
                            name="tahun" 
                            :opsi="$opsiTahun" 
                            :value="$tahun" 
                            :autoSubmit="true" 
                            ukuran="xs" 
                            placeholder="Pilih Tahun"
                        />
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
                                        <x-komponen.ui.tombol 
                                            tipe="link" 
                                            href="{{ route('admin.penggajian.detail', $payroll->id) }}" 
                                            varian="secondary" 
                                            ukuran="xs" 
                                            ikon="pencil-square"
                                        >
                                            Rincian
                                        </x-komponen.ui.tombol>

                                        <x-komponen.ui.tombol 
                                            tipe="link" 
                                            href="{{ route('admin.penggajian.cetak_slip', $payroll->id) }}" 
                                            target="_blank" 
                                            varian="secondary" 
                                            ukuran="xs" 
                                            ikon="printer" 
                                            hanyaIkon="true" 
                                            title="Cetak Slip Gaji"
                                        />
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.penggajian.buat_draf') }}">
                                        @csrf
                                        <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">
                                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                                        <x-komponen.ui.tombol 
                                            tipe="submit" 
                                            varian="primary" 
                                            ukuran="xs" 
                                            ikon="plus"
                                        >
                                            Buat Draf
                                        </x-komponen.ui.tombol>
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
                            <x-komponen.ui.tombol 
                                tipe="link" 
                                href="{{ route('admin.penggajian.cetak_slip', $payroll->id) }}" 
                                target="_blank" 
                                varian="secondary" 
                                ukuran="sm" 
                                ikon="printer" 
                                hanyaIkon="true" 
                                title="Cetak Slip Gaji"
                            />
                            <x-komponen.ui.tombol 
                                tipe="link" 
                                href="{{ route('admin.penggajian.detail', $payroll->id) }}" 
                                varian="primary" 
                                ukuran="sm" 
                                kelas="flex-1"
                            >
                                Buka Rincian Honor
                            </x-komponen.ui.tombol>
                        @else
                            <form method="POST" action="{{ route('admin.penggajian.buat_draf') }}" class="w-full">
                                @csrf
                                <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">
                                <input type="hidden" name="bulan" value="{{ $bulan }}">
                                <input type="hidden" name="tahun" value="{{ $tahun }}">
                                <x-komponen.ui.tombol 
                                    tipe="submit" 
                                    varian="primary" 
                                    ukuran="sm" 
                                    ikon="plus" 
                                    kelas="w-full"
                                >
                                    Buat Draf Penggajian
                                </x-komponen.ui.tombol>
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
            <x-komponen.ui.dropdown-searchable 
                name="tutor_id" 
                label="Pilih Tutor / Pendidik *" 
                :opsi="$opsiTutor" 
                :required="true" 
                placeholder="Cari atau pilih tutor..."
                searchPlaceholder="Ketik nama tutor..."
            />
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-komponen.ui.dropdown-searchable 
                    name="bulan" 
                    label="Bulan *" 
                    :opsi="$opsiBulan" 
                    :value="$bulan" 
                    :required="true" 
                    placeholder="Pilih Bulan"
                />
            </div>
            <div>
                <x-komponen.ui.dropdown-searchable 
                    name="tahun" 
                    label="Tahun *" 
                    :opsi="$opsiTahun" 
                    :value="$tahun" 
                    :required="true" 
                    placeholder="Pilih Tahun"
                />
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
