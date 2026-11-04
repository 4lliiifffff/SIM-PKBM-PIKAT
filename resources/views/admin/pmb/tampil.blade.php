@extends('layouts.admin')

@section('judul_halaman', 'Detail Pendaftaran PMB: ' . $pmb->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.pmb.index') }}" class="hover:text-ink-900 transition-colors">PMB Online</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Detail Pendaftar</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman & Aksi Cepat --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
        <div>
            <div class="flex flex-wrap items-center gap-2.5 mb-2">
                <span class="font-mono text-xs font-bold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-md border border-slate-200">
                    {{ $pmb->nomor_pendaftaran }}
                </span>
                <x-komponen.ui.badge-status :status="$pmb->status" />
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-navy-50 text-navy-800 border border-navy-200">
                    {{ $pmb->tujuan_program }}
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">
                {{ $pmb->nama_lengkap }}
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Pendaftaran diterima pada {{ $pmb->created_at->translatedFormat('d F Y, H:i') }} WIB ({{ $pmb->created_at->diffForHumans() }}).
            </p>
        </div>

        {{-- Toolbar Tombol Aksi (Mobile First & Thumb Friendly) --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <x-komponen.ui.tombol tautan="{{ route('admin.pmb.index') }}" varian="secondary" ukuran="sm" ikon="arrow-left" label="Kembali" kelas="w-full sm:w-auto justify-center min-h-[44px]" />

            <x-komponen.ui.tombol tautan="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pmb->nomor_wa) }}?text=Halo%20{{ urlencode($pmb->nama_lengkap) }},%20kami%20dari%20Panitia%20PMB%20PKBM%20Pintar%20Berbakat%20terkait%20Pendaftaran%20No%3A%20{{ $pmb->nomor_pendaftaran }}" target="_blank" varian="secondary" ukuran="sm" ikon="whatsapp" label="Hubungi WhatsApp" kelas="w-full sm:w-auto justify-center min-h-[44px]" />

            @if($pmb->status !== 'diterima')
                <x-komponen.ui.tombol tipe="button" onclick="bukaModalStatus()" varian="secondary" ukuran="sm" ikon="edit" label="Ubah Status" kelas="w-full sm:w-auto justify-center min-h-[44px]" />

                <form method="POST" action="{{ route('admin.pmb.terima', $pmb->id) }}" class="w-full sm:w-auto">
                    @csrf
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Terima ke Buku Induk" kelas="w-full justify-center min-h-[44px]" />
                </form>

                <form method="POST" action="{{ route('admin.pmb.hapus', $pmb->id) }}" class="w-full sm:w-auto" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pendaftaran ini? Berkas dokumen terunggah juga akan dihapus permanen.')">
                    @csrf
                    @method('DELETE')
                    <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="sm" ikon="trash" label="Hapus" kelas="w-full justify-center min-h-[44px]" />
                </form>
            @else
                @if($pmb->murid)
                    <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $pmb->murid->id) }}" varian="primary" ukuran="sm" ikon="external-link" label="Buka Buku Induk" kelas="w-full sm:w-auto justify-center min-h-[44px]" />
                @endif
            @endif
        </div>
    </div>

    {{-- Banner Notifikasi Status Khusus --}}
    @if($pmb->status === 'diterima' && $pmb->murid)
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                    <x-komponen.ikon nama="check" kelas="w-5 h-5 text-emerald-600" />
                </div>
                <div>
                    <h2 class="text-sm font-bold text-emerald-950">Murid Resmi Terdaftar</h2>
                    <p class="text-xs text-emerald-700 mt-0.5">
                        Calon murid ini telah resmi diterima dan memiliki Nomor Register Abadi: 
                        <strong class="font-mono text-emerald-900">{{ $pmb->murid->nomor_register }}</strong> 
                        (Nomor Induk: {{ $pmb->murid->nomor_induk }}).
                    </p>
                </div>
            </div>
            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $pmb->murid->id) }}" varian="primary" ukuran="xs" ikon="arrow-right" label="Lihat Profil Murid" posisiIkon="kanan" kelas="hidden sm:inline-flex" />
        </div>
    @endif

    {{-- Bento Grid Konten Utama --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Kolom Kiri: Profil & Biodata Lengkap (2 Kolom di Desktop) --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Kartu 1: Identitas & Biodata Lengkap Calon Murid --}}
            <div class="bg-white rounded-xl border border-surface-border p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-navy-800 flex items-center gap-2">
                        <x-komponen.ikon nama="user" kelas="w-4 h-4 text-navy-800" />
                        <span>Biodata & Profil Pendaftar</span>
                    </h2>
                    <span class="text-[11px] font-mono text-muted-500">ID #{{ $pmb->id }}</span>
                </div>

                {{-- Pasfoto & Ringkasan Cepat --}}
                @php
                    $dokumenPasfoto = $pmb->dokumen->firstWhere('jenis_dokumen', 'pasfoto');
                @endphp
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 p-4 bg-slate-50 border border-slate-200 rounded-xl mb-6">
                    @if($dokumenPasfoto)
                        <div class="relative flex-shrink-0">
                            <img src="{{ asset('storage/' . $dokumenPasfoto->path_berkas) }}" 
                                 alt="Pasfoto {{ $pmb->nama_lengkap }}" 
                                 class="w-24 h-32 object-cover rounded-xl border border-slate-300 shadow-sm bg-white">
                            <span class="absolute -bottom-2 -right-2 px-2 py-0.5 bg-navy-800 text-white text-[9px] font-bold rounded-md uppercase tracking-wider shadow-xs">
                                3x4 Resmi
                            </span>
                        </div>
                    @else
                        <div class="w-24 h-32 rounded-xl bg-slate-200 border border-slate-300 flex flex-col items-center justify-center text-slate-500 flex-shrink-0 gap-1">
                            <x-komponen.ikon nama="user" kelas="w-8 h-8 text-slate-400" />
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanpa Foto</span>
                        </div>
                    @endif

                    <div class="flex-1 text-center sm:text-left space-y-1.5 w-full">
                        <div class="text-lg font-bold text-ink-900">{{ $pmb->nama_lengkap }}</div>
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-white text-navy-800 border border-slate-200">
                                Program: {{ $pmb->tujuan_program }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-white text-slate-700 border border-slate-200">
                                Kategori: {{ $pmb->kategori_pendaftar === 'orang_tua' ? 'Orang Tua / Wali' : 'Calon Murid' }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-600 mt-1">
                            Terdaftar via: <strong class="text-slate-800">{{ $pmb->pesanMasuk ? 'Konversi Pesan Kontak Masuk' : 'Formulir PMB Online' }}</strong>
                        </p>
                    </div>
                </div>

                {{-- Tabel Data Pribadi --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3 bg-white rounded-lg border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-muted-400 tracking-wider block">Nama Lengkap</span>
                        <span class="text-ink-900 font-semibold text-sm mt-0.5 block">{{ $pmb->nama_lengkap }}</span>
                    </div>

                    <div class="p-3 bg-white rounded-lg border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-muted-400 tracking-wider block">Nomor WhatsApp Aktif</span>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pmb->nomor_wa) }}" target="_blank" class="font-mono text-status-info font-bold text-sm mt-0.5 flex items-center gap-1 hover:underline">
                            <x-komponen.ikon nama="whatsapp" kelas="w-3.5 h-3.5 text-emerald-600" />
                            <span>{{ $pmb->nomor_wa }}</span>
                        </a>
                    </div>

                    <div class="p-3 bg-white rounded-lg border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-muted-400 tracking-wider block">Tanggal Lahir & Usia</span>
                        <span class="text-ink-900 font-medium mt-0.5 block">
                            @if($pmb->tanggal_lahir)
                                {{ $pmb->tanggal_lahir->translatedFormat('d F Y') }} 
                                <span class="text-muted-500 font-semibold">({{ $pmb->tanggal_lahir->age }} Tahun)</span>
                            @else
                                <span class="text-slate-400 italic">Belum diisi</span>
                            @endif
                        </span>
                    </div>

                    <div class="p-3 bg-white rounded-lg border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-muted-400 tracking-wider block">Domisili Luar Negeri</span>
                        <span class="text-ink-900 font-medium mt-0.5 block">
                            @if($pmb->apakah_luar_negeri)
                                <span class="inline-flex items-center gap-1 text-status-info font-bold">
                                    <x-komponen.ikon nama="check" kelas="w-3.5 h-3.5" /> Murid Luar Negeri
                                </span>
                            @else
                                <span class="text-slate-700">Murid Domisili Dalam Negeri</span>
                            @endif
                        </span>
                    </div>

                    <div class="p-3 bg-white rounded-lg border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-muted-400 tracking-wider block">Daerah Asal</span>
                        <span class="text-ink-900 font-medium mt-0.5 block">{{ $pmb->daerah_asal ?: '-' }}</span>
                    </div>

                    <div class="p-3 bg-white rounded-lg border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-muted-400 tracking-wider block">Domisili Saat Ini</span>
                        <span class="text-ink-900 font-medium mt-0.5 block">{{ $pmb->domisili_saat_ini ?: '-' }}</span>
                    </div>

                    @if($pmb->pengguna)
                        <div class="sm:col-span-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                            <span class="text-[10px] uppercase font-bold text-blue-700 tracking-wider block">Akun Login Pemohon (Orang Tua / Wali)</span>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-ink-900 font-semibold">{{ $pmb->pengguna->nama }} ({{ $pmb->pengguna->email }})</span>
                                <span class="text-[10px] font-mono px-2 py-0.5 bg-blue-100 text-blue-800 rounded font-bold uppercase">Role: {{ $pmb->pengguna->peran }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Catatan Khusus Pendaftar --}}
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-muted-400 tracking-wider block mb-1.5">Catatan Tambahan Pendaftar</span>
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 leading-relaxed font-sans whitespace-pre-line">
                        {{ $pmb->catatan_pmb ?: 'Tidak ada catatan tambahan yang diberikan oleh pendaftar.' }}
                    </div>
                </div>
            </div>

            {{-- Kartu 2: Berkas Dokumen Persyaratan PMB --}}
            <div class="bg-white rounded-xl border border-surface-border p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-5">
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-navy-800 flex items-center gap-2">
                            <x-komponen.ikon nama="document" kelas="w-4 h-4 text-navy-800" />
                            <span>Berkas Dokumen Persyaratan</span>
                        </h2>
                        <p class="text-[11px] text-muted-500 mt-0.5">Daftar dokumen fisik digital yang diunggah saat pendaftaran PMB.</p>
                    </div>
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-md border border-slate-200">
                        {{ $pmb->dokumen->count() }} Berkas
                    </span>
                </div>

                @if($pmb->dokumen && $pmb->dokumen->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($pmb->dokumen as $dok)
                            @php
                                $isPdf = strtolower((string) $dok->format_berkas) === 'pdf' || str_ends_with(strtolower((string) $dok->path_berkas), '.pdf');
                            @endphp
                            <div class="p-3.5 bg-surface-base border border-surface-border rounded-xl flex flex-col justify-between hover:border-navy-300 transition-all">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-2">
                                        <div class="w-8 h-8 rounded-lg {{ $isPdf ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-emerald-50 text-emerald-600 border border-emerald-200' }} flex items-center justify-center flex-shrink-0 font-bold text-[10px]">
                                            {{ $isPdf ? 'PDF' : 'IMG' }}
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $dok->label_jenis_dokumen }}
                                        </span>
                                    </div>
                                    <div class="font-semibold text-ink-900 text-xs truncate" title="{{ $dok->nama_berkas }}">
                                        {{ $dok->nama_berkas }}
                                    </div>
                                    <p class="text-[10px] text-muted-500 mt-0.5">
                                        Diunggah: {{ $dok->created_at ? $dok->created_at->translatedFormat('d M Y, H:i') : '-' }}
                                    </p>
                                </div>

                                <div class="mt-3 pt-2.5 border-t border-slate-200 flex items-center gap-2">
                                    <a href="{{ asset('storage/' . $dok->path_berkas) }}" target="_blank" 
                                       class="flex-1 py-1.5 px-2.5 bg-white hover:bg-slate-50 text-slate-700 hover:text-navy-800 border border-slate-200 rounded-lg text-xs font-semibold text-center transition-colors flex items-center justify-center gap-1 min-h-[36px]">
                                        <x-komponen.ikon nama="eye" kelas="w-3.5 h-3.5" />
                                        <span>Lihat Berkas</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        <x-komponen.ikon nama="document" kelas="w-10 h-10 text-slate-300 mx-auto mb-2" />
                        <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Belum Ada Berkas yang Diunggah</h2>
                        <p class="text-[11px] text-slate-500 mt-1 max-w-sm mx-auto">
                            Pendaftar belum mengunggah dokumen persyaratan digital saat mengisi formulir. Berkas dapat diverifikasi secara fisik atau diunggah menyusul.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Status & Panel Aksi Tindak Lanjut (1 Kolom di Desktop) --}}
        <div class="space-y-6">
            {{-- Kartu 3: Status Alur Pendaftaran --}}
            <div class="bg-white rounded-xl border border-surface-border p-5 sm:p-6 shadow-xs">
                <h2 class="text-xs font-bold uppercase tracking-wider text-navy-800 border-b border-surface-border pb-3 mb-4 flex items-center gap-2">
                    <x-komponen.ikon nama="clock" kelas="w-4 h-4 text-navy-800" />
                    <span>Tahapan Verifikasi PMB</span>
                </h2>

                <div class="space-y-4">
                    {{-- Tahap 1: Formulir Masuk --}}
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5" />
                        </div>
                        <div>
                            <div class="text-xs font-bold text-ink-900">Formulir Pendaftaran Dikirim</div>
                            <p class="text-[11px] text-muted-500 mt-0.5">
                                {{ $pmb->created_at->translatedFormat('d F Y, H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    {{-- Tahap 2: Verifikasi Berkas Administrasi --}}
                    <div class="flex items-start gap-3">
                        @if($pmb->status === 'diterima')
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5" />
                            </div>
                        @elseif($pmb->status === 'diproses')
                            <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                •
                            </div>
                        @elseif($pmb->status === 'ditolak')
                            <div class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5" />
                            </div>
                        @else
                            <div class="w-6 h-6 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                !
                            </div>
                        @endif
                        <div>
                            <div class="text-xs font-bold text-ink-900">Pemeriksaan & Verifikasi Dokumen</div>
                            <p class="text-[11px] text-muted-500 mt-0.5">
                                Status saat ini: <strong class="capitalize text-slate-800">{{ $pmb->status }}</strong>
                            </p>
                        </div>
                    </div>

                    {{-- Tahap 3: Registrasi Buku Induk --}}
                    <div class="flex items-start gap-3">
                        @if($pmb->status === 'diterima')
                            <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5" />
                            </div>
                            <div>
                                <div class="text-xs font-bold text-ink-900">Terdaftar di Buku Induk Abadi</div>
                                <p class="text-[11px] text-muted-500 mt-0.5">
                                    Resmi menjadi murid aktif PKBM Pintar Berbakat.
                                </p>
                            </div>
                        @else
                            <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                3
                            </div>
                            <div>
                                <div class="text-xs font-bold text-slate-400">Registrasi Buku Induk Abadi</div>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    Menunggu persetujuan panitia penerimaan murid baru.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kartu 4: Tindakan Administratif --}}
            <div class="bg-white rounded-xl border border-surface-border p-5 sm:p-6 shadow-xs">
                <h2 class="text-xs font-bold uppercase tracking-wider text-navy-800 border-b border-surface-border pb-3 mb-4 flex items-center gap-2">
                    <x-komponen.ikon nama="check" kelas="w-4 h-4 text-navy-800" />
                    <span>Tindakan Panitia PMB</span>
                </h2>

                <div class="space-y-3">
                    @if($pmb->status !== 'diterima')
                        <form method="POST" action="{{ route('admin.pmb.terima', $pmb->id) }}" class="w-full">
                            @csrf
                            <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" label="Terima & Masukkan ke Buku Induk" kelas="w-full justify-center min-h-[44px]" />
                        </form>

                        <x-komponen.ui.tombol tipe="button" onclick="bukaModalStatus()" varian="secondary" ukuran="md" ikon="edit" label="Ubah Status Verifikasi" kelas="w-full justify-center min-h-[44px]" />

                        <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-900">
                            <strong>Petunjuk:</strong> Menekan tombol <em>Terima</em> akan membuat akun murid, menghubungkan dokumen ke Buku Induk, dan menghasilkan nomor register abadi.
                        </div>
                    @else
                        <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-xs text-emerald-900">
                            <strong>Murid Sudah Diterima.</strong> Data profil, akun login, dan dokumen telah terkoneksi ke Buku Induk Register Abadi Kemendikbudristek.
                        </div>

                        @if($pmb->murid)
                            <x-komponen.ui.tombol tautan="{{ route('admin.buku_induk.tampil', $pmb->murid->id) }}" varian="primary" ukuran="md" ikon="external-link" label="Buka Buku Induk Murid" kelas="w-full justify-center min-h-[44px]" />
                        @endif
                    @endif
                </div>
            </div>

            {{-- Kartu 5: Panduan Dokumen Wajib Kemendikbudristek --}}
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-4 text-xs text-slate-600 space-y-2">
                <div class="font-bold text-slate-800 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                    <x-komponen.ikon nama="info" kelas="w-3.5 h-3.5 text-navy-800" />
                    <span>Kelengkapan Berkas Wajib</span>
                </div>
                <ul class="list-disc pl-4 space-y-1 text-[11px] leading-relaxed">
                    <li>Pasfoto Resmi 3x4 (Latar Belakang Merah/Biru)</li>
                    <li>Kartu Keluarga (KK) & Akta Kelahiran</li>
                    <li>Ijazah Terakhir / Surat Keterangan Lulus (SKL)</li>
                    <li>Rapor Terakhir / Transkrip Nilai Semester Akhir</li>
                    <li>Surat Keterangan / Asesmen Psikolog (Bagi ABK)</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Modal Operasional: Ubah Status PMB (Mobile Bottom Sheet) --}}
    @if($pmb->status !== 'diterima')
        <x-komponen.ui.modal-operasional 
            id="modal-ubah-status" 
            judul="Perbarui Status Pendaftaran PMB" 
            subjudul="Ubah status seleksi dan verifikasi berkas pendaftar {{ $pmb->nama_lengkap }}"
            formAction="{{ route('admin.pmb.status', $pmb->id) }}" 
            formMethod="POST" 
            teksSubmit="Simpan Status"
            varianSubmit="primary">
            @csrf
            @method('PATCH')

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-1.5">Pilih Status Baru</label>
                    <x-komponen.ui.dropdown-searchable 
                        name="status" 
                        id="status_pmb"
                        label="Status Pendaftaran" 
                        :opsi="[
                            'baru' => 'Baru (Menunggu Pemeriksaan)',
                            'diproses' => 'Sedang Diproses (Verifikasi Berkas)',
                            'ditolak' => 'Ditolak (Berkas Tidak Memenuhi Syarat)'
                        ]" 
                        :value="$pmb->status" 
                        required="true" />
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-1.5">Catatan Verifikasi Admin (Opsional)</label>
                    <textarea name="catatan_admin" rows="3" placeholder="Contoh: Berkas KTP wali belum jelas, mohon dikirimkan ulang melalui WhatsApp..."
                              class="w-full px-3.5 py-2.5 border border-surface-border rounded-xl text-xs text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all font-medium resize-none"></textarea>
                </div>
            </div>
        </x-komponen.ui.modal-operasional>
    @endif
@endsection

@push('skrip')
<script>
    function bukaModalStatus() {
        const modal = document.getElementById('modal-ubah-status');
        if (modal && typeof modal.showModal === 'function') {
            modal.showModal();
        } else {
            window.dispatchEvent(new CustomEvent('buka-modal-ubah-status'));
        }
    }
</script>
@endpush

