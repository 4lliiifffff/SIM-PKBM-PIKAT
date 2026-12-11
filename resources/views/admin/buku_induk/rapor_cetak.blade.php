<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Data Nilai Murid - {{ $murid->nomor_induk ?? $murid->nomor_register }} - {{ $murid->nama_lengkap }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    
    {{-- Google Fonts: Inter & Times New Roman Fallback --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Format Baku Cetak Data Nilai Murid Standar Nasional Republik Indonesia */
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

        /* Tabel Standar Nilai & Prestasi */
        .table-matrix {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            border: 1px solid #000000;
            color: #000000;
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
<body class="py-6 sm:py-8 selection:bg-slate-900 selection:text-white">

    {{-- FLOATING ACTION BAR (Hanya Tampil di Layar Monitor, Otomatis Sembunyi Saat Cetak) --}}
    <aside aria-label="Aksi Cetak Dokumen" class="no-print fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex flex-wrap items-center gap-3 px-5 py-3 bg-slate-900 text-white rounded-2xl shadow-2xl border border-slate-700 font-sans-ui max-w-full">
        <div class="flex items-center gap-2 pr-3 border-r border-slate-700">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span class="text-xs font-semibold text-slate-200">Format Nilai Standar Buku Induk</span>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition-all shadow-md active:scale-95 cursor-pointer">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" />
                <span>Cetak Dokumen (PDF)</span>
            </button>
            <a href="{{ $urlKembali ?? route('admin.buku_induk.rapor.tampil', [$murid->id, $rapor->id]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition-all">
                <x-komponen.ikon nama="arrow-left" kelas="w-4 h-4" />
                <span>Kembali</span>
            </a>
        </div>
    </aside>

    {{-- LEMBAR DATA NILAI MURID TERSTANDARISASI PER SEMESTER --}}
    @include('admin.buku_induk.partials.lembar_nilai_semester', [
        'murid' => $murid,
        'raporItem' => $rapor,
        'pengaturan' => $pengaturan ?? [],
    ])

</body>
</html>

