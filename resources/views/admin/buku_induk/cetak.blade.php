<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Buku Induk Murid - {{ $murid->nomor_induk ?? $murid->nomor_register }} - {{ $murid->nama_lengkap }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    
    {{-- Google Fonts: Inter & Times New Roman Fallback --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Format Baku Cetak Buku Induk Fisik Standar Nasional Republik Indonesia */
        @page {
            size: A4 portrait;
            margin: 8mm 10mm 8mm 10mm;
        }

        body {
            font-family: 'Times New Roman', Times, 'Liberation Serif', serif;
            color: #000000;
            background-color: #f1f5f9;
            font-size: 10pt;
            line-height: 1.25;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .font-sans-ui {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .font-mono-doc {
            font-family: 'JetBrains Mono', 'Courier New', Courier, monospace;
        }

        /* Garis isian titik-titik formal */
        .dot-fill {
            border-bottom: 1px dotted #000000;
            min-height: 14px;
            display: inline-block;
            vertical-align: bottom;
        }

        .dot-line-full {
            border-bottom: 1px dotted #000000;
            height: 18px;
            width: 100%;
            display: block;
            margin-bottom: 4px;
        }

        /* Tabel Standar Nilai & Prestasi */
        .table-matrix {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            border: 1px solid #000000;
        }

        .table-matrix th, .table-matrix td {
            border: 1px solid #000000;
            padding: 2.5px 4px;
            vertical-align: middle;
        }

        .page-sheet {
            background-color: #ffffff;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 20px auto;
            padding: 10mm 12mm;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            box-sizing: border-box;
            position: relative;
        }

        .page-break {
            page-break-before: always;
            break-before: page;
        }

        .avoid-break {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        @media print {
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .page-sheet {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                min-height: auto !important;
            }

            .page-break {
                page-break-before: always !important;
                break-before: page !important;
            }
        }
    </style>
</head>
<body class="py-6 sm:py-8 selection:bg-slate-900 selection:text-white" x-data="{ modeCetak: 'semua' }">

    {{-- =========================================================================
         FLOATING ACTION BAR (Hanya Tampil di Layar Monitor, Otomatis Sembunyi Saat Cetak)
         ========================================================================= --}}
    <aside aria-label="Aksi Cetak Dokumen" class="no-print fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex flex-wrap items-center gap-3 px-5 py-3 bg-slate-900 text-white rounded-2xl shadow-2xl border border-slate-700 font-sans-ui max-w-full">
        <div class="flex items-center gap-2 pr-3 border-r border-slate-700">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-xs font-semibold text-slate-200">Format Buku Induk Fisik Standar</span>
        </div>
        
        {{-- Pilihan Mode Tampilan Cetak --}}
        <div class="flex items-center gap-1 bg-slate-800 p-1 rounded-xl text-xs">
            <button type="button" @click="modeCetak = 'semua'" :class="modeCetak === 'semua' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                Lengkap (Buku Induk + Lembar Nilai)
            </button>
            <button type="button" @click="modeCetak = 'biodata'" :class="modeCetak === 'biodata' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                Biodata Saja (Bagian A - L)
            </button>
            <button type="button" @click="modeCetak = 'nilai'" :class="modeCetak === 'nilai' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                Data Nilai Murid
            </button>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition-all shadow-md active:scale-95 cursor-pointer">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
                <span>Cetak Dokumen</span>
            </button>
            @php
                $kembaliBukuIndukUrl = (auth()->check() && auth()->user()->isKepalaSekolah() && ! auth()->user()->isAdmin())
                    ? route('kepala_sekolah.kesiswaan.detail', $murid->id)
                    : route('admin.buku_induk.tampil', $murid->id);
            @endphp
            <a href="{{ $kembaliBukuIndukUrl }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
                <x-komponen.ikon nama="arrow-left" kelas="w-4 h-4" />
                <span>Kembali</span>
            </a>
        </div>
    </aside>

    {{-- =========================================================================
         HALAMAN 1: II. LEMBAR BUKU INDUK MURID (BAGIAN A S.D. F & 4 PASFOTO 3X4)
         ========================================================================= --}}
    <div x-show="modeCetak === 'semua' || modeCetak === 'biodata'" class="page-sheet">
        
        {{-- Header Judul Dokumen --}}
        <div class="relative text-center mb-4">
            <div class="absolute right-0 top-0 text-[9.5pt] font-normal">
                Lembar ke : <span class="dot-fill w-16 text-center font-bold">1</span>
            </div>
            <h1 class="text-[13pt] font-bold tracking-tight uppercase">
                II. LEMBAR BUKU INDUK MURID
            </h1>
            
            <div class="mt-2 text-[10pt] max-w-lg mx-auto space-y-1">
                <div class="flex items-baseline justify-center">
                    <span class="w-56 text-left font-normal">Nomor Induk Murid</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 text-left px-2 font-bold">{{ $murid->nomor_induk ?? $murid->nomor_register }}</span>
                </div>
                <div class="flex items-baseline justify-center">
                    <span class="w-56 text-left font-normal">Nomor Induk Murid Nasional</span>
                    <span class="mx-1">:</span>
                    <span class="dot-fill flex-1 text-left px-2 font-bold">{{ $murid->nisn ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Konten Dua Kolom: Kiri Daftar Bagian A-F, Kanan 4 Pasfoto 3x4 --}}
        <div class="flex gap-4 items-start">
            
            {{-- KOLOM KIRI (BAGIAN A S.D. F) --}}
            <div class="flex-1 text-[9pt] leading-tight space-y-2">
                
                {{-- A. KETERANGAN TENTANG DIRI MURID --}}
                <div>
                    <div class="font-bold uppercase text-[9.5pt] mb-1">A. KETERANGAN TENTANG DIRI MURID</div>
                    <div class="pl-2 space-y-1">
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">1.</span>
                            <span class="w-52">Nama Murid</span>
                            <span>:</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">a.</span>
                            <span class="w-48">Nama Lengkap</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nama_lengkap }}</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">b.</span>
                            <span class="w-48">Nama Panggilan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->nama_panggilan ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">2.</span>
                            <span class="w-52">Jenis Kelamin</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">3.</span>
                            <span class="w-52">Tempat dan Tanggal Lahir</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1 font-medium">
                                {{ $murid->tempat_lahir ?? '-' }}, {{ $murid->tanggal_lahir ? $murid->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">4.</span>
                            <span class="w-52">Agama</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->agama ?? 'Islam' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">5.</span>
                            <span class="w-52">Kewarganegaraan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->kewarganegaraan ?? 'Indonesia' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">6.</span>
                            <span class="w-52">Anak Keberapa</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->anak_keberapa ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">7.</span>
                            <span class="w-52">Jumlah Saudara Kandung</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->jumlah_saudara_kandung ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">8.</span>
                            <span class="w-52">Jumlah Saudara Tiri</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->jumlah_saudara_tiri ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">9.</span>
                            <span class="w-52">Jumlah Saudara Angkat</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->jumlah_saudara_angkat ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">10.</span>
                            <span class="w-52">Anak Yatim / Yatim Piatu</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->status_yatim ? ucfirst(str_replace('_', ' ', $murid->status_yatim)) : '-' }}
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">11.</span>
                            <span class="w-52">Bahasa Sehari-hari Dirumah</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->bahasa_harian ?? 'Bahasa Indonesia' }}</span>
                        </div>
                    </div>
                </div>

                {{-- B. KETERANGAN TEMPAT TINGGAL --}}
                <div>
                    <div class="font-bold uppercase text-[9.5pt] mb-1">B. KETERANGAN TEMPAT TINGGAL</div>
                    <div class="pl-2 space-y-1">
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">12.</span>
                            <span class="w-52">Alamat</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->alamat_lengkap ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">13.</span>
                            <span class="w-52">Nomor Telepon</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1 font-mono-doc">{{ $murid->nomor_wa ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">14.</span>
                            <span class="w-52">Tinggal Dengan Orang Tua / Saudara / Di Asrama / Kost</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->tinggal_dengan ?? 'Orang Tua' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">15.</span>
                            <span class="w-52">Jarak Tempat Tinggal ke Sekolah</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->jarak_sekolah ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- C. KETERANGAN KESEHATAN --}}
                <div>
                    <div class="font-bold uppercase text-[9.5pt] mb-1">C. KETERANGAN KESEHATAN</div>
                    <div class="pl-2 space-y-1">
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">16.</span>
                            <span class="w-52">Golongan Darah</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1 font-bold">{{ $murid->golongan_darah ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">17.</span>
                            <span class="w-52">Penyakit Yang Pernah Diderita: TBC / Cacar / Malaria dan Lain-lain</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->penyakit_diderita ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">18.</span>
                            <span class="w-52">Kelainan Jasmani</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->kelainan_jasmani ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">19.</span>
                            <span class="w-52">Tinggi dan Berat Badan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->tinggi_badan ? $murid->tinggi_badan.' cm' : '... cm' }} / {{ $murid->berat_badan ? $murid->berat_badan.' kg' : '... kg' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- D. KETERANGAN PENDIDIKAN --}}
                <div>
                    <div class="font-bold uppercase text-[9.5pt] mb-1">D. KETERANGAN PENDIDIKAN</div>
                    <div class="pl-2 space-y-1">
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">20.</span>
                            <span class="w-52">Pendidikan Sebelumnya</span>
                            <span>:</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">a.</span>
                            <span class="w-48">Lulusan Dari</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pendidikan_sebelumnya_lulusan ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">b.</span>
                            <span class="w-48">Tanggal dan Nomor STTB</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->pendidikan_sebelumnya_nomor_sttb ?? '-' }} {{ $murid->pendidikan_sebelumnya_tanggal_sttb ? '('.$murid->pendidikan_sebelumnya_tanggal_sttb->translatedFormat('d/m/Y').')' : '' }}
                            </span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">c.</span>
                            <span class="w-48">Lama Belajar</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pendidikan_sebelumnya_lama_belajar ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">21.</span>
                            <span class="w-52">Pindahan</span>
                            <span>:</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">a.</span>
                            <span class="w-48">Dari Sekolah</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pindahan_dari_sekolah ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">b.</span>
                            <span class="w-48">Alasan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pindahan_alasan ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">22.</span>
                            <span class="w-52">Diterima Disekolah ini</span>
                            <span>:</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">a.</span>
                            <span class="w-48">Di Tingkat</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->tingkat_kelas ?? $murid->diterima_di_tingkat ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">b.</span>
                            <span class="w-48">Kelompok</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->program_pendidikan ?? $murid->diterima_di_kelompok ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">c.</span>
                            <span class="w-48">Jurusan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->diterima_di_jurusan ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline pl-5">
                            <span class="w-4">d.</span>
                            <span class="w-48">Tanggal</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->diterima_di_tanggal ? $murid->diterima_di_tanggal->translatedFormat('d F Y') : ($murid->created_at ? $murid->created_at->translatedFormat('d F Y') : '-') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- E. KETERANGAN TENTANG AYAH KANDUNG --}}
                <div>
                    <div class="font-bold uppercase text-[9.5pt] mb-1">E. KETERANGAN TENTANG AYAH KANDUNG</div>
                    <div class="pl-2 space-y-1">
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">23.</span>
                            <span class="w-52">Nama</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nama_ayah ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">24.</span>
                            <span class="w-52">Tempat dan Tanggal Lahir</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->tempat_lahir_ayah ?? '-' }}{{ $murid->tanggal_lahir_ayah ? ', '.$murid->tanggal_lahir_ayah->translatedFormat('d F Y') : '' }}
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">25.</span>
                            <span class="w-52">Agama</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->agama_ayah ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">26.</span>
                            <span class="w-52">Kewarganegaraan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->kewarganegaraan_ayah ?? 'Indonesia' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">27.</span>
                            <span class="w-52">Pendidikan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pendidikan_ayah ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">28.</span>
                            <span class="w-52">Pekerjaan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pekerjaan_ayah ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">29.</span>
                            <span class="w-52">Penghasilan per Bulan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->penghasilan_ayah ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">30.</span>
                            <span class="w-52">Alamat Rumah / Nomor Telepon</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->alamat_ayah ?? '-' }}{{ $murid->telepon_ayah ? ' / '.$murid->telepon_ayah : '' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">31.</span>
                            <span class="w-52">Masih Hidup / Meninggal Dunia Tahun</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->status_hidup_ayah ?? 'Masih Hidup' }}</span>
                        </div>
                    </div>
                </div>

                {{-- F. KETERANGAN TENTANG IBU KANDUNG --}}
                <div>
                    <div class="font-bold uppercase text-[9.5pt] mb-1">F. KETERANGAN TENTANG IBU KANDUNG</div>
                    <div class="pl-2 space-y-1">
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">32.</span>
                            <span class="w-52">Nama</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nama_ibu ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">33.</span>
                            <span class="w-52">Tempat dan Tanggal Lahir</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->tempat_lahir_ibu ?? '-' }}{{ $murid->tanggal_lahir_ibu ? ', '.$murid->tanggal_lahir_ibu->translatedFormat('d F Y') : '' }}
                            </span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">34.</span>
                            <span class="w-52">Agama</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->agama_ibu ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">35.</span>
                            <span class="w-52">Kewarganegaraan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->kewarganegaraan_ibu ?? 'Indonesia' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">36.</span>
                            <span class="w-52">Pendidikan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pendidikan_ibu ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">37.</span>
                            <span class="w-52">Pekerjaan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->pekerjaan_ibu ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">38.</span>
                            <span class="w-52">Penghasilan per Bulan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->penghasilan_ibu ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">39.</span>
                            <span class="w-52">Alamat Rumah / Nomor Telepon</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->alamat_ibu ?? '-' }}{{ $murid->telepon_ibu ? ' / '.$murid->telepon_ibu : '' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-5 text-left">40.</span>
                            <span class="w-52">Masih Hidup / Meninggal Dunia Tahun</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->status_hidup_ibu ?? 'Masih Hidup' }}</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN: 1 KOTAK PASFOTO 3X4 TUNGGAL DENGAN PANDUAN CAP TIGA JARI --}}
            <div class="w-36 flex-shrink-0 flex flex-col items-center pt-2 text-center text-[7.5pt] leading-tight">
                <div class="w-full flex flex-col items-center">
                    <div class="w-[30mm] h-[40mm] border border-black p-0.5 bg-white flex items-center justify-center overflow-hidden">
                        @if($murid->pasfoto_url)
                            <img src="{{ asset('storage/' . $murid->pasfoto_url) }}" alt="Pasfoto" class="w-full h-full object-cover">
                        @else
                            <span class="text-[8.5pt] text-slate-500 font-serif">Pas Photo<br>3 x 4</span>
                        @endif
                    </div>
                    <p class="mt-2 text-[7pt] text-slate-800 max-w-[34mm]">
                        Cap tiga jari tengah tangan kiri di atas pas photo bagian bawah waktu diterima di sekolah
                    </p>
                    <p class="mt-1 text-[7pt] text-slate-700">tanda tangan murid</p>
                    <div class="w-32 dot-fill mt-8"></div>
                </div>
            </div>

        </div>

        {{-- LANJUTAN BAGIAN G S.D. L DALAM SATU LEMBAR TERPADU --}}
        <div class="text-[9pt] leading-tight space-y-2 mt-2 pt-2 border-t border-slate-200">
            
            {{-- G. KETERANGAN TENTANG WALI --}}
            <div>
                <div class="font-bold uppercase text-[9.5pt] mb-1">G. KETERANGAN TENTANG WALI</div>
                <div class="pl-2 space-y-1">
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">41.</span>
                        <span class="w-64">Nama</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nama_wali ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">42.</span>
                        <span class="w-64">Tempat dan Tanggal Lahir</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">
                            {{ $murid->tempat_lahir_wali ?? '-' }}{{ $murid->tanggal_lahir_wali ? ', '.$murid->tanggal_lahir_wali->translatedFormat('d F Y') : '' }}
                        </span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">43.</span>
                        <span class="w-64">Agama</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->agama_wali ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">44.</span>
                        <span class="w-64">Kewarganegaraan</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->kewarganegaraan_wali ?? 'Indonesia' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">45.</span>
                        <span class="w-64">Pendidikan</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->pendidikan_wali ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">46.</span>
                        <span class="w-64">Pekerjaan</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->pekerjaan_wali ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">47.</span>
                        <span class="w-64">Penghasilan per Bulan</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->penghasilan_wali ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">48.</span>
                        <span class="w-64">Alamat Rumah / Nomor Telepon</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->alamat_wali ?? '-' }}{{ $murid->telepon_wali ? ' / '.$murid->telepon_wali : '' }}</span>
                    </div>
                </div>
            </div>

            {{-- H. KEGEMARAN MURID --}}
            <div>
                <div class="font-bold uppercase text-[10pt] mb-1">H. KEGEMARAN MURID</div>
                <div class="pl-2 space-y-1">
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">49.</span>
                        <span class="w-64">Kesenian</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->hobi_kesenian ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">50.</span>
                        <span class="w-64">Olah Raga</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->hobi_olahraga ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">51.</span>
                        <span class="w-64">Kemasyarakatan / Organisasi</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->hobi_organisasi ?? '-' }}</span>
                    </div>
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">52.</span>
                        <span class="w-64">Lain - lain</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->hobi_lainnya ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- I. KETERANGAN PERKEMBANGAN MURID --}}
            <div>
                <div class="font-bold uppercase text-[10pt] mb-1">I. KETERANGAN PERKEMBANGAN MURID</div>
                <div class="pl-2 space-y-1.5">
                    <div>
                        <div class="flex items-baseline">
                            <span class="w-6 text-left">53.</span>
                            <span class="w-64">Menerima Bea Murid</span>
                            <span class="mx-1">:</span>
                            <span class="flex-1">
                                <span class="flex items-baseline gap-2 mb-1">
                                    Tahun <span class="dot-fill w-20 text-center font-mono-doc">{{ $murid->perkembangan_beasiswa ? '2025/2026' : '' }}</span> / TK <span class="dot-fill w-20 text-center">{{ $murid->perkembangan_beasiswa ? $murid->tingkat_kelas : '' }}</span> dan <span class="dot-fill flex-1 px-1">{{ $murid->perkembangan_beasiswa ?? '' }}</span>
                                </span>
                                <span class="flex items-baseline gap-2 mb-1">
                                    Tahun <span class="dot-fill w-20 text-center"></span> / TK <span class="dot-fill w-20 text-center"></span> dan <span class="dot-fill flex-1"></span>
                                </span>
                                <span class="flex items-baseline gap-2">
                                    Tahun <span class="dot-fill w-20 text-center"></span> / TK <span class="dot-fill w-20 text-center"></span> dan <span class="dot-fill flex-1"></span>
                                </span>
                            </span>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-baseline">
                            <span class="w-6 text-left">54.</span>
                            <span class="w-64">Meninggalkan Sekolah</span>
                            <span>:</span>
                        </div>
                        <div class="flex items-baseline pl-6">
                            <span class="w-4">a.</span>
                            <span class="w-60">Tanggal Meninggalkan Sekolah</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->meninggalkan_sekolah_tanggal ? $murid->meninggalkan_sekolah_tanggal->translatedFormat('d F Y') : '-' }}
                            </span>
                        </div>
                        <div class="flex items-baseline pl-6">
                            <span class="w-4">b.</span>
                            <span class="w-60">Alasan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->meninggalkan_sekolah_alasan ?? '-' }}</span>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-baseline">
                            <span class="w-6 text-left">55.</span>
                            <span class="w-64">Akhir Pendidikan</span>
                            <span>:</span>
                        </div>
                        <div class="flex items-baseline pl-6">
                            <span class="w-4">a.</span>
                            <span class="w-60">Tamat Belajar</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->akhir_pendidikan_tamat ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline pl-6">
                            <span class="w-4">b.</span>
                            <span class="w-60">STTB Nomor</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->akhir_pendidikan_nomor_sttb ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- J. KETERANGAN SETELAH SELESAI PENDIDIKAN --}}
            <div>
                <div class="font-bold uppercase text-[10pt] mb-1">J. KETERANGAN SETELAH SELESAI PENDIDIKAN</div>
                <div class="pl-2 space-y-1">
                    <div class="flex items-baseline">
                        <span class="w-6 text-left">56.</span>
                        <span class="w-64">Melanjutkan di</span>
                        <span class="mx-1">:</span>
                        <span class="dot-fill flex-1 px-1">{{ $murid->selesai_melanjutkan_di ?? '-' }}</span>
                    </div>
                    <div>
                        <div class="flex items-baseline">
                            <span class="w-6 text-left">57.</span>
                            <span class="w-64">Bekerja</span>
                            <span>:</span>
                        </div>
                        <div class="flex items-baseline pl-6">
                            <span class="w-4">a.</span>
                            <span class="w-60">Tanggal Mulai Bekerja</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">
                                {{ $murid->selesai_bekerja_tanggal ? $murid->selesai_bekerja_tanggal->translatedFormat('d F Y') : '-' }}
                            </span>
                        </div>
                        <div class="flex items-baseline pl-6">
                            <span class="w-4">b.</span>
                            <span class="w-60">Nama Perusahaan / Lembaga / dan Lain-lain</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->selesai_bekerja_perusahaan ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline pl-6">
                            <span class="w-4">c.</span>
                            <span class="w-60">Penghasilan</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $murid->selesai_bekerja_penghasilan ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- K. CATATAN PRESTASI --}}
            <div>
                <div class="font-bold uppercase text-[10pt]">K. CATATAN PRESTASI</div>
                <div class="text-[9pt] font-semibold tracking-wider uppercase mb-1 pl-2">CATATAN YANG PENTING</div>
                
                <table class="table-matrix">
                    <thead>
                        <tr class="text-center font-bold">
                            <th class="w-12 py-1">NO</th>
                            <th class="py-1">PRESTASI YANG PERNAH DICAPAI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $prestasiArray = is_array($murid->catatan_prestasi) ? $murid->catatan_prestasi : [];
                        @endphp
                        @for($p = 1; $p <= 3; $p++)
                            @php
                                $itemP = $prestasiArray[$p - 1] ?? null;
                                $teksPrestasi = is_array($itemP) ? ($itemP['nama'] ?? '') . (isset($itemP['tahun']) && $itemP['tahun'] ? ' (Tahun '.$itemP['tahun'].')' : '') . (isset($itemP['keterangan']) && $itemP['keterangan'] ? ' - '.$itemP['keterangan'] : '') : (is_string($itemP) ? $itemP : '');
                            @endphp
                            <tr class="h-16">
                                <td class="text-center font-bold align-top pt-2">{{ $p }}</td>
                                <td class="align-top pt-2 px-3">
                                    @if($teksPrestasi)
                                        <p class="font-semibold text-black">{{ $teksPrestasi }}</p>
                                    @else
                                        <div class="dot-line-full"></div>
                                        <div class="dot-line-full"></div>
                                    @endif
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            {{-- L. LAIN-LAIN --}}
            <div>
                <div class="font-bold uppercase text-[10pt]">L. LAIN-LAIN</div>
                <div class="text-[9pt] font-semibold tracking-wider uppercase mb-1 pl-2">CATATAN YANG PENTING</div>
                
                <div class="pt-1 space-y-2">
                    @if($murid->lain_lain)
                        <p class="px-2 font-medium">{{ $murid->lain_lain }}</p>
                    @endif
                    <div class="dot-line-full"></div>
                    <div class="dot-line-full"></div>
                    <div class="dot-line-full"></div>
                    <div class="dot-line-full"></div>
                </div>
            </div>

        </div>

    </div>

    {{-- =========================================================================
         HALAMAN 3+: DATA NILAI MURID PER SEMESTER (SEMESTER 1 KEMUDIAN SEMESTER 2 DI SETIAP KELAS)
         ========================================================================= --}}
    <div x-show="modeCetak === 'semua' || modeCetak === 'nilai'">
        @php
            $daftarRapor = $murid->rapor->sortBy(function($r) {
                $tingkat = (int) ($r->rombel->tingkat ?? 0);
                $sem = (str_contains(strtolower($r->tahunAjaran->semester ?? ''), '2') || str_contains(strtolower($r->tahunAjaran->semester ?? ''), 'genap')) ? 2 : 1;
                $tahunId = (int) ($r->tahun_ajaran_id ?? 0);
                return ($tahunId * 100) + ($tingkat * 10) + $sem;
            });
        @endphp

        @forelse($daftarRapor as $raporItem)
            @include('admin.buku_induk.partials.lembar_nilai_semester', [
                'murid' => $murid,
                'raporItem' => $raporItem,
                'pengaturan' => $pengaturan ?? [],
            ])
        @empty
            {{-- Fallback jika belum ada rapor terinput di database --}}
            @include('admin.buku_induk.partials.lembar_nilai_semester', [
                'murid' => $murid,
                'raporItem' => null,
                'pengaturan' => $pengaturan ?? [],
            ])
        @endforelse
    </div>

</body>
</html>
