@extends('layouts.admin')

@section('judul_halaman', 'Berkas & Dokumen Persyaratan')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('murid.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Berkas Persyaratan</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Berkas &amp; Dokumen Persyaratan
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Pemeriksaan kelengkapan arsip kesiswaan resmi (Kartu Keluarga, Akta Kelahiran, Pasfoto, dan Ijazah/SKL) untuk akreditasi BAN-PDM dan sinkronisasi Dapodik.
            </p>
        </div>
        @if($murid)
            <div>
                @if($murid->is_dikunci)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                        Berkas Terkunci &amp; Sah (Tata Usaha)
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <x-komponen.ikon nama="unlock" kelas="w-3.5 h-3.5" />
                        Tahap Verifikasi Dokumen
                    </span>
                @endif
            </div>
        @endif
    </div>

    @if(!$murid)
        <div class="bg-white rounded-3xl border border-surface-border p-10 text-center shadow-xs max-w-xl mx-auto">
            <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center mx-auto mb-4">
                <x-komponen.ikon nama="information-circle" kelas="w-8 h-8" />
            </div>
            <h2 class="text-lg font-bold text-ink-900 mb-2">Data Buku Induk Belum Terhubung</h2>
            <p class="text-xs sm:text-sm text-muted-600 leading-relaxed mb-6">
                Fitur pengunggahan dan arsip berkas kesiswaan akan aktif setelah akun Anda ditautkan ke data Buku Induk Murid oleh Bagian Tata Usaha.
            </p>
            <x-komponen.ui.tombol tautan="{{ route('murid.dashboard') }}" varian="secondary" ukuran="md" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                Kembali ke Dashboard
            </x-komponen.ui.tombol>
        </div>
    @else
        {{-- Notifikasi Status Kunci Berkas --}}
        @if($murid->is_dikunci)
            <div class="bg-emerald-50 border border-emerald-200 rounded-3xl p-5 sm:p-6 mb-8 flex items-start gap-4 text-emerald-950">
                <div class="w-10 h-10 rounded-2xl bg-emerald-100 flex items-center justify-center flex-shrink-0 text-emerald-700">
                    <x-komponen.ikon nama="lock" kelas="w-5 h-5" />
                </div>
                <div>
                    <h4 class="text-sm font-bold text-emerald-900 mb-1">
                        Integritas Berkas Kesiswaan Terkunci
                    </h4>
                    <p class="text-xs text-emerald-800 leading-relaxed">
                        Seluruh dokumen persyaratan Anda telah diverifikasi dan disahkan oleh Bagian Tata Usaha PKBM Pintar Berbakat. Pengunggahan baru atau penghapusan berkas dinonaktifkan demi menjaga keaslian data Buku Induk Register Abadi. Jika ada perubahan dokumen resmi, silakan hubungi bagian administrasi sekolah.
                    </p>
                </div>
            </div>
        @endif

        {{-- Checklist Kelengkapan Dokumen Wajib (SSOT Lintas Peran) --}}
        <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs mb-8">
            <h3 class="text-base font-bold text-ink-900 mb-1">
                Status Kelengkapan Dokumen Wajib
            </h3>
            <p class="text-xs text-muted-600 mb-5">
                Pastikan seluruh berkas persyaratan utama di bawah ini telah terunggah ke sistem.
            </p>

            @php
                $statusDokWajib = $statusKelengkapan ?? $murid->statusKelengkapanDokumenWajib();
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($dokumenWajib as $kode => $namaDokumen)
                    @php
                        $isAda = (bool) ($statusDokWajib[$kode]['lengkap'] ?? false);
                    @endphp
                    <div class="border rounded-2xl p-4 flex items-center justify-between gap-3 {{ $isAda ? 'border-emerald-200 bg-emerald-50/40' : 'border-amber-200 bg-amber-50/40' }}">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0 {{ $isAda ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                @if($isAda)
                                    <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                                @else
                                    <x-komponen.ikon nama="clock" kelas="w-4 h-4" />
                                @endif
                            </div>
                            <div>
                                <span class="text-xs font-bold text-ink-900 block leading-tight">{{ $namaDokumen }}</span>
                                <span class="text-[10px] {{ $isAda ? 'text-emerald-700 font-semibold' : 'text-amber-700 font-medium' }} block mt-0.5">
                                    {{ $isAda ? 'Lengkap & Terunggah' : 'Belum Ada Berkas' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Form Unggah Berkas Baru (Hanya tampil jika belum dikunci) --}}
        @if(!$murid->is_dikunci)
            <div class="bg-white rounded-3xl border border-surface-border p-6 sm:p-8 shadow-xs mb-8">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-ink-900">
                        Unggah Dokumen Persyaratan
                    </h3>
                    <p class="text-xs text-muted-600 mt-1">
                        Unggah dokumen dalam format PDF, JPG, PNG, WebP, atau DOCX (maksimal 5 MB). Khusus <strong>Pasfoto Resmi</strong> wajib berupa gambar JPG, PNG, atau WebP (maksimal 2 MB) dan akan otomatis dikonversi ke WebP serta disinkronkan ke Kartu Pelajar Anda.
                    </p>
                </div>

                <form action="{{ route('murid.dokumen.unggah') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-komponen.ui.dropdown-searchable
                                name="jenis_dokumen"
                                label="Jenis Dokumen Persyaratan"
                                :opsi="$jenisDokumen"
                                :value="old('jenis_dokumen')"
                                placeholder="Pilih jenis dokumen..."
                                searchPlaceholder="Cari jenis dokumen..."
                                :required="true"
                                ukuran="md"
                            />
                            @error('jenis_dokumen')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror

                            <div class="mt-4 p-4 rounded-2xl bg-surface-muted/60 border border-surface-border text-xs text-muted-600 space-y-1.5">
                                <span class="font-bold text-ink-900 block text-[11px] uppercase tracking-wider">Petunjuk Dokumen:</span>
                                <p>Pastikan teks, foto, dan tanda tangan pada dokumen terlihat jelas dan tidak buram.</p>
                                <p>Untuk dokumen identitas (KK / Akta / Ijazah), pindai asli atau foto tegak lurus sangat disarankan.</p>
                                <p>Untuk Pasfoto Resmi, gunakan berkas gambar JPG/PNG/WebP (maks. 2 MB) berlatar belakang rapi.</p>
                            </div>
                        </div>

                        <div>
                            <x-komponen.ui.drag-drop-upload
                                name="berkas"
                                label="Pilih atau Tarik Berkas ke Sini"
                                accept=".pdf,.jpg,.jpeg,.png,.webp,.docx"
                                :required="true"
                                :crop="false"
                                hint="Dokumen: PDF/DOCX/Gambar (Maks. 5 MB) | Pasfoto: JPG/PNG/WebP (Maks. 2 MB)"
                            />
                            @error('berkas')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-end pt-4 border-t border-surface-border">
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="upload" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                            Unggah Dokumen
                        </x-komponen.ui.tombol>
                    </div>
                </form>
            </div>
        @endif

        {{-- Daftar Dokumen yang Sudah Diunggah --}}
        <div class="bg-white rounded-3xl border border-surface-border shadow-xs overflow-hidden mb-8">
            <div class="p-6 border-b border-surface-border flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-ink-900">
                        Daftar Dokumen Murid Terdaftar
                    </h3>
                    <p class="text-xs text-muted-600 mt-0.5">
                        Seluruh arsip berkas persyaratan yang tersimpan dalam sistem data murid Anda.
                    </p>
                </div>
                <span class="text-xs font-bold font-mono px-3 py-1 bg-surface-muted text-muted-600 rounded-full border border-surface-border">
                    {{ $daftarDokumen->count() }} Berkas
                </span>
            </div>

            @if($daftarDokumen->isEmpty())
                <div class="p-12 text-center text-xs text-muted-500">
                    @if($murid->is_dikunci)
                        Belum ada dokumen tambahan yang tercatat pada arsip digital Anda.
                    @else
                        Belum ada dokumen yang diunggah. Silakan unggah dokumen persyaratan wajib Anda menggunakan formulir di atas.
                    @endif
                </div>
            @else
                {{-- Desktop View --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-surface-border bg-surface-muted/50 text-[10px] font-bold text-muted-400 uppercase tracking-wider">
                                <th class="py-4 px-6">Jenis Dokumen</th>
                                <th class="py-4 px-6">Nama Berkas</th>
                                <th class="py-4 px-6">Format</th>
                                <th class="py-4 px-6">Tanggal Unggah</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border text-xs">
                            @foreach($daftarDokumen as $dok)
                                <tr class="hover:bg-surface-muted/30 transition-colors">
                                    <td class="py-4 px-6 font-bold text-ink-900">
                                        {{ $dok->label_jenis_dokumen }}
                                    </td>
                                    <td class="py-4 px-6 text-muted-600 max-w-xs truncate font-mono text-[11px]">
                                        {{ $dok->nama_berkas ?: 'Dokumen Persyaratan' }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase font-mono bg-surface-muted text-muted-600 border border-surface-border">
                                            {{ strtoupper((string) ($dok->format_berkas ?: 'BERKAS')) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-muted-500 text-[11px]">
                                        {{ $dok->created_at ? $dok->created_at->translatedFormat('d F Y H:i') : '-' }}
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <x-komponen.ui.tombol tautan="{{ route('dokumen_kesiswaan.buka', $dok->id) }}" target="_blank" varian="secondary" ukuran="sm" ikon="eye">
                                                Buka
                                            </x-komponen.ui.tombol>
                                            <x-komponen.ui.tombol tautan="{{ route('murid.dokumen.unduh', $dok->id) }}" varian="secondary" ukuran="sm" ikon="download">
                                                Unduh
                                            </x-komponen.ui.tombol>

                                            @if(!$murid->is_dikunci)
                                                <x-komponen.ui.tombol
                                                    tipe="button"
                                                    varian="danger"
                                                    ukuran="sm"
                                                    ikon="trash"
                                                    x-on:click="window.bukaKonfirmasiGlobal({
                                                        id: 'hapus-dokumen-murid',
                                                        judul: 'Hapus Berkas Kesiswaan?',
                                                        pesan: 'Apakah Anda yakin ingin menghapus berkas {{ addslashes($dok->label_jenis_dokumen) }}? Berkas yang dihapus tidak dapat dipulihkan.',
                                                        url: '{{ route('murid.dokumen.hapus', $dok->id) }}',
                                                        method: 'DELETE',
                                                        tipe: 'bahaya',
                                                        teksKonfirm: 'Ya, Hapus Berkas'
                                                    })">
                                                    Hapus
                                                </x-komponen.ui.tombol>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards (Mandatory Table-to-Card) --}}
                <div class="block md:hidden divide-y divide-surface-border">
                    @foreach($daftarDokumen as $dok)
                        <div class="p-5 flex flex-col justify-between gap-3">
                            <div>
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <span class="text-sm font-bold text-ink-900 block">
                                        {{ $dok->label_jenis_dokumen }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase font-mono bg-surface-muted text-muted-600 border border-surface-border shrink-0">
                                        {{ strtoupper((string) ($dok->format_berkas ?: 'BERKAS')) }}
                                    </span>
                                </div>
                                <span class="text-xs text-muted-500 font-mono block break-all mb-1.5">
                                    {{ $dok->nama_berkas ?: 'Dokumen Persyaratan' }}
                                </span>
                                <span class="text-[11px] text-muted-400 block">
                                    Diunggah: {{ $dok->created_at ? $dok->created_at->translatedFormat('d M Y H:i') : '-' }}
                                </span>
                            </div>
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-3 border-t border-surface-border">
                                <x-komponen.ui.tombol tautan="{{ route('dokumen_kesiswaan.buka', $dok->id) }}" target="_blank" varian="secondary" ukuran="md" ikon="eye" kelas="w-full justify-center min-h-[44px]">
                                    Buka Berkas
                                </x-komponen.ui.tombol>
                                <x-komponen.ui.tombol tautan="{{ route('murid.dokumen.unduh', $dok->id) }}" varian="secondary" ukuran="md" ikon="download" kelas="w-full justify-center min-h-[44px]">
                                    Unduh
                                </x-komponen.ui.tombol>

                                @if(!$murid->is_dikunci)
                                    <x-komponen.ui.tombol
                                        tipe="button"
                                        varian="danger"
                                        ukuran="md"
                                        ikon="trash"
                                        kelas="w-full justify-center min-h-[44px]"
                                        x-on:click="window.bukaKonfirmasiGlobal({
                                            id: 'hapus-dokumen-murid',
                                            judul: 'Hapus Berkas Kesiswaan?',
                                            pesan: 'Apakah Anda yakin ingin menghapus berkas {{ addslashes($dok->label_jenis_dokumen) }}? Berkas yang dihapus tidak dapat dipulihkan.',
                                            url: '{{ route('murid.dokumen.hapus', $dok->id) }}',
                                            method: 'DELETE',
                                            tipe: 'bahaya',
                                            teksKonfirm: 'Ya, Hapus Berkas'
                                        })">
                                        Hapus Berkas
                                    </x-komponen.ui.tombol>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Modal Konfirmasi Hapus Standar SIMPIKAT --}}
        @if(!$murid->is_dikunci)
            <x-komponen.ui.modal-konfirmasi
                id="hapus-dokumen-murid"
                judul="Hapus Berkas Kesiswaan?"
                pesan="Apakah Anda yakin ingin menghapus berkas ini?"
                tipe="bahaya"
                teksKonfirm="Ya, Hapus Berkas"
                teksBatal="Batal"
                method="DELETE"
            />
        @endif
    @endif
@endsection
