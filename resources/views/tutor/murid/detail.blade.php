@extends('layouts.admin')

@section('judul_halaman', 'Profil Murid Binaan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('tutor.dashboard') }}" class="hover:text-ink-900 transition-colors">Tutor</a>
        <span>/</span>
        <a href="{{ route('tutor.murid.index') }}" class="hover:text-ink-900 transition-colors">Murid Binaan</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">{{ $murid->nama_lengkap }}</span>
    </nav>
@endsection

@section('konten')
    @php
        $rombelAktif = $rombelAktif ?? $murid->rombelAktif();
        $statusMuridAktual = strtolower((string) ($murid->status_murid ?? 'aktif'));
        $labelStatusMurid = match ($statusMuridAktual) {
            'aktif' => 'Status Aktif',
            'lulus' => 'Lulus',
            'mutasi', 'pindah' => 'Mutasi / Pindah',
            'keluar', 'nonaktif', 'do' => 'Nonaktif',
            default => ucfirst($statusMuridAktual),
        };
        $kelasStatusMurid = match ($statusMuridAktual) {
            'aktif' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'lulus' => 'bg-blue-100 text-blue-800 border-blue-200',
            'mutasi', 'pindah' => 'bg-amber-100 text-amber-800 border-amber-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
        $nomorWaEfektif = $murid->nomor_wa_wali_efektif;
        $nomorWaInternasional = $murid->nomor_wa_wali_internasional;
    @endphp

    {{-- Header Profil --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#1B3A78] text-white">
                    {{ $murid->program_pendidikan ?? '-' }}
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 font-mono">
                    Kelas {{ $murid->tingkat_kelas ?? '-' }}
                </span>
                @if(!empty($murid->pindahan_dari_sekolah))
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                        Murid Pindahan
                    </span>
                @elseif($murid->is_tingkat_awal)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Murid Baru Pemula
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                        Murid Berjalan (Kelas {{ $murid->tingkat_kelas ?? '-' }})
                    </span>
                @endif
                @if($murid->is_abk)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        Inklusi (ABK)
                    </span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-ink-900 tracking-tight">
                {{ $murid->nama_lengkap }}
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-mono mt-0.5">
                Nomor Register: {{ $murid->nomor_induk ?? $murid->nomor_register ?? '-' }} · NISN: {{ $murid->nisn ?? 'Belum ada' }} · NIK: {{ $murid->nik ?? '-' }}
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-2 w-full md:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('tutor.murid.tagihan') }}" varian="secondary" ukuran="sm" ikon="wallet" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Rekap Tagihan Binaan
            </x-komponen.ui.tombol>
            <x-komponen.ui.tombol tautan="{{ route('tutor.murid.index') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Direktori
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Navigasi Tab Detail Murid (Profil & Berkas | e-Rapor & Nilai | Detail Tagihan Murid) --}}
    <div x-data="{
        tabAktif: '{{ $tabAktif ?? 'profil' }}',
        pilihTab(t) {
            this.tabAktif = t;
            const u = new URL(window.location);
            u.searchParams.set('tab', t);
            window.history.replaceState({}, '', u);
        }
    }" class="space-y-6">
        <div class="bg-white border border-surface-border rounded-2xl p-2 shadow-xs flex flex-wrap gap-1.5">
            <button type="button" @click="pilihTab('profil')"
                    :class="tabAktif === 'profil' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors cursor-pointer">
                <x-komponen.ikon nama="user" kelas="w-4 h-4" />
                <span>Profil &amp; Berkas</span>
            </button>
            <button type="button" @click="pilihTab('rapor')"
                    :class="tabAktif === 'rapor' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors cursor-pointer">
                <x-komponen.ikon nama="document" kelas="w-4 h-4" />
                <span>e-Rapor &amp; Nilai</span>
            </button>
            <button type="button" @click="pilihTab('tagihan')"
                    :class="tabAktif === 'tagihan' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100'"
                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold min-h-[44px] transition-colors cursor-pointer">
                <x-komponen.ikon nama="wallet" kelas="w-4 h-4" />
                <span>Detail Tagihan Murid</span>
                @if($murid->sedangDitangguhkanTagihan())
                    <span class="px-1.5 py-0.5 rounded-full text-[9px] font-black bg-rose-500 text-white">Ditangguhkan</span>
                @endif
            </button>
        </div>

    {{-- TAB PROFIL & RAPOR --}}
    <div x-show="tabAktif === 'profil' || tabAktif === 'rapor'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Informasi Pribadi, Kontak Wali, & Kelengkapan Berkas --}}
        <div class="lg:col-span-1 space-y-6" :class="tabAktif === 'rapor' ? 'hidden lg:block' : ''">
            {{-- Kartu Riwayat Masuk & Asal Sekolah --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-4">
                    Kategori Masuk & Asal Sekolah
                </h3>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-muted-500 font-medium">Status Masuk</dt>
                        <dd class="text-ink-900 font-bold mt-0.5">
                            @if(!empty($murid->pindahan_dari_sekolah))
                                <span class="text-purple-700">Pindahan dari Sekolah Lain</span>
                            @elseif($murid->is_tingkat_awal)
                                <span class="text-emerald-700">Murid Baru (Mulai Tingkat Awal)</span>
                            @else
                                <span class="text-blue-700">Murid Berjalan (Melanjutkan di PKBM)</span>
                            @endif
                        </dd>
                    </div>
                    @if(!empty($murid->pindahan_dari_sekolah))
                        <div>
                            <dt class="text-muted-500 font-medium">Sekolah Asal</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">{{ $murid->pindahan_dari_sekolah }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-500 font-medium">Alasan Kepindahan</dt>
                            <dd class="text-ink-900 mt-0.5">{{ $murid->pindahan_alasan ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted-500 font-medium">Diterima di Tingkat</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">Tingkat {{ $murid->diterima_di_tingkat ?? $murid->tingkat_kelas ?? '-' }}</dd>
                        </div>
                    @elseif($murid->is_tingkat_awal)
                        <div>
                            <dt class="text-muted-500 font-medium">Pendidikan Sebelumnya</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">{{ $murid->pendidikan_sebelumnya_lulusan ?? 'Lulusan Jenjang Sebelumnya' }}</dd>
                        </div>
                    @else
                        <div>
                            <dt class="text-muted-500 font-medium">Keterangan Tingkat</dt>
                            <dd class="text-ink-900 font-semibold mt-0.5">Melanjutkan Pendidikan Kesetaraan (Kelas {{ $murid->tingkat_kelas ?? '-' }})</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-muted-500 font-medium">Tanggal Diterima</dt>
                        <dd class="text-ink-900 font-mono mt-0.5">
                            {{ $murid->diterima_di_tanggal ?? ($murid->created_at ? $murid->created_at->format('d/m/Y') : '-') }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Kartu Data Pribadi --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-4">
                    Data Pribadi
                </h3>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-muted-500 font-medium">Tempat, Tanggal Lahir</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">
                            {{ $murid->tempat_lahir ?? '-' }}, {{ $murid->tanggal_lahir ? $murid->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Jenis Kelamin</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">
                            {{ $murid->jenis_kelamin === 'L' ? 'Laki-laki' : ($murid->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Agama</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">{{ $murid->agama ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Alamat Tinggal</dt>
                        <dd class="text-ink-900 font-medium mt-0.5 leading-relaxed">{{ $murid->alamat_lengkap ?? $murid->alamat ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Kartu Orang Tua / Wali & Kontak (SSOT Accessor) --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-4">
                    Data Orang Tua & Wali
                </h3>
                <dl class="space-y-3 text-xs">
                    <div>
                        <dt class="text-muted-500 font-medium">Nama Ayah</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">{{ $murid->nama_ayah ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Nama Ibu</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">{{ $murid->nama_ibu ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Wali Terdaftar</dt>
                        <dd class="text-ink-900 font-semibold mt-0.5">{{ $murid->nama_kontak_wali }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-500 font-medium">Kontak WhatsApp Aktif</dt>
                        <dd class="text-ink-900 font-mono font-medium mt-1 flex flex-wrap items-center justify-between gap-2">
                            <span>{{ $nomorWaEfektif ?? 'Belum ada' }}</span>
                            @if(!empty($nomorWaInternasional))
                                <a href="https://wa.me/{{ $nomorWaInternasional }}?text={{ urlencode('Halo Bapak/Ibu '.$murid->nama_kontak_wali.' dari '.$murid->nama_lengkap.', saya tutor pembimbing di '.setting('nama_lembaga', 'PKBM Pintar Berbakat').'.') }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 text-white font-semibold text-[11px] hover:bg-emerald-700 transition-colors min-h-[38px]">
                                    <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5" />
                                    <span>Chat WA</span>
                                </a>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Kartu Kelengkapan Berkas Kesiswaan Murid --}}
            @php
                $daftarStatusDok = is_array($statusDokumenWajib ?? null) ? $statusDokumenWajib : [];
                $dokWajibTotal = count($daftarStatusDok);
                $dokWajibTerpenuhi = collect($daftarStatusDok)->where('lengkap', true)->count();
                $dokWajibLengkap = $dokWajibTotal > 0 && $dokWajibTerpenuhi >= $dokWajibTotal;
            @endphp
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider">
                        Berkas Kesiswaan Murid
                    </h3>
                    @if($dokWajibTotal > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold font-mono {{ $dokWajibLengkap ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                            {{ $dokWajibTerpenuhi }}/{{ $dokWajibTotal }} Wajib
                        </span>
                    @endif
                </div>

                @if($dokWajibTotal > 0)
                    <div class="grid grid-cols-2 gap-1.5 mb-3">
                        @foreach($daftarStatusDok as $dokWajib)
                            <div class="px-2 py-1 rounded-lg border text-[10px] font-semibold flex items-center gap-1.5 {{ !empty($dokWajib['lengkap']) ? 'bg-emerald-50/70 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-500' }}">
                                <x-komponen.ikon nama="{{ !empty($dokWajib['lengkap']) ? 'check-circle' : 'clock' }}" kelas="w-3 h-3 shrink-0" />
                                <span class="truncate">{{ $dokWajib['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($murid->dokumen && $murid->dokumen->isNotEmpty())
                    <div class="space-y-2">
                        @foreach($murid->dokumen as $dok)
                            <div class="p-2.5 bg-surface-base rounded-xl border border-surface-border flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-ink-900 truncate">{{ $dok->label_jenis_dokumen ?? ucfirst(str_replace('_', ' ', (string) $dok->jenis_dokumen)) }}</p>
                                    <p class="text-[10px] text-muted-500 font-mono truncate">{{ $dok->nama_berkas ?? 'Berkas Terlampir' }}</p>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ route('dokumen_kesiswaan.buka', $dok->id) }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-surface-border text-slate-700 hover:bg-slate-100 transition-colors"
                                       title="Lihat Berkas">
                                        <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                    </a>
                                    <a href="{{ route('dokumen_kesiswaan.unduh', $dok->id) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#1B3A78] text-white hover:bg-navy-900 transition-colors"
                                       title="Unduh Berkas">
                                        <x-komponen.ikon nama="download" kelas="w-3.5 h-3.5" />
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-muted-400 italic py-2">
                        Belum ada berkas kesiswaan digital yang tersimpan untuk murid ini.
                    </p>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Rombel & Riwayat Nilai per Tahun/Semester --}}
        <div class="lg:col-span-2 space-y-6" :class="tabAktif === 'profil' ? 'hidden lg:block' : ''">
            {{-- Kartu Rombongan Belajar --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider mb-3">
                    Status Rombongan Belajar Aktif
                </h3>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 bg-surface-base rounded-xl border border-surface-border">
                    <div>
                        <h4 class="font-bold text-sm text-ink-900">
                            {{ $rombelAktif ? $rombelAktif->nama_rombel : 'Belum Ditempatkan di Rombel' }}
                        </h4>
                        <p class="text-xs text-muted-500 mt-0.5">
                            Program: {{ $murid->program_pendidikan ?? '-' }} · Kelas: {{ $murid->tingkat_kelas ?? '-' }}
                            @if($rombelAktif && $rombelAktif->waliTutor)
                                · Wali Kelas: {{ $rombelAktif->waliTutor->nama }}
                            @endif
                        </p>
                    </div>
                    <span class="inline-block px-3 py-1 border text-xs font-bold rounded-full text-center {{ $kelasStatusMurid }}">
                        {{ $labelStatusMurid }}
                    </span>
                </div>
            </div>

            {{-- Kartu Riwayat Capaian Belajar / Rapor per Tahun & Semester --}}
            <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h3 class="text-xs font-bold text-muted-400 uppercase tracking-wider">
                            Riwayat Asesmen & e-Rapor Akademik
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Tersusun per Tahun Ajaran dan Semester Kurikulum Merdeka.
                        </p>
                    </div>
                    @if(isset($mapelDiampu) && $mapelDiampu->count() > 0 && $murid->rapor && $murid->rapor->count() > 0)
                        <x-komponen.ui.tombol
                            tipe="button"
                            varian="primary"
                            ukuran="sm"
                            ikon="pencil"
                            onclick="document.getElementById('modal-input-nilai-murid').showModal()"
                            kelas="w-full sm:w-auto justify-center min-h-[44px]"
                        >
                            Input Nilai Murid Ini
                        </x-komponen.ui.tombol>
                    @endif
                </div>

                @if($murid->rapor && $murid->rapor->count() > 0)
                    <div class="space-y-5">
                        @foreach($murid->rapor as $r)
                            @php
                                $semesterTeks = ucfirst((string) ($r->tahunAjaran?->semester ?? 'Ganjil'));
                                $bolehKelolaWali = $raporBolehKelolaWali[$r->id] ?? false;
                            @endphp
                            <div class="p-4 bg-surface-base rounded-2xl border border-surface-border space-y-3">
                                {{-- Header Kartu Rapor --}}
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-surface-border/80">
                                    <div>
                                        <h4 class="font-bold text-sm text-ink-900 flex flex-wrap items-center gap-1.5">
                                            <span>Tahun {{ $r->tahunAjaran ? $r->tahunAjaran->nama : '-' }}</span>
                                            <span class="text-slate-300">·</span>
                                            <span class="text-blue-700">Semester {{ $semesterTeks }}</span>
                                        </h4>
                                        <p class="text-xs text-muted-500 mt-0.5 font-mono">
                                            Rombel: {{ $r->rombel ? $r->rombel->nama_rombel : '-' }}
                                            @if($r->pengesahKepsek && $r->status_pengesahan_normal === 'disahkan')
                                                · Disahkan oleh {{ $r->pengesahKepsek->nama }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $r->badge_class_pengesahan }}">
                                            {{ $r->label_pengesahan_kepsek }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Banner Catatan Revisi Kepala Sekolah --}}
                                @if($r->status_pengesahan_normal === 'revisi' && !empty($r->catatan_kepsek))
                                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl flex items-start gap-2.5 text-xs text-rose-900">
                                        <x-komponen.ikon nama="alert" kelas="w-4 h-4 text-rose-600 shrink-0 mt-0.5" />
                                        <div>
                                            <span class="font-bold block">Catatan Revisi Kepala Sekolah:</span>
                                            <p class="mt-0.5 leading-relaxed">{{ $r->catatan_kepsek }}</p>
                                        </div>
                                    </div>
                                @endif

                                {{-- Ringkasan Presensi Butir 16 & Catatan Wali Kelas --}}
                                <div class="p-3 bg-white rounded-xl border border-surface-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-2 text-[11px] font-mono">
                                            <span class="font-bold text-slate-700">Kehadiran (Butir 16):</span>
                                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold">Hadir: {{ (int) $r->hadir }}</span>
                                            <span class="px-2 py-0.5 rounded bg-sky-50 text-sky-800 border border-sky-200">Sakit: {{ (int) $r->sakit }}</span>
                                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200">Izin: {{ (int) $r->izin }}</span>
                                            <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-800 border border-rose-200">Alpa: {{ (int) $r->alpa }}</span>
                                            @if($r->total_hari_efektif > 0)
                                                <span class="font-bold text-[#1B3A78]">({{ $r->persentase_kehadiran }}%)</span>
                                            @endif
                                        </div>
                                        @if(!empty($r->catatan_wali))
                                            <p class="text-[11px] text-slate-600">
                                                <span class="font-bold text-slate-700">Catatan Wali:</span> {{ $r->catatan_wali }}
                                            </p>
                                        @endif
                                    </div>

                                    @if($bolehKelolaWali && $r->status_pengesahan_normal !== 'disahkan')
                                        <div class="shrink-0 w-full sm:w-auto">
                                            <x-komponen.ui.tombol
                                                tipe="button"
                                                varian="{{ $r->status_pengesahan_normal === 'revisi' ? 'danger' : 'secondary' }}"
                                                ukuran="xs"
                                                ikon="clipboard-check"
                                                onclick="document.getElementById('modal-rapor-wali-{{ $r->id }}').showModal()"
                                                kelas="w-full sm:w-auto justify-center min-h-[44px] sm:min-h-[34px]"
                                            >
                                                {{ $r->status_pengesahan_normal === 'revisi' ? 'Perbaiki & Ajukan Ulang' : 'Kelola Presensi & Wali' }}
                                            </x-komponen.ui.tombol>
                                        </div>
                                    @endif
                                </div>

                                {{-- Daftar Nilai Mata Pelajaran --}}
                                @if($r->nilaiAkademik && $r->nilaiAkademik->count() > 0)
                                    {{-- 1. Tampilan Desktop --}}
                                    <div class="hidden md:block overflow-x-auto">
                                        <table class="w-full text-left text-xs border-collapse">
                                            <thead>
                                                <tr class="text-muted-500 border-b border-surface-border bg-white/60">
                                                    <th class="py-2 px-3">Mata Pelajaran</th>
                                                    <th class="py-2 px-2 text-center">Pengetahuan (Formatif)</th>
                                                    <th class="py-2 px-2 text-center">Keterampilan (Sumatif)</th>
                                                    <th class="py-2 px-2 text-center">Sikap Profil</th>
                                                    <th class="py-2 px-3">Deskripsi Capaian Pembelajaran</th>
                                                    <th class="py-2 px-2 text-center">Tutor</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-surface-border/60">
                                                @foreach($r->nilaiAkademik as $na)
                                                    <tr class="hover:bg-white/80 transition-colors">
                                                        <td class="py-2.5 px-3 font-semibold text-ink-900">
                                                            {{ $na->mataPelajaran ? $na->mataPelajaran->nama_mapel : '-' }}
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center font-mono font-bold text-slate-800">
                                                            {{ $na->nilai_pengetahuan ?? '-' }}
                                                            <span class="text-[10px] text-muted-400 block font-normal">({{ $na->predikat_pengetahuan ?? '-' }})</span>
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center font-mono font-bold text-slate-800">
                                                            {{ $na->nilai_keterampilan ?? '-' }}
                                                            <span class="text-[10px] text-muted-400 block font-normal">({{ $na->predikat_keterampilan ?? '-' }})</span>
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center font-bold">
                                                            <span class="px-2 py-0.5 rounded bg-slate-100 font-mono text-[11px]">
                                                                {{ $na->nilai_sikap ?? '-' }}
                                                            </span>
                                                        </td>
                                                        <td class="py-2.5 px-3 text-muted-600 text-[11px] leading-relaxed max-w-xs break-words">
                                                            {{ $na->deskripsi_capaian ?: '-' }}
                                                        </td>
                                                        <td class="py-2.5 px-2 text-center text-[10px] text-muted-500">
                                                            {{ $na->tutor ? $na->tutor->nama : '-' }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- 2. Tampilan Mobile (Table-to-Card Pattern) --}}
                                    <div class="block md:hidden space-y-2.5">
                                        @foreach($r->nilaiAkademik as $na)
                                            <div class="p-3 bg-white rounded-xl border border-surface-border space-y-2 text-xs">
                                                <div class="flex items-start justify-between gap-2">
                                                    <h5 class="font-bold text-ink-900">
                                                        {{ $na->mataPelajaran ? $na->mataPelajaran->nama_mapel : '-' }}
                                                    </h5>
                                                    <span class="px-2 py-0.5 rounded bg-slate-100 font-mono font-bold text-[10px]">
                                                        Sikap: {{ $na->nilai_sikap ?? '-' }}
                                                    </span>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2 p-2 bg-slate-50 rounded-lg text-center font-mono">
                                                    <div>
                                                        <span class="text-[10px] text-slate-500 block">Pengetahuan:</span>
                                                        <span class="font-bold text-slate-800">{{ $na->nilai_pengetahuan ?? '-' }} ({{ $na->predikat_pengetahuan ?? '-' }})</span>
                                                    </div>
                                                    <div>
                                                        <span class="text-[10px] text-slate-500 block">Keterampilan:</span>
                                                        <span class="font-bold text-slate-800">{{ $na->nilai_keterampilan ?? '-' }} ({{ $na->predikat_keterampilan ?? '-' }})</span>
                                                    </div>
                                                </div>
                                                @if(!empty($na->deskripsi_capaian))
                                                    <p class="text-[11px] text-slate-600 leading-relaxed bg-slate-50/50 p-2 rounded-lg">
                                                        {{ $na->deskripsi_capaian }}
                                                    </p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-muted-400 py-3 text-center italic">
                                        Belum ada nilai mata pelajaran yang diinput pada periode rapor ini.
                                    </p>
                                @endif
                            </div>

                            {{-- Modal Operasional Wali Kelas: Presensi Butir 16, Akhlak, Catatan Wali, & Pengajuan Pengesahan --}}
                            @if($bolehKelolaWali && $r->status_pengesahan_normal !== 'disahkan')
                                <x-komponen.ui.modal-operasional
                                    id="modal-rapor-wali-{{ $r->id }}"
                                    judul="Presensi & Catatan Wali Kelas"
                                    subjudul="{{ $murid->nama_lengkap }} · {{ $r->tahunAjaran?->nama ?? 'Tahun Ajaran' }} (Semester {{ $semesterTeks }})"
                                    ikon="clipboard-check"
                                    warnaIkon="navy"
                                    formAction="{{ route('tutor.murid.rapor.perbarui', [$murid->id, $r->id]) }}"
                                    formMethod="PUT"
                                    teksSubmit="Simpan Data Wali"
                                    lebar="xl"
                                >
                                    <div class="space-y-4">
                                        {{-- Presensi Semester (Butir 16 BAN-PDM) --}}
                                        <div>
                                            <p class="text-xs font-bold text-ink-900 mb-2">Rekap Kehadiran Semester (Standar Butir 16)</p>
                                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                                <div>
                                                    <label class="block text-[11px] font-bold text-emerald-700 mb-1">Hadir <span class="text-rose-500">*</span></label>
                                                    <input type="number" name="hadir" min="0" max="366" required value="{{ old('hadir', (int) $r->hadir) }}"
                                                           class="w-full px-3 py-2 text-xs font-mono font-bold border border-surface-border rounded-xl bg-white text-ink-900 min-h-[42px]" />
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-sky-700 mb-1">Sakit <span class="text-rose-500">*</span></label>
                                                    <input type="number" name="sakit" min="0" max="366" required value="{{ old('sakit', (int) $r->sakit) }}"
                                                           class="w-full px-3 py-2 text-xs font-mono font-bold border border-surface-border rounded-xl bg-white text-ink-900 min-h-[42px]" />
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-amber-700 mb-1">Izin <span class="text-rose-500">*</span></label>
                                                    <input type="number" name="izin" min="0" max="366" required value="{{ old('izin', (int) $r->izin) }}"
                                                           class="w-full px-3 py-2 text-xs font-mono font-bold border border-surface-border rounded-xl bg-white text-ink-900 min-h-[42px]" />
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-rose-700 mb-1">Alpa <span class="text-rose-500">*</span></label>
                                                    <input type="number" name="alpa" min="0" max="366" required value="{{ old('alpa', (int) $r->alpa) }}"
                                                           class="w-full px-3 py-2 text-xs font-mono font-bold border border-surface-border rounded-xl bg-white text-ink-900 min-h-[42px]" />
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Nilai Akhlak & Keterampilan --}}
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-bold text-ink-900 mb-1">Predikat Akhlak / Kepribadian</label>
                                                <x-komponen.ui.dropdown-searchable
                                                    name="akhlak_nilai"
                                                    :opsi="[
                                                        'A' => 'A (Sangat Baik)',
                                                        'B' => 'B (Baik)',
                                                        'C' => 'C (Cukup)',
                                                        'D' => 'D (Perlu Bimbingan)',
                                                    ]"
                                                    :value="old('akhlak_nilai', $r->akhlak_nilai ?? 'B')"
                                                    placeholder="Pilih predikat akhlak..."
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-ink-900 mb-1">Predikat Keterampilan Umum</label>
                                                <x-komponen.ui.dropdown-searchable
                                                    name="keterampilan_nilai"
                                                    :opsi="[
                                                        'A' => 'A (Sangat Baik)',
                                                        'B' => 'B (Baik)',
                                                        'C' => 'C (Cukup)',
                                                        'D' => 'D (Perlu Bimbingan)',
                                                    ]"
                                                    :value="old('keterampilan_nilai', $r->keterampilan_nilai ?? 'B')"
                                                    placeholder="Pilih predikat keterampilan..."
                                                />
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-bold text-ink-900 mb-1">Keterangan Akhlak</label>
                                                <textarea name="akhlak_keterangan" rows="2" placeholder="Catatan sikap dan akhlak murid..."
                                                          class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900">{{ old('akhlak_keterangan', $r->akhlak_keterangan) }}</textarea>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-ink-900 mb-1">Keterangan Keterampilan</label>
                                                <textarea name="keterampilan_keterangan" rows="2" placeholder="Catatan praktik dan kemandirian murid..."
                                                          class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900">{{ old('keterampilan_keterangan', $r->keterampilan_keterangan) }}</textarea>
                                            </div>
                                        </div>

                                        {{-- Catatan Wali Kelas --}}
                                        <div>
                                            <label class="block text-xs font-bold text-ink-900 mb-1">Catatan Wali Kelas di Lembar e-Rapor</label>
                                            <textarea name="catatan_wali" rows="3" placeholder="Tuliskan pesan pembinaan dan rekomendasi belajar untuk murid dan orang tua..."
                                                      class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900">{{ old('catatan_wali', $r->catatan_wali) }}</textarea>
                                        </div>

                                        {{-- Opsi Ajukan Pengesahan Kepala Sekolah --}}
                                        <label class="flex items-start gap-3 p-3.5 rounded-xl bg-navy-50/70 border border-navy-100 cursor-pointer">
                                            <input type="checkbox"
                                                   name="ajukan_pengesahan"
                                                   value="1"
                                                   @checked($r->status_pengesahan_normal === 'revisi')
                                                   class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#1B3A78] focus:ring-[#1B3A78]" />
                                            <div class="text-xs">
                                                <span class="font-bold text-[#1B3A78] block">
                                                    {{ $r->status_pengesahan_normal === 'revisi' ? 'Ajukan Ulang Pengesahan ke Kepala Sekolah' : 'Terbitkan & Ajukan Pengesahan ke Kepala Sekolah' }}
                                                </span>
                                                <span class="text-slate-600">
                                                    Centang jika seluruh nilai dan presensi sudah lengkap agar Kepala Sekolah menerima notifikasi verifikasi e-Rapor.
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                </x-komponen.ui.modal-operasional>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-muted-400 bg-surface-base rounded-2xl border border-surface-border">
                        <x-komponen.ikon nama="document" kelas="w-10 h-10 mx-auto mb-2 opacity-40" />
                        <h4 class="text-sm font-semibold text-slate-700">Belum Ada Rapor Diterbitkan</h4>
                        <p class="text-xs mt-1">Murid ini belum memiliki lembar rapor akademik aktif di SIMPIKAT.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- TAB DETAIL TAGIHAN MURID (100% READ-ONLY - OPSI 3A TANPA FOTO BUKTI/REKENING PRIBADI) --}}
    <div x-show="tabAktif === 'tagihan'" x-cloak class="space-y-6">
        {{-- Banner Status Akun & Ringkasan Finansial Read-Only --}}
        <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-black text-slate-900">Ringkasan Tagihan {{ $murid->nama_lengkap }}</h2>
                        @if($murid->sedangDitangguhkanTagihan())
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Akun Belajar Ditangguhkan</span>
                        @elseif($murid->sedangDispensasiTagihan())
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Dispensasi hingga {{ $murid->dispensasi_hingga?->format('d/m/Y') }}</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Akses Belajar Aktif</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Data tagihan ini bersifat pemantauan saja (read-only) untuk membantu koordinasi pendampingan. Perubahan nominal dan verifikasi transfer dilakukan oleh Bagian Tata Usaha.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] font-bold uppercase text-slate-500 block">Total Kewajiban</span>
                    <span class="text-base font-black font-mono text-slate-900 mt-1 block">Rp {{ number_format((float) ($ringkasanTagihanMurid['total_kewajiban'] ?? 0), 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200">
                    <span class="text-[10px] font-bold uppercase text-emerald-700 block">Total Terbayar Sah</span>
                    <span class="text-base font-black font-mono text-emerald-800 mt-1 block">Rp {{ number_format((float) ($ringkasanTagihanMurid['total_terbayar'] ?? 0), 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] font-bold uppercase text-slate-500 block">Sisa Kewajiban</span>
                    <span class="text-base font-black font-mono text-slate-900 mt-1 block">Rp {{ number_format((float) ($ringkasanTagihanMurid['total_belum_dibayar'] ?? 0), 0, ',', '.') }}</span>
                </div>
                <div class="p-3.5 rounded-xl {{ ($ringkasanTagihanMurid['total_tunggakan_berjalan'] ?? 0) > 0 ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-200' }} border">
                    <span class="text-[10px] font-bold uppercase {{ ($ringkasanTagihanMurid['total_tunggakan_berjalan'] ?? 0) > 0 ? 'text-rose-700' : 'text-slate-500' }} block">Tunggakan Jatuh Tempo</span>
                    <span class="text-base font-black font-mono {{ ($ringkasanTagihanMurid['total_tunggakan_berjalan'] ?? 0) > 0 ? 'text-rose-700' : 'text-slate-900' }} mt-1 block">Rp {{ number_format((float) ($ringkasanTagihanMurid['total_tunggakan_berjalan'] ?? 0), 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- 1. Tagihan Semester (3 Bulan: 50% / 25% / 25%) --}}
        <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-black text-slate-900">Tagihan Semester (Angsuran Maks. 3 Bulan: 50% / 25% / 25%)</h3>
                    <p class="text-[11px] text-slate-500">Kekurangan bulan sebelumnya menumpuk ke bulan berikutnya; belum lunas melewati batas angsuran ke-3 menangguhkan akun murid.</p>
                </div>
            </div>
            @forelse($daftarPaketSemester3Bln as $rSem)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-black text-slate-900">{{ $rSem['paket']->label_semester }}</div>
                            <div class="text-[11px] font-mono text-slate-500">#{{ $rSem['paket']->nomor_surat }}</div>
                        </div>
                        <span class="text-xs font-bold font-mono text-navy-900">
                            {{ $rSem['bulan_lunas'] }}/{{ $rSem['total_bulan_aktif'] }} Angsuran Lunas
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($rSem['daftar_bulan'] as $bln)
                            <div class="p-3.5 rounded-xl bg-white border {{ $bln['status_visual'] === 'lunas' ? 'border-emerald-200' : ($bln['status_visual'] === 'menunggak' ? 'border-rose-300' : 'border-slate-200') }} space-y-1.5">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-xs font-black text-slate-900">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-navy-50 text-navy-800">{{ (int) ($bln['persentase_angsuran'] ?? 0) }}%</span>
                                </div>
                                <div class="text-[11px] text-slate-500">Jatuh tempo: {{ $bln['tagihan']->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</div>
                                <div class="text-xs font-mono space-y-0.5 pt-1 border-t border-slate-100">
                                    <div class="flex justify-between"><span>Pokok:</span><span class="font-bold">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</span></div>
                                    @if($bln['tunggakan_sebelumnya'] > 0 && $bln['sisa_bulan_ini'] > 0)
                                        <div class="flex justify-between text-rose-700"><span>Carry-over:</span><span class="font-bold">+Rp {{ number_format($bln['tunggakan_sebelumnya'], 0, ',', '.') }}</span></div>
                                    @endif
                                    <div class="flex justify-between text-emerald-700"><span>Terbayar:</span><span class="font-bold">Rp {{ number_format($bln['terbayar'], 0, ',', '.') }}</span></div>
                                    <div class="flex justify-between"><span>Sisa:</span><span class="font-bold {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">Rp {{ number_format($bln['sisa_bulan_ini'], 0, ',', '.') }}</span></div>
                                </div>
                                <div class="pt-1">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $bln['status_visual'] === 'lunas' ? 'bg-emerald-50 text-emerald-700' : ($bln['status_visual'] === 'menunggak' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $bln['label_visual'] }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic">Belum ada paket Tagihan Semester (3 Bulan) yang diterbitkan untuk murid ini.</p>
            @endforelse
        </div>

        {{-- 2. Tagihan SPP (6 Bulan) --}}
        <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs space-y-4">
            <div>
                <h3 class="text-sm font-black text-slate-900">Tagihan SPP (Jangka Waktu 6 Bulan)</h3>
                <p class="text-[11px] text-slate-500">Rincian pembayaran bulanan SPP 1 semester penuh.</p>
            </div>
            @forelse($daftarPaketSpp6Bln as $rSpp)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs font-black text-slate-900">{{ $rSpp['paket']->label_semester }} <span class="font-mono font-normal text-slate-500">(#{{ $rSpp['paket']->nomor_surat }})</span></div>
                        <span class="text-xs font-bold font-mono text-navy-900">{{ $rSpp['bulan_lunas'] }}/{{ $rSpp['total_bulan_aktif'] }} Bulan Lunas</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                        @foreach($rSpp['daftar_bulan'] as $bln)
                            <div class="p-3 rounded-xl bg-white border border-slate-200 flex items-center justify-between gap-2 text-xs">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $bln['nama_bulan'] }} {{ $bln['periode_tahun'] }}</div>
                                    <div class="text-[10px] text-slate-500">JT {{ $bln['tagihan']->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</div>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[9px] font-bold {{ $bln['status_visual'] === 'lunas' ? 'bg-emerald-50 text-emerald-700' : ($bln['status_visual'] === 'menunggak' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $bln['label_visual'] }}
                                    </span>
                                </div>
                                <div class="text-right font-mono">
                                    <div class="font-bold text-slate-900">Rp {{ number_format($bln['nominal_pokok'], 0, ',', '.') }}</div>
                                    <div class="text-[10px] {{ $bln['sisa_bulan_ini'] > 0 ? 'text-rose-700 font-bold' : 'text-emerald-700' }}">
                                        {{ $bln['sisa_bulan_ini'] > 0 ? 'Sisa Rp ' . number_format($bln['sisa_bulan_ini'], 0, ',', '.') : 'Lunas' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic">Belum ada paket Tagihan SPP (6 Bulan) yang diterbitkan untuk murid ini.</p>
            @endforelse
        </div>

        {{-- 3. Riwayat Pembayaran Sah (Sanitized Read-Only, Tanpa File Bukti/Nomor Rekening) --}}
        <div class="bg-white border border-surface-border rounded-2xl p-5 shadow-xs space-y-3">
            <h3 class="text-sm font-black text-slate-900">Riwayat Pembayaran Terverifikasi &amp; Dalam Proses</h3>
            @if($riwayatPembayaranSah->isNotEmpty())
                <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                    @foreach($riwayatPembayaranSah as $rw)
                        <div class="p-3.5 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div>
                                <div class="font-bold text-slate-900">{{ $rw['judul_tagihan'] }}</div>
                                <div class="text-[11px] font-mono text-slate-500">
                                    {{ $rw['tanggal_bayar'] ? $rw['tanggal_bayar']->format('d/m/Y') : '-' }} | #{{ $rw['nomor_transaksi'] }}
                                </div>
                                @if(!empty($rw['alokasi']))
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach($rw['alokasi'] as $al)
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px]">{{ $al['judul'] }}: Rp {{ number_format($al['nominal'], 0, ',', '.') }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1 shrink-0">
                                <span class="font-mono font-black text-slate-900">Rp {{ number_format($rw['nominal_bayar'], 0, ',', '.') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rw['status'] === 'diterima' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $rw['status'] === 'diterima' ? 'Terverifikasi Sah' : 'Menunggu Konfirmasi TU' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 italic">Belum ada riwayat pembayaran yang tercatat untuk murid ini.</p>
            @endif
        </div>
    </div>
    </div> {{-- Penutup Alpine tab container --}}

    {{-- Modal Operasional: Input Nilai Asesmen Individual Murid Ini --}}
    @if(isset($mapelDiampu) && $mapelDiampu->count() > 0 && $murid->rapor && $murid->rapor->count() > 0)
        @php
            $opsiRapor = [];
            foreach ($murid->rapor as $rap) {
                $tahun = $rap->tahunAjaran ? $rap->tahunAjaran->nama : 'Tahun Ajaran';
                $sem = ucfirst((string) ($rap->tahunAjaran?->semester ?? 'Ganjil'));
                $rom = $rap->rombel ? ' ('.$rap->rombel->nama_rombel.')' : '';
                $opsiRapor[(string) $rap->id] = "{$tahun} - Semester {$sem}{$rom}";
            }

            $opsiMapel = [];
            foreach ($mapelDiampu as $mp) {
                $opsiMapel[(string) $mp->id] = $mp->nama_mapel.' ('.$mp->kode_mapel.') - KKM: '.$mp->kkm;
            }
        @endphp
        <x-komponen.ui.modal-operasional
            id="modal-input-nilai-murid"
            judul="Input Nilai Asesmen: {{ $murid->nama_lengkap }}"
            subjudul="Simpan nilai capaian Kurikulum Merdeka secara individual khusus untuk murid ini."
            ikon="pencil"
            warnaIkon="navy"
            formAction="{{ route('tutor.murid.nilai.simpan', $murid->id) }}"
            formMethod="POST"
            teksSubmit="Simpan Nilai Asesmen"
            lebar="2xl"
        >
            <div class="space-y-4">
                {{-- Pilihan Periode Rapor / Semester --}}
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Periode Belajar & Rapor <span class="text-rose-500">*</span>
                    </label>
                    <x-komponen.ui.dropdown-searchable
                        name="rapor_akademik_id"
                        :opsi="$opsiRapor"
                        :value="old('rapor_akademik_id', (string) ($murid->rapor->first()?->id ?? ''))"
                        placeholder="Pilih periode rapor..."
                        :required="true"
                    />
                </div>

                {{-- Pilihan Mata Pelajaran --}}
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Mata Pelajaran <span class="text-rose-500">*</span>
                    </label>
                    <x-komponen.ui.dropdown-searchable
                        name="mata_pelajaran_id"
                        :opsi="$opsiMapel"
                        :value="old('mata_pelajaran_id', '')"
                        placeholder="Pilih mata pelajaran yang diampu..."
                        :required="true"
                    />
                </div>

                {{-- Nilai Pengetahuan (Formatif) & Keterampilan (Sumatif) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">
                            Pengetahuan (Formatif) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            name="nilai_pengetahuan"
                            min="0"
                            max="100"
                            required
                            value="{{ old('nilai_pengetahuan') }}"
                            placeholder="0-100"
                            inputmode="numeric"
                            class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-mono font-bold min-h-[42px]"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">
                            Keterampilan (Sumatif) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            name="nilai_keterampilan"
                            min="0"
                            max="100"
                            required
                            value="{{ old('nilai_keterampilan') }}"
                            placeholder="0-100"
                            inputmode="numeric"
                            class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-mono font-bold min-h-[42px]"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink-900 mb-1">
                            Sikap Profil Pelajar <span class="text-rose-500">*</span>
                        </label>
                        <x-komponen.ui.dropdown-searchable
                            name="nilai_sikap"
                            :opsi="[
                                'A' => 'A (Sangat Baik)',
                                'B' => 'B (Baik)',
                                'C' => 'C (Cukup)',
                                'D' => 'D (Kurang)',
                            ]"
                            placeholder="Pilih nilai sikap..."
                            :value="old('nilai_sikap', 'B')"
                            :required="true"
                        />
                    </div>
                </div>

                {{-- Deskripsi Capaian Pembelajaran --}}
                <div>
                    <label class="block text-xs font-bold text-ink-900 mb-1">
                        Deskripsi Capaian Pembelajaran (Kurikulum Merdeka)
                    </label>
                    <textarea
                        name="deskripsi_capaian"
                        rows="3"
                        placeholder="Uraikan capaian kompetensi dan perkembangan belajar murid pada mata pelajaran ini..."
                        class="w-full px-3 py-2 text-xs border border-surface-border rounded-xl bg-white text-ink-900 focus:outline-none focus:border-ink-900 placeholder-muted-400"
                    >{{ old('deskripsi_capaian') }}</textarea>
                </div>
            </div>
        </x-komponen.ui.modal-operasional>
    @endif
@endsection
