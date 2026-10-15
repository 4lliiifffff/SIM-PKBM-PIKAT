@extends('layouts.admin')

@section('judul_halaman', 'Kesiapan 8 Standar Akreditasi BAN-PDM')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <span>Utama</span>
        <span>/</span>
        <span class="font-medium text-ink-900">Akreditasi BAN-PDM</span>
    </nav>
@endsection

@section('konten')
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">Kesiapan 8 Standar Akreditasi</h1>
            <p class="text-xs text-muted-600 font-medium mt-1">Pemantauan Kepatuhan 8 Standar Nasional Pendidikan (SNP) BAN-PDM & Repositori Bukti Fisik</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-white border border-surface-border rounded-xl px-4 py-2.5 text-center shadow-xs">
                <div class="text-2xl font-bold font-mono text-ink-900">{{ $totalTerpenuhi }}<span class="text-sm text-muted-400 font-normal">/{{ $totalButir }}</span></div>
                <div class="text-[10px] text-muted-600 font-bold uppercase tracking-wider">Indikator Terpenuhi</div>
            </div>
            <div class="bg-white border border-surface-border rounded-xl px-4 py-2.5 text-center shadow-xs">
                <div class="text-2xl font-bold font-mono {{ round($totalTerpenuhi/$totalButir*100) >= 75 ? 'text-emerald-700' : (round($totalTerpenuhi/$totalButir*100) >= 50 ? 'text-amber-700' : 'text-rose-700') }}">
                    {{ round($totalTerpenuhi / $totalButir * 100) }}%
                </div>
                <div class="text-[10px] text-muted-600 font-bold uppercase tracking-wider">Skor Kepatuhan</div>
            </div>
        </div>
    </div>

    {{-- Progress Bar Global --}}
    <div class="bg-white border border-surface-border rounded-2xl p-6 mb-8 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full {{ round($totalTerpenuhi/$totalButir*100) >= 80 ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                <span class="text-xs font-bold text-ink-900 uppercase tracking-wider">Tingkat Kesiapan Akreditasi Nasional (8 Standar SNP)</span>
            </div>
            <span class="text-xs font-semibold text-muted-600">{{ $totalTerpenuhi }} dari {{ $totalButir }} Indikator Terpenuhi ({{ round($totalTerpenuhi / $totalButir * 100) }}%)</span>
        </div>
        <div class="w-full bg-surface-alt rounded-full h-3.5 overflow-hidden p-0.5">
            <div class="h-full rounded-full transition-all duration-700 {{ round($totalTerpenuhi/$totalButir*100) >= 75 ? 'bg-emerald-600' : (round($totalTerpenuhi/$totalButir*100) >= 50 ? 'bg-amber-500' : 'bg-rose-600') }}"
                 style="width: {{ round($totalTerpenuhi / $totalButir * 100) }}%"></div>
        </div>
        <div class="flex justify-between text-[10px] text-muted-400 mt-2 font-medium">
            <span>0% (Belum Siap)</span>
            <span>50% (Kesiapan Menengah)</span>
            <span>75% (Kesiapan Layak)</span>
            <span class="text-emerald-700 font-bold">100% (Target Akreditasi A Unggul)</span>
        </div>
    </div>

    {{-- Grid 8 Standar & Quick Link ke Sub-Modul Terkait --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php
            $standarLinks = [
                1 => ['url' => route('admin.akreditasi.kurikulum.index'), 'label' => 'Modul Kurikulum (SKL)'],
                2 => ['url' => route('admin.akreditasi.kurikulum.index'), 'label' => 'Modul Kurikulum (Isi)'],
                3 => ['url' => route('admin.akreditasi.kurikulum.index'), 'label' => 'Modul Kurikulum (RPP)'],
                4 => ['url' => route('admin.pengguna.index'),             'label' => 'Modul SDM & Pendidik'],
                5 => ['url' => route('admin.akreditasi.sarpras.index'),   'label' => 'Modul Sarpras & SHM'],
                6 => ['url' => route('admin.akreditasi.pengelolaan.index'), 'label' => 'Modul Pengelolaan'],
                7 => ['url' => route('admin.keuangan.index'),            'label' => 'Modul Keuangan & Buku Besar'],
                8 => ['url' => route('admin.buku_induk.index'),           'label' => 'Modul Penilaian & Rapor'],
            ];
        @endphp

        @foreach($progressStandar as $nomor => $standar)
            @php
                $persen = $standar['persen'];
                $warna = $persen >= 75 ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                       : ($persen >= 40 ? 'bg-amber-50 text-amber-800 border-amber-200'
                       : 'bg-rose-50 text-rose-800 border-rose-200');
                $warnaBar = $persen >= 75 ? 'bg-emerald-600' : ($persen >= 40 ? 'bg-amber-500' : 'bg-rose-500');
            @endphp
            <div class="bg-white border border-surface-border rounded-xl p-4 hover:border-slate-400 hover:shadow-xs transition-all duration-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400">Standar {{ $nomor }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $warna }}">{{ $persen }}%</span>
                    </div>
                    <h3 class="text-xs font-bold text-ink-900 leading-tight mb-2">{{ $standar['label'] }}</h3>
                    <div class="w-full bg-surface-alt rounded-full h-1.5 mb-3">
                        <div class="h-1.5 rounded-full {{ $warnaBar }}" style="width: {{ $persen }}%"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[10px]">
                    <span class="text-slate-500 font-medium">{{ $standar['terpenuhi'] }}/{{ $standar['total'] }} Butir</span>
                    <a href="{{ $standarLinks[$nomor]['url'] }}" class="font-bold text-slate-900 hover:text-amber-600 transition-colors">
                        {{ $standarLinks[$nomor]['label'] }} →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Detail 8 Standar & Peta Butir --}}
    @php
        $butirLabel = [
            1 => 'Rumusan SKL Program Utama', 2 => 'Capaian Pembelajaran Keaksaraan/PAUD/Life Skill',
            3 => 'Jenis Program Layanan', 4 => 'Desa Binaan Lembaga', 5 => 'Struktur Kurikulum Program',
            6 => 'Acuan Regulasi Kurikulum', 7 => 'Peninjauan Kurikulum Berkala', 8 => 'Alokasi Jam Belajar',
            9 => 'Proporsi Jam Teori vs Praktik', 10 => 'Kalender Pendidikan Tahunan',
            11 => 'Silabus Mata Pelajaran', 12 => 'Modul Ajar / RPP Per Program', 13 => 'Penyusunan RPP oleh Tutor',
            14 => 'Pola Pengelolaan Kelas & Rombel', 15 => 'Metode Pembelajaran Interaktif',
            16 => 'Kehadiran Rata-rata Peserta Didik', 17 => 'Kehadiran Rata-rata Pendidik',
            18 => 'Kualifikasi Akademik Pendidik', 19 => 'Sertifikasi & Diklat Pendidik',
            20 => 'Pengalaman Mengajar Pendidik', 21 => 'Kualifikasi Akademik Tendik',
            22 => 'Pelatihan & Diklat Tendik', 23 => 'Pengalaman Kerja Tendik',
            24 => 'Peralatan Pembelajaran Umum', 25 => 'Ketersediaan Bahan Ajar & Modul',
            26 => 'Daftar Judul Buku/Modul Teks', 27 => 'Peralatan Praktik / Vokasi',
            28 => 'Jenis & Luas Ruangan Belajar/Lab', 29 => 'Status Kepemilikan Gedung (SHM/Sewa)',
            30 => 'Latar Belakang & Profil Pimpinan', 31 => 'Diklat Kepemimpinan Pimpinan',
            32 => 'Forum Konsultasi Masyarakat', 33 => 'SK Pemilihan Kepengurusan Forum',
            34 => 'Rumusan Visi Lembaga', 35 => 'Rumusan Misi Lembaga', 36 => 'Rumusan Tujuan Lembaga',
            37 => 'Kesesuaian Desa Binaan dengan Visi-Misi', 38 => 'Rencana Strategis (Renstra 5 Tahun)',
            39 => 'Rencana Kerja Tahunan (RKT)', 40 => 'Rencana Pengembangan Anggaran & Dana',
            41 => 'Pelaksanaan Survei IKBM', 42 => 'Pemanfaatan Hasil Survei IKBM',
            43 => 'Keterlibatan Masyarakat dalam Program', 44 => 'Papan Nama & Identitas Lembaga',
            45 => 'Struktur Organisasi PKBM', 46 => 'Uraian Tugas & Tupoksi PTK',
            47 => 'Kerjasama Kemitraan (MoU/DUDI)', 48 => 'Jadwal Kegiatan Rutin Pembelajaran',
            49 => 'Jumlah Rombongan Belajar', 50 => 'Kesinambungan Program & Tahun Ajaran',
            51 => 'Instrumen Monev Internal (TPMI)', 52 => 'Laporan Hasil Monev Internal', 53 => 'Metode & Teknis Monev',
            54 => 'Laporan Rekomendasi & Tindak Lanjut', 55 => 'Laporan Keuangan Periodik',
            56 => 'Dokumen Bukti LPJ BOP', 57 => 'Pengesahan Laporan oleh Dinas/Pihak Terkait',
            58 => 'Sumber Dana Pemerintah (BOP/APBD)', 59 => 'Sumber Dana Swadana, Iuran & CSR', 60 => 'Rencana Alokasi Anggaran Pendidikan',
            61 => 'Tenaga Administrasi / Kasir Keuangan', 62 => 'Buku Kas Umum & Rekonsiliasi Saldo',
            63 => 'Pedoman Penilaian & Standar KKM', 64 => 'Penilaian Formatif, Tugas, UTS & UAS',
            65 => 'Keikutsertaan Ujian Nasional / UPK / ANBK', 66 => 'Evaluasi Akhir Kelulusan Peserta Didik',
            67 => 'Rapor Hasil Belajar Warga Belajar', 68 => 'Data Dokumentasi & Tracer Alumni/Lulusan',
            69 => 'Penghargaan / Prestasi Pendidik', 70 => 'Penghargaan / Prestasi Peserta Didik',
            71 => 'Penghargaan / Prestasi Tendik', 72 => 'Penghargaan / Prestasi Lembaga PKBM',
        ];
    @endphp

    <div class="space-y-4 mb-8">
        @foreach($progressStandar as $nomor => $standar)
            <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs" x-data="{ buka: {{ $standar['persen'] < 100 ? 'true' : 'false' }} }">
                <button @click="buka = !buka"
                    class="w-full flex items-center justify-between px-6 py-4 hover:bg-slate-50 transition-colors text-left border-b border-transparent"
                    :class="buka ? 'border-slate-100 bg-slate-50/50' : ''">
                    <div class="flex items-center gap-4">
                        <span class="w-8 h-8 rounded-full bg-ink-900 text-white text-xs font-bold font-mono flex items-center justify-center flex-shrink-0">{{ $nomor }}</span>
                        <div>
                            <div class="text-sm font-bold text-ink-900">Standar {{ $nomor }}: {{ $standar['label'] }}</div>
                            <div class="text-xs text-muted-600 mt-0.5">{{ $standar['terpenuhi'] }} dari {{ $standar['total'] }} butir indikator terpenuhi</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        @php
                            $persen = $standar['persen'];
                            $warnaPersen = $persen >= 75 ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : ($persen >= 40 ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-rose-700 bg-rose-50 border-rose-200');
                        @endphp
                        <span class="text-xs font-bold font-mono px-2.5 py-1 rounded-full border {{ $warnaPersen }}">{{ $persen }}%</span>
                        <x-komponen.ikon nama="chevron-down" kelas="w-4 h-4 text-slate-400 transition-transform" ::class="buka ? 'rotate-180' : ''" />
                    </div>
                </button>

                <div x-show="buka" x-collapse class="border-t border-surface-border">
                    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-100">
                        @foreach($standar['butir_list'] as $butir)
                            @php
                                $terpenuhi = $cekData[$butir] ?? false;
                                $dokFisik  = $dokumenPerButir[$butir] ?? null;
                                $statusOk  = $terpenuhi || ($dokFisik !== null);
                                $subInfo   = $subModulMap[$butir] ?? null;
                            @endphp
                            <div class="p-4 hover:bg-slate-50/70 transition-colors flex flex-col justify-between border-b border-slate-100">
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-1.5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 {{ $statusOk ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                @if($statusOk)
                                                    <x-komponen.ikon nama="check" kelas="w-3 h-3" />
                                                @else
                                                    <x-komponen.ikon nama="x" kelas="w-3 h-3" />
                                                @endif
                                            </span>
                                            <span class="text-xs font-bold font-mono text-slate-900">Butir {{ $butir }}</span>
                                        </div>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $statusOk ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                            {{ $statusOk ? 'Terpenuhi' : 'Belum Terisi' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-700 font-medium pl-7">{{ $butirLabel[$butir] ?? '' }}</p>
                                </div>

                                <div class="mt-3 pl-7 pt-2 border-t border-dashed border-slate-200 flex flex-wrap items-center justify-between gap-2">
                                    {{-- Link Sub-Modul Terkait --}}
                                    @if($subInfo)
                                        <a href="{{ $subInfo['url'] }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded-md transition-colors">
                                            <span>Kelola di {{ $subInfo['modul'] }}</span>
                                            <x-komponen.ikon nama="external-link" kelas="w-3 h-3" />
                                        </a>
                                    @endif

                                    {{-- Bukti Dokumen Terunggah --}}
                                    <div class="flex items-center gap-2">
                                        @if($dokFisik && $dokFisik->file_url)
                                            <a href="{{ asset('storage/' . $dokFisik->file_url) }}" target="_blank"
                                               class="inline-flex items-center gap-1 text-[11px] font-bold text-sky-700 bg-sky-50 border border-sky-200 hover:bg-sky-100 px-2.5 py-1 rounded-md transition-colors"
                                               title="{{ $dokFisik->judul }}">
                                                <x-komponen.ikon nama="document" kelas="w-3.5 h-3.5" />
                                                <span>{{ Str::limit($dokFisik->judul, 16) }}</span>
                                                <span class="text-[10px] text-sky-500 uppercase">({{ $dokFisik->tipe_file ?? 'FILE' }})</span>
                                            </a>

                                            <form action="{{ route('admin.akreditasi.dokumen.hapus', $dokFisik) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-rose-600 transition-colors p-1" title="Hapus Dokumen">
                                                    <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                                                </button>
                                            </form>
                                        @else
                                            <button onclick="document.getElementById('modal-upload-{{ $butir }}').showModal()"
                                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 hover:text-slate-900 border border-slate-200 hover:border-slate-400 px-2 py-1 rounded-md transition-colors">
                                                <x-komponen.ikon nama="plus" kelas="w-3 h-3" />
                                                <span>
                                                    Bukti Fisik</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                {{-- Modal Upload Dokumen Per Butir --}}
                                <dialog id="modal-upload-{{ $butir }}" class="rounded-2xl shadow-2xl border border-slate-200 p-0 backdrop:bg-black/40 max-w-md w-full">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-100">
                                            <div>
                                                <h3 class="font-bold text-sm text-slate-900">Upload Dokumen Bukti Fisik</h3>
                                                <p class="text-xs text-slate-500 font-mono">Standar {{ $nomor }} - Butir {{ $butir }}</p>
                                            </div>
                                            <button type="button" onclick="document.getElementById('modal-upload-{{ $butir }}').close()" class="text-slate-400 hover:text-slate-700">✕</button>
                                        </div>
                                        <p class="text-xs text-slate-700 font-medium mb-4 bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                            {{ $butirLabel[$butir] ?? '' }}
                                        </p>

                                        @if($dokFisik && $dokFisik->file_url)
                                            <div class="mb-4 p-3 bg-sky-50 border border-sky-200 rounded-lg text-xs">
                                                <div class="font-bold text-sky-900">Dokumen Saat Ini:</div>
                                                <a href="{{ asset('storage/' . $dokFisik->file_url) }}" target="_blank" class="text-sky-700 underline font-semibold flex items-center gap-1 mt-1">
                                                    {{ $dokFisik->judul }} ({{ strtoupper($dokFisik->tipe_file ?? 'FILE') }}) ↗
                                                </a>
                                            </div>
                                        @endif

                                        <form action="{{ route('admin.akreditasi.dokumen.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                            @csrf
                                            <input type="hidden" name="standar" value="{{ $nomor }}">
                                            <input type="hidden" name="butir_ke" value="{{ $butir }}">
                                            <input type="hidden" name="status" value="ada">
                                            <div>
                                                <label class="text-[10px] font-bold text-slate-500 uppercase">Judul Dokumen Bukti *</label>
                                                <input type="text" name="judul" required placeholder="Contoh: SK Pengurus Forum / Notulen Rapat"
                                                    value="{{ $dokFisik?->judul ?? ($butirLabel[$butir] ?? '') }}"
                                                    class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-slate-900">
                                            </div>
                                            <div>
                                                <label class="text-[10px] font-bold text-slate-500 uppercase">Keterangan / Catatan Bukti</label>
                                                <textarea name="deskripsi" rows="2" placeholder="Catatan kesesuaian dokumen..."
                                                    class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-slate-900">{{ $dokFisik?->deskripsi }}</textarea>
                                            </div>
                                            <div>
                                                @include('komponen.ui.drag-drop-upload', [
                                                    'name' => 'file_dokumen',
                                                    'label' => 'Pilih File Berkas Bukti Fisik',
                                                    'accept' => '.pdf,.jpg,.jpeg,.png,.webp,.xlsx,.docx',
                                                    'required' => $dokFisik ? false : true,
                                                    'hint' => 'Format: PDF, DOCX, XLSX, JPG, PNG (Maks. 10MB)',
                                                    'height' => 'h-24'
                                                ])
                                            </div>
                                            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                                                <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-upload-{{ $butir }}').close()" varian="secondary" ukuran="sm" kelas="w-full sm:w-auto">
                                                    Batal
                                                </x-komponen.ui.tombol>
                                                <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" kelas="w-full sm:w-auto">
                                                    {{ $dokFisik ? 'Ganti / Simpan Dokumen' : 'Unggah Dokumen' }}
                                                </x-komponen.ui.tombol>
                                            </div>
                                        </form>
                                    </div>
                                </dialog>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Repositori Dokumen Fisik Terunggah --}}
    <div class="bg-white border border-surface-border rounded-2xl p-6 mb-8 shadow-xs">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                    <x-komponen.ikon nama="document" kelas="w-4 h-4 text-slate-700" />
                    Repositori Dokumen Bukti Fisik Akreditasi
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Seluruh berkas bukti fisik yang diunggah tersimpan aman di storage server dan dapat diunduh untuk audit BAN-PDM</p>
            </div>
            <span class="text-xs font-mono font-bold px-3 py-1 bg-slate-100 text-slate-700 rounded-full">
                Total: {{ $dokumenPerButir->count() }} Dokumen Terverifikasi
            </span>
        </div>

        @if($dokumenPerButir->count() > 0)
            {{-- Desktop Table View --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="px-4 py-2.5">Butir / Standar</th>
                            <th class="px-4 py-2.5">Nama & Judul Dokumen</th>
                            <th class="px-4 py-2.5 text-center">Tipe / Ukuran</th>
                            <th class="px-4 py-2.5">Tanggal Unggah</th>
                            <th class="px-4 py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($dokumenPerButir->sortBy('butir_ke') as $dok)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-4 py-3 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    Standar {{ $dok->standar }} - Butir {{ $dok->butir_ke }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    <div class="font-bold text-slate-800">{{ $dok->judul }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $butirLabel[$dok->butir_ke] ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                        {{ $dok->tipe_file ?? 'FILE' }}
                                    </span>
                                    @if($dok->ukuran_file)
                                        <span class="text-[10px] text-slate-400 ml-1">{{ round($dok->ukuran_file / 1024) }} KB</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">
                                    {{ $dok->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    @if($dok->file_url)
                                        <a href="{{ asset('storage/' . $dok->file_url) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-900 text-white rounded-md text-[11px] font-bold hover:bg-black transition-colors">
                                            <span>Unduh / Buka</span>
                                            <x-komponen.ikon nama="external-link" kelas="w-3 h-3" />
                                        </a>
                                    @endif
                                    <form action="{{ route('admin.akreditasi.dokumen.hapus', $dok) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 border border-rose-200 text-rose-700 rounded-md text-[11px] font-bold hover:bg-rose-50 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card View --}}
            <div class="block md:hidden divide-y divide-slate-100">
                @foreach($dokumenPerButir->sortBy('butir_ke') as $dok)
                    <div class="py-3.5 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-slate-100 text-slate-700">
                                Standar {{ $dok->standar }} - Butir {{ $dok->butir_ke }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-brand-primary/10 text-brand-primary">
                                {{ $dok->tipe_file ?? 'FILE' }} @if($dok->ukuran_file)· {{ round($dok->ukuran_file / 1024) }} KB @endif
                            </span>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 leading-snug">{{ $dok->judul }}</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $butirLabel[$dok->butir_ke] ?? '' }}</p>
                            <p class="text-[10px] text-slate-400 mt-1 font-mono">Diunggah: {{ $dok->created_at?->format('d/m/Y H:i') ?? '-' }}</p>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            @if($dok->file_url)
                                <a href="{{ asset('storage/' . $dok->file_url) }}" target="_blank"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-black transition-colors min-h-[44px]">
                                    <x-komponen.ikon nama="external-link" kelas="w-3.5 h-3.5" />
                                    <span>Unduh / Buka</span>
                                </a>
                            @endif
                            <form action="{{ route('admin.akreditasi.dokumen.hapus', $dok) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?');" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 border border-rose-200 text-rose-700 rounded-lg text-xs font-bold hover:bg-rose-50 transition-colors min-h-[44px]">
                                    <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-slate-400 text-xs">
                Belum ada dokumen bukti fisik terunggah di repositori. Gunakan tombol <strong>Bukti Fisik</strong> pada butir yang memerlukan unggahan fisik.
            </div>
        @endif
    </div>

    {{-- Matriks Integrasi Sub-Modul Akreditasi --}}
    <div class="bg-white border border-surface-border rounded-2xl p-6 shadow-xs">
        <h3 class="font-bold text-sm text-slate-900 mb-1">Matriks Integrasi 8 Standar ke Sub-Modul SIMPIKAT</h3>
        <p class="text-xs text-slate-500 mb-5">Setiap butir telah dipetakan ke modul sistem masing-masing untuk memudahkan pengisian data berkala</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            @php
                $subModulCards = [
                    [
                        'judul' => 'Kurikulum & RPP',
                        'standar' => 'Standar 1, 2, 3',
                        'butir' => 'Butir 1-15',
                        'url' => route('admin.akreditasi.kurikulum.index'),
                        'desc' => 'SKL, Kurikulum Merdeka, Revisi, Kalender, Silabus, RPP, Metode Interaktif & Desa Binaan'
                    ],
                    [
                        'judul' => 'Sarana & Prasarana',
                        'standar' => 'Standar 5',
                        'butir' => 'Butir 24-29, 44',
                        'url' => route('admin.akreditasi.sarpras.index'),
                        'desc' => 'Peralatan belajar, bahan ajar, modul teks, alat praktik vokasi, lab komputer & legalitas SHM'
                    ],
                    [
                        'judul' => 'Pengelolaan Lembaga',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 38-43, 48-54',
                        'url' => route('admin.akreditasi.pengelolaan.index'),
                        'desc' => 'Renstra 5 tahun, RKT, survei IKBM, monev TPMI, dan laporan rekomendasi tindak lanjut'
                    ],
                    [
                        'judul' => 'Buku Besar & Keuangan',
                        'standar' => 'Standar 7',
                        'butir' => 'Butir 55-62',
                        'url' => route('admin.keuangan.index'),
                        'desc' => 'Bagan akun COA, pencatatan jurnal umum, buku besar akuntansi, dan laporan keuangan lembaga'
                    ],
                    [
                        'judul' => 'Profil Pimpinan',
                        'standar' => 'Standar 4 & 6',
                        'butir' => 'Butir 30-31',
                        'url' => route('admin.akreditasi.profil_pimpinan'),
                        'desc' => 'Kualifikasi akademik Kepala PKBM, pengalaman kerja manajerial, dan sertifikat diklat kepemimpinan'
                    ],
                    [
                        'judul' => 'Struktur Organisasi',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 45-46',
                        'url' => route('admin.akreditasi.struktur_organisasi'),
                        'desc' => 'Bagan organisasi Yayasan Mitra Sauyunan, Kepala PKBM, Tata Usaha, Humas TIK & Koordinator Paket A/B/C'
                    ],
                    [
                        'judul' => 'Forum Masyarakat',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 32-33',
                        'url' => route('admin.akreditasi.forum_masyarakat'),
                        'desc' => 'Forum konsultasi warga/tokoh masyarakat dan SK pembentukan pengurus perwakilan masyarakat'
                    ],
                    [
                        'judul' => 'Mitra Kerjasama (MoU)',
                        'standar' => 'Standar 6',
                        'butir' => 'Butir 47',
                        'url' => route('admin.akreditasi.mitra_kerjasama'),
                        'desc' => 'Perjanjian kerjasama (MoU) dengan Dunia Usaha / Dunia Industri (DUDI) dan instansi mitra'
                    ],
                ];
            @endphp
            @foreach($subModulCards as $card)
                <a href="{{ $card['url'] }}"
                   class="flex flex-col justify-between p-4 bg-slate-50 hover:bg-white border border-slate-200 hover:border-slate-900 rounded-xl transition-all group">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[10px] font-mono font-bold text-amber-800 bg-amber-100/70 px-2 py-0.5 rounded">{{ $card['standar'] }}</span>
                            <span class="text-[10px] font-bold text-slate-400 group-hover:text-slate-900">{{ $card['butir'] }}</span>
                        </div>
                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-amber-800 transition-colors">{{ $card['judul'] }}</h4>
                        <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">{{ $card['desc'] }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-t border-slate-200/60 flex items-center justify-end text-[11px] font-bold text-slate-700 group-hover:text-slate-900">
                        <span>Buka Modul</span>
                        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 ml-1 transition-transform group-hover:translate-x-0.5" />
                    </div>
                </a>
            @endforeach
        </div>
    </div>

@endsection
