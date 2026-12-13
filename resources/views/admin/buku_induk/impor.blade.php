@extends('layouts.admin')

@section('judul_halaman', 'Impor & Ekspor Excel Buku Induk')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900">Buku Induk</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Impor &amp; Ekspor Excel</span>
    </nav>
@endsection

@section('konten')
@php
    $tahapAktif = $hasilEksekusi ? 3 : ($staging ? 2 : 1);

    $opsiModeImpor = [
        [
            'value' => 'lewati_duplikat',
            'label' => 'Tambah Baru Saja (Lewati Duplikat)',
            'subtext' => 'Paling aman: hanya menambahkan murid baru; NIK/NISN/NIS yang sudah terdaftar dilewati.',
        ],
        [
            'value' => 'upsert_draft',
            'label' => 'Tambah Baru & Perbarui Data Draft',
            'subtext' => 'Tambah murid baru atau lengkapi kolom murid berstatus Draft; berkas Dikunci & Sah terlindungi.',
        ],
        [
            'value' => 'update_saja',
            'label' => 'Perbarui Data Eksisting Saja (Lengkapi Draft)',
            'subtext' => 'Cocok untuk melengkapi massal NISN/NIK/Ortu dari hasil ekspor atau Dapodik tanpa membuat murid baru.',
        ],
    ];

    $labelMode = [
        'lewati_duplikat' => 'Tambah Baru Saja (Lewati Duplikat)',
        'upsert_draft' => 'Tambah Baru & Perbarui Data Draft',
        'update_saja' => 'Perbarui Data Eksisting Saja',
    ];
@endphp

