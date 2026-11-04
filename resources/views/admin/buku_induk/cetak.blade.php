<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Buku Induk Murid - {{ $murid->nomor_induk ?? $murid->nomor_register }} - {{ $murid->nama_lengkap }}</title>
    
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
            <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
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
         HALAMAN 3+: DATA NILAI MURID (LEMBAR RAPOR MATRIKS SEMESTER SESUAI GAMBAR 3 & 4)
         ========================================================================= --}}
    <div x-show="modeCetak === 'semua' || modeCetak === 'nilai'">
        @php
            // Ambil pasangan rapor semester 1 dan semester 2 jika ada
            $raporGanjil = $murid->rapor->filter(fn($r) => str_contains(strtolower($r->tahunAjaran->semester ?? ''), '1') || str_contains(strtolower($r->tahunAjaran->semester ?? ''), 'ganjil'))->first() ?? $murid->rapor->first();
            $raporGenap  = $murid->rapor->filter(fn($r) => str_contains(strtolower($r->tahunAjaran->semester ?? ''), '2') || str_contains(strtolower($r->tahunAjaran->semester ?? ''), 'genap'))->first();
            
            // Mapel Kelompok A & B disesuaikan dengan program atau rombel murid aktif, bukan mencampur seluruh jenjang
            $programMurid = $murid->program_pendidikan;
            $rombelMurid = $raporGanjil?->rombel ?? $raporGenap?->rombel ?? $murid->rombelSaatIni;
            if ($rombelMurid && $rombelMurid->mataPelajaran->isNotEmpty()) {
                $listMapel = $rombelMurid->mataPelajaran;
            } else {
                $listMapel = \App\Models\MataPelajaran::where('program', $programMurid)->orderBy('urutan')->get();
                if ($listMapel->isEmpty()) {
                    $listMapel = \App\Models\MataPelajaran::orderBy('urutan')->get();
                }
            }

            $mapelKelompokA = $listMapel->filter(fn($m) => ($m->kategori ?? 'A') === 'A' || str_contains(strtolower($m->nama_mapel), 'agama') || str_contains(strtolower($m->nama_mapel), 'pancasila') || str_contains(strtolower($m->nama_mapel), 'indonesia') || str_contains(strtolower($m->nama_mapel), 'matematika') || str_contains(strtolower($m->nama_mapel), 'alam') || str_contains(strtolower($m->nama_mapel), 'sosial') || str_contains(strtolower($m->nama_mapel), 'inggris'));
            $mapelKelompokB = $listMapel->filter(fn($m) => ! $mapelKelompokA->contains('id', $m->id));

            // Indikator apakah nilai asesmen riil sudah diinput (bukan 0/dummy)
            $isNilaiValid1 = $raporGanjil?->memiliki_nilai_valid ?? false;
            $isNilaiValid2 = $raporGenap?->memiliki_nilai_valid ?? false;
        @endphp

        <div class="page-sheet page-break">
            
            {{-- Header Lembar Data Nilai Murid --}}
            <div class="text-center mb-3">
                <h2 class="text-[12pt] font-bold uppercase tracking-tight">
                    DATA NILAI MURID {{ strtoupper($murid->program_pendidikan) }}
                </h2>
                
                <div class="flex justify-between items-start mt-2 text-[9pt] leading-tight px-1">
                    <div class="text-left space-y-0.5 w-1/2">
                        <div class="flex items-baseline">
                            <span class="w-24 font-normal">NAMA MURID</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nama_lengkap }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-24 font-normal">NO INDUK</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nomor_induk ?? $murid->nomor_register }}</span>
                        </div>
                    </div>
                    <div class="text-left space-y-0.5 w-5/12">
                        <div class="flex items-baseline">
                            <span class="w-48 font-normal">NO INDUK MURID NASIONAL</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 font-bold px-1">{{ $murid->nisn ?? '-' }}</span>
                        </div>
                        <div class="flex items-baseline">
                            <span class="w-48 font-normal">TAHUN PELAJARAN</span>
                            <span class="mx-1">:</span>
                            <span class="dot-fill flex-1 px-1">{{ $raporGanjil->tahunAjaran->nama ?? ($murid->rombelSaatIni?->tahunAjaran?->nama ?? '-') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABEL MATRIKS DATA NILAI MURID GANDA (SEMESTER 1 & SEMESTER 2) --}}
            <table class="table-matrix text-[7.5pt] leading-tight">
                <thead>
                    <tr class="text-center font-bold bg-slate-50">
                        <th class="w-6" rowspan="4">NO</th>
                        <th class="text-left w-52" rowspan="4">MATA PELAJARAN</th>
                        <th colspan="7" class="border-b">
                            <div class="flex justify-around items-center text-[8pt]">
                                <span>KELAS : {{ $raporGanjil->rombel->nama_rombel ?? ($murid->rombelSaatIni?->nama_rombel ?? ('Kelas ' . ($murid->tingkat_kelas ?? '-'))) }}</span>
                                <span>SEMESTER : {{ $raporGanjil ? strtoupper($raporGanjil->tahunAjaran->semester ?? '1') : '1' }}</span>
                            </div>
                        </th>
                        <th colspan="7" class="border-b">
                            <div class="flex justify-around items-center text-[8pt]">
                                <span>KELAS : {{ $raporGenap->rombel->nama_rombel ?? ($raporGanjil->rombel->nama_rombel ?? ($murid->rombelSaatIni?->nama_rombel ?? ('Kelas ' . ($murid->tingkat_kelas ?? '-')))) }}</span>
                                <span>SEMESTER : {{ $raporGenap ? strtoupper($raporGenap->tahunAjaran->semester ?? '2') : '2' }}</span>
                            </div>
                        </th>
                    </tr>
                    <tr class="text-center font-bold bg-slate-50 text-[7pt]">
                        <th colspan="3" class="w-24">NILAI RAPORT</th>
                        <th colspan="2" class="w-24">SIKAP SPIRITUAL DAN SOSIAL (KI-1 DAN KI-2)</th>
                        <th colspan="2" class="w-12">KET</th>
                        <th colspan="3" class="w-24">NILAI RAPORT</th>
                        <th colspan="2" class="w-24">SIKAP SPIRITUAL DAN SOSIAL (KI-1 DAN KI-2)</th>
                        <th colspan="2" class="w-12">KET</th>
                    </tr>
                    <tr class="text-center text-[6.5pt] bg-slate-50">
                        <th class="w-8" rowspan="2">KKM</th>
                        <th class="w-8" rowspan="2">ANGKA</th>
                        <th class="w-8" rowspan="2">PRED</th>
                        <th class="w-12" rowspan="2">DALAM MAPEL</th>
                        <th class="w-12" rowspan="2">ANTAR MAPEL</th>
                        <th class="w-6" rowspan="2">S</th>
                        <th class="w-6" rowspan="2">P</th>
                        <th class="w-8" rowspan="2">KKM</th>
                        <th class="w-8" rowspan="2">ANGKA</th>
                        <th class="w-8" rowspan="2">PRED</th>
                        <th class="w-12" rowspan="2">DALAM MAPEL</th>
                        <th class="w-12" rowspan="2">ANTAR MAPEL</th>
                        <th class="w-6" rowspan="2">S</th>
                        <th class="w-6" rowspan="2">P</th>
                    </tr>
                </thead>
                <tbody>
                    
                    {{-- KELOMPOK A --}}
                    <tr class="font-bold bg-slate-100/70">
                        <td class="text-center">NO</td>
                        <td colspan="15" class="uppercase">KELOMPOK A</td>
                    </tr>
                    @php $noA = 1; @endphp
                    @foreach($mapelKelompokA as $mapel)
                        @php
                            $nilaiSmt1 = $raporGanjil?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);
                            $nilaiSmt2 = $raporGenap?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);

                            $adaNilaiSmt1 = $isNilaiValid1 && $nilaiSmt1 && (((float)$nilaiSmt1->nilai_pengetahuan > 0) || ((float)$nilaiSmt1->nilai_keterampilan > 0));
                            $adaNilaiSmt2 = $isNilaiValid2 && $nilaiSmt2 && (((float)$nilaiSmt2->nilai_pengetahuan > 0) || ((float)$nilaiSmt2->nilai_keterampilan > 0));
                        @endphp
                        <tr>
                            <td class="text-center font-semibold">{{ $noA++ }}</td>
                            <td class="font-medium">{{ $mapel->nama_mapel }}</td>
                            {{-- Smt 1 --}}
                            <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                            <td class="text-center font-bold">{{ $adaNilaiSmt1 ? ($nilaiSmt1->nilai_pengetahuan ?: round(($nilaiSmt1->nilai_pengetahuan + $nilaiSmt1->nilai_keterampilan)/2)) : '-' }}</td>
                            <td class="text-center">{{ $adaNilaiSmt1 ? ($nilaiSmt1->predikat_pengetahuan ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_dalam_mapel ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_antar_mapel ?: '-') : '-' }}</td>
                            <td class="text-center">-</td>
                            <td class="text-center">-</td>
                            {{-- Smt 2 --}}
                            <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                            <td class="text-center font-bold">{{ $adaNilaiSmt2 ? ($nilaiSmt2->nilai_pengetahuan ?: round(($nilaiSmt2->nilai_pengetahuan + $nilaiSmt2->nilai_keterampilan)/2)) : '-' }}</td>
                            <td class="text-center">{{ $adaNilaiSmt2 ? ($nilaiSmt2->predikat_pengetahuan ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_dalam_mapel ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_antar_mapel ?: '-') : '-' }}</td>
                            <td class="text-center">-</td>
                            <td class="text-center">-</td>
                        </tr>
                    @endforeach

                    {{-- KELOMPOK B --}}
                    <tr class="font-bold bg-slate-100/70">
                        <td class="text-center">NO</td>
                        <td colspan="15" class="uppercase">KELOMPOK B</td>
                    </tr>
                    @php $noB = 1; @endphp
                    @foreach($mapelKelompokB as $mapel)
                        @php
                            $nilaiSmt1 = $raporGanjil?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);
                            $nilaiSmt2 = $raporGenap?->nilaiAkademik?->firstWhere('mata_pelajaran_id', $mapel->id);

                            $adaNilaiSmt1 = $isNilaiValid1 && $nilaiSmt1 && (((float)$nilaiSmt1->nilai_pengetahuan > 0) || ((float)$nilaiSmt1->nilai_keterampilan > 0));
                            $adaNilaiSmt2 = $isNilaiValid2 && $nilaiSmt2 && (((float)$nilaiSmt2->nilai_pengetahuan > 0) || ((float)$nilaiSmt2->nilai_keterampilan > 0));
                        @endphp
                        <tr>
                            <td class="text-center font-semibold">{{ $noB++ }}</td>
                            <td class="font-medium">{{ $mapel->nama_mapel }}</td>
                            {{-- Smt 1 --}}
                            <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                            <td class="text-center font-bold">{{ $adaNilaiSmt1 ? ($nilaiSmt1->nilai_pengetahuan ?: round(($nilaiSmt1->nilai_pengetahuan + $nilaiSmt1->nilai_keterampilan)/2)) : '-' }}</td>
                            <td class="text-center">{{ $adaNilaiSmt1 ? ($nilaiSmt1->predikat_pengetahuan ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_dalam_mapel ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt1 ? ($nilaiSmt1->sikap_antar_mapel ?: '-') : '-' }}</td>
                            <td class="text-center">-</td>
                            <td class="text-center">-</td>
                            {{-- Smt 2 --}}
                            <td class="text-center">{{ $mapel->kkm ?? 75 }}</td>
                            <td class="text-center font-bold">{{ $adaNilaiSmt2 ? ($nilaiSmt2->nilai_pengetahuan ?: round(($nilaiSmt2->nilai_pengetahuan + $nilaiSmt2->nilai_keterampilan)/2)) : '-' }}</td>
                            <td class="text-center">{{ $adaNilaiSmt2 ? ($nilaiSmt2->predikat_pengetahuan ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_dalam_mapel ?: '-') : '-' }}</td>
                            <td class="text-center text-[6pt]">{{ $adaNilaiSmt2 ? ($nilaiSmt2->sikap_antar_mapel ?: '-') : '-' }}</td>
                            <td class="text-center">-</td>
                            <td class="text-center">-</td>
                        </tr>
                    @endforeach

                    {{-- EKSTRA KURIKULER --}}
                    <tr class="font-bold bg-slate-100/70">
                        <td class="text-center">NO</td>
                        <td>EXTRA KURIKULER</td>
                        <td colspan="3" class="text-center">NILAI</td>
                        <td colspan="4" class="text-center">KETERANGAN</td>
                        <td colspan="3" class="text-center">NILAI</td>
                        <td colspan="4" class="text-center">KETERANGAN</td>
                    </tr>
                    @php
                        $rawEkskul1 = is_array($raporGanjil?->ekstrakurikuler) ? $raporGanjil->ekstrakurikuler : [];
                        $rawEkskul2 = is_array($raporGenap?->ekstrakurikuler) ? $raporGenap->ekstrakurikuler : [];
                        $totalEkskul = max(count($rawEkskul1), count($rawEkskul2), 1);
                    @endphp
                    @for($i = 0; $i < $totalEkskul; $i++)
                        @php
                            $eData1 = $rawEkskul1[$i] ?? null;
                            $eData2 = $rawEkskul2[$i] ?? null;
                            $namaEkskul = $eData1['nama'] ?? ($eData2['nama'] ?? '-');
                        @endphp
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $namaEkskul }}</td>
                            <td colspan="3" class="text-center font-bold">{{ $eData1['nilai'] ?? '-' }}</td>
                            <td colspan="4" class="text-[6.5pt]">{{ $eData1['keterangan'] ?? '-' }}</td>
                            <td colspan="3" class="text-center font-bold">{{ $eData2['nilai'] ?? '-' }}</td>
                            <td colspan="4" class="text-[6.5pt]">{{ $eData2['keterangan'] ?? '-' }}</td>
                        </tr>
                    @endfor

                    {{-- PRESTASI YANG PERNAH DIRAIH --}}
                    <tr class="font-bold bg-slate-100/70">
                        <td class="text-center">NO</td>
                        <td>PRESTASI YANG PERNAH DI RAIH</td>
                        <td colspan="3" class="text-center">NILAI</td>
                        <td colspan="4" class="text-center">KETERANGAN</td>
                        <td colspan="3" class="text-center">NILAI</td>
                        <td colspan="4" class="text-center">KETERANGAN</td>
                    </tr>
                    @php
                        $rawPrestasi1 = is_array($raporGanjil?->prestasi) ? $raporGanjil->prestasi : [];
                        $rawPrestasi2 = is_array($raporGenap?->prestasi) ? $raporGenap->prestasi : [];
                        $totalPrestasi = max(count($rawPrestasi1), count($rawPrestasi2), 1);
                    @endphp
                    @for($pr = 0; $pr < $totalPrestasi; $pr++)
                        @php
                            $pr1 = $rawPrestasi1[$pr] ?? null;
                            $pr2 = $rawPrestasi2[$pr] ?? null;
                            $namaPrestasi = $pr1['nama'] ?? ($pr2['nama'] ?? '-');
                        @endphp
                        <tr>
                            <td class="text-center">{{ $pr + 1 }}</td>
                            <td>{{ $namaPrestasi }}</td>
                            <td colspan="3" class="text-center font-bold">{{ $pr1['nilai'] ?? '-' }}</td>
                            <td colspan="4" class="text-[6.5pt]">{{ $pr1['keterangan'] ?? '-' }}</td>
                            <td colspan="3" class="text-center font-bold">{{ $pr2['nilai'] ?? '-' }}</td>
                            <td colspan="4" class="text-[6.5pt]">{{ $pr2['keterangan'] ?? '-' }}</td>
                        </tr>
                    @endfor

                    {{-- AKHLAK DAN KETERAMPILAN --}}
                    <tr class="font-bold bg-slate-100/70">
                        <td colspan="2" class="text-center">AKHLAK DAN KETERAMPILAN</td>
                        <td colspan="3" class="text-center">NILAI</td>
                        <td colspan="4" class="text-center">KETERANGAN</td>
                        <td colspan="3" class="text-center">NILAI</td>
                        <td colspan="4" class="text-center">KETERANGAN</td>
                    </tr>
                    <tr>
                        <td class="text-center">1</td>
                        <td>AKHLAK</td>
                        <td colspan="3" class="text-center font-bold">{{ $raporGanjil?->akhlak_nilai ?? '-' }}</td>
                        <td colspan="4" class="text-[6.5pt]">{{ $raporGanjil?->akhlak_keterangan ?? '-' }}</td>
                        <td colspan="3" class="text-center font-bold">{{ $raporGenap?->akhlak_nilai ?? '-' }}</td>
                        <td colspan="4" class="text-[6.5pt]">{{ $raporGenap?->akhlak_keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>KETERAMPILAN</td>
                        <td colspan="3" class="text-center font-bold">{{ $raporGanjil?->keterampilan_nilai ?? '-' }}</td>
                        <td colspan="4" class="text-[6.5pt]">{{ $raporGanjil?->keterampilan_keterangan ?? '-' }}</td>
                        <td colspan="3" class="text-center font-bold">{{ $raporGenap?->keterampilan_nilai ?? '-' }}</td>
                        <td colspan="4" class="text-[6.5pt]">{{ $raporGenap?->keterampilan_keterangan ?? '-' }}</td>
                    </tr>

                    {{-- KETIDAKHADIRAN --}}
                    <tr class="font-bold bg-slate-100/70">
                        <td colspan="2" class="text-center">KETIDAKHADIRAN</td>
                        <td colspan="7" class="text-center">SEMESTER I</td>
                        <td colspan="7" class="text-center">SEMESTER II</td>
                    </tr>
                    <tr>
                        <td class="text-center">1</td>
                        <td>SAKIT</td>
                        <td colspan="7" class="text-center font-bold">{{ $raporGanjil ? ($raporGanjil->sakit ?? 0).' HARI' : '- HARI' }}</td>
                        <td colspan="7" class="text-center font-bold">{{ $raporGenap ? ($raporGenap->sakit ?? 0).' HARI' : '- HARI' }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>IZIN</td>
                        <td colspan="7" class="text-center font-bold">{{ $raporGanjil ? ($raporGanjil->izin ?? 0).' HARI' : '- HARI' }}</td>
                        <td colspan="7" class="text-center font-bold">{{ $raporGenap ? ($raporGenap->izin ?? 0).' HARI' : '- HARI' }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td>TANPA KETERANGAN</td>
                        <td colspan="7" class="text-center font-bold">{{ $raporGanjil ? ($raporGanjil->alpa ?? 0).' HARI' : '- HARI' }}</td>
                        <td colspan="7" class="text-center font-bold">{{ $raporGenap ? ($raporGenap->alpa ?? 0).' HARI' : '- HARI' }}</td>
                    </tr>

                    {{-- KEPUTUSAN HASIL SEMESTER I DAN II --}}
                    <tr class="font-bold bg-slate-100/70">
                        <td colspan="16" class="text-center">KEPUTUSAN HASIL SEMESTER I DAN II</td>
                    </tr>
                    @php
                        $tingkatAktif = (int) ($murid->tingkat_kelas ?? 0);
                        $isTingkatAkhirJenjang = ($tingkatAktif === 12 || $tingkatAktif === 9 || $tingkatAktif === 6);
                        
                        $keputusanKenaikan = $raporGenap?->kenaikan_keputusan ?? null;
                        $tujuanKenaikan = $raporGenap?->kenaikan_kelas_tujuan ?? null;

                        $teksNaikKelas = '-';
                        $teksTinggalKelas = '-';
                        $teksKetetapan = 'BELUM DIPUTUSKAN (SEMESTER BERJALAN)';

                        if ($isTingkatAkhirJenjang) {
                            if ($keputusanKenaikan === 'Lulus') {
                                $teksKetetapan = 'LULUS DARI SATUAN PENDIDIKAN (TAMAT BELAJAR ' . strtoupper($murid->program_pendidikan) . ')';
                            } elseif ($keputusanKenaikan === 'Belum Lulus') {
                                $teksKetetapan = 'BELUM LULUS';
                            } elseif ($raporGenap) {
                                $teksKetetapan = 'MENUNGGU KELULUSAN AKHIR JENJANG';
                            }
                        } else {
                            if ($keputusanKenaikan === 'Naik ke Kelas') {
                                $kelasTujuan = $tujuanKenaikan ?: ($tingkatAktif > 0 ? 'Kelas ' . ($tingkatAktif + 1) : '-');
                                $teksNaikKelas = $kelasTujuan;
                                $teksKetetapan = 'NAIK KE KELAS ' . strtoupper($kelasTujuan);
                            } elseif ($keputusanKenaikan === 'Tinggal di Kelas') {
                                $teksTinggalKelas = $tingkatAktif > 0 ? 'Kelas ' . $tingkatAktif : '-';
                                $teksKetetapan = 'TINGGAL DI KELAS ' . ($tingkatAktif > 0 ? $tingkatAktif : '');
                            }
                        }
                    @endphp
                    <tr>
                        <td colspan="2" class="font-bold">KENAIKAN</td>
                        <td colspan="14" class="p-2 space-y-1">
                            <div class="flex items-baseline gap-2">
                                <span>NAIK KE KELAS</span>
                                <span>:</span>
                                <span class="dot-fill flex-1 font-bold px-1">
                                    {{ $teksNaikKelas }}
                                </span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span>TINGGAL DI KELAS</span>
                                <span>:</span>
                                <span class="dot-fill flex-1 px-1">
                                    {{ $teksTinggalKelas }}
                                </span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span>Keputusan Berdasarkan hasil belajar yang dicapai pada semester I dan II Murid ditetapkan :</span>
                                <span class="dot-fill flex-1 font-bold px-1">
                                    {{ $teksKetetapan }}
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-2 pt-1">
                                <div class="flex items-baseline">
                                    <span>Tinggal di kelas</span>
                                    <span class="mx-1">:</span>
                                    <span class="dot-fill flex-1 px-1">{{ $teksTinggalKelas }}</span>
                                </div>
                                <div class="flex items-baseline">
                                    <span>Nilai Ijazah</span>
                                    <span class="mx-1">:</span>
                                    <span class="dot-fill flex-1 px-1">-</span>
                                </div>
                                <div class="flex items-baseline">
                                    <span>No. Ijazah</span>
                                    <span class="mx-1">:</span>
                                    <span class="dot-fill flex-1 px-1">-</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


            {{-- FOOTER PENGESAHAN DOKUMEN NILAI --}}
            <div class="mt-4 flex justify-between items-end text-[8.5pt] leading-tight px-4 avoid-break">
                <div class="text-left space-y-1">
                    <p>
                        TANGGAL : <span class="dot-fill w-12 text-center font-bold">{{ date('d') }}</span>
                        BULAN : <span class="dot-fill w-24 text-center font-bold">{{ \Carbon\Carbon::now()->translatedFormat('F') }}</span>
                        TAHUN : <span class="dot-fill w-16 text-center font-bold">{{ date('Y') }}</span>
                    </p>
                </div>
                <div class="text-center w-64 space-y-1">
                    <p>Mengetahui,</p>
                    <p class="font-bold uppercase">Kepala Sekolah :</p>
                    <div class="h-14 flex items-center justify-center">
                        <span class="text-[7pt] text-slate-400 italic">( Tanda Tangan & Cap Stempel )</span>
                    </div>
                    <p class="font-bold underline text-[9pt]">
                        {{ $pengaturan['kepala_sekolah'] ?? nama_kepala_sekolah() }}
                    </p>
                    <p class="font-mono-doc text-[8pt]">
                        NIP : {{ $pengaturan['nip_kepala'] ?? '-' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
