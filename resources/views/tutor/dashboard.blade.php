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
                    @if($tahunAktif)
                        · {{ $tahunAktif->nama }} ({{ ucfirst($tahunAktif->semester ?? 'Ganjil') }})
                    @endif
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-ink-900 mb-2">
                    Selamat Datang, {{ $user->nama }}!
                </h2>
                <p class="text-muted-600 text-xs sm:text-sm leading-relaxed max-w-2xl font-medium">
                    Pusat layanan akademik pendidik untuk pemantauan murid binaan, pengelolaan perangkat modul ajar, penginputan asesmen Kurikulum Merdeka, serta transparansi rekap honorarium mengajar.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2.5 w-full md:w-auto shrink-0">
                <x-komponen.ui.tombol tautan="{{ route('tutor.murid.index') }}" varian="secondary" ukuran="md" ikon="users" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Data Murid
                </x-komponen.ui.tombol>
                <x-komponen.ui.tombol tautan="{{ route('tutor.nilai') }}" varian="primary" ukuran="md" ikon="edit" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                    Input Asesmen Murid
                </x-komponen.ui.tombol>
            </div>
        </div>
    </div>

    {{-- Banner Peringatan Revisi e-Rapor dari Kepala Sekolah --}}
    @if(isset($raporPerluRevisi) && $raporPerluRevisi->isNotEmpty())
        <div class="mb-6 bg-rose-50 border border-rose-200 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div class="flex items-start gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 border border-rose-200">
                        <x-komponen.ikon nama="alert" kelas="w-5 h-5" />
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-rose-900">
                            {{ $raporPerluRevisi->count() }} e-Rapor Perwalian Memerlukan Revisi Kepala Sekolah
                        </h3>
                        <p class="text-xs text-rose-700 mt-0.5">
                            Periksa catatan revisi dari Kepala Sekolah, perbarui data nilai atau presensi, lalu ajukan ulang pengesahan.
                        </p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($raporPerluRevisi->take(5) as $rev)
                                <a href="{{ route('tutor.murid.detail', $rev->murid_id) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-rose-200 hover:border-rose-400 text-xs font-semibold text-rose-900 transition-colors min-h-[36px]">
                                    <span>{{ $rev->murid?->nama_lengkap ?? 'Murid' }}</span>
                                    <span class="text-[10px] font-mono text-rose-600">({{ $rev->rombel?->nama_rombel ?? 'Rombel' }})</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Grid Statistik Bento 4 Kolom --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
        {{-- Total Rombel Mengajar --}}
        <div class="bg-white border border-surface-border p-4 sm:p-5 rounded-2xl shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-muted-500 uppercase tracking-wider truncate">Rombel Diampu</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1 font-mono">{{ $totalRombelMengajar }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium truncate">Wali & pengampu mapel</p>
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="academic" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Total Murid Bimbingan --}}
        <div class="bg-white border border-surface-border p-4 sm:p-5 rounded-2xl shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-muted-500 uppercase tracking-wider truncate">Murid Binaan</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1 font-mono">{{ $totalMuridBimbingan }}</h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium truncate">
                    @if($totalMuridAbk > 0)
                        Termasuk {{ $totalMuridAbk }} inklusi (ABK)
                    @else
                        Murid aktif diampu
                    @endif
                </p>
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="users" kelas="w-6 h-6" />
            </div>
        </div>

        {{-- Progres Penilaian Akurat (SSOT Rombel x Mapel x Murid) --}}
        <a href="{{ route('tutor.nilai') }}" class="bg-white border border-surface-border hover:border-amber-300 p-4 sm:p-5 rounded-2xl shadow-xs flex items-center justify-between gap-3 transition-colors">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-muted-500 uppercase tracking-wider truncate">Progres Asesmen</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1 font-mono">
                    {{ number_format((float) ($progressPenilaian['persentase'] ?? 0), 1) }}%
                </h3>
                <p class="text-[11px] text-muted-400 mt-1 font-medium font-mono truncate">
                    {{ $progressPenilaian['terisi_entri'] ?? 0 }}/{{ $progressPenilaian['target_entri'] ?? 0 }} entri · {{ $totalMapelMengajar }} mapel
                </p>
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="book" kelas="w-6 h-6" />
            </div>
        </a>

        {{-- Honorarium Terakhir --}}
        <a href="{{ route('tutor.slip_gaji.index') }}" class="bg-white border border-surface-border hover:border-purple-300 p-4 sm:p-5 rounded-2xl shadow-xs flex items-center justify-between gap-3 transition-colors">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-muted-500 uppercase tracking-wider truncate">Slip Terakhir</p>
                @if($slipTerakhir)
                    <h3 class="text-base sm:text-xl font-bold text-ink-900 mt-1 font-mono truncate">
                        Rp {{ number_format((float) $slipTerakhir->grand_total_diterima, 0, ',', '.') }}
                    </h3>
                    <p class="text-[11px] text-emerald-600 font-semibold mt-1 truncate">
                        Periode {{ $slipTerakhir->nama_periode }}
                    </p>
                @else
                    <h3 class="text-sm font-bold text-muted-400 mt-2">Belum Tersedia</h3>
                    <p class="text-[11px] text-muted-400 mt-1 font-medium truncate">Menunggu persetujuan</p>
                @endif
            </div>
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <x-komponen.ikon nama="cash" kelas="w-6 h-6" />
            </div>
        </a>
    </div>

    {{-- Konten Utama 2 Kolom: Tugas Mengajar & Daftar Murid Bimbingan --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Kolom Kiri: Rombel & Mata Pelajaran yang Diampu --}}
        <div class="bg-white border border-surface-border rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-surface-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-ink-900 text-sm sm:text-base">Tugas Mengajar Anda</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Daftar rombel dan mata pelajaran yang diampu</p>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('tutor.nilai') }}" varian="secondary" ukuran="xs" ikon="edit" kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-[34px]">
                    Input Nilai
                </x-komponen.ui.tombol>
            </div>

            <div class="divide-y divide-surface-border overflow-y-auto max-h-[380px]">
                @forelse($tugasMengajar as $t)
                    @php
                        $statTugas = $progressPenilaian['per_tugas'][$t->rombel_id.'_'.$t->mapel_id] ?? ['total' => 0, 'terisi' => 0];
                    @endphp
                    <a href="{{ route('tutor.nilai.input', [$t->rombel_id, $t->mapel_id]) }}"
                       class="p-4 hover:bg-surface-subtle transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h4 class="font-bold text-sm text-ink-900 truncate">{{ $t->nama_mapel }}</h4>
                            <p class="text-xs text-muted-500 mt-0.5 truncate">
                                {{ $t->nama_rombel }} · {{ $t->program }} (Kelas {{ $t->tingkat }})
                            </p>
                        </div>
                        <div class="shrink-0 text-right flex flex-col items-end gap-1">
                            <span class="inline-block px-2.5 py-0.5 bg-surface-base border border-surface-border rounded-lg text-[11px] font-mono font-bold text-slate-700">
                                KKM: {{ $t->kkm }}
                            </span>
                            <span class="text-[10px] font-mono {{ $statTugas['total'] > 0 && $statTugas['terisi'] >= $statTugas['total'] ? 'text-emerald-700 font-bold' : 'text-muted-500' }}">
                                {{ $statTugas['terisi'] }}/{{ $statTugas['total'] }} dinilai
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-muted-400">
                        <x-komponen.ikon nama="calendar" kelas="w-8 h-8 mx-auto mb-2 opacity-50" />
                        <p class="text-xs">Belum ada tugas mengajar yang dipetakan untuk Anda.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan: Murid Bimbingan Terkini --}}
        <div class="bg-white border border-surface-border rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-surface-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-ink-900 text-sm sm:text-base">Murid Binaan</h3>
                    <p class="text-xs text-muted-500 mt-0.5">Murid di bawah perwalian dan pengampuan mapel Anda</p>
                </div>
                <x-komponen.ui.tombol tautan="{{ route('tutor.murid.index') }}" varian="secondary" ukuran="xs" ikon="users" kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-[34px]">
                    Lihat Semua
                </x-komponen.ui.tombol>
            </div>

            <div class="divide-y divide-surface-border overflow-y-auto max-h-[380px]">
                @forelse($muridBimbingan->take(6) as $m)
                    @php
                        $rombelMurid = $m->rombelAktif();
                        $waInternasional = $m->nomor_wa_wali_internasional;
                    @endphp
                    <div class="p-4 hover:bg-surface-subtle transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 border border-slate-200">
                                {{ strtoupper(mb_substr((string) $m->nama_lengkap, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('tutor.murid.detail', $m->id) }}" class="font-bold text-sm text-ink-900 hover:text-[#1B3A78] truncate transition-colors">
                                        {{ $m->nama_lengkap }}
                                    </a>
                                    @if($m->is_abk)
                                        <span class="px-1.5 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-md shrink-0">Inklusi</span>
                                    @endif
                                </div>
                                <p class="text-xs text-muted-500 mt-0.5 truncate">
                                    {{ $rombelMurid ? $rombelMurid->nama_rombel : 'Kelas '.($m->tingkat_kelas ?? '-') }} · {{ $m->nisn ?? 'Tanpa NISN' }}
                                </p>
                            </div>
                        </div>

                        {{-- Aksi Kontak Wali Cepat (SSOT Accessor Murid) --}}
                        <div class="shrink-0">
                            @if(!empty($waInternasional))
                                <a href="https://wa.me/{{ $waInternasional }}?text={{ urlencode('Halo Bapak/Ibu '.$m->nama_kontak_wali.' dari '.$m->nama_lengkap.', saya tutor pembimbing di '.setting('nama_lembaga', 'PKBM Pintar Berbakat').'.') }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white transition-all border border-emerald-200"
                                   title="Hubungi {{ $m->nama_kontak_wali }} via WhatsApp">
                                    <x-komponen.ikon nama="whatsapp" kelas="w-4 h-4" />
                                </a>
                            @else
                                <span class="text-[11px] text-muted-400 font-mono">Belum ada kontak</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-muted-400">
                        <x-komponen.ikon nama="users" kelas="w-8 h-8 mx-auto mb-2 opacity-50" />
                        <p class="text-xs">Belum ada murid binaan yang terdaftar.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
