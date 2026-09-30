<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Buku Induk & Hasil Belajar - {{ $siswa->nomor_register }} - {{ $siswa->nama_lengkap }}</title>
    
    {{-- Google Fonts: Inter & Times New Roman Fallback --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Standarisasi Dokumen Cetak Dinas Negara Republik Indonesia */
        @page {
            size: A4 portrait;
            margin: 10mm 12mm 12mm 12mm;
        }

        body {
            font-family: 'Times New Roman', Times, 'Inter', serif;
            color: #000000;
            background-color: #f1f5f9;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .font-sans-ui {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .font-mono-doc {
            font-family: 'JetBrains Mono', 'Courier New', Courier, monospace;
        }

        /* Garis Kop Surat Standar Tata Naskah Dinas Republik Indonesia */
        .kop-border {
            border-top: 2.5px solid #000000;
            border-bottom: 1px solid #000000;
            height: 4px;
            margin-top: 4px;
            margin-bottom: 12px;
        }

        .border-doc {
            border: 1px solid #000000;
        }

        .table-dinas {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            line-height: 1.35;
        }

        .table-dinas th, .table-dinas td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .table-dinas-bordered {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
            border: 1px solid #000000;
        }

        .table-dinas-bordered th, .table-dinas-bordered td {
            border: 1px solid #000000;
            padding: 3.5px 6px;
            vertical-align: top;
        }

        .section-header {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: #f1f5f9;
            border-top: 1px solid #000000;
            border-bottom: 1px solid #000000;
            padding: 2.5px 6px;
            margin-top: 8px;
            margin-bottom: 4px;
        }

        .page-break-doc {
            page-break-before: always;
            break-before: page;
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

            .print-wrapper {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }

            .section-header {
                background-color: #e2e8f0 !important;
            }

            .avoid-break {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .page-break-doc {
                page-break-before: always;
                break-before: page;
            }
        }
    </style>
</head>
<body class="py-6 sm:py-10 selection:bg-slate-900 selection:text-white" x-data="{ modeCetak: 'semua' }">

    {{-- =========================================================================
         FLOATING ACTION BAR (Hanya Tampil di Layar, Tersembunyi Saat Dicetak)
         ========================================================================= --}}
    <aside aria-label="Aksi Cetak Dokumen" class="no-print fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex flex-wrap items-center gap-3 px-5 py-3 bg-slate-900 text-white rounded-2xl shadow-2xl border border-slate-700 font-sans-ui max-w-full">
        <div class="flex items-center gap-2 pr-3 border-r border-slate-700">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-xs font-semibold text-slate-200">Format Resmi Kemendikbud</span>
        </div>
        
        {{-- Pilihan Mode Tampilan Cetak --}}
        <div class="flex items-center gap-1 bg-slate-800 p-1 rounded-xl text-xs">
            <button type="button" @click="modeCetak = 'semua'" :class="modeCetak === 'semua' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                Lengkap (Buku Induk + Rapor)
            </button>
            <button type="button" @click="modeCetak = 'biodata'" :class="modeCetak === 'biodata' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                Biodata (Bagian A-L)
            </button>
            <button type="button" @click="modeCetak = 'rapor'" :class="modeCetak === 'rapor' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2.5 py-1.5 rounded-lg transition-all cursor-pointer">
                Rapor Akademik ({{ $siswa->rapor->count() }})
            </button>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition-all shadow-md active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Dokumen
            </button>
            <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </aside>

    {{-- =========================================================================
         DOKUMEN UTAMA: LEMBAR BUKU INDUK RESMI REPUBLIK INDONESIA
         ========================================================================= --}}
    <main class="print-wrapper max-w-[210mm] mx-auto bg-white p-8 sm:p-12 shadow-2xl border border-slate-300">
        
        {{-- =========================================================================
             HALAMAN 1: LEMBAR REGISTER ABADI WARGA BELAJAR (BAGIAN A S.D. L)
             ========================================================================= --}}
        <div x-show="modeCetak === 'semua' || modeCetak === 'biodata'">
            {{-- KOP NASKAH DINAS PENDIDIKAN RESMI --}}
            <header class="text-center">
                <div class="flex items-center justify-between gap-4">
                    {{-- Logo Lembaga --}}
                    <div class="w-20 h-20 flex-shrink-0 flex items-center justify-center">
                        <img src="{{ asset('aset/gambar/logo-pkbm-pikat.png') }}" 
                             alt="Logo Lembaga" 
                             class="max-w-full max-h-full object-contain"
                             onerror="this.src='{{ asset('favicon.ico') }}'; this.onerror=null;">
                    </div>

                    {{-- Teks Header Instansi --}}
                    <div class="flex-1 text-center px-1">
                        <h3 class="text-xs font-bold tracking-wider uppercase text-black">
                            KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI
                        </h3>
                        <h4 class="text-xs font-bold tracking-wider uppercase text-black">
                            DINAS PENDIDIKAN DAN KEBUDAYAAN
                        </h4>
                        <h1 class="text-lg sm:text-xl font-bold uppercase tracking-tight text-black mt-0.5">
                            {{ $pengaturan['nama_lembaga'] }}
                        </h1>
                        <p class="text-[10.5px] font-semibold text-black leading-tight mt-0.5">
                            NPSN: {{ $pengaturan['npsn'] ?? '-' }} &bull; IZIN OPERASIONAL: {{ $pengaturan['ijin_operasional'] ?? $pengaturan['izin_operasional'] ?? '-' }} &bull; AKREDITASI: {{ $pengaturan['akreditasi'] ?? '-' }}
                        </p>
                        <p class="text-[9.5px] text-black leading-tight mt-0.5">
                            {{ $pengaturan['alamat'] ?? '-' }} &bull; Telp: {{ $pengaturan['telepon'] ?? '-' }} &bull; Email: {{ $pengaturan['email'] ?? '-' }} &bull; Laman: {{ $pengaturan['website'] ?? '-' }}
                        </p>
                    </div>

                    {{-- Lambang Garuda / Tut Wuri Handayani Placeholder --}}
                    <div class="w-20 h-20 flex-shrink-0 flex items-center justify-center p-1 text-center border border-black rounded">
                        <div class="text-[8px] font-bold leading-tight uppercase font-sans-ui">
                            <span>STANDAR</span><br>
                            <span class="font-mono-doc text-[9px] text-emerald-800 font-bold">KEMENDIKBUD</span><br>
                            <span>REGISTER ABADI</span>
                        </div>
                    </div>
                </div>

                {{-- Garis Ganda Pembatas Kop Surat Dinas --}}
                <div class="kop-border"></div>
            </header>

            {{-- JUDUL DOKUMEN & KOTAK IDENTITAS REGISTER --}}
            <section class="text-center mb-3">
                <h2 class="text-sm sm:text-base font-bold uppercase tracking-wide underline text-black">
                    LEMBAR BUKU INDUK REGISTER ABADI WARGA BELAJAR
                </h2>
                <p class="text-[11px] font-semibold text-black mt-0.5 uppercase">
                    PENDIDIKAN NON-FORMAL & KESETARAAN (PAKET A / PAKET B / PAKET C / VOKASI)
                </p>

                {{-- Kotak Ringkasan Registrasi --}}
                <div class="mt-2.5 border border-black p-2 bg-slate-50/50 flex flex-wrap items-center justify-between text-[11px] leading-tight font-sans-ui">
                    <div class="text-left px-2">
                        <span class="text-[9px] uppercase font-bold text-slate-600 block">Nomor Register Abadi:</span>
                        <span class="font-mono-doc font-bold text-black text-xs">{{ $siswa->nomor_register }}</span>
                    </div>
                    <div class="text-left px-2 border-l border-black">
                        <span class="text-[9px] uppercase font-bold text-slate-600 block">NISN / NIK:</span>
                        <span class="font-mono-doc font-bold text-black text-xs">{{ $siswa->nisn ?? '-' }} / {{ $siswa->nik ?? '-' }}</span>
                    </div>
                    <div class="text-left px-2 border-l border-black">
                        <span class="text-[9px] uppercase font-bold text-slate-600 block">Program Pendidikan:</span>
                        <span class="font-bold text-black text-xs uppercase">{{ $siswa->program_pendidikan }} (Tingkat {{ $siswa->tingkat_kelas }})</span>
                    </div>
                    <div class="text-left px-2 border-l border-black">
                        <span class="text-[9px] uppercase font-bold text-slate-600 block">Status Register:</span>
                        <span class="font-bold {{ $siswa->is_dikunci ? 'text-emerald-800' : 'text-amber-800' }} text-xs uppercase">
                            {{ $siswa->is_dikunci ? 'SAH & TERKUNCI' : 'DRAFT BUKU INDUK' }}
                        </span>
                    </div>
                </div>
            </section>

            {{-- BAGIAN A. KETERANGAN TENTANG DIRI PESERTA DIDIK --}}
            <section class="avoid-break">
                <div class="section-header">A. KETERANGAN TENTANG DIRI PESERTA DIDIK</div>
                
                <div class="flex gap-4 items-start">
                    <table class="table-dinas flex-1">
                        <tbody>
                            <tr>
                                <td class="w-6 text-center font-bold">1.</td>
                                <td class="w-64 font-medium">Nama Lengkap Peserta Didik</td>
                                <td class="w-3 text-center">:</td>
                                <td class="font-bold text-black">{{ $siswa->nama_lengkap }}</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">2.</td>
                                <td class="font-medium">Nama Panggilan</td>
                                <td class="text-center">:</td>
                                <td>{{ $siswa->nama_panggilan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">3.</td>
                                <td class="font-medium">Jenis Kelamin</td>
                                <td class="text-center">:</td>
                                <td>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki (L)' : 'Perempuan (P)' }}</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">4.</td>
                                <td class="font-medium">Tempat dan Tanggal Lahir</td>
                                <td class="text-center">:</td>
                                <td>{{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->translatedFormat('d F Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">5.</td>
                                <td class="font-medium">Agama</td>
                                <td class="text-center">:</td>
                                <td>{{ $siswa->agama ?? 'Islam' }}</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">6.</td>
                                <td class="font-medium">Kewarganegaraan</td>
                                <td class="text-center">:</td>
                                <td>{{ $siswa->kewarganegaraan ?? 'WNI' }}</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">7.</td>
                                <td class="font-medium">Anak Nomor Ke- / Dari Bersaudara</td>
                                <td class="text-center">:</td>
                                <td>Anak ke-{{ $siswa->anak_keberapa ?? '1' }} dari {{ $siswa->jumlah_saudara_kandung ?? '1' }} bersaudara</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">8.</td>
                                <td class="font-medium">Status Dalam Keluarga</td>
                                <td class="text-center">:</td>
                                <td>{{ $siswa->status_yatim ? ucfirst(str_replace('_', ' ', $siswa->status_yatim)) : 'Lengkap (Bukan Yatim/Piatu)' }}</td>
                            </tr>
                            <tr>
                                <td class="text-center font-bold">9.</td>
                                <td class="font-medium">Bahasa Sehari-hari di Rumah</td>
                                <td class="text-center">:</td>
                                <td>{{ $siswa->bahasa_harian ?? 'Bahasa Indonesia' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- Kotak Pasfoto Resmi Standar Dinas --}}
                    <div class="w-28 flex flex-col items-center justify-center p-1 border border-black bg-white text-center flex-shrink-0">
                        <div class="w-24 h-32 border border-dashed border-black flex items-center justify-center overflow-hidden bg-slate-50 relative">
                            @if($siswa->pasfoto_url)
                                <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" alt="Pasfoto" class="w-full h-full object-cover">
                            @else
                                <div class="text-center p-1 text-[8px] text-slate-500 leading-tight font-sans-ui">
                                    <span>PASFOTO</span><br>
                                    <span>3 x 4 cm</span><br>
                                    <span class="text-[7px] text-slate-400 mt-1 block">(Cap Tiga Jari Kiri)</span>
                                </div>
                            @endif
                        </div>
                        <span class="text-[7.5px] font-mono-doc font-bold text-black mt-1">{{ $siswa->nomor_register }}</span>
                    </div>
                </div>
            </section>

            {{-- BAGIAN B. KETERANGAN TEMPAT TINGGAL --}}
            <section class="avoid-break">
                <div class="section-header">B. KETERANGAN TEMPAT TINGGAL</div>
                <table class="table-dinas">
                    <tbody>
                        <tr>
                            <td class="w-6 text-center font-bold">10.</td>
                            <td class="w-64 font-medium">Alamat Tempat Tinggal Lengkap</td>
                            <td class="w-3 text-center">:</td>
                            <td>{{ $siswa->alamat_lengkap ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">11.</td>
                            <td class="font-medium">Nomor Telepon / WhatsApp / HP</td>
                            <td class="text-center">:</td>
                            <td class="font-mono-doc">{{ $siswa->nomor_wa ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">12.</td>
                            <td class="font-medium">Tinggal Bersama</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->tinggal_dengan ?? 'Orang Tua' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">13.</td>
                            <td class="font-medium">Jarak Tempat Tinggal ke Sekolah</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->jarak_sekolah ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            {{-- BAGIAN C. KETERANGAN KESEHATAN --}}
            <section class="avoid-break">
                <div class="section-header">C. KETERANGAN KESEHATAN</div>
                <table class="table-dinas">
                    <tbody>
                        <tr>
                            <td class="w-6 text-center font-bold">14.</td>
                            <td class="w-64 font-medium">Golongan Darah</td>
                            <td class="w-3 text-center">:</td>
                            <td class="font-bold">{{ $siswa->golongan_darah ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">15.</td>
                            <td class="font-medium">Keadaan Jasmani (Tinggi / Berat Badan)</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->tinggi_badan ? $siswa->tinggi_badan.' cm' : '-' }} / {{ $siswa->berat_badan ? $siswa->berat_badan.' kg' : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">16.</td>
                            <td class="font-medium">Penyakit yang Pernah Diderita</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->penyakit_diderita ?? 'Tidak ada' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">17.</td>
                            <td class="font-medium">Kelainan Jasmani / Disabilitas Fisik</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->kelainan_jasmani ?? 'Tidak ada' }}</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            {{-- BAGIAN D. KETERANGAN PENDIDIKAN SEBELUMNYA & PENERIMAAN --}}
            <section class="avoid-break">
                <div class="section-header">D. PENDIDIKAN SEBELUMNYA & PENERIMAAN PADA LEMBAGA INI</div>
                <table class="table-dinas">
                    <tbody>
                        <tr>
                            <td class="w-6 text-center font-bold">18.</td>
                            <td class="w-64 font-medium">Lulusan Dari Jenjang / Sekolah</td>
                            <td class="w-3 text-center">:</td>
                            <td class="font-semibold">{{ $siswa->pendidikan_sebelumnya_lulusan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">19.</td>
                            <td class="font-medium">Nomor dan Tanggal Ijazah / STTB</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->pendidikan_sebelumnya_nomor_sttb ?? '-' }} (Tanggal: {{ $siswa->pendidikan_sebelumnya_tanggal_sttb ? $siswa->pendidikan_sebelumnya_tanggal_sttb->translatedFormat('d F Y') : '-' }})</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">20.</td>
                            <td class="font-medium">Pindahan Dari Sekolah / Alasan Pindah</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->pindahan_dari_sekolah ?? '-' }} (Alasan: {{ $siswa->pindahan_alasan ?? '-' }})</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">21.</td>
                            <td class="font-medium">Diterima pada Lembaga Ini</td>
                            <td class="text-center">:</td>
                            <td class="font-bold">
                                Tingkat / Kelas {{ $siswa->tingkat_kelas }} ({{ $siswa->program_pendidikan }}) pada tanggal {{ $siswa->created_at ? $siswa->created_at->translatedFormat('d F Y') : '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>

            {{-- BAGIAN E, F, G. KETERANGAN ORANG TUA KANDUNG & WALI --}}
            <section class="avoid-break">
                <div class="section-header">E, F, G. KETERANGAN TENTANG ORANG TUA KANDUNG & WALI</div>
                <table class="table-dinas-bordered">
                    <thead>
                        <tr class="bg-slate-100 text-center font-bold">
                            <th class="w-6">No.</th>
                            <th class="w-1/4 text-left">Rincian Keterangan</th>
                            <th class="w-1/4">E. Ayah Kandung</th>
                            <th class="w-1/4">F. Ibu Kandung</th>
                            <th class="w-1/4">G. Wali Murid</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center font-bold">22.</td>
                            <td class="font-semibold">Nama Lengkap</td>
                            <td class="font-bold">{{ $siswa->nama_ayah ?? '-' }}</td>
                            <td class="font-bold">{{ $siswa->nama_ibu ?? '-' }}</td>
                            <td class="font-bold">{{ $siswa->nama_wali ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">23.</td>
                            <td>Tempat & Tgl. Lahir</td>
                            <td>{{ $siswa->tempat_lahir_ayah ?? '-' }}, {{ $siswa->tanggal_lahir_ayah ? $siswa->tanggal_lahir_ayah->translatedFormat('d/m/Y') : '-' }}</td>
                            <td>{{ $siswa->tempat_lahir_ibu ?? '-' }}, {{ $siswa->tanggal_lahir_ibu ? $siswa->tanggal_lahir_ibu->translatedFormat('d/m/Y') : '-' }}</td>
                            <td>{{ $siswa->tempat_lahir_wali ?? '-' }}, {{ $siswa->tanggal_lahir_wali ? $siswa->tanggal_lahir_wali->translatedFormat('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">24.</td>
                            <td>Agama & Kewarganegaraan</td>
                            <td>{{ $siswa->agama_ayah ?? '-' }} / {{ $siswa->kewarganegaraan_ayah ?? 'WNI' }}</td>
                            <td>{{ $siswa->agama_ibu ?? '-' }} / {{ $siswa->kewarganegaraan_ibu ?? 'WNI' }}</td>
                            <td>{{ $siswa->agama_wali ?? '-' }} / {{ $siswa->kewarganegaraan_wali ?? 'WNI' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">25.</td>
                            <td>Pendidikan Terakhir</td>
                            <td>{{ $siswa->pendidikan_ayah ?? '-' }}</td>
                            <td>{{ $siswa->pendidikan_ibu ?? '-' }}</td>
                            <td>{{ $siswa->pendidikan_wali ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">26.</td>
                            <td>Pekerjaan Utama</td>
                            <td>{{ $siswa->pekerjaan_ayah ?? '-' }}</td>
                            <td>{{ $siswa->pekerjaan_ibu ?? '-' }}</td>
                            <td>{{ $siswa->pekerjaan_wali ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">27.</td>
                            <td>Penghasilan per Bulan</td>
                            <td>{{ $siswa->penghasilan_ayah ?? '-' }}</td>
                            <td>{{ $siswa->penghasilan_ibu ?? '-' }}</td>
                            <td>{{ $siswa->penghasilan_wali ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">28.</td>
                            <td>Alamat Rumah & Telepon</td>
                            <td>{{ $siswa->alamat_ayah ?? '-' }} ({{ $siswa->telepon_ayah ?? '-' }})</td>
                            <td>{{ $siswa->alamat_ibu ?? '-' }} ({{ $siswa->telepon_ibu ?? '-' }})</td>
                            <td>{{ $siswa->alamat_wali ?? '-' }} ({{ $siswa->telepon_wali ?? '-' }})</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            {{-- BAGIAN H, I, J, K, L. BAKAT, PERKEMBANGAN & AKHIR PENDIDIKAN --}}
            <section class="avoid-break">
                <div class="section-header">H, I, J, K, L. BAKAT KEGEMARAN, PERKEMBANGAN & CATATAN KELULUSAN</div>
                <table class="table-dinas">
                    <tbody>
                        <tr>
                            <td class="w-6 text-center font-bold">29.</td>
                            <td class="w-64 font-medium">H. Bakat dan Kegemaran</td>
                            <td class="w-3 text-center">:</td>
                            <td>Kesenian: {{ $siswa->hobi_kesenian ?? '-' }} &bull; Olahraga: {{ $siswa->hobi_olahraga ?? '-' }} &bull; Organisasi: {{ $siswa->hobi_organisasi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">30.</td>
                            <td class="font-medium">I. Beasiswa / Bantuan Pendidikan</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->perkembangan_beasiswa ?? 'Tidak ada' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">31.</td>
                            <td class="font-medium">J. Meninggalkan Sekolah / Mutasi</td>
                            <td class="text-center">:</td>
                            <td>Tanggal: {{ $siswa->meninggalkan_sekolah_tanggal ? $siswa->meninggalkan_sekolah_tanggal->translatedFormat('d F Y') : '-' }} &bull; Alasan: {{ $siswa->meninggalkan_sekolah_alasan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">32.</td>
                            <td class="font-medium">K. Akhir Pendidikan (Tamat Belajar)</td>
                            <td class="text-center">:</td>
                            <td>Tahun Kelulusan: {{ $siswa->akhir_pendidikan_tamat ?? '-' }} &bull; Nomor Seri Ijazah/STTB: {{ $siswa->akhir_pendidikan_nomor_sttb ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">33.</td>
                            <td class="font-medium">L. Melanjutkan Pendidikan / Bekerja</td>
                            <td class="text-center">:</td>
                            <td>Melanjutkan di: {{ $siswa->selesai_melanjutkan_di ?? '-' }} &bull; Bekerja di: {{ $siswa->selesai_bekerja_perusahaan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-center font-bold">34.</td>
                            <td class="font-medium">Catatan Integritas Register</td>
                            <td class="text-center">:</td>
                            <td>{{ $siswa->lain_lain ?? 'Data Warga Belajar ini tercatat secara permanen dan sah pada Buku Induk Register Abadi SIMPIKAT berstandar Kemendikbudristek.' }}</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            {{-- KOLOM PENGESAHAN KEPALA PKBM & VERIFIKASI DIGITAL --}}
            <footer class="mt-6 pt-3 border-t border-black flex justify-between items-end avoid-break">
                {{-- Verifikasi QR Digital --}}
                <div class="flex items-center gap-2.5">
                    <div class="w-16 h-16 border border-black p-0.5 bg-white flex items-center justify-center flex-shrink-0">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('admin.buku_induk.tampil', $siswa->id)) }}" 
                             alt="QR Validasi Dokumen" 
                             class="w-full h-full object-contain">
                    </div>
                    <div class="text-[9px] leading-tight font-sans-ui">
                        <span class="font-bold text-black uppercase block">Keabsahan Dokumen Digital:</span>
                        <span class="text-slate-600 block">Pindai QR-Code untuk memeriksa integritas data di pangkalan data resmi SIMPIKAT.</span>
                        <span class="font-mono-doc text-[8.5px] text-black font-semibold mt-0.5 block">{{ $siswa->nomor_register }}</span>
                    </div>
                </div>

                {{-- Tanda Tangan Kepala PKBM --}}
                <div class="text-center w-64 text-[11px] leading-normal font-sans-ui">
                    <p>
                        Ditetapkan di: {{ $pengaturan['kota'] ?? 'Kota' }}<br>
                        Pada tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </p>
                    <p class="font-bold uppercase mt-1">
                        Kepala {{ $pengaturan['nama_lembaga'] }}
                    </p>
                    
                    {{-- Ruang Tanda Tangan & Cap Stempel Dinas --}}
                    <div class="h-16 flex items-center justify-center">
                        <span class="text-[8px] text-slate-400 italic">( Tanda Tangan & Cap Lembaga )</span>
                    </div>

                    <p class="font-bold text-black underline uppercase text-xs tracking-wider">
                        {{ $pengaturan['kepala_sekolah'] ?? $pengaturan['nama_pimpinan'] ?? 'Drs. H. Ahmad Sudrajat, M.Pd.' }}
                    </p>
                    <p class="text-[10px] font-mono-doc text-black">
                        NIP. {{ $pengaturan['nip_kepala'] ?? '-' }} / NUPTK. {{ $pengaturan['nuptk_kepala'] ?? '-' }}
                    </p>
                </div>
            </footer>
        </div>

        {{-- =========================================================================
             HALAMAN 2+: LEMBAR HASIL BELAJAR AKADEMIK (RAPOR SISWA PER SEMESTER)
             ========================================================================= --}}
        <div x-show="modeCetak === 'semua' || modeCetak === 'rapor'">
            @if($siswa->rapor && $siswa->rapor->isNotEmpty())
                @foreach($siswa->rapor as $rIdx => $raporItem)
                    <div class="page-break-doc pt-4">
                        
                        {{-- KOP MINI LAPORAN HASIL BELAJAR RAPOR --}}
                        <header class="text-center mb-3">
                            <div class="flex items-center justify-between gap-4">
                                <div class="w-16 h-16 flex-shrink-0 flex items-center justify-center">
                                    <img src="{{ asset('aset/gambar/logo-pkbm-pikat.png') }}" 
                                         alt="Logo Lembaga" 
                                         class="max-w-full max-h-full object-contain"
                                         onerror="this.src='{{ asset('favicon.ico') }}'; this.onerror=null;">
                                </div>
                                <div class="flex-1 text-center px-1">
                                    <h3 class="text-[11px] font-bold tracking-wider uppercase text-black">
                                        KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI
                                    </h3>
                                    <h2 class="text-sm sm:text-base font-bold uppercase tracking-tight text-black">
                                        {{ $pengaturan['nama_lembaga'] }}
                                    </h2>
                                    <p class="text-[9.5px] font-semibold text-black leading-tight">
                                        NPSN: {{ $pengaturan['npsn'] ?? '-' }} &bull; IZIN: {{ $pengaturan['ijin_operasional'] ?? $pengaturan['izin_operasional'] ?? '-' }} &bull; AKREDITASI: {{ $pengaturan['akreditasi'] ?? '-' }}
                                    </p>
                                </div>
                                <div class="w-16 h-16 flex-shrink-0 flex items-center justify-center p-1 text-center border border-black rounded">
                                    <div class="text-[7.5px] font-bold leading-tight uppercase font-sans-ui">
                                        <span>LEMBAR</span><br>
                                        <span class="font-mono-doc text-[8.5px] text-emerald-800 font-bold">E-RAPOR</span><br>
                                        <span>BUKU INDUK</span>
                                    </div>
                                </div>
                            </div>
                            <div class="kop-border"></div>

                            <h2 class="text-sm font-bold uppercase tracking-wide underline text-black mt-1">
                                LEMBAR HASIL BELAJAR PESERTA DIDIK (RAPOR AKADEMIK)
                            </h2>
                            <p class="text-[10.5px] font-semibold text-black mt-0.5">
                                TAHUN AJARAN {{ $raporItem->tahunAjaran->nama ?? '2025/2026' }} - SEMESTER {{ strtoupper($raporItem->tahunAjaran->semester ?? 'GANJIL') }}
                            </p>
                        </header>

                        {{-- RINGKASAN IDENTITAS SISWA PADA RAPOR --}}
                        <div class="border border-black p-2 bg-slate-50/50 mb-3 text-[10.5px] leading-tight font-sans-ui grid grid-cols-2 gap-x-4 gap-y-1">
                            <div><span class="font-bold">Nama Warga Belajar:</span> {{ $siswa->nama_lengkap }}</div>
                            <div><span class="font-bold">Rombongan Belajar:</span> {{ $raporItem->rombel->nama_rombel ?? $siswa->program_pendidikan }}</div>
                            <div><span class="font-bold">Nomor Register / NISN:</span> <span class="font-mono-doc font-bold">{{ $siswa->nomor_register }}</span> / {{ $siswa->nisn ?? '-' }}</div>
                            <div><span class="font-bold">Tingkat / Semester:</span> Tingkat {{ $siswa->tingkat_kelas }} (Semester {{ ucfirst($raporItem->tahunAjaran->semester ?? 'Ganjil') }})</div>
                        </div>

                        {{-- TABEL NILAI AKADEMIS MATA PELAJARAN --}}
                        <section class="avoid-break mb-3">
                            <div class="section-header">A. CAPAIAN KOMPETENSI MATA PELAJARAN</div>
                            <table class="table-dinas-bordered">
                                <thead>
                                    <tr class="bg-slate-100 text-center font-bold">
                                        <th class="w-6" rowspan="2">No</th>
                                        <th class="text-left" rowspan="2">Mata Pelajaran</th>
                                        <th class="w-10" rowspan="2">KKM</th>
                                        <th class="w-24" colspan="2">Pengetahuan</th>
                                        <th class="w-24" colspan="2">Keterampilan</th>
                                        <th class="w-16" colspan="2">Sikap</th>
                                        <th class="text-left" rowspan="2">Deskripsi Capaian Kompetensi</th>
                                    </tr>
                                    <tr class="bg-slate-50 text-center text-[9px] font-bold">
                                        <th class="w-12">Angka</th>
                                        <th class="w-12">Pred</th>
                                        <th class="w-12">Angka</th>
                                        <th class="w-12">Pred</th>
                                        <th class="w-8">Mapel</th>
                                        <th class="w-8">Antar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($raporItem->nilaiAkademik as $nIdx => $nilai)
                                        <tr>
                                            <td class="text-center font-bold">{{ $nIdx + 1 }}.</td>
                                            <td class="font-semibold">
                                                {{ $nilai->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}
                                                @if($nilai->tutor)
                                                    <span class="text-[9px] text-slate-500 block font-normal">Tutor: {{ $nilai->tutor->nama }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center font-bold">{{ $nilai->mataPelajaran->kkm ?? 75 }}</td>
                                            <td class="text-center font-bold">{{ $nilai->nilai_pengetahuan }}</td>
                                            <td class="text-center font-bold">{{ $nilai->predikat_pengetahuan }}</td>
                                            <td class="text-center font-bold">{{ $nilai->nilai_keterampilan }}</td>
                                            <td class="text-center font-bold">{{ $nilai->predikat_keterampilan }}</td>
                                            <td class="text-center font-bold">{{ $nilai->sikap_dalam_mapel ?? 'A' }}</td>
                                            <td class="text-center font-bold">{{ $nilai->sikap_antar_mapel ?? 'A' }}</td>
                                            <td class="text-[9.5px] leading-tight">{{ $nilai->deskripsi_capaian ?: 'Telah menguasai seluruh capaian kompetensi dasar dengan baik.' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-3 text-slate-500 italic">Belum ada nilai mata pelajaran yang tercatat pada rapor semester ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </section>

                        {{-- EKSTRAKURIKULER, PRESTASI & KEHADIRAN --}}
                        <div class="grid grid-cols-2 gap-3 mb-3 avoid-break">
                            {{-- Ekstrakurikuler & Prestasi --}}
                            <div>
                                <div class="section-header">B. KEGIATAN EKSTRAKURIKULER & PRESTASI</div>
                                <table class="table-dinas-bordered">
                                    <thead>
                                        <tr class="bg-slate-100 text-center font-bold">
                                            <th class="w-6">No</th>
                                            <th class="text-left">Nama Kegiatan / Prestasi</th>
                                            <th class="w-12">Nilai</th>
                                            <th class="text-left">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($raporItem->ekstrakurikuler && is_array($raporItem->ekstrakurikuler) && count($raporItem->ekstrakurikuler) > 0)
                                            @foreach($raporItem->ekstrakurikuler as $eIdx => $ekskul)
                                                <tr>
                                                    <td class="text-center">{{ $eIdx + 1 }}</td>
                                                    <td class="font-semibold">{{ $ekskul['nama'] ?? '-' }}</td>
                                                    <td class="text-center font-bold">{{ $ekskul['nilai'] ?? '-' }}</td>
                                                    <td class="text-[9px]">{{ $ekskul['keterangan'] ?? '-' }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="4" class="text-center text-[9.5px] py-1 text-slate-500 italic">Tidak ada catatan ekstrakurikuler khusus.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- Rekapitulasi Kehadiran & Akhlak --}}
                            <div>
                                <div class="section-header">C. KEHADIRAN & PENGEMBANGAN DIRI</div>
                                <table class="table-dinas-bordered">
                                    <tbody>
                                        <tr>
                                            <td class="font-semibold w-36">1. Sakit</td>
                                            <td class="text-center font-bold w-12">{{ $raporItem->sakit ?? 0 }}</td>
                                            <td>Hari</td>
                                        </tr>
                                        <tr>
                                            <td class="font-semibold">2. Izin</td>
                                            <td class="text-center font-bold">{{ $raporItem->izin ?? 0 }}</td>
                                            <td>Hari</td>
                                        </tr>
                                        <tr>
                                            <td class="font-semibold">3. Tanpa Keterangan</td>
                                            <td class="text-center font-bold">{{ $raporItem->alpa ?? 0 }}</td>
                                            <td>Hari</td>
                                        </tr>
                                        <tr>
                                            <td class="font-semibold">4. Akhlak & Budi Pekerti</td>
                                            <td class="text-center font-bold">{{ $raporItem->akhlak_nilai ?? 'A' }}</td>
                                            <td class="text-[9px]">{{ $raporItem->akhlak_keterangan ?? 'Sangat Baik' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- CATATAN WALI KELAS & KEPUTUSAN KENAIKAN / KELULUSAN --}}
                        <div class="border border-black p-2.5 mb-4 text-[10.5px] leading-tight avoid-break font-sans-ui bg-slate-50/30">
                            <div class="mb-2">
                                <span class="font-bold uppercase text-[9.5px] text-slate-700 block">Catatan Wali Tutor / Kelas:</span>
                                <p class="italic text-black font-medium mt-0.5">"{{ $raporItem->catatan_wali ?: 'Tingkatkan terus ketekunan belajar dan keaktifan dalam modul tutorial mandiri.' }}"</p>
                            </div>
                            @if($raporItem->keputusan_akhir || $raporItem->kenaikan_keputusan)
                                <div class="pt-2 border-t border-slate-300 flex justify-between items-center">
                                    <div>
                                        <span class="font-bold uppercase text-[9.5px] text-slate-700 block">Keputusan Akhir Semester / Tahun Ajaran:</span>
                                        <span class="font-bold text-black text-xs uppercase">{{ $raporItem->keputusan_akhir ?: $raporItem->kenaikan_keputusan }}</span>
                                    </div>
                                    @if($raporItem->tanggal_terbit)
                                        <span class="text-[10px] text-slate-600 font-medium">Tanggal Penerbitan Rapor: {{ \Carbon\Carbon::parse($raporItem->tanggal_terbit)->translatedFormat('d F Y') }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- PENGESAHAN TIGA PIHAK (ORANG TUA, TUTOR, KEPALA PKBM) --}}
                        <div class="grid grid-cols-3 gap-3 text-center text-[10.5px] font-sans-ui avoid-break pt-2 border-t border-black">
                            <div>
                                <p class="font-medium">Mengetahui,<br>Orang Tua / Wali Murid</p>
                                <div class="h-16 flex items-center justify-center">
                                    <span class="text-[7.5px] text-slate-400 italic">( Tanda Tangan )</span>
                                </div>
                                <p class="font-bold text-black underline">
                                    {{ $siswa->nama_ayah ?? ($siswa->nama_wali ?? '.........................................') }}
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">Wali Rombel / Tutor Pembimbing,</p>
                                <div class="h-16 flex items-center justify-center">
                                    <span class="text-[7.5px] text-slate-400 italic">( Tanda Tangan )</span>
                                </div>
                                <p class="font-bold text-black underline">
                                    {{ $raporItem->rombel->waliTutor->nama ?? 'Tutor Pembimbing' }}
                                </p>
                                <p class="text-[9px] font-mono-doc">
                                    NUPTK. {{ $raporItem->rombel->waliTutor->nomor_nuptk ?? '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">
                                    {{ $pengaturan['kota'] ?? 'Kota' }}, {{ $raporItem->tanggal_terbit ? \Carbon\Carbon::parse($raporItem->tanggal_terbit)->translatedFormat('d F Y') : \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                                    Kepala {{ $pengaturan['nama_lembaga'] }}
                                </p>
                                <div class="h-16 flex items-center justify-center">
                                    <span class="text-[7.5px] text-slate-400 italic">( TTD & Cap Satuan )</span>
                                </div>
                                <p class="font-bold text-black underline">
                                    {{ $pengaturan['kepala_sekolah'] ?? $pengaturan['nama_pimpinan'] ?? 'Drs. H. Ahmad Sudrajat, M.Pd.' }}
                                </p>
                                <p class="text-[9px] font-mono-doc">
                                    NIP. {{ $pengaturan['nip_kepala'] ?? '-' }}
                                </p>
                            </div>
                        </div>

                    </div>
                @endforeach
            @else
                <div class="page-break-doc pt-6 text-center py-12 border border-dashed border-slate-400 rounded-lg">
                    <p class="text-xs font-semibold text-slate-600">Belum ada riwayat lembar rapor akademik yang diterbitkan untuk warga belajar ini.</p>
                    <p class="text-[10px] text-slate-400 mt-1">Nilai rapor dapat diisi melalui menu Penilaian & e-Rapor pada dashboard admin/tutor.</p>
                </div>
            @endif
        </div>

    </main>

</body>
</html>
