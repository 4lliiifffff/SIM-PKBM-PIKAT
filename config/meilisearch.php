<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Status Keaktifan Meilisearch
    |--------------------------------------------------------------------------
    | Menentukan apakah mesin pencari Meilisearch diaktifkan pada sistem.
    */
    'aktif' => env('MEILISEARCH_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Endpoint Host Meilisearch
    |--------------------------------------------------------------------------
    | URL atau alamat IP server Meilisearch (default port 7700).
    */
    'host' => env('MEILISEARCH_HOST', 'http://127.0.0.1:7700'),

    /*
    |--------------------------------------------------------------------------
    | API Key / Kredensial Otorisasi
    |--------------------------------------------------------------------------
    | Kunci API Master atau Search API Key untuk koneksi ke Meilisearch.
    */
    'api_key' => env('MEILISEARCH_KEY', env('MEILISEARCH_API_KEY', '')),

    /*
    |--------------------------------------------------------------------------
    | Index Prefix & Timeout
    |--------------------------------------------------------------------------
    | Awalan nama indeks untuk menghindari tabrakan data dan batas waktu kueri.
    */
    'index_prefix' => env('MEILISEARCH_INDEX_PREFIX', 'simpikat_'),
    'timeout'      => (int) env('MEILISEARCH_TIMEOUT', 2), // detik

    /*
    |--------------------------------------------------------------------------
    | Fallback Otomatis ke Database
    |--------------------------------------------------------------------------
    | Jika true, saat Meilisearch offline/gagal, kueri otomatis beralih
    | ke kueri SQL Eloquent database tanpa menimbulkan error 500 ke pengguna.
    */
    'fallback_database' => env('MEILISEARCH_FALLBACK_ON_FAILURE', true),

    /*
    |--------------------------------------------------------------------------
    | Pemetaan Indeks Model
    |--------------------------------------------------------------------------
    | Daftar model yang terdaftar dalam pencarian Meilisearch.
    */
    'model_terindeks' => [
        \App\Models\PesertaDidik::class         => 'peserta_didik',
        \App\Models\DokumenPesertaDidik::class  => 'dokumen_peserta_didik',
        \App\Models\ProgramPendidikan::class    => 'program_pendidikan',
        \App\Models\Postingan::class            => 'postingan',
        \App\Models\DokumenAkreditasi::class    => 'dokumen_akreditasi',
        \App\Models\MitraKerjasama::class       => 'mitra_kerjasama',
        \App\Models\BahanAjar::class            => 'bahan_ajar',
        \App\Models\PesanMasuk::class           => 'pesan_masuk',
        \App\Models\BospLampiranPdf::class      => 'bosp_lampiran_pdf',
        \App\Models\KeuanganTransaksiKas::class => 'keuangan_transaksi_kas',
        \App\Models\SkPenggajianTutor::class    => 'sk_penggajian_tutor',
        \App\Models\InventarisPeralatan::class  => 'inventaris_peralatan',
    ],
];
