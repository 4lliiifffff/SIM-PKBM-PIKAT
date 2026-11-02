<?php

declare(strict_types=1);
use App\Models\BahanAjar;
use App\Models\BospLampiranPdf;
use App\Models\DokumenAkreditasi;
use App\Models\DokumenMurid;
use App\Models\InventarisPeralatan;
use App\Models\KeuanganTransaksiKas;
use App\Models\MitraKerjasama;
use App\Models\PesanMasuk;
use App\Models\Murid;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use App\Models\SkPenggajianTutor;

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
    'timeout' => (int) env('MEILISEARCH_TIMEOUT', 2), // detik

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
        Murid::class => 'murid',
        DokumenMurid::class => 'dokumen_murid',
        ProgramPendidikan::class => 'program_pendidikan',
        Postingan::class => 'postingan',
        DokumenAkreditasi::class => 'dokumen_akreditasi',
        MitraKerjasama::class => 'mitra_kerjasama',
        BahanAjar::class => 'bahan_ajar',
        PesanMasuk::class => 'pesan_masuk',
        BospLampiranPdf::class => 'bosp_lampiran_pdf',
        KeuanganTransaksiKas::class => 'keuangan_transaksi_kas',
        SkPenggajianTutor::class => 'sk_penggajian_tutor',
        InventarisPeralatan::class => 'inventaris_peralatan',
    ],
];
