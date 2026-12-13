<?php

declare(strict_types=1);

namespace App\Services\BukuInduk;

use App\Models\Murid;
use DateTimeImmutable;

/**
 * Single Source of Truth (SSOT) definisi kolom Template Excel Buku Induk (Ringkas & Lengkap A-L),
 * kamus Auto-Mapping header ekspor Dapodik, serta normalisasi nilai domain Pendidikan Kesetaraan.
 */
class PetaKolomBukuIndukExcel
{
    public const BATAS_BARIS_IMPOR = 500;

    /**
     * Daftar lengkap definisi kolom Buku Induk Register Abadi untuk Template, Impor, dan Ekspor Excel.
     * Urutan disusun logis dari Identitas Pokok -> Program/Dapodik -> Bagian A s.d. L.
     *
     * @return array<int, array{
     *     key: string,
     *     header: string,
     *     bagian: string,
     *     ringkas: bool,
     *     wajib: bool,
     *     tipe: string,
     *     lebar: int,
     *     keterangan: string,
     *     contoh_1: string,
     *     contoh_2: string
     * }>
     */
    public static function semuaKolom(): array
    {
        return [
            // Identitas Kunci & Register
            [
                'key' => 'nomor_register',
                'header' => 'Nomor Register (Kosongkan Jika Baru)',
                'bagian' => 'Identitas Register',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 24,
                'keterangan' => 'Otomatis REG-YYYY-NNNNN untuk murid baru. Isi bila ingin memperbarui data eksisting (round-trip ekspor).',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'nomor_induk',
                'header' => 'NIS Lokal (8 Digit / Opsional)',
                'bagian' => 'Identitas Register',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 20,
                'keterangan' => 'Nomor Induk Siswa lokal PKBM (8 digit YYMMNNNN). Kosongkan agar diterbitkan otomatis.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'nisn',
                'header' => 'NISN (10 Digit)',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 16,
                'keterangan' => '10 digit angka NISN Dapodik (simpan dalam format Teks agar angka 0 depan tidak hilang).',
                'contoh_1' => '0081234567',
                'contoh_2' => '0129876543',
            ],
            [
                'key' => 'nik',
                'header' => 'NIK (16 Digit)',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 22,
                'keterangan' => '16 digit angka NIK KTP/KK (wajib format Teks, dilarang notasi ilmiah E+).',
                'contoh_1' => '3273121208080001',
                'contoh_2' => '3273122005130002',
            ],
            [
                'key' => 'nama_lengkap',
                'header' => 'Nama Lengkap *',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => true,
                'tipe' => 'teks',
                'lebar' => 28,
                'keterangan' => 'WAJIB. Nama lengkap murid sesuai Akta Kelahiran / KK.',
                'contoh_1' => '[CONTOH] Ahmad Fauzan Pratama',
                'contoh_2' => '[CONTOH] Siti Nurhaliza Putri',
            ],
            [
                'key' => 'nama_panggilan',
                'header' => 'Nama Panggilan',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Nama panggilan sehari-hari.',
                'contoh_1' => 'Fauzan',
                'contoh_2' => 'Siti',
            ],
            [
                'key' => 'jenis_kelamin',
                'header' => 'Jenis Kelamin (L/P) *',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => true,
                'tipe' => 'jk',
                'lebar' => 18,
                'keterangan' => 'WAJIB. Isi L (Laki-laki) atau P (Perempuan).',
                'contoh_1' => 'L',
                'contoh_2' => 'P',
            ],
            [
                'key' => 'tempat_lahir',
                'header' => 'Tempat Lahir *',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => true,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'WAJIB. Kota/Kabupaten tempat kelahiran.',
                'contoh_1' => 'Bandung',
                'contoh_2' => 'Cimahi',
            ],
            [
                'key' => 'tanggal_lahir',
                'header' => 'Tanggal Lahir (YYYY-MM-DD) *',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => true,
                'tipe' => 'tanggal',
                'lebar' => 22,
                'keterangan' => 'WAJIB. Format YYYY-MM-DD (misal 2008-08-12) atau DD/MM/YYYY.',
                'contoh_1' => '2008-08-12',
                'contoh_2' => '2013-05-20',
            ],
            [
                'key' => 'program_pendidikan',
                'header' => 'Program Kesetaraan (Paket A/B/C) *',
                'bagian' => 'Akademik & Rombel',
                'ringkas' => true,
                'wajib' => true,
                'tipe' => 'program',
                'lebar' => 26,
                'keterangan' => 'WAJIB. Hanya Pendidikan Kesetaraan: Paket A, Paket B, atau Paket C (Kurikulum Merdeka tanpa IPA/IPS).',
                'contoh_1' => 'Paket C',
                'contoh_2' => 'Paket B',
            ],
            [
                'key' => 'tingkat_kelas',
                'header' => 'Tingkat Kelas (1-12) *',
                'bagian' => 'Akademik & Rombel',
                'ringkas' => true,
                'wajib' => true,
                'tipe' => 'tingkat',
                'lebar' => 18,
                'keterangan' => 'WAJIB. Paket A: 1-6, Paket B: 7-9, Paket C: 10-12 (kosongkan = kelas awal program).',
                'contoh_1' => '10',
                'contoh_2' => '7',
            ],
            [
                'key' => 'status_murid',
                'header' => 'Status Murid',
                'bagian' => 'Akademik & Rombel',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'status',
                'lebar' => 16,
                'keterangan' => 'aktif, lulus, pindah, keluar, mutasi, atau drop_out (default: aktif).',
                'contoh_1' => 'aktif',
                'contoh_2' => 'aktif',
            ],
            [
                'key' => 'agama',
                'header' => 'Agama',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 16,
                'keterangan' => 'Islam, Kristen, Katolik, Hindu, Buddha, atau Konghucu (default: Islam).',
                'contoh_1' => 'Islam',
                'contoh_2' => 'Islam',
            ],
            [
                'key' => 'kewarganegaraan',
                'header' => 'Kewarganegaraan',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 16,
                'keterangan' => 'Default: WNI.',
                'contoh_1' => 'WNI',
                'contoh_2' => 'WNI',
            ],
            [
                'key' => 'nomor_wa',
                'header' => 'Nomor WA Murid',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 18,
                'keterangan' => 'Nomor WhatsApp aktif murid (jika kosong mengambil nomor WA orang tua).',
                'contoh_1' => '081234567801',
                'contoh_2' => '081234567802',
            ],
            [
                'key' => 'email',
                'header' => 'Email Murid (Opsional)',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'email',
                'lebar' => 26,
                'keterangan' => 'Opsional. Jika kosong, email akun login dibuat otomatis oleh sistem.',
                'contoh_1' => 'fauzan.contoh@pkbmpikat.com',
                'contoh_2' => '',
            ],
            [
                'key' => 'alamat_lengkap',
                'header' => 'Alamat Lengkap',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 34,
                'keterangan' => 'Alamat tempat tinggal lengkap (RT/RW, Kelurahan, Kecamatan, Kota).',
                'contoh_1' => 'Jl. Melati No. 12 RT 02/05, Bandung',
                'contoh_2' => 'Jl. Anggrek No. 8 RT 01/03, Cimahi',
            ],
            [
                'key' => 'daerah_asal',
                'header' => 'Daerah Asal',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Kota/Kabupaten asal domisili.',
                'contoh_1' => 'Kota Bandung',
                'contoh_2' => 'Kota Cimahi',
            ],
            [
                'key' => 'is_abk',
                'header' => 'Berkebutuhan Khusus (Ya/Tidak)',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'boolean',
                'lebar' => 20,
                'keterangan' => 'Isi Ya atau Tidak (default: Tidak).',
                'contoh_1' => 'Tidak',
                'contoh_2' => 'Tidak',
            ],
            [
                'key' => 'pindahan_dari_sekolah',
                'header' => 'Pindahan Dari Sekolah (Opsional)',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 28,
                'keterangan' => 'Isi nama sekolah asal jika murid pindahan (otomatis masuk antrean konfirmasi Dapodik).',
                'contoh_1' => '',
                'contoh_2' => 'SMPN 1 Cimahi',
            ],
            [
                'key' => 'diterima_di_tanggal',
                'header' => 'Tanggal Diterima (YYYY-MM-DD)',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'tanggal',
                'lebar' => 22,
                'keterangan' => 'Tanggal masuk/diterima di PKBM (digunakan untuk prefix YYMM NIS lokal bila NIS kosong).',
                'contoh_1' => '2026-07-15',
                'contoh_2' => '2026-07-15',
            ],
            [
                'key' => 'nama_ayah',
                'header' => 'Nama Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 24,
                'keterangan' => 'Nama lengkap ayah kandung.',
                'contoh_1' => 'Hendra Pratama',
                'contoh_2' => 'Dedi Kurniawan',
            ],
            [
                'key' => 'pekerjaan_ayah',
                'header' => 'Pekerjaan Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Pekerjaan utama ayah.',
                'contoh_1' => 'Wiraswasta',
                'contoh_2' => 'Karyawan Swasta',
            ],
            [
                'key' => 'nama_ibu',
                'header' => 'Nama Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 24,
                'keterangan' => 'Nama lengkap ibu kandung.',
                'contoh_1' => 'Rina Marlina',
                'contoh_2' => 'Yanti Susilawati',
            ],
            [
                'key' => 'pekerjaan_ibu',
                'header' => 'Pekerjaan Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Pekerjaan utama ibu.',
                'contoh_1' => 'Ibu Rumah Tangga',
                'contoh_2' => 'Pedagang',
            ],
            [
                'key' => 'nomor_wa_orangtua',
                'header' => 'Nomor WA Orang Tua / Wali',
                'bagian' => 'Bagian G - Data Wali',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 22,
                'keterangan' => 'Nomor WA orang tua/wali (digunakan untuk pengelompokan akun keluarga saudara kandung).',
                'contoh_1' => '081322334455',
                'contoh_2' => '081399887766',
            ],
            [
                'key' => 'kode_tutor',
                'header' => 'Tutor Pembimbing (Username / NUPTK)',
                'bagian' => 'Akademik & Rombel',
                'ringkas' => true,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 26,
                'keterangan' => 'Opsional. Isi username atau NUPTK tutor pembimbing (lihat sheet Referensi_Sistem).',
                'contoh_1' => '',
                'contoh_2' => '',
            ],

            // ===== KOLOM TAMBAHAN TEMPLATE LENGKAP BAGIAN A s.d. L =====
            [
                'key' => 'anak_keberapa',
                'header' => 'Anak Ke-',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'integer',
                'lebar' => 12,
                'keterangan' => 'Urutan anak dalam keluarga (angka bulat).',
                'contoh_1' => '1',
                'contoh_2' => '2',
            ],
            [
                'key' => 'jumlah_saudara_kandung',
                'header' => 'Jml Saudara Kandung',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'integer',
                'lebar' => 18,
                'keterangan' => 'Angka bulat (default: 0).',
                'contoh_1' => '2',
                'contoh_2' => '1',
            ],
            [
                'key' => 'jumlah_saudara_tiri',
                'header' => 'Jml Saudara Tiri',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'integer',
                'lebar' => 16,
                'keterangan' => 'Angka bulat (default: 0).',
                'contoh_1' => '0',
                'contoh_2' => '0',
            ],
            [
                'key' => 'jumlah_saudara_angkat',
                'header' => 'Jml Saudara Angkat',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'integer',
                'lebar' => 18,
                'keterangan' => 'Angka bulat (default: 0).',
                'contoh_1' => '0',
                'contoh_2' => '0',
            ],
            [
                'key' => 'status_yatim',
                'header' => 'Status Yatim/Piatu',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Lengkap, Yatim, Piatu, atau Yatim Piatu.',
                'contoh_1' => 'Lengkap',
                'contoh_2' => 'Lengkap',
            ],
            [
                'key' => 'bahasa_harian',
                'header' => 'Bahasa Harian',
                'bagian' => 'Bagian A - Pribadi',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Bahasa sehari-hari di rumah.',
                'contoh_1' => 'Indonesia',
                'contoh_2' => 'Indonesia / Sunda',
            ],
            [
                'key' => 'tinggal_dengan',
                'header' => 'Tinggal Dengan',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Orang Tua, Wali, Sendiri, atau Asrama.',
                'contoh_1' => 'Orang Tua',
                'contoh_2' => 'Orang Tua',
            ],
            [
                'key' => 'jarak_sekolah',
                'header' => 'Jarak ke PKBM',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 16,
                'keterangan' => 'Contoh: 3 km.',
                'contoh_1' => '3 km',
                'contoh_2' => '5 km',
            ],
            [
                'key' => 'apakah_luar_negeri',
                'header' => 'Domisili Luar Negeri (Ya/Tidak)',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'boolean',
                'lebar' => 22,
                'keterangan' => 'Ya jika murid berdomisili di luar negeri.',
                'contoh_1' => 'Tidak',
                'contoh_2' => 'Tidak',
            ],
            [
                'key' => 'negara_domisili',
                'header' => 'Negara Domisili',
                'bagian' => 'Bagian B - Kontak & Alamat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Diisi jika domisili luar negeri.',
                'contoh_1' => 'Indonesia',
                'contoh_2' => 'Indonesia',
            ],
            // Bagian C: Kesehatan
            [
                'key' => 'golongan_darah',
                'header' => 'Golongan Darah',
                'bagian' => 'Bagian C - Kesehatan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 14,
                'keterangan' => 'A, B, AB, atau O.',
                'contoh_1' => 'O',
                'contoh_2' => 'A',
            ],
            [
                'key' => 'penyakit_diderita',
                'header' => 'Riwayat Penyakit',
                'bagian' => 'Bagian C - Kesehatan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Riwayat penyakit berat jika ada.',
                'contoh_1' => '-',
                'contoh_2' => '-',
            ],
            [
                'key' => 'kelainan_jasmani',
                'header' => 'Kelainan Jasmani',
                'bagian' => 'Bagian C - Kesehatan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Catatan kelainan jasmani jika ada.',
                'contoh_1' => '-',
                'contoh_2' => '-',
            ],
            [
                'key' => 'tinggi_badan',
                'header' => 'Tinggi Badan (cm)',
                'bagian' => 'Bagian C - Kesehatan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'integer',
                'lebar' => 16,
                'keterangan' => 'Angka dalam sentimeter (cm).',
                'contoh_1' => '165',
                'contoh_2' => '148',
            ],
            [
                'key' => 'berat_badan',
                'header' => 'Berat Badan (kg)',
                'bagian' => 'Bagian C - Kesehatan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'integer',
                'lebar' => 16,
                'keterangan' => 'Angka dalam kilogram (kg).',
                'contoh_1' => '55',
                'contoh_2' => '42',
            ],
            // Bagian D: Pendidikan Sebelumnya
            [
                'key' => 'pendidikan_sebelumnya_lulusan',
                'header' => 'Lulusan Dari Sekolah',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 24,
                'keterangan' => 'Nama sekolah asal jenjang sebelumnya.',
                'contoh_1' => 'SMPN 5 Bandung',
                'contoh_2' => 'SDN 2 Cimahi',
            ],
            [
                'key' => 'pendidikan_sebelumnya_tanggal_sttb',
                'header' => 'Tanggal STTB/Ijazah Sebelumnya',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'tanggal',
                'lebar' => 24,
                'keterangan' => 'Format YYYY-MM-DD.',
                'contoh_1' => '2024-06-15',
                'contoh_2' => '2025-06-14',
            ],
            [
                'key' => 'pendidikan_sebelumnya_nomor_sttb',
                'header' => 'Nomor STTB/Ijazah Sebelumnya',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 26,
                'keterangan' => 'Nomor seri ijazah jenjang sebelumnya.',
                'contoh_1' => 'DN-02/D-SMP/24/001234',
                'contoh_2' => 'DN-02/D-SD/25/005678',
            ],
            [
                'key' => 'pendidikan_sebelumnya_lama_belajar',
                'header' => 'Lama Belajar Sebelumnya',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Contoh: 3 Tahun / 6 Tahun.',
                'contoh_1' => '3 Tahun',
                'contoh_2' => '6 Tahun',
            ],
            [
                'key' => 'pindahan_alasan',
                'header' => 'Alasan Pindah',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 24,
                'keterangan' => 'Diisi bila murid pindahan.',
                'contoh_1' => '',
                'contoh_2' => 'Mengikuti jadwal latihan atlet',
            ],
            [
                'key' => 'diterima_di_tingkat',
                'header' => 'Diterima di Tingkat',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Tingkat kelas saat pertama diterima.',
                'contoh_1' => '10',
                'contoh_2' => '7',
            ],
            [
                'key' => 'diterima_di_kelompok',
                'header' => 'Diterima di Kelompok/Fase',
                'bagian' => 'Bagian D - Riwayat & Dapodik',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 22,
                'keterangan' => 'Contoh: Fase E, Fase D, Paket C.',
                'contoh_1' => 'Fase E',
                'contoh_2' => 'Fase D',
            ],
            // Bagian E: Ayah Lengkap
            [
                'key' => 'tempat_lahir_ayah',
                'header' => 'Tempat Lahir Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Kota/Kabupaten lahir ayah.',
                'contoh_1' => 'Bandung',
                'contoh_2' => 'Garut',
            ],
            [
                'key' => 'tanggal_lahir_ayah',
                'header' => 'Tanggal Lahir Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'tanggal',
                'lebar' => 18,
                'keterangan' => 'Format YYYY-MM-DD.',
                'contoh_1' => '1978-03-10',
                'contoh_2' => '1980-11-04',
            ],
            [
                'key' => 'agama_ayah',
                'header' => 'Agama Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 14,
                'keterangan' => 'Agama ayah.',
                'contoh_1' => 'Islam',
                'contoh_2' => 'Islam',
            ],
            [
                'key' => 'kewarganegaraan_ayah',
                'header' => 'Kewarganegaraan Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'WNI / WNA.',
                'contoh_1' => 'WNI',
                'contoh_2' => 'WNI',
            ],
            [
                'key' => 'pendidikan_ayah',
                'header' => 'Pendidikan Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Contoh: SMA, S1.',
                'contoh_1' => 'S1',
                'contoh_2' => 'SMA',
            ],
            [
                'key' => 'penghasilan_ayah',
                'header' => 'Penghasilan Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Rentang penghasilan per bulan.',
                'contoh_1' => 'Rp 3.000.000 - Rp 5.000.000',
                'contoh_2' => 'Rp 2.000.000 - Rp 3.000.000',
            ],
            [
                'key' => 'alamat_ayah',
                'header' => 'Alamat Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 26,
                'keterangan' => 'Alamat domisili ayah.',
                'contoh_1' => 'Sama dengan murid',
                'contoh_2' => 'Sama dengan murid',
            ],
            [
                'key' => 'telepon_ayah',
                'header' => 'Telepon Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 18,
                'keterangan' => 'Nomor telepon/WA ayah.',
                'contoh_1' => '081322334455',
                'contoh_2' => '081399887766',
            ],
            [
                'key' => 'status_hidup_ayah',
                'header' => 'Status Hidup Ayah',
                'bagian' => 'Bagian E - Data Ayah',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 16,
                'keterangan' => 'Masih Hidup atau Meninggal.',
                'contoh_1' => 'Masih Hidup',
                'contoh_2' => 'Masih Hidup',
            ],
            // Bagian F: Ibu Lengkap
            [
                'key' => 'tempat_lahir_ibu',
                'header' => 'Tempat Lahir Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Kota/Kabupaten lahir ibu.',
                'contoh_1' => 'Bandung',
                'contoh_2' => 'Cimahi',
            ],
            [
                'key' => 'tanggal_lahir_ibu',
                'header' => 'Tanggal Lahir Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'tanggal',
                'lebar' => 18,
                'keterangan' => 'Format YYYY-MM-DD.',
                'contoh_1' => '1981-07-19',
                'contoh_2' => '1983-02-22',
            ],
            [
                'key' => 'agama_ibu',
                'header' => 'Agama Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 14,
                'keterangan' => 'Agama ibu.',
                'contoh_1' => 'Islam',
                'contoh_2' => 'Islam',
            ],
            [
                'key' => 'kewarganegaraan_ibu',
                'header' => 'Kewarganegaraan Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'WNI / WNA.',
                'contoh_1' => 'WNI',
                'contoh_2' => 'WNI',
            ],
            [
                'key' => 'pendidikan_ibu',
                'header' => 'Pendidikan Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Contoh: SMA, D3, S1.',
                'contoh_1' => 'D3',
                'contoh_2' => 'SMA',
            ],
            [
                'key' => 'penghasilan_ibu',
                'header' => 'Penghasilan Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 20,
                'keterangan' => 'Rentang penghasilan per bulan.',
                'contoh_1' => '-',
                'contoh_2' => 'Rp 1.500.000',
            ],
            [
                'key' => 'alamat_ibu',
                'header' => 'Alamat Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 26,
                'keterangan' => 'Alamat domisili ibu.',
                'contoh_1' => 'Sama dengan murid',
                'contoh_2' => 'Sama dengan murid',
            ],
            [
                'key' => 'telepon_ibu',
                'header' => 'Telepon Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 18,
                'keterangan' => 'Nomor telepon/WA ibu.',
                'contoh_1' => '081355443322',
                'contoh_2' => '081377665544',
            ],
            [
                'key' => 'status_hidup_ibu',
                'header' => 'Status Hidup Ibu',
                'bagian' => 'Bagian F - Data Ibu',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 16,
                'keterangan' => 'Masih Hidup atau Meninggal.',
                'contoh_1' => 'Masih Hidup',
                'contoh_2' => 'Masih Hidup',
            ],
            // Bagian G: Wali
            [
                'key' => 'nama_wali',
                'header' => 'Nama Wali',
                'bagian' => 'Bagian G - Data Wali',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 22,
                'keterangan' => 'Diisi jika murid tinggal bersama wali.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'pekerjaan_wali',
                'header' => 'Pekerjaan Wali',
                'bagian' => 'Bagian G - Data Wali',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Pekerjaan wali.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'telepon_wali',
                'header' => 'Telepon Wali',
                'bagian' => 'Bagian G - Data Wali',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 18,
                'keterangan' => 'Nomor telepon/WA wali.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'alamat_wali',
                'header' => 'Alamat Wali',
                'bagian' => 'Bagian G - Data Wali',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 26,
                'keterangan' => 'Alamat tempat tinggal wali.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            // Bagian H-L: Hobi, Perkembangan, Tamat, Pasca Lulus, Lain-lain
            [
                'key' => 'hobi_kesenian',
                'header' => 'Hobi Kesenian',
                'bagian' => 'Bagian H - Hobi & Bakat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Minat seni musik/tari/lukis.',
                'contoh_1' => 'Musik',
                'contoh_2' => 'Menggambar',
            ],
            [
                'key' => 'hobi_olahraga',
                'header' => 'Hobi Olahraga',
                'bagian' => 'Bagian H - Hobi & Bakat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Minat olahraga.',
                'contoh_1' => 'Futsal',
                'contoh_2' => 'Bulu Tangkis',
            ],
            [
                'key' => 'hobi_organisasi',
                'header' => 'Hobi Organisasi',
                'bagian' => 'Bagian H - Hobi & Bakat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Minat kemasyarakatan/organisasi.',
                'contoh_1' => 'Karang Taruna',
                'contoh_2' => 'Pramuka',
            ],
            [
                'key' => 'hobi_lainnya',
                'header' => 'Hobi Lainnya',
                'bagian' => 'Bagian H - Hobi & Bakat',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Kegemaran lain.',
                'contoh_1' => 'Membaca',
                'contoh_2' => 'Memasak',
            ],
            [
                'key' => 'perkembangan_beasiswa',
                'header' => 'Beasiswa / Bantuan (PIP/KIP)',
                'bagian' => 'Bagian I - Perkembangan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 22,
                'keterangan' => 'Catatan penerima PIP/KIP atau beasiswa lainnya.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'akhir_pendidikan_tamat',
                'header' => 'Tahun/Tanggal Tamat',
                'bagian' => 'Bagian J - Kelulusan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 18,
                'keterangan' => 'Diisi jika murid sudah lulus.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'akhir_pendidikan_nomor_sttb',
                'header' => 'Nomor Ijazah / STTB Akhir',
                'bagian' => 'Bagian J - Kelulusan',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'angka_teks',
                'lebar' => 24,
                'keterangan' => 'Nomor seri ijazah kesetaraan jika sudah lulus.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'selesai_melanjutkan_di',
                'header' => 'Melanjutkan Pendidikan di',
                'bagian' => 'Bagian K - Pasca Lulus',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 24,
                'keterangan' => 'Sekolah/Kampus tujuan setelah lulus.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'selesai_bekerja_perusahaan',
                'header' => 'Tempat Bekerja Pasca Lulus',
                'bagian' => 'Bagian K - Pasca Lulus',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 24,
                'keterangan' => 'Nama instansi/perusahaan bila bekerja.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
            [
                'key' => 'lain_lain',
                'header' => 'Catatan Lain-lain',
                'bagian' => 'Bagian L - Lain-lain',
                'ringkas' => false,
                'wajib' => false,
                'tipe' => 'teks',
                'lebar' => 24,
                'keterangan' => 'Catatan tambahan Buku Induk.',
                'contoh_1' => '',
                'contoh_2' => '',
            ],
        ];
    }

    /**
     * Ambil subset kolom berdasarkan jenis template ('ringkas' atau 'lengkap').
     *
     * @return array<int, array<string, mixed>>
     */
    public static function kolomUntukJenis(string $jenis = 'ringkas'): array
    {
        $semua = self::semuaKolom();
        if ($jenis === 'lengkap') {
            return $semua;
        }

        return array_values(array_filter($semua, static fn (array $k): bool => $k['ringkas']));
    }

    /**
     * Kamus pemetaan nama header (Template SIMPIKAT + Ekspor Peserta Didik Dapodik) -> key kolom DB.
     *
     * @return array<string, string>
     */
    public static function kamusAliasHeader(): array
    {
        $peta = [];

        foreach (self::semuaKolom() as $kolom) {
            $key = $kolom['key'];
            $peta[self::normalisasiHeader($key)] = $key;
            $peta[self::normalisasiHeader($kolom['header'])] = $key;
        }

        // Alias tambahan dari ekspor Dapodik, Excel sekolah, dan variasi bahasa Indonesia
        $aliasEkstra = [
            'nomor register' => 'nomor_register',
            'no register' => 'nomor_register',
            'no reg' => 'nomor_register',
            'register' => 'nomor_register',
            'nipd' => 'nomor_induk',
            'nis' => 'nomor_induk',
            'nis lokal' => 'nomor_induk',
            'nomor induk' => 'nomor_induk',
            'nomor induk siswa' => 'nomor_induk',
            'no induk' => 'nomor_induk',
            'nisn' => 'nisn',
            'nik' => 'nik',
            'no nik' => 'nik',
            'nomor nik' => 'nik',
            'no ktp' => 'nik',
            'nama' => 'nama_lengkap',
            'nama lengkap' => 'nama_lengkap',
            'nama peserta didik' => 'nama_lengkap',
            'nama murid' => 'nama_lengkap',
            'nama siswa' => 'nama_lengkap',
            'nama warga belajar' => 'nama_lengkap',
            'panggilan' => 'nama_panggilan',
            'jk' => 'jenis_kelamin',
            'l p' => 'jenis_kelamin',
            'jenis kelamin' => 'jenis_kelamin',
            'gender' => 'jenis_kelamin',
            'kelamin' => 'jenis_kelamin',
            'tempat lahir' => 'tempat_lahir',
            'tmp lahir' => 'tempat_lahir',
            'tanggal lahir' => 'tanggal_lahir',
            'tgl lahir' => 'tanggal_lahir',
            'program' => 'program_pendidikan',
            'program pendidikan' => 'program_pendidikan',
            'program kesetaraan' => 'program_pendidikan',
            'paket' => 'program_pendidikan',
            'jenjang' => 'program_pendidikan',
            'tingkat' => 'tingkat_kelas',
            'kelas' => 'tingkat_kelas',
            'tingkat kelas' => 'tingkat_kelas',
            'rombel saat ini' => '_rombel_dapodik',
            'rombongan belajar' => '_rombel_dapodik',
            'rombel' => '_rombel_dapodik',
            'status' => 'status_murid',
            'status murid' => 'status_murid',
            'status siswa' => 'status_murid',
            'agama' => 'agama',
            'kewarganegaraan' => 'kewarganegaraan',
            'wn' => 'kewarganegaraan',
            'hp' => 'nomor_wa',
            'no hp' => 'nomor_wa',
            'nomor hp' => 'nomor_wa',
            'telepon' => 'nomor_wa',
            'no wa' => 'nomor_wa',
            'nomor wa' => 'nomor_wa',
            'nomor wa murid' => 'nomor_wa',
            'whatsapp' => 'nomor_wa',
            'e mail' => 'email',
            'email' => 'email',
            'email murid' => 'email',
            'alamat' => 'alamat_lengkap',
            'alamat lengkap' => 'alamat_lengkap',
            'alamat jalan' => 'alamat_lengkap',
            'daerah asal' => 'daerah_asal',
            'kabupaten kota' => 'daerah_asal',
            'abk' => 'is_abk',
            'kebutuhan khusus' => 'is_abk',
            'berkebutuhan khusus' => 'is_abk',
            'pindahan dari' => 'pindahan_dari_sekolah',
            'pindahan dari sekolah' => 'pindahan_dari_sekolah',
            'sekolah asal' => 'pindahan_dari_sekolah',
            'asal sekolah' => 'pindahan_dari_sekolah',
            'tanggal diterima' => 'diterima_di_tanggal',
            'tgl diterima' => 'diterima_di_tanggal',
            'tanggal masuk' => 'diterima_di_tanggal',
            'nama ayah' => 'nama_ayah',
            'ayah' => 'nama_ayah',
            'pekerjaan ayah' => 'pekerjaan_ayah',
            'pendidikan ayah' => 'pendidikan_ayah',
            'penghasilan ayah' => 'penghasilan_ayah',
            'telepon ayah' => 'telepon_ayah',
            'hp ayah' => 'telepon_ayah',
            'nama ibu' => 'nama_ibu',
            'ibu' => 'nama_ibu',
            'nama ibu kandung' => 'nama_ibu',
            'pekerjaan ibu' => 'pekerjaan_ibu',
            'pendidikan ibu' => 'pendidikan_ibu',
            'penghasilan ibu' => 'penghasilan_ibu',
            'telepon ibu' => 'telepon_ibu',
            'hp ibu' => 'telepon_ibu',
            'nama wali' => 'nama_wali',
            'pekerjaan wali' => 'pekerjaan_wali',
            'telepon wali' => 'telepon_wali',
            'nomor wa orang tua' => 'nomor_wa_orangtua',
            'no wa orang tua' => 'nomor_wa_orangtua',
            'no wa ortu' => 'nomor_wa_orangtua',
            'wa orang tua' => 'nomor_wa_orangtua',
            'hp orang tua' => 'nomor_wa_orangtua',
            'tutor pembimbing' => 'kode_tutor',
            'kode tutor' => 'kode_tutor',
            'nuptk tutor' => 'kode_tutor',
            'anak ke berapa' => 'anak_keberapa',
            'anak ke' => 'anak_keberapa',
            'jml saudara kandung' => 'jumlah_saudara_kandung',
            'jumlah saudara kandung' => 'jumlah_saudara_kandung',
            'berat badan' => 'berat_badan',
            'tinggi badan' => 'tinggi_badan',
            'golongan darah' => 'golongan_darah',
            'gol darah' => 'golongan_darah',
            'nomor seri ijazah' => 'pendidikan_sebelumnya_nomor_sttb',
            'no ijazah' => 'pendidikan_sebelumnya_nomor_sttb',
            'jenis tinggal' => 'tinggal_dengan',
            'tinggal dengan' => 'tinggal_dengan',
            'jarak rumah ke sekolah' => 'jarak_sekolah',
            'beasiswa' => 'perkembangan_beasiswa',
            'penerima kip' => 'perkembangan_beasiswa',
            'catatan' => 'lain_lain',
        ];

        foreach ($aliasEkstra as $alias => $key) {
            $peta[self::normalisasiHeader($alias)] = $key;
        }

        return $peta;
    }

    /**
     * Normalisasi string header Excel untuk pencocokan alias (hapus tanda *, isi kurung, dan simbol).
     */
    public static function normalisasiHeader(string $header): string
    {
        $teks = strtolower(trim($header));
        // Hapus teks petunjuk di dalam tanda kurung untuk pencocokan fleksibel
        $tanpaKurung = preg_replace('/\([^)]*\)/', ' ', $teks) ?? $teks;
        $bersih = preg_replace('/[^a-z0-9]+/', ' ', $tanpaKurung) ?? '';

        return trim($bersih);
    }

    /**
     * Petakan array baris header dari file Excel ke [indeksKolom => keyDb].
     *
     * @param  array<int, string>  $barisHeader
     * @return array{
     *     terpetakan: array<int, string>,
     *     tidak_dikenali: array<int, string>
     * }
     */
    public static function petakanHeader(array $barisHeader): array
    {
        $kamus = self::kamusAliasHeader();
        $terpetakan = [];
        $tidakDikenali = [];
        $sudahDipakai = [];

        foreach ($barisHeader as $idx => $rawHeader) {
            $judul = trim($rawHeader);
            if ($judul === '') {
                continue;
            }

            $kunciNorm = self::normalisasiHeader($judul);
            $kunciPenuh = trim(preg_replace('/[^a-z0-9]+/', ' ', strtolower($judul)) ?? '');

            $target = $kamus[$kunciNorm] ?? $kamus[$kunciPenuh] ?? null;
            if ($target !== null && ! isset($sudahDipakai[$target])) {
                $terpetakan[$idx] = $target;
                $sudahDipakai[$target] = true;
            } else {
                $tidakDikenali[$idx] = $judul;
            }
        }

        return [
            'terpetakan' => $terpetakan,
            'tidak_dikenali' => $tidakDikenali,
        ];
    }

    /**
     * Cek apakah suatu teks angka terindikasi rusak akibat notasi ilmiah Excel (misal 3.27312E+15).
     */
    public static function deteksiNotasiIlmiah(string $nilai): bool
    {
        return (bool) preg_match('/^\d+(?:[.,]\d+)?e[+-]?\d+$/i', trim($nilai));
    }

    /**
     * Normalisasi string jenis kelamin ke 'L' atau 'P' (atau null jika tidak valid).
     */
    public static function normalisasiJenisKelamin(string $nilai): ?string
    {
        $v = strtolower(trim($nilai));
        if ($v === '') {
            return null;
        }

        if (in_array($v, ['l', 'lk', 'laki', 'laki-laki', 'laki laki', 'pria', 'male', 'm'], true)) {
            return 'L';
        }

        if (in_array($v, ['p', 'pr', 'perempuan', 'wanita', 'female', 'f', 'w'], true)) {
            return 'P';
        }

        return null;
    }

    /**
     * Normalisasi boolean dari teks Indonesia / Excel.
     */
    public static function normalisasiBoolean(string $nilai, bool $default = false): bool
    {
        $v = strtolower(trim($nilai));
        if ($v === '') {
            return $default;
        }

        if (in_array($v, ['ya', 'y', '1', 'true', 'benar', 'v', 'ada', 'iya'], true)) {
            return true;
        }

        if (in_array($v, ['tidak', 'tdk', 't', '0', 'false', 'salah', 'x', 'tidak ada', '-'], true)) {
            return false;
        }

        return $default;
    }

    /**
     * Normalisasi status murid ke daftar nilai valid SIMPIKAT.
     */
    public static function normalisasiStatusMurid(string $nilai): string
    {
        $v = strtolower(trim($nilai));
        if ($v === '' || in_array($v, ['aktif', 'murid aktif', 'siswa aktif'], true)) {
            return 'aktif';
        }
        if (in_array($v, ['lulus', 'alumni', 'tamat'], true)) {
            return 'lulus';
        }
        if (in_array($v, ['pindah', 'mutasi', 'pindah satuan'], true)) {
            return 'pindah';
        }
        if (in_array($v, ['keluar', 'mengundurkan diri', 'drop_out', 'do'], true)) {
            return 'keluar';
        }

        return 'aktif';
    }

    /**
     * Normalisasi program kesetaraan murni (Paket A, Paket B, Paket C) sesuai Kurikulum Merdeka.
     * Mengembalikan null jika bukan program kesetaraan (misal kursus/vokasi).
     */
    public static function normalisasiProgramKesetaraan(string $nilai): ?string
    {
        $v = trim($nilai);
        if ($v === '') {
            return null;
        }

        $lower = strtolower($v);
        if (str_contains($lower, 'vokasi') || str_contains($lower, 'kursus') || str_contains($lower, 'kecakapan')) {
            return null;
        }

        $hasil = Murid::normalisasiProgramDasar($v);
        if (in_array($hasil, ['Paket A', 'Paket B', 'Paket C'], true)) {
            return $hasil;
        }

        if (in_array($lower, ['a', 'sd', 'setara sd'], true)) {
            return 'Paket A';
        }
        if (in_array($lower, ['b', 'smp', 'setara smp'], true)) {
            return 'Paket B';
        }
        if (in_array($lower, ['c', 'sma', 'setara sma'], true)) {
            return 'Paket C';
        }

        return null;
    }

    /**
     * Ekstrak Program & Tingkat Kelas secara cerdas dari kolom 'Rombel Saat Ini' Dapodik
     * (contoh: "Paket C - Kelas 10 SMA", "Kelas XI", "Paket B Kelas 8", "Kelas 5").
     *
     * @return array{program: string|null, tingkat: string|null}
     */
    public static function ekstrakDariRombelDapodik(string $rombel): array
    {
        $teks = trim($rombel);
        if ($teks === '') {
            return ['program' => null, 'tingkat' => null];
        }

        $program = self::normalisasiProgramKesetaraan($teks);
        $tingkat = null;

        if (preg_match('/\b(1[0-2]|[1-9])\b/', $teks, $m)) {
            $tingkat = $m[1];
        } elseif (preg_match('/\b(XII|XI|X|IX|VIII|VII|VI|V|IV|III|II|I)\b/i', $teks, $m)) {
            $tingkat = Murid::normalisasiTingkatAngka($m[1]);
        }

        if ($program === null && $tingkat !== null) {
            $angka = (int) $tingkat;
            if ($angka >= 1 && $angka <= 6) {
                $program = 'Paket A';
            } elseif ($angka >= 7 && $angka <= 9) {
                $program = 'Paket B';
            } elseif ($angka >= 10 && $angka <= 12) {
                $program = 'Paket C';
            }
        }

        return ['program' => $program, 'tingkat' => $tingkat];
    }

    /**
     * Validasi kecocokan rentang tingkat kelas terhadap program kesetaraan.
     */
    public static function cekRentangTingkatProgram(string $program, string $tingkat): bool
    {
        if (! ctype_digit($tingkat)) {
            return false;
        }
        $n = (int) $tingkat;

        return match ($program) {
            'Paket A' => $n >= 1 && $n <= 6,
            'Paket B' => $n >= 7 && $n <= 9,
            'Paket C' => $n >= 10 && $n <= 12,
            default => false,
        };
    }

    /**
     * Parse berbagai format tanggal Excel / Indonesia menjadi 'Y-m-d' (atau null jika tidak valid).
     */
    public static function parseTanggal(string $nilai): ?string
    {
        $teks = trim($nilai);
        if ($teks === '' || $teks === '-') {
            return null;
        }

        // 1. Format ISO YYYY-MM-DD atau YYYY/MM/DD
        if (preg_match('/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})$/', $teks, $m)) {
            $y = (int) $m[1];
            $mo = (int) $m[2];
            $d = (int) $m[3];
            if (checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }

            return null;
        }

        // 2. Format Indonesia DD/MM/YYYY atau DD-MM-YYYY atau DD.MM.YYYY
        if (preg_match('/^(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{4})$/', $teks, $m)) {
            $d = (int) $m[1];
            $mo = (int) $m[2];
            $y = (int) $m[3];
            if (checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }

            return null;
        }

        // 3. Serial angka tanggal Excel (fallback bila styles.xml tidak menandainya)
        if (is_numeric($teks)) {
            $serial = (float) $teks;
            if ($serial >= 1000 && $serial <= 100000) {
                $dt = (new DateTimeImmutable('1899-12-30'))->modify('+'.((int) floor($serial)).' days');

                return $dt->format('Y-m-d');
            }

            return null;
        }

        // 4. Format teks bulan Bahasa Indonesia / Inggris (misal "12 Agustus 2008" atau "12 Agu 2008")
        $petaBulan = [
            'januari' => 1, 'jan' => 1, 'january' => 1,
            'februari' => 2, 'feb' => 2, 'february' => 2, 'pebruari' => 2,
            'maret' => 3, 'mar' => 3, 'march' => 3,
            'april' => 4, 'apr' => 4,
            'mei' => 5, 'may' => 5,
            'juni' => 6, 'jun' => 6, 'june' => 6,
            'juli' => 7, 'jul' => 7, 'july' => 7,
            'agustus' => 8, 'agu' => 8, 'agt' => 8, 'aug' => 8, 'august' => 8,
            'september' => 9, 'sep' => 9, 'sept' => 9,
            'oktober' => 10, 'okt' => 10, 'oct' => 10, 'october' => 10,
            'november' => 11, 'nov' => 11, 'nopember' => 11,
            'desember' => 12, 'des' => 12, 'dec' => 12, 'december' => 12,
        ];

        if (preg_match('/^(\d{1,2})\s+([a-zA-Z]+)\s+(\d{4})$/', $teks, $m)) {
            $d = (int) $m[1];
            $mo = $petaBulan[strtolower($m[2])] ?? 0;
            $y = (int) $m[3];
            if ($mo > 0 && checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }
        }

        return null;
    }

    /**
     * Bersihkan nomor digit (NIK, NISN, NIS, nomor telepon) dari spasi, strip, atau petik depan.
     */
    public static function bersihkanNomorTeks(string $nilai): string
    {
        $teks = ltrim(trim($nilai), "'");

        return trim($teks);
    }
}