<div class="space-y-6">
    {{-- Header Halaman --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">
                Impor &amp; Ekspor Excel Buku Induk
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 mt-1">
                Migrasi massal data murid kesetaraan (Paket A, B, C), impor langsung hasil ekspor Dapodik (.xlsx / .csv), dan ekspor round-trip.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.ekspor', ['jenis' => 'lengkap']) }}" varian="secondary" ukuran="sm" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Ekspor Semua (.xlsx)
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.index') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Buku Induk
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Inline Validation Errors --}}
    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-900 flex items-start gap-3">
            <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
            <div class="space-y-1">
                <div class="font-bold">Terjadi kendala validasi formulir:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Stepper 3 Tahap --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        @php
            $langkah = [
                1 => ['judul' => '1. Template & Unggah', 'sub' => 'Unduh template .xlsx atau unggah file Dapodik'],
                2 => ['judul' => '2. Pratinjau & Validasi', 'sub' => 'Cek hasil pemetaan, duplikat, & opsi akun'],
                3 => ['judul' => '3. Selesai & Rekap', 'sub' => 'Unduh kredensial akun baru & laporan error'],
            ];
        @endphp
        @foreach($langkah as $no => $info)
            @php
                $aktif = $tahapAktif === $no;
                $selesai = $tahapAktif > $no;
            @endphp
            <div class="rounded-2xl border p-4 flex items-center gap-3 transition-colors {{ $aktif ? 'bg-slate-900 text-white border-slate-900 shadow-xs' : ($selesai ? 'bg-emerald-50 text-emerald-950 border-emerald-200' : 'bg-white text-slate-600 border-slate-200') }}">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center font-mono text-xs font-bold shrink-0 {{ $aktif ? 'bg-white/15 text-white' : ($selesai ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600') }}">
                    @if($selesai)
                        <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                    @else
                        0{{ $no }}
                    @endif
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold truncate">{{ $info['judul'] }}</div>
                    <div class="text-[11px] {{ $aktif ? 'text-slate-300' : ($selesai ? 'text-emerald-800' : 'text-muted-500') }} truncate">{{ $info['sub'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- =====================================================================
         TAHAP 3: HASIL EKSEKUSI & UNDUH KREDENSIAL / LAPORAN ERROR
         ===================================================================== --}}
    @if($hasilEksekusi)
        @php $st = $hasilEksekusi['statistik']; @endphp
        <div class="rounded-2xl bg-white border border-emerald-200 p-5 sm:p-6 space-y-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-start gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                        <x-komponen.ikon nama="check-circle" kelas="w-6 h-6" />
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-ink-900">Proses Impor Excel Selesai</h2>
                        <p class="text-xs text-muted-600 mt-0.5">
                            Berkas: <strong class="text-ink-900">{{ $hasilEksekusi['nama_file'] }}</strong> | Mode: {{ $labelMode[$hasilEksekusi['mode']] ?? $hasilEksekusi['mode'] }}
                        </p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full sm:w-auto">
                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.impor.index') }}" varian="secondary" ukuran="sm" ikon="upload" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Impor Berkas Lain
                    </x-komponen.ui.tombol>
                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.index') }}" varian="primary" ukuran="sm" ikon="users" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                        Buka Daftar Buku Induk
                    </x-komponen.ui.tombol>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3.5">
                    <div class="text-[11px] font-semibold text-emerald-800">Murid Baru</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-emerald-900">{{ $st['berhasil_tambah'] }}</div>
                </div>
                <div class="rounded-xl border border-sky-200 bg-sky-50/70 p-3.5">
                    <div class="text-[11px] font-semibold text-sky-800">Draft Diperbarui</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-sky-900">{{ $st['berhasil_perbarui'] }}</div>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                    <div class="text-[11px] font-semibold text-amber-800">Dilewati</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-amber-900">{{ $st['dilewati'] }}</div>
                </div>
                <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-3.5">
                    <div class="text-[11px] font-semibold text-rose-800">Gagal / Error</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-rose-900">{{ $st['gagal'] }}</div>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                    <div class="text-[11px] font-semibold text-muted-600">Akun Murid</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $st['akun_murid_dibuat'] }}</div>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                    <div class="text-[11px] font-semibold text-muted-600">Akun Wali Baru</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $st['akun_wali_dibuat'] }}</div>
                </div>
                <div class="rounded-xl border border-indigo-200 bg-indigo-50/70 p-3.5">
                    <div class="text-[11px] font-semibold text-indigo-800">Masuk Rombel</div>
                    <div class="mt-1 text-2xl font-mono font-bold text-indigo-900">{{ $st['ditempatkan_rombel'] }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                @if($hasilEksekusi['ada_kredensial'])
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="text-sm font-bold text-emerald-950">Rekap Kredensial Akun Baru (.xlsx)</div>
                            <p class="text-xs text-emerald-900/80">
                                Memuat Nomor Register, NIS, Username, dan Kata Sandi Awal akun Murid &amp; Orang Tua. Segera unduh (kedaluwarsa 2 jam).
                            </p>
                        </div>
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.impor.unduh_kredensial', $hasilEksekusi['token_hasil']) }}" varian="emerald" ukuran="sm" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px] shrink-0">
                            Unduh Kredensial
                        </x-komponen.ui.tombol>
                    </div>
                @endif

                @if($hasilEksekusi['ada_laporan_error'])
                    <div class="rounded-2xl border border-rose-200 bg-rose-50/50 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="text-sm font-bold text-rose-950">Laporan Baris Gagal &amp; Dilewati (.xlsx)</div>
                            <p class="text-xs text-rose-900/80">
                                Berisi baris bermasalah beserta kolom alasan spesifik. Anda dapat memperbaiki sel yang salah lalu mengunggah ulang berkas ini.
                            </p>
                        </div>
                        <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.impor.unduh_error', $hasilEksekusi['token_hasil']) }}" varian="danger" ukuran="sm" ikon="download" kelas="w-full sm:w-auto justify-center min-h-[44px] shrink-0">
                            Unduh Laporan Error
                        </x-komponen.ui.tombol>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- =====================================================================
         TAHAP 2: PRATINJAU & VALIDASI DRY-RUN SEBELUM MASUK BASIS DATA
         ===================================================================== --}}
    @if($staging)
        @php
            $ring = $staging['ringkasan'];
            $siapProses = (int) $ring['siap_tambah'] + (int) $ring['siap_perbarui'];
            $opsiSandi = [
                [
                    'value' => 'tanggal_lahir',
                    'label' => 'Tanggal Lahir Murid (DDMMYYYY)',
                    'subtext' => 'Contoh: 12082008. Mudah didistribusikan ke murid/wali; tetap wajib ganti sandi saat login perdana.',
                ],
                [
                    'value' => 'acak',
                    'label' => 'Kata Sandi Acak Unik (Pikat#XXXXXX)',
                    'subtext' => 'Keamanan tertinggi: tiap akun mendapat sandi acak berbeda di file Rekap Kredensial.',
                ],
                [
                    'value' => 'default_seragam',
                    'label' => 'Kata Sandi Default Seragam (Kustom)',
                    'subtext' => 'Satu sandi awal sama untuk seluruh akun baru; wajib ganti sandi saat pertama masuk.',
                ],
            ];
        @endphp

        <div class="space-y-6" x-data="{
            filterBaris: 'semua',
            kebijakanSandi: '{{ old('kebijakan_sandi', 'tanggal_lahir') }}',
            buatAkunWali: {{ old('buat_akun_wali') ? 'true' : 'false' }},
            sedangProses: false,
            cocokStatus(st, jmlWarn) {
                if (this.filterBaris === 'semua') return true;
                if (this.filterBaris === 'peringatan') return jmlWarn > 0;
                if (this.filterBaris === 'dilewati') return st.startsWith('lewati_');
                return st === this.filterBaris;
            }
        }">
            {{-- Info File & Metrik Pratinjau --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-5 shadow-xs">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200 mb-1.5">
                            <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                            Mode Pratinjau Dry-Run (Belum Ada Data Disimpan)
                        </div>
                        <h2 class="text-lg font-bold text-ink-900">{{ $staging['nama_file'] }}</h2>
                        <p class="text-xs text-muted-600 mt-0.5">
                            Format: {{ strtoupper($staging['format']) }} (Sheet: {{ $staging['nama_sheet'] }}) | Mode: <strong>{{ $labelMode[$staging['mode']] ?? $staging['mode'] }}</strong>
                            @if($ring['contoh_dilewati'] > 0)
                                | {{ $ring['contoh_dilewati'] }} baris [CONTOH] otomatis diabaikan
                            @endif
                        </p>
                    </div>
                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.impor.index') }}" varian="secondary" ukuran="sm" ikon="refresh" kelas="w-full lg:w-auto justify-center min-h-[44px]">
                        Ganti Berkas / Batal
                    </x-komponen.ui.tombol>
                </div>

                {{-- 6 Kartu Ringkasan Pratinjau --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <div class="text-[11px] font-semibold text-muted-600">Total Dibaca</div>
                        <div class="mt-1 text-2xl font-mono font-bold text-ink-900">{{ $ring['total_dibaca'] }}</div>
                    </div>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3.5">
                        <div class="text-[11px] font-semibold text-emerald-800">Siap Tambah Baru</div>
                        <div class="mt-1 text-2xl font-mono font-bold text-emerald-900">{{ $ring['siap_tambah'] }}</div>
                    </div>
                    <div class="rounded-xl border border-sky-200 bg-sky-50/70 p-3.5">
                        <div class="text-[11px] font-semibold text-sky-800">Siap Perbarui Draft</div>
                        <div class="mt-1 text-2xl font-mono font-bold text-sky-900">{{ $ring['siap_perbarui'] }}</div>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                        <div class="text-[11px] font-semibold text-amber-800">Dilewati / Terkunci</div>
                        <div class="mt-1 text-2xl font-mono font-bold text-amber-900">{{ $ring['dilewati'] }}</div>
                    </div>
                    <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-3.5">
                        <div class="text-[11px] font-semibold text-rose-800">Error (Ditolak)</div>
                        <div class="mt-1 text-2xl font-mono font-bold text-rose-900">{{ $ring['error'] }}</div>
                    </div>
                    <div class="rounded-xl border border-yellow-200 bg-yellow-50/70 p-3.5">
                        <div class="text-[11px] font-semibold text-yellow-800">Peringatan Ringan</div>
                        <div class="mt-1 text-2xl font-mono font-bold text-yellow-900">{{ $ring['dengan_peringatan'] }}</div>
                    </div>
                </div>

                {{-- Ringkasan Pemetaan Header Otomatis --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-2 text-xs">
                    <div class="font-bold text-ink-900">
                        Pemetaan Kolom Otomatis: {{ count($staging['kolom_terpetakan']) }} kolom dikenali
                        @if(!empty($staging['kolom_tidak_dikenali']))
                            <span class="text-muted-500 font-normal">({{ count($staging['kolom_tidak_dikenali']) }} kolom informasi diabaikan)</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($staging['kolom_terpetakan'] as $cIdx => $kDb)
                            <span class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 text-[11px] font-mono text-ink-800">
                                {{ $staging['header_asli'][$cIdx] ?? $kDb }} -> <strong class="text-indigo-700">{{ $kDb }}</strong>
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Form Opsi Eksekusi & Tombol Konfirmasi --}}
            @if($siapProses > 0)
                <form
                    method="POST"
                    action="{{ route('admin.buku_induk.impor.eksekusi') }}"
                    @submit="sedangProses = true"
                    class="rounded-2xl bg-white border border-indigo-200 p-5 sm:p-6 space-y-5 shadow-xs"
                >
                    @csrf
                    <input type="hidden" name="staging_token" value="{{ $staging['token'] }}">

                    <div>
                        <h3 class="text-base font-bold text-ink-900">Pengaturan Otomasi Pasca-Impor</h3>
                        <p class="text-xs text-muted-600 mt-0.5">
                            Seluruh murid baru otomatis mendapatkan Nomor Register Abadi (`REG-YYYY-NNNNN`), NIS 8 digit (bila kosong), dan Kartu Pelajar Digital ID-1 (tanpa QR Code).
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" name="buat_akun_murid" value="1" checked class="mt-0.5 w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                            <div class="text-xs">
                                <div class="font-bold text-ink-900">Otomatis Terbitkan Akun Login Murid</div>
                                <div class="text-muted-600 mt-0.5">Membuat akun `Pengguna` (peran Spatie `murid`, wajib ganti sandi saat login perdana).</div>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" name="buat_akun_wali" value="1" x-model="buatAkunWali" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                            <div class="text-xs">
                                <div class="font-bold text-ink-900">Otomatis Terbitkan Akun Orang Tua / Wali</div>
                                <div class="text-muted-600 mt-0.5">Opsional. Cocok untuk murid usia sekolah yang dipantau orang tua melalui Portal Orang Tua.</div>
                            </div>
                        </label>

                        <label x-show="buatAkunWali" x-transition class="flex items-start gap-3 p-3.5 rounded-xl border border-indigo-200 bg-indigo-50/40 cursor-pointer">
                            <input type="checkbox" name="kelompokkan_wali_keluarga" value="1" checked class="mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-700 focus:ring-indigo-600">
                            <div class="text-xs">
                                <div class="font-bold text-indigo-950">Gabungkan Akun Wali Saudara Kandung (1 Keluarga)</div>
                                <div class="text-indigo-900/80 mt-0.5">Jika 2 anak memiliki Nomor WA Orang Tua atau nama Ayah &amp; Ibu sama, ditautkan ke 1 akun Orang Tua.</div>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-50">
                            <input type="checkbox" name="tempatkan_rombel" value="1" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                            <div class="text-xs">
                                <div class="font-bold text-ink-900">Auto-Tempatkan ke Rombel Tahun Ajaran Aktif</div>
                                <div class="text-muted-600 mt-0.5">
                                    @if($tahunAjaranAktif)
                                        Mencocokkan Program + Tingkat ke {{ $jumlahRombelAktif }} rombel aktif TA {{ $tahunAjaranAktif->nama }} ({{ ucfirst((string) $tahunAjaranAktif->semester) }}).
                                    @else
                                        Belum ada Tahun Ajaran aktif (penempatan otomatis dilewati).
                                    @endif
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                        <div @change="if ($event.target && $event.target.name === 'kebijakan_sandi') { kebijakanSandi = $event.target.value; }">
                            <x-komponen.ui.dropdown-searchable
                                name="kebijakan_sandi"
                                label="Kebijakan Kata Sandi Awal Akun Baru"
                                :opsi="$opsiSandi"
                                :value="old('kebijakan_sandi', 'tanggal_lahir')"
                                :required="true"
                                ukuran="md"
                            />
                        </div>

                        <div x-show="kebijakanSandi === 'default_seragam'" x-transition style="display: none;">
                            <label for="sandi_default" class="block text-xs font-bold text-ink-800 mb-1.5">
                                Kata Sandi Default Seragam (Min. 6 Karakter) <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="sandi_default"
                                type="text"
                                name="sandi_default"
                                value="{{ old('sandi_default', 'Pikat2026!') }}"
                                placeholder="Contoh: Pikat2026!"
                                class="w-full px-3.5 py-2.5 min-h-[44px] text-xs sm:text-sm rounded-xl border border-slate-200 focus:border-slate-900 focus:ring-2 focus:ring-slate-200 outline-none font-mono"
                            >
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-slate-100">
                        <div class="text-xs text-muted-600">
                            Sebanyak <strong class="text-emerald-700">{{ $siapProses }} baris valid</strong> akan diproses ke Buku Induk. Baris error ({{ $ring['error'] }}) &amp; dilewati ({{ $ring['dilewati'] }}) tidak akan dimasukkan dan dapat diunduh sebagai Laporan Error.
                        </div>
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px] shrink-0" ::disabled="sedangProses">
                            <span x-show="!sedangProses">Jalankan Impor ({{ $siapProses }} Data)</span>
                            <span x-show="sedangProses" style="display: none;">Memproses Impor...</span>
                        </x-komponen.ui.tombol>
                    </div>
                </form>
            @else
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-xs sm:text-sm text-rose-900 flex items-start gap-3">
                    <x-komponen.ikon nama="alert" kelas="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                    <div>
                        <div class="font-bold">Tidak ada baris yang siap diimpor.</div>
                        <p class="mt-1">Periksa catatan error atau alasan baris dilewati pada tabel pratinjau di bawah ini, perbaiki pada berkas Excel Anda, lalu unggah kembali.</p>
                    </div>
                </div>
            @endif

            {{-- Tabel & Kartu Mobile Pratinjau Baris per Baris --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h3 class="text-base font-bold text-ink-900">Rincian Validasi Baris per Baris ({{ count($staging['baris']) }})</h3>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="filterBaris = 'semua'" :class="filterBaris === 'semua' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-1.5 min-h-[38px] rounded-xl text-xs font-bold border">Semua</button>
                        <button type="button" @click="filterBaris = 'tambah'" :class="filterBaris === 'tambah' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-1.5 min-h-[38px] rounded-xl text-xs font-bold border">Tambah ({{ $ring['siap_tambah'] }})</button>
                        <button type="button" @click="filterBaris = 'perbarui'" :class="filterBaris === 'perbarui' ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-1.5 min-h-[38px] rounded-xl text-xs font-bold border">Perbarui ({{ $ring['siap_perbarui'] }})</button>
                        <button type="button" @click="filterBaris = 'dilewati'" :class="filterBaris === 'dilewati' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-1.5 min-h-[38px] rounded-xl text-xs font-bold border">Lewati ({{ $ring['dilewati'] }})</button>
                        <button type="button" @click="filterBaris = 'error'" :class="filterBaris === 'error' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-700 border-slate-200'" class="px-3 py-1.5 min-h-[38px] rounded-xl text-xs font-bold border">Error ({{ $ring['error'] }})</button>
                    </div>
                </div>

                {{-- Desktop Table --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-muted-500">
                                <th class="py-3 px-3">Baris</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3">Nama &amp; Identitas</th>
                                <th class="py-3 px-3">Program &amp; Kelas</th>
                                <th class="py-3 px-3">TTL &amp; JK</th>
                                <th class="py-3 px-3">Catatan Validasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($staging['baris'] as $row)
                                @php
                                    $stRow = $row['status'];
                                    $d = $row['data'];
                                    $badgeStyle = match ($stRow) {
                                        'tambah' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'perbarui' => 'bg-sky-50 text-sky-800 border-sky-200',
                                        'error' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        default => 'bg-amber-50 text-amber-800 border-amber-200',
                                    };
                                    $badgeLabel = match ($stRow) {
                                        'tambah' => 'Tambah Baru',
                                        'perbarui' => 'Perbarui Draft',
                                        'error' => 'Error',
                                        'lewati_terkunci' => 'Terkunci (Lewati)',
                                        'lewati_duplikat' => 'Duplikat (Lewati)',
                                        default => 'Dilewati',
                                    };
                                @endphp
                                <tr x-show="cocokStatus('{{ $stRow }}', {{ count($row['warnings']) }})" class="hover:bg-slate-50/60 align-top">
                                    <td class="py-3 px-3 font-mono font-bold text-muted-600">#{{ $row['baris_excel'] }}</td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeStyle }}">{{ $badgeLabel }}</span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="font-bold text-ink-900">{{ $d['nama_lengkap'] ?: '-' }}</div>
                                        <div class="text-[11px] font-mono text-muted-500">
                                            NIK: {{ $d['nik'] ?: '-' }} | NISN: {{ $d['nisn'] ?: '-' }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <div class="font-semibold text-ink-800">{{ $d['program_pendidikan'] ?: '-' }}</div>
                                        <div class="text-[11px] text-muted-500">Kelas {{ $d['tingkat_kelas'] ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div>{{ $d['tempat_lahir'] ?: '-' }}, {{ $d['tanggal_lahir'] ?: '-' }}</div>
                                        <div class="text-[11px] text-muted-500">JK: {{ $d['jenis_kelamin'] ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-3 space-y-1 max-w-md">
                                        <div class="{{ $stRow === 'error' ? 'text-rose-700 font-semibold' : 'text-muted-700' }}">
                                            {{ $row['keterangan'] }}
                                        </div>
                                        @foreach($row['warnings'] as $w)
                                            <div class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-2 py-1">
                                                Peringatan: {{ $w }}
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="block md:hidden space-y-3">
                    @foreach($staging['baris'] as $row)
                        @php
                            $stRow = $row['status'];
                            $d = $row['data'];
                            $badgeStyle = match ($stRow) {
                                'tambah' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'perbarui' => 'bg-sky-50 text-sky-800 border-sky-200',
                                'error' => 'bg-rose-50 text-rose-800 border-rose-200',
                                default => 'bg-amber-50 text-amber-800 border-amber-200',
                            };
                            $badgeLabel = match ($stRow) {
                                'tambah' => 'Tambah Baru',
                                'perbarui' => 'Perbarui Draft',
                                'error' => 'Error',
                                'lewati_terkunci' => 'Terkunci',
                                'lewati_duplikat' => 'Duplikat',
                                default => 'Dilewati',
                            };
                        @endphp
                        <div x-show="cocokStatus('{{ $stRow }}', {{ count($row['warnings']) }})" class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-mono text-[11px] font-bold text-muted-500">Baris #{{ $row['baris_excel'] }}</span>
                                    <div class="font-bold text-sm text-ink-900">{{ $d['nama_lengkap'] ?: '-' }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 {{ $badgeStyle }}">{{ $badgeLabel }}</span>
                            </div>
                            <div class="text-xs text-ink-800">
                                {{ $d['program_pendidikan'] ?: '-' }} (Kelas {{ $d['tingkat_kelas'] ?: '-' }}) | JK: {{ $d['jenis_kelamin'] ?: '-' }}
                            </div>
                            <div class="text-[11px] font-mono text-muted-500">
                                NIK: {{ $d['nik'] ?: '-' }} | NISN: {{ $d['nisn'] ?: '-' }}
                            </div>
                            <div class="text-xs {{ $stRow === 'error' ? 'text-rose-700 font-semibold' : 'text-muted-700' }}">
                                {{ $row['keterangan'] }}
                            </div>
                            @foreach($row['warnings'] as $w)
                                <div class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-2.5 py-1.5">
                                    Peringatan: {{ $w }}
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- =====================================================================
         TAHAP 1: UNDUH TEMPLATE DINAMIS & UNGGAH BERKAS EXCEL / CSV
         ===================================================================== --}}
    @if(!$staging)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Kolom Kiri: Unduh Template & Panduan Ringkas --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                            <x-komponen.ikon nama="document-arrow-down" kelas="w-5 h-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-ink-900">1. Unduh Template Resmi (.xlsx)</h2>
                            <p class="text-xs text-muted-600">Sudah berformat Teks (@) anti-rusak NIK/NISN &amp; 3 sheet panduan.</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-ink-900">Template Ringkas ({{ $jumlahKolomRingkas }} Kolom Inti)</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">Direkomendasikan</span>
                            </div>
                            <p class="text-[11px] text-muted-600 leading-relaxed">
                                Memuat identitas pokok, NIK/NISN/NIS, Program Paket A/B/C, Tingkat 1-12, pindahan Dapodik, kontak, dan data Ayah/Ibu/Wali inti.
                            </p>
                            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.impor.template', 'ringkas') }}" varian="emerald" ukuran="sm" ikon="download" kelas="w-full justify-center min-h-[44px]">
                                Unduh Template Ringkas (.xlsx)
                            </x-komponen.ui.tombol>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-ink-900">Template Lengkap Bagian A-L ({{ $jumlahKolomLengkap }} Kolom)</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">Komprehensif</span>
                            </div>
                            <p class="text-[11px] text-muted-600 leading-relaxed">
                                Mencakup seluruh Bagian A s.d. L Buku Induk (kesehatan, STTB sebelumnya, data lengkap Ayah/Ibu/Wali, hobi, beasiswa, hingga kelulusan).
                            </p>
                            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.impor.template', 'lengkap') }}" varian="secondary" ukuran="sm" ikon="download" kelas="w-full justify-center min-h-[44px]">
                                Unduh Template Lengkap (.xlsx)
                            </x-komponen.ui.tombol>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-indigo-200 bg-indigo-50/70 p-5 space-y-2.5 text-xs text-indigo-950">
                    <div class="flex items-center gap-2 font-bold">
                        <x-komponen.ikon nama="info" kelas="w-4 h-4 text-indigo-700 shrink-0" />
                        <span>Dukungan Auto-Mapping Ekspor Dapodik &amp; Round-Trip</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1.5 text-indigo-950/90 leading-relaxed">
                        <li>File <strong>Ekspor Peserta Didik Dapodik (.xlsx)</strong> dapat diunggah langsung; header seperti <code>Nama</code>, <code>NIPD</code>, <code>JK</code>, <code>Rombel Saat Ini</code> otomatis dipetakan.</li>
                        <li>Hasil <strong>Ekspor Excel Buku Induk</strong> dapat diedit massal lalu diunggah kembali memakai mode <strong>Perbarui Data Draft</strong>.</li>
                        <li>Batas aman unggahan: maksimal <strong>{{ $batasBaris }} baris</strong> per berkas (maks. 5 MB). Berkas yang sudah <strong>Dikunci &amp; Sah</strong> tidak akan pernah tertimpa.</li>
                    </ul>
                </div>
            </div>

            {{-- Kolom Kanan: Formulir Unggah & Mode Impor --}}
            <div class="lg:col-span-7">
                <form
                    method="POST"
                    action="{{ route('admin.buku_induk.impor.pratinjau') }}"
                    enctype="multipart/form-data"
                    x-data="{ sedangAnalisis: false }"
                    @submit="sedangAnalisis = true"
                    class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-5 shadow-xs"
                >
                    @csrf

                    <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                            <x-komponen.ikon nama="upload" kelas="w-5 h-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-ink-900">2. Unggah Berkas untuk Pratinjau &amp; Validasi</h2>
                            <p class="text-xs text-muted-600">Data akan dianalisis lebih dulu di layar pratinjau sebelum disimpan ke basis data.</p>
                        </div>
                    </div>

                    <div>
                        <x-komponen.ui.dropdown-searchable
                            name="mode_impor"
                            label="Mode Penanganan Data Duplikat / Eksisting"
                            :opsi="$opsiModeImpor"
                            :value="old('mode_impor', 'lewati_duplikat')"
                            :required="true"
                            ukuran="md"
                        />
                    </div>

                    <div>
                        <x-komponen.ui.drag-drop-upload
                            id="berkas_excel_buku_induk"
                            name="berkas_excel"
                            label="Berkas Spreadsheet Excel / CSV *"
                            accept=".xlsx,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv"
                            hint="Format: XLSX, CSV (Maks. 5MB, maks. 500 baris)"
                            maxSize="5"
                            :crop="false"
                            :compress="false"
                            :required="true"
                        />
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-slate-100">
                        <span class="text-[11px] text-muted-500">
                            Tahap ini bersifat <strong>Dry-Run</strong> (tidak langsung mengubah database).
                        </span>
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="search" kelas="w-full sm:w-auto justify-center min-h-[44px]" ::disabled="sedangAnalisis">
                            <span x-show="!sedangAnalisis">Analisis &amp; Tampilkan Pratinjau</span>
                            <span x-show="sedangAnalisis" style="display: none;">Menganalisis Berkas...</span>
                        </x-komponen.ui.tombol>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
