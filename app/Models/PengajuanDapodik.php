<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Kelas Referensi Format & Regulasi Pelaporan Dapodik (FK-PKBM & Disdik Kota Bandung).
 * Kelas ini murni memuat konstanta 8 format resmi pelaporan dan tautan unduh template eksternal.
 */
class PengajuanDapodik
{
    public const DAFTAR_JENIS_PENGAJUAN = [
        'approval_siswa_baru' => [
            'id_kategori'   => 1,
            'label'         => 'Pengajuan Approval Siswa Baru',
            'deskripsi'     => 'Pengajuan approval peserta didik baru dalam antrian SP Dapodik.',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=1',
            'butuh_rombel'  => true,
            'warna'         => 'emerald',
        ],
        'siswa_arsip' => [
            'id_kategori'   => 2,
            'label'         => 'Siswa Arsip / Tidak Aktif',
            'deskripsi'     => 'Siswa yang saat diinput muncul notifikasi datanya sudah ada di arsip Dapodik.',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=2',
            'butuh_rombel'  => false,
            'warna'         => 'slate',
        ],
        'salah_rombel' => [
            'id_kategori'   => 3,
            'label'         => 'Perbaikan Salah Rombel',
            'deskripsi'     => 'Perbaikan data siswa yang salah penempatan rombongan belajar (rombel).',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=3',
            'butuh_rombel'  => true,
            'warna'         => 'amber',
        ],
        'batal_mutasi' => [
            'id_kategori'   => 4,
            'label'         => 'Batal Mutasi (Pengaktifan Kembali)',
            'deskripsi'     => 'Pengaktifan kembali siswa yang proses mutasi/pindah sekolahnya batal.',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=4',
            'butuh_rombel'  => true,
            'warna'         => 'sky',
        ],
        'kendala_mutasi' => [
            'id_kategori'   => 5,
            'label'         => 'Kendala Mutasi',
            'deskripsi'     => 'Siswa yang mengalami kendala/hambatan dalam proses mutasi ke sekolah lain.',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=5',
            'butuh_rombel'  => false,
            'warna'         => 'rose',
        ],
        'tarik_paksa' => [
            'id_kategori'   => 6,
            'label'         => 'Tarik Paksa',
            'deskripsi'     => 'Penarikan paksa data siswa dari sekolah asal yang tidak kooperatif dalam proses mutasi.',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=6',
            'butuh_rombel'  => true,
            'warna'         => 'purple',
        ],
        'sudah_lulus_lain' => [
            'id_kategori'   => 7,
            'label'         => 'Siswa Baru Daftar Tapi Sudah Lulus Di Tempat Lain',
            'deskripsi'     => 'Siswa yang didaftarkan sebagai peserta didik baru namun ternyata sudah tercatat lulus di satuan pendidikan lain.',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=7',
            'butuh_rombel'  => false,
            'warna'         => 'orange',
        ],
        'batal_lulus' => [
            'id_kategori'   => 8,
            'label'         => 'Batal Lulus',
            'deskripsi'     => 'Pembatalan status lulus siswa yang sudah tercatat lulus namun ternyata masih aktif atau belum semestinya dinyatakan lulus.',
            'template_url'  => 'https://upload.fk-pkbmbdg.id/template_download.php?category_id=8',
            'butuh_rombel'  => true,
            'warna'         => 'indigo',
        ],
    ];

    public const URL_PORTAL_FK_PKBM = 'https://upload.fk-pkbmbdg.id/';
    public const URL_TEMPLATE_SURAT_PENGANTAR = 'https://upload.fk-pkbmbdg.id/assets/dokumen/Surat_Pengantar_Approve_PD_Baru.docx';
}
