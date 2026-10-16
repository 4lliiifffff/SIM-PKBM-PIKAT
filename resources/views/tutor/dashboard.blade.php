@extends('layouts.admin')

@section('judul_halaman', 'Dashboard Tutor')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span class="font-medium text-ink-900">Dashboard Tutor</span>
    </nav>
@endsection

@section('konten')
    {{-- Banner Selamat Datang Resmi Kurikulum Merdeka --}}
    <div class="kartu-shell mb-6">
        <div class="kartu bg-white border border-surface-border p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-navy-50 text-[#1B3A78] text-[11px] font-bold rounded-full mb-3 border border-navy-100">
                    <span class="w-2 h-2 rounded-full bg-[#1B3A78] animate-pulse"></span>
                    Portal Pendidik Pendidikan Kesetaraan (Paket A, B, C)
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ $user->nama }}!
                </h2>
                <p class="text-muted-600 text-xs sm:text-sm leading-relaxed max-w-2xl font-medium">
                    Pusat layanan akademik pendidik untuk pemantauan warga belajar bimbingan, akses perangkat modul ajar, penginputan asesmen Kurikulum Merdeka, serta transparansi rekap honorarium mengajar.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto shrink-0">
                <x-komponen.ui.tombol tautan="{{ route('tutor.warga_belajar.index') }}" varian="secondary" ukuran="md" ikon="users" kelas="w-full sm:w-auto justify-center">
                    Data Warga Belajar
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('tutor.nilai') }}" varian="primary" ukuran="md" ikon="edit" kelas="w-full sm:w-auto justify-center">
                    Input Asesmen Siswa
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    {{-- Grid Statistik Bento 4 Kolom --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        {{-- Total Rombel Mengajar --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Rombel Diampu</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1">{{ $totalRombelMengajar }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium">Kelas aktif semester ini</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="academic" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Total Warga Belajar Bimbingan --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Warga Belajar</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1">{{ $totalMuridBimbingan }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium">
                    @if($totalMuridAbk > 0)
                        Termasuk {{ $totalMuridAbk }} murid inklusi
                    @else
                        Siswa aktif bimbingan
                    @endif
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="users" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Total Mata Pelajaran --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Mata Pelajaran</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1">{{ $totalMapelMengajar }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium">Tugas kurikulum</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="book" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Honorarium Terakhir --}}
        <div class="bg-white border border-surface-border p-5 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-muted-500 uppercase tracking-wider">Slip Terakhir</p>
                @if($slipTerakhir)
                    <h3 class="text-lg sm:text-xl font-bold text-ink-900 mt-1">
                        Rp {{ number_format($slipTerakhir->grand_total_diterima, 0, ',', '.') }}
                    </h3>
                    <p class="text-[11px] text-emerald-600 font-semibold mt-1">
                        Periode {{ date('F Y', mktime(0, 0, 0, $slipTerakhir->periode_bulan, 1, $slipTerakhir->periode_tahun)) }}
                    </p>
                @else
                    <h3 class="text-sm font-bold text-muted-400 mt-2">Belum Tersedia</h3>
                    <p class="text-[11px] text-muted-400 mt-1 font-medium">Menunggu persetujuan</p>
                @endif
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="cash" kelas="w-6 h-6" />
            </div>
        </div>
    </div>

    {{-- Konten Utama 2 Kolom: Tugas Mengajar & Daftar Warga Belajar Bimbingan --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Kolom Kiri: Rombel & Mata Pelajaran yang Diampu --}}
        <div class="bg-white border border-surface-border rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-surface-border flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-ink-900 text-sm sm:text-base">Tugas Mengajar Anda</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Daftar kelas tutorial semester aktif</p>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('tutor.nilai') }}" varian="secondary" ukuran="xs" ikon="edit">
                    Input Nilai
                </x-komponen.ui.tombol>
            </div>

            <div class="divide-y divide-surface-border overflow-y-auto max-h-[360px]">
                @forelse($tugasMengajar as $t)
                    <div class="p-4 hover:bg-surface-subtle transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h4 class="font-bold text-sm text-ink-900 truncate">{{ $t->nama_mapel }}</h4>
                            <p class="text-xs text-muted-500 mt-0.5">
                                {{ $t->nama_rombel }} · {{ $t->program }} (Tingkat {{ $t->tingkat }})
                            </p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="inline-block px-2.5 py-1 bg-surface-base border border-surface-border rounded-lg text-[11px] font-mono font-bold text-slate-700">
                                KKM: {{ $t->kkm }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-muted-400">
                        <x-komponen.ikon nama="calendar" kelas="w-8 h-8 mx-auto mb-2 opacity-50" />
                        <p class="text-xs">Belum ada tugas mengajar yang dipetakan untuk Anda.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan: Warga Belajar Bimbingan Terkini --}}
        <div class="bg-white border border-surface-border rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-surface-border flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-ink-900 text-sm sm:text-base">Warga Belajar Bimbingan</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Murid di bawah pengampuan dan perwalian Anda</p>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('tutor.warga_belajar.index') }}" varian="secondary" ukuran="xs" ikon="users">
                    Lihat Semua
                </x-komponen.ui.tombol>
            </div>

            <div class="divide-y divide-surface-border overflow-y-auto max-h-[360px]">
                @forelse($wargaBelajarBimbingan->take(6) as $m)
                    <div class="p-4 hover:bg-surface-subtle transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 border border-slate-200">
                                {{ strtoupper(substr($m->nama_lengkap, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-sm text-ink-900 truncate">{{ $m->nama_lengkap }}</h4>
                                    @if($m->is_abk)
                                        <span class="px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-md">Inklusi</span>
                                    @endif
                                </div>
                                <p class="text-xs text-muted-500 mt-0.5 truncate">
                                    {{ $m->rombel ? $m->rombel->nama_rombel : 'Tingkat ' . $m->tingkat }} · {{ $m->nisn ?? 'Tanpa NISN' }}
                                </p>
                            </div>
                        </div>

                        {{-- Aksi Kontak Wali Cepat --}}
                        <div class="shrink-0">
                            @php
                                $nomorWa = $m->wali ? ($m->wali->nomor_telepon_ayah ?? $m->wali->nomor_telepon_ibu ?? $m->wali->nomor_telepon_wali ?? null) : null;
                                if ($nomorWa) {
                                    $nomorWaBersih = preg_replace('/[^0-9]/', '', $nomorWa);
                                    if (str_starts_with($nomorWaBersih, '0')) {
                                        $nomorWaBersih = '62' . substr($nomorWaBersih, 1);
                                    }
                                }
                            @endphp
                            @if(!empty($nomorWaBersih))
                                <a href="https://wa.me/{{ $nomorWaBersih }}?text=Halo%20Bapak%2FIbu%20wali%20dari%20{{ urlencode($m->nama_lengkap) }}%2C%20saya%20tutor%20pembimbing%20di%20PKBM%20Pintar%20Berbakat."
                                   target="_blank"
                                   class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all border border-emerald-200"
                                   title="Hubungi Wali via WhatsApp">
                                    <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                                </a>
                            @else
                                <span class="text-[11px] text-muted-400 font-mono">No Kontak -</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-muted-400">
                        <x-komponen.ikon nama="users" kelas="w-8 h-8 mx-auto mb-2 opacity-50" />
                        <p class="text-xs">Belum ada murid bimbingan yang terdaftar.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
