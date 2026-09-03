<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Status Keaktifan Elasticsearch
    |--------------------------------------------------------------------------
    | Menentukan apakah mesin pencari Elasticsearch diaktifkan pada sistem.
    */
    'aktif' => env('ELASTICSEARCH_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Endpoint Host Elasticsearch
    |--------------------------------------------------------------------------
    | URL atau alamat IP cluster Elasticsearch.
    */
    'host' => env('ELASTICSEARCH_HOST', 'http://127.0.0.1:9200'),

    /*
    |--------------------------------------------------------------------------
    | Autentikasi
    |--------------------------------------------------------------------------
    | Kredensial dasar atau API Key untuk koneksi ke cluster Elasticsearch.
    */
    'auth' => [
        'tipe'     => env('ELASTICSEARCH_AUTH_TYPE', 'basic'), // 'basic', 'api_key', 'none'
        'username' => env('ELASTICSEARCH_USERNAME', ''),
        'password' => env('ELASTICSEARCH_PASSWORD', ''),
        'api_key'  => env('ELASTICSEARCH_API_KEY', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Index Prefix & Timeout
    |--------------------------------------------------------------------------
    | Awalan nama indeks untuk menghindari tabrakan data dan batas waktu kueri.
    */
    'index_prefix' => env('ELASTICSEARCH_INDEX_PREFIX', 'simpikat_'),
    'timeout'      => (int) env('ELASTICSEARCH_TIMEOUT', 2), // detik

    /*
    |--------------------------------------------------------------------------
    | Fallback Otomatis ke Database
    |--------------------------------------------------------------------------
    | Jika true, saat Elasticsearch offline/gagal, kueri otomatis beralih
    | ke kueri SQL Eloquent database tanpa menimbulkan error 500 ke pengguna.
    */
    'fallback_database' => env('ELASTICSEARCH_FALLBACK_ON_FAILURE', true),

    /*
    |--------------------------------------------------------------------------
    | Pemetaan Indeks Model
    |--------------------------------------------------------------------------
    | Daftar model yang terdaftar dalam pencarian Elasticsearch.
    */
    'model_terindeks' => [
        \App\Models\PesertaDidik::class      => 'peserta_didik',
        \App\Models\ProgramPendidikan::class => 'program_pendidikan',
        \App\Models\Postingan::class         => 'postingan',
        \App\Models\DokumenAkreditasi::class => 'dokumen_akreditasi',
        \App\Models\PesanMasuk::class        => 'pesan_masuk',
    ],
];
