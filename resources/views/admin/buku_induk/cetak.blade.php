<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Buku Induk - {{ $siswa->nomor_register }} - {{ $siswa->nama_lengkap }}</title>
    
    {{-- Google Fonts: Inter & Newsreader --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,600;0,6..72,700;1,6..72,600&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Standarisasi Halaman Cetak Lembar Buku Induk A4 */
        @page {
            size: A4 portrait;
            margin: 12mm 15mm 15mm 15mm;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #0f172a;
            background-color: #f8fafc;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .font-serif-doc {
            font-family: 'Newsreader', Georgia, serif;
        }

        .font-mono-doc {
            font-family: 'JetBrains Mono', monospace;
        }

        .double-border {
            border-bottom: 3px double #0f172a;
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

            .print-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }

            .page-break {
                page-break-before: always;
            }

            .avoid-break {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="py-6 sm:py-10 text-slate-900 selection:bg-slate-900 selection:text-white">

    {{-- =========================================================================
         FLOATING ACTION BAR (Hanya Tampil di Layar, Tersembunyi Saat Dicetak)
         ========================================================================= --}}
    <aside aria-label="Aksi Dokumen" class="no-print fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex items-center gap-3 px-5 py-3 bg-slate-900/90 text-white rounded-2xl shadow-2xl border border-slate-700">
        <div class="flex items-center gap-2 pr-3 border-r border-slate-700">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-xs font-semibold text-slate-200">Pratinjau Cetak Buku Induk</span>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition-all shadow-md active:scale-95 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('admin.buku_induk.tampil', $siswa->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </aside>

    {{-- =========================================================================
         KONTEN DOKUMEN CETAK BUKU INDUK (A4 FORMAT)
         ========================================================================= --}}
    <main class="print-container max-w-[210mm] mx-auto bg-white p-8 sm:p-12 rounded-2xl shadow-xl border border-slate-200 text-slate-900">
        
        {{-- KOP SURAT RESMI LEMBAGA --}}
        <header class="pb-3 mb-4 double-border">
            <div class="flex items-center justify-between gap-4">
                <div class="w-20 h-20 flex-shrink-0 flex items-center justify-center border border-slate-300 rounded-xl p-1 bg-slate-50">
                    <img src="{{ asset('aset/gambar/logo-pkbm-pikat.png') }}" 
                         alt="Logo PKBM" 
                         class="max-w-full max-h-full object-contain"
                         onerror="this.src='{{ asset('favicon.ico') }}'; this.onerror=null;">
                </div>
                <div class="flex-1 text-center px-2">
                    <h2 class="text-xs font-bold tracking-widest text-slate-700 uppercase">
                        KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET, DAN TEKNOLOGI
                    </h2>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-950 tracking-tight uppercase mt-0.5">
                        {{ $pengaturan['nama_lembaga'] }}
                    </h1>
                    <p class="text-[11px] font-semibold text-slate-800 tracking-wide mt-0.5">
                        NPSN: {{ $pengaturan['npsn'] }} | IZIN OPERASIONAL: {{ $pengaturan['ijin_operasional'] }} | {{ $pengaturan['akreditasi'] }}
                    </p>
                    <p class="text-[10px] text-slate-600 mt-0.5 leading-tight">
                        {{ $pengaturan['alamat'] }} | Telp: {{ $pengaturan['telepon'] }} | Email: {{ $pengaturan['email'] }}
                    </p>
                </div>
                <div class="w-20 h-20 flex-shrink-0 flex flex-col items-center justify-center border border-slate-300 rounded-xl p-1 bg-slate-50 text-center">
                    <span class="text-[9px] font-mono-doc font-bold text-slate-500 uppercase">STATUS</span>
                    <span class="text-[11px] font-bold {{ $siswa->is_dikunci ? 'text-emerald-700' : 'text-amber-700' }} uppercase mt-0.5">
                        {{ $siswa->is_dikunci ? 'RESMI' : 'DRAFT' }}
                    </span>
                    <span class="text-[8px] text-slate-400 font-mono-doc mt-1">SIMPIKAT</span>
                </div>
            </div>
        </header>

        {{-- JUDUL DOKUMEN & INFORMASI REGISTER --}}
        <section class="text-center mb-6">
            <h2 class="text-base sm:text-lg font-extrabold uppercase tracking-wide text-slate-950 border-b border-slate-900 inline-block pb-0.5">
                LEMBAR BUKU INDUK REGISTER ABADI WARGA BELAJAR
            </h2>
            <p class="text-xs text-slate-600 mt-1">
                Format Baku Standar Pendidikan Kesetaraan (Paket A, Paket B, Paket C, Kursus & Pelatihan Vokasi)
            </p>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200 text-xs">
                <div class="text-left">
                    <span class="text-slate-500 text-[10px] uppercase font-bold tracking-wider block">Nomor Register Abadi</span>
                    <span class="font-mono-doc font-bold text-slate-900 text-sm tracking-wider">{{ $siswa->nomor_register }}</span>
                </div>
                <div class="text-left">
                    <span class="text-slate-500 text-[10px] uppercase font-bold tracking-wider block">NISN / NIK</span>
                    <span class="font-mono-doc font-semibold text-slate-900 text-xs">{{ $siswa->nisn ?? '-' }} / {{ $siswa->nik ?? '-' }}</span>
                </div>
                <div class="text-left">
                    <span class="text-slate-500 text-[10px] uppercase font-bold tracking-wider block">Program & Tingkat</span>
                    <span class="font-bold text-slate-900 text-xs">{{ $siswa->program_pendidikan }} (Tingkat/Kelas {{ $siswa->tingkat_kelas }})</span>
                </div>
                <div class="text-left">
                    <span class="text-slate-500 text-[10px] uppercase font-bold tracking-wider block">Status Warga Belajar</span>
                    <span class="font-bold text-slate-900 text-xs uppercase">{{ $siswa->status_siswa ?? 'Aktif' }}</span>
                </div>
            </div>
        </section>

        {{-- PASFOTO & DATA DIRI UTAMA --}}
        <section class="mb-5 flex flex-col-reverse sm:flex-row gap-5 items-start">
            {{-- TABEL BAGIAN A --}}
            <div class="flex-1 w-full">
                <div class="bg-slate-900 text-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-t-lg">
                    A. Keterangan Tentang Diri Peserta Didik
                </div>
                <table class="w-full text-xs border border-slate-300 border-t-0 divide-y divide-slate-200">
                    <tbody>
                        <tr class="divide-x divide-slate-200">
                            <td class="w-2/5 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">1. Nama Lengkap</td>
                            <td class="w-3/5 px-3 py-1.5 font-bold text-slate-900">{{ $siswa->nama_lengkap }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">2. Nama Panggilan</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->nama_panggilan ?? '-' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">3. Jenis Kelamin</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki (L)' : 'Perempuan (P)' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">4. Tempat & Tanggal Lahir</td>
                            <td class="px-3 py-1.5 font-semibold text-slate-900">
                                {{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                            </td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">5. Agama & Kewarganegaraan</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->agama ?? 'Islam' }} / {{ $siswa->kewarganegaraan ?? 'WNI' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">6. Keberadaan Dalam Keluarga</td>
                            <td class="px-3 py-1.5 text-slate-900">Anak ke-{{ $siswa->anak_keberapa ?? '1' }} dari {{ $siswa->jumlah_saudara_kandung ?? '1' }} bersaudara</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">7. Status Anak / Yatim</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->status_yatim ? ucfirst($siswa->status_yatim) : 'Lengkap (Bukan Yatim/Piatu)' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">8. Bahasa Sehari-hari</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->bahasa_harian ?? 'Bahasa Indonesia' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- KOTAK PASFOTO 3X4 CM --}}
            <div class="w-full sm:w-36 flex flex-col items-center justify-center p-2.5 bg-slate-50 border border-slate-300 rounded-xl text-center self-stretch sm:self-auto">
                <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider mb-2">Pasfoto 3x4</span>
                <div class="w-28 h-36 border-2 border-dashed border-slate-300 bg-white rounded-lg flex items-center justify-center overflow-hidden relative shadow-inner">
                    @if($siswa->pasfoto_url)
                        <img src="{{ asset('storage/' . $siswa->pasfoto_url) }}" alt="Pasfoto Siswa" class="w-full h-full object-cover">
                    @else
                        <div class="text-center p-2 text-slate-400">
                            <svg class="w-8 h-8 mx-auto mb-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="text-[9px] font-semibold leading-tight block">Foto Resmi 3 x 4 cm</span>
                        </div>
                    @endif
                </div>
                <span class="text-[8px] font-mono-doc text-slate-500 mt-2">{{ $siswa->nomor_register }}</span>
            </div>
        </section>

        {{-- BAGIAN B & C --}}
        <section class="mb-5 grid grid-cols-1 sm:grid-cols-2 gap-4 avoid-break">
            {{-- B. Tempat Tinggal --}}
            <div>
                <div class="bg-slate-900 text-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-t-lg">
                    B. Keterangan Tempat Tinggal
                </div>
                <table class="w-full text-xs border border-slate-300 border-t-0 divide-y divide-slate-200">
                    <tbody>
                        <tr class="divide-x divide-slate-200">
                            <td class="w-2/5 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">1. Alamat Lengkap</td>
                            <td class="w-3/5 px-3 py-1.5 text-slate-900">{{ $siswa->alamat_lengkap ?? '-' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">2. Nomor WhatsApp / Telepon</td>
                            <td class="px-3 py-1.5 font-mono-doc text-slate-900">{{ $siswa->nomor_wa ?? '-' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">3. Tinggal Bersama</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->tinggal_dengan ?? 'Orang Tua' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">4. Jarak Tempat Tinggal</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->jarak_sekolah ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- C. Kesehatan --}}
            <div>
                <div class="bg-slate-900 text-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-t-lg">
                    C. Keterangan Kesehatan
                </div>
                <table class="w-full text-xs border border-slate-300 border-t-0 divide-y divide-slate-200">
                    <tbody>
                        <tr class="divide-x divide-slate-200">
                            <td class="w-2/5 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">1. Golongan Darah</td>
                            <td class="w-3/5 px-3 py-1.5 font-bold text-slate-900">{{ $siswa->golongan_darah ?? '-' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">2. Tinggi & Berat Badan</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->tinggi_badan ? $siswa->tinggi_badan.' cm' : '-' }} / {{ $siswa->berat_badan ? $siswa->berat_badan.' kg' : '-' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">3. Penyakit Pernah Diderita</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->penyakit_diderita ?? 'Tidak ada' }}</td>
                        </tr>
                        <tr class="divide-x divide-slate-200">
                            <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">4. Kelainan Jasmani</td>
                            <td class="px-3 py-1.5 text-slate-900">{{ $siswa->kelainan_jasmani ?? 'Tidak ada' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- BAGIAN D. PENDIDIKAN SEBELUMNYA --}}
        <section class="mb-5 avoid-break">
            <div class="bg-slate-900 text-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-t-lg">
                D. Keterangan Pendidikan Sebelumnya & Penerimaan
            </div>
            <table class="w-full text-xs border border-slate-300 border-t-0 divide-y divide-slate-200">
                <tbody>
                    <tr class="divide-x divide-slate-200">
                        <td class="w-1/4 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">1. Lulusan Dari</td>
                        <td class="w-1/4 px-3 py-1.5 font-semibold text-slate-900">{{ $siswa->pendidikan_sebelumnya_lulusan ?? '-' }}</td>
                        <td class="w-1/4 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">2. Nomor & Tgl Ijazah/STTB</td>
                        <td class="w-1/4 px-3 py-1.5 text-slate-900 font-mono-doc">{{ $siswa->pendidikan_sebelumnya_nomor_sttb ?? '-' }} ({{ $siswa->pendidikan_sebelumnya_tanggal_sttb ? $siswa->pendidikan_sebelumnya_tanggal_sttb->format('d/m/Y') : '-' }})</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">3. Pindahan Dari Sekolah</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pindahan_dari_sekolah ?? '-' }}</td>
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">4. Alasan Pindah</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pindahan_alasan ?? '-' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">5. Diterima di Lembaga Ini</td>
                        <td class="px-3 py-1.5 font-semibold text-slate-900" colspan="3">
                            Tingkat/Kelas {{ $siswa->tingkat_kelas }} ({{ $siswa->program_pendidikan }}) pada tanggal {{ $siswa->created_at ? $siswa->created_at->translatedFormat('d F Y') : '-' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        {{-- BAGIAN E, F, G. ORANG TUA KANDUNG & WALI --}}
        <section class="mb-5 avoid-break">
            <div class="bg-slate-900 text-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-t-lg">
                E, F, G. Keterangan Tentang Orang Tua Kandung & Wali
            </div>
            <table class="w-full text-xs border border-slate-300 border-t-0 divide-y divide-slate-200 text-center">
                <thead>
                    <tr class="bg-slate-100 text-slate-800 font-bold divide-x divide-slate-300">
                        <th class="w-1/4 px-3 py-2 text-left">Uraian Data</th>
                        <th class="w-1/4 px-3 py-2">E. Ayah Kandung</th>
                        <th class="w-1/4 px-3 py-2">F. Ibu Kandung</th>
                        <th class="w-1/4 px-3 py-2">G. Wali Murid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-left">
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">1. Nama Lengkap</td>
                        <td class="px-3 py-1.5 font-semibold text-slate-900">{{ $siswa->nama_ayah ?? '-' }}</td>
                        <td class="px-3 py-1.5 font-semibold text-slate-900">{{ $siswa->nama_ibu ?? '-' }}</td>
                        <td class="px-3 py-1.5 font-semibold text-slate-900">{{ $siswa->nama_wali ?? '-' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">2. Tempat & Tgl Lahir</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->tempat_lahir_ayah ?? '-' }}, {{ $siswa->tanggal_lahir_ayah ? $siswa->tanggal_lahir_ayah->format('d/m/Y') : '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->tempat_lahir_ibu ?? '-' }}, {{ $siswa->tanggal_lahir_ibu ? $siswa->tanggal_lahir_ibu->format('d/m/Y') : '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->tempat_lahir_wali ?? '-' }}, {{ $siswa->tanggal_lahir_wali ? $siswa->tanggal_lahir_wali->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">3. Agama & Kewarganegaraan</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->agama_ayah ?? '-' }} / {{ $siswa->kewarganegaraan_ayah ?? 'WNI' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->agama_ibu ?? '-' }} / {{ $siswa->kewarganegaraan_ibu ?? 'WNI' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->agama_wali ?? '-' }} / {{ $siswa->kewarganegaraan_wali ?? 'WNI' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">4. Pendidikan Terakhir</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pendidikan_ayah ?? '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pendidikan_ibu ?? '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pendidikan_wali ?? '-' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">5. Pekerjaan Utama</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pekerjaan_ayah ?? '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pekerjaan_ibu ?? '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->pekerjaan_wali ?? '-' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">6. Penghasilan per Bulan</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->penghasilan_ayah ?? '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->penghasilan_ibu ?? '-' }}</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->penghasilan_wali ?? '-' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">7. Alamat & Kontak</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->alamat_ayah ?? '-' }} ({{ $siswa->telepon_ayah ?? '-' }})</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->alamat_ibu ?? '-' }} ({{ $siswa->telepon_ibu ?? '-' }})</td>
                        <td class="px-3 py-1.5 text-slate-900">{{ $siswa->alamat_wali ?? '-' }} ({{ $siswa->telepon_wali ?? '-' }})</td>
                    </tr>
                </tbody>
            </table>
        </section>

        {{-- BAGIAN H, I, J, K, L. PERKEMBANGAN, BAKAT, & CATATAN --}}
        <section class="mb-6 avoid-break">
            <div class="bg-slate-900 text-white px-3 py-1.5 text-xs font-bold uppercase tracking-wider rounded-t-lg">
                H, I, J, K, L. Bakat Kegemaran, Perkembangan & Catatan Akhir Pendidikan
            </div>
            <table class="w-full text-xs border border-slate-300 border-t-0 divide-y divide-slate-200">
                <tbody>
                    <tr class="divide-x divide-slate-200">
                        <td class="w-1/4 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">H. Kegemaran & Bakat</td>
                        <td class="w-3/4 px-3 py-1.5 text-slate-900" colspan="3">
                            Kesenian: {{ $siswa->hobi_kesenian ?? '-' }} | Olahraga: {{ $siswa->hobi_olahraga ?? '-' }} | Organisasi: {{ $siswa->hobi_organisasi ?? '-' }}
                        </td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="w-1/4 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">I. Beasiswa / Bantuan</td>
                        <td class="w-3/4 px-3 py-1.5 text-slate-900" colspan="3">{{ $siswa->perkembangan_beasiswa ?? 'Tidak ada' }}</td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="w-1/4 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">J. Akhir Pendidikan</td>
                        <td class="w-3/4 px-3 py-1.5 text-slate-900" colspan="3">
                            Tamat Belajar: {{ $siswa->akhir_pendidikan_tamat ?? '-' }} | No. Ijazah/STTB: {{ $siswa->akhir_pendidikan_nomor_sttb ?? '-' }}
                        </td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="w-1/4 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">K. Setelah Selesai</td>
                        <td class="w-3/4 px-3 py-1.5 text-slate-900" colspan="3">
                            Melanjutkan di: {{ $siswa->selesai_melanjutkan_di ?? '-' }} | Bekerja di: {{ $siswa->selesai_bekerja_perusahaan ?? '-' }}
                        </td>
                    </tr>
                    <tr class="divide-x divide-slate-200">
                        <td class="w-1/4 px-3 py-1.5 font-medium text-slate-700 bg-slate-50/50">L. Catatan Khusus</td>
                        <td class="w-3/4 px-3 py-1.5 text-slate-900" colspan="3">
                            {{ $siswa->lain_lain ?? 'Data Buku Induk telah diverifikasi secara digital dan tercatat secara permanen pada Buku Induk Register Abadi SIMPIKAT.' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        {{-- PENGESAHAN KEPALA PKBM & STIKER DIGITAL --}}
        <footer class="pt-4 border-t-2 border-slate-800 flex justify-between items-end gap-6 avoid-break">
            {{-- QR Code Integritas Digital --}}
            <div class="text-left flex items-center gap-3">
                <div class="w-16 h-16 border border-slate-300 rounded-lg p-1 bg-white flex items-center justify-center flex-shrink-0">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('admin.buku_induk.tampil', $siswa->id)) }}" 
                         alt="QR Validasi" 
                         class="w-full h-full object-contain">
                </div>
                <div class="text-[10px] text-slate-500 leading-tight">
                    <span class="font-bold text-slate-800 block uppercase">Verifikasi Digital</span>
                    <span>Pindai untuk memverifikasi keaslian lembar register di server SIMPIKAT.</span>
                    <span class="font-mono-doc text-[9px] text-slate-400 block mt-0.5">{{ $siswa->nomor_register }}</span>
                </div>
            </div>

            {{-- Kolom Tanda Tangan Kepala Lembaga --}}
            <div class="text-center w-64">
                <p class="text-xs text-slate-600">
                    Ditetapkan di Kota, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </p>
                <p class="text-xs font-bold text-slate-900 uppercase mt-0.5">
                    Kepala {{ $pengaturan['nama_lembaga'] }}
                </p>
                
                {{-- Ruang Tanda Tangan & Cap --}}
                <div class="h-16 flex items-center justify-center">
                    <span class="text-[9px] text-slate-300 italic">[Tanda Tangan & Cap Lembaga]</span>
                </div>

                <p class="text-xs font-bold text-slate-950 underline tracking-wide uppercase">
                    {{ $pengaturan['kepala_sekolah'] }}
                </p>
                <p class="text-[10px] text-slate-600 font-mono-doc">
                    NIP: {{ $pengaturan['nip_kepala'] ?? '-' }}
                </p>
            </div>
        </footer>

    </main>

</body>
</html>
