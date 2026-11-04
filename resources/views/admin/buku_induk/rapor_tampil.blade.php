@extends('layouts.admin')

@section('judul_halaman', 'Lembar Data Nilai Murid - ' . $murid->nama_lengkap)

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.index') }}" class="hover:text-ink-900 transition-colors">Buku Induk</a>
        <span>/</span>
        <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}?tab=rapor" class="hover:text-ink-900 transition-colors">{{ $murid->nama_lengkap }}</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Lihat Rapor</span>
    </nav>
@endsection

@push('styles')
<style>
    /* Format Baku Cetak Data Nilai Murid Standar Nasional Republik Indonesia */
    @page {
        size: A4 portrait;
        margin: 8mm 10mm 8mm 10mm;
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
        font-family: 'Times New Roman', Times, 'Liberation Serif', serif;
        color: #000000;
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
        body, html {
            background-color: #ffffff !important;
            color: #000000 !important;
            padding: 0 !important;
            margin: 0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Sembunyikan elemen dekoratif web dan admin navigation */
        aside, header, nav, .no-print, [role="navigation"] {
            display: none !important;
        }

        main {
            background-color: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: visible !important;
        }

        .max-w-\[1600px\] {
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .page-sheet-wrapper {
            padding: 0 !important;
            margin: 0 !important;
            overflow: visible !important;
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
@endpush

@section('konten')
    {{-- Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 no-print">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-serif italic text-ink-900 tracking-tight">
                    Lembar Data Nilai Murid
                </h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $rapor->status_rapor === 'terbit' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($rapor->status_rapor === 'semester_berjalan' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                    {{ $rapor->label_status_rapor }}
                </span>
            </div>
            <p class="text-xs text-muted-600 font-medium mt-1">
                Format resmi terstandarisasi Buku Induk & Kearsipan Hasil Belajar Murid Standar Nasional.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 bg-ink-900 hover:bg-ink-800 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs inline-flex items-center gap-2 cursor-pointer">
                <x-komponen.ikon nama="printer" kelas="w-4 h-4" /> Cetak Lembar Nilai (PDF)
            </button>
            <a href="{{ route('admin.buku_induk.rapor.cetak', [$murid->id, $rapor->id]) }}" target="_blank"
               class="px-4 py-2 bg-emerald-700 hover:bg-emerald-600 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-colors shadow-2xs inline-flex items-center gap-2">
                <x-komponen.ikon nama="document-text" kelas="w-4 h-4" /> Buka Cetak Standar Buku Induk
            </a>
            <a href="{{ route('admin.buku_induk.rapor.edit', [$murid->id, $rapor->id]) }}"
               class="px-4 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all">
                Edit Nilai Rapor
            </a>
            <a href="{{ route('admin.buku_induk.tampil', $murid->id) }}?tab=rapor"
               class="px-3 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all inline-flex items-center gap-1.5">
                <x-komponen.ikon nama="panah-kiri" kelas="w-3.5 h-3.5" /> Kembali
            </a>
        </div>
    </div>

    @if($rapor->status_rapor === 'semester_berjalan')
        <div class="p-4 bg-sky-50 border border-sky-200 rounded-2xl text-sky-950 text-xs flex items-start gap-3 max-w-5xl mx-auto mb-6 no-print">
            <x-komponen.ikon nama="informasi" kelas="w-5 h-5 text-sky-600 shrink-0 mt-0.5" />
            <div>
                <strong class="font-bold text-sky-900 block text-sm">Status: Semester Berjalan (Menunggu UAS)</strong>
                Murid baru atau semester aktif belum memiliki nilai asesmen sumatif / Ujian Akhir Semester (seluruh nilai masih 0). Lembar nilai ini berstatus draf internal dan belum diterbitkan ke portal murid hingga seluruh penilaian mata pelajaran diinput.
            </div>
        </div>
    @endif

    {{-- STANDARDIZED PAGE SHEET CONTAINER --}}
    <div class="page-sheet-wrapper overflow-x-auto print:overflow-visible pb-12">
        @include('admin.buku_induk.partials.lembar_nilai_semester', [
            'murid' => $murid,
            'raporItem' => $rapor,
            'pengaturan' => $pengaturan ?? [],
        ])
    </div>
@endsection
