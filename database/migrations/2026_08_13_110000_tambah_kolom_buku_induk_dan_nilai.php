<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom pada tabel peserta_didik (Buku Induk A-L)
        Schema::table('peserta_didik', function (Blueprint $table) {
            // Keterangan diri siswa (A)
            $table->string('nama_panggilan', 50)->nullable()->after('nama_lengkap');
            $table->integer('anak_keberapa')->nullable()->after('kewarganegaraan');
            $table->integer('jumlah_saudara_kandung')->default(0)->after('anak_keberapa');
            $table->integer('jumlah_saudara_tiri')->default(0)->after('jumlah_saudara_kandung');
            $table->integer('jumlah_saudara_angkat')->default(0)->after('jumlah_saudara_tiri');
            $table->string('status_yatim', 30)->nullable()->after('jumlah_saudara_angkat'); // yatim, piatu, yatim_piatu, tidak
            $table->string('bahasa_harian', 50)->nullable()->after('status_yatim');

            // Keterangan tempat tinggal (B)
            $table->string('tinggal_dengan', 50)->nullable()->after('alamat_lengkap');
            $table->string('jarak_sekolah', 50)->nullable()->after('tinggal_dengan');

            // Keterangan kesehatan (C)
            $table->string('golongan_darah', 10)->nullable()->after('jarak_sekolah');
            $table->text('penyakit_diderita')->nullable()->after('golongan_darah');
            $table->text('kelainan_jasmani')->nullable()->after('penyakit_diderita');
            $table->integer('tinggi_badan')->nullable()->after('kelainan_jasmani');
            $table->integer('berat_badan')->nullable()->after('tinggi_badan');

            // Keterangan pendidikan (D)
            $table->text('pendidikan_sebelumnya_lulusan')->nullable()->after('berat_badan');
            $table->date('pendidikan_sebelumnya_tanggal_sttb')->nullable()->after('pendidikan_sebelumnya_lulusan');
            $table->string('pendidikan_sebelumnya_nomor_sttb', 100)->nullable()->after('pendidikan_sebelumnya_tanggal_sttb');
            $table->string('pendidikan_sebelumnya_lama_belajar', 50)->nullable()->after('pendidikan_sebelumnya_nomor_sttb');
            $table->text('pindahan_dari_sekolah')->nullable()->after('pendidikan_sebelumnya_lama_belajar');
            $table->text('pindahan_alasan')->nullable()->after('pindahan_dari_sekolah');
            $table->string('diterima_di_tingkat', 50)->nullable()->after('pindahan_alasan');
            $table->string('diterima_di_kelompok', 50)->nullable()->after('diterima_di_tingkat');
            $table->string('diterima_di_jurusan', 50)->nullable()->after('diterima_di_kelompok');
            $table->date('diterima_di_tanggal')->nullable()->after('diterima_di_jurusan');

            // Keterangan ayah kandung (E)
            $table->string('tempat_lahir_ayah', 100)->nullable()->after('nama_ayah');
            $table->date('tanggal_lahir_ayah')->nullable()->after('tempat_lahir_ayah');
            $table->string('agama_ayah', 50)->nullable()->after('tanggal_lahir_ayah');
            $table->string('kewarganegaraan_ayah', 50)->nullable()->after('agama_ayah');
            $table->string('pendidikan_ayah', 100)->nullable()->after('kewarganegaraan_ayah');
            $table->string('penghasilan_ayah', 100)->nullable()->after('pekerjaan_ayah');
            $table->text('alamat_ayah')->nullable()->after('penghasilan_ayah');
            $table->string('telepon_ayah', 30)->nullable()->after('alamat_ayah');
            $table->string('status_hidup_ayah', 50)->nullable()->after('telepon_ayah'); // masih hidup, atau meninggal tahun...

            // Keterangan ibu kandung (F)
            $table->string('tempat_lahir_ibu', 100)->nullable()->after('nama_ibu');
            $table->date('tanggal_lahir_ibu')->nullable()->after('tempat_lahir_ibu');
            $table->string('agama_ibu', 50)->nullable()->after('tanggal_lahir_ibu');
            $table->string('kewarganegaraan_ibu', 50)->nullable()->after('agama_ibu');
            $table->string('pendidikan_ibu', 100)->nullable()->after('kewarganegaraan_ibu');
            $table->string('penghasilan_ibu', 100)->nullable()->after('pekerjaan_ibu');
            $table->text('alamat_ibu')->nullable()->after('penghasilan_ibu');
            $table->string('telepon_ibu', 30)->nullable()->after('alamat_ibu');
            $table->string('status_hidup_ibu', 50)->nullable()->after('telepon_ibu'); // masih hidup, atau meninggal tahun...

            // Keterangan wali (G)
            $table->string('tempat_lahir_wali', 100)->nullable()->after('nama_wali');
            $table->date('tanggal_lahir_wali')->nullable()->after('tempat_lahir_wali');
            $table->string('agama_wali', 50)->nullable()->after('tanggal_lahir_wali');
            $table->string('kewarganegaraan_wali', 50)->nullable()->after('agama_wali');
            $table->string('pendidikan_wali', 100)->nullable()->after('kewarganegaraan_wali');
            $table->string('pekerjaan_wali', 100)->nullable()->after('pendidikan_wali');
            $table->string('penghasilan_wali', 100)->nullable()->after('pekerjaan_wali');
            $table->text('alamat_wali')->nullable()->after('penghasilan_wali');
            $table->string('telepon_wali', 30)->nullable()->after('alamat_wali');

            // Kegemaran siswa (H)
            $table->text('hobi_kesenian')->nullable()->after('telepon_wali');
            $table->text('hobi_olahraga')->nullable()->after('hobi_kesenian');
            $table->text('hobi_organisasi')->nullable()->after('hobi_olahraga');
            $table->text('hobi_lainnya')->nullable()->after('hobi_organisasi');

            // Keterangan perkembangan siswa (I)
            $table->text('perkembangan_beasiswa')->nullable()->after('hobi_lainnya');
            $table->date('meninggalkan_sekolah_tanggal')->nullable()->after('perkembangan_beasiswa');
            $table->text('meninggalkan_sekolah_alasan')->nullable()->after('meninggalkan_sekolah_tanggal');
            $table->string('akhir_pendidikan_tamat', 50)->nullable()->after('meninggalkan_sekolah_alasan');
            $table->string('akhir_pendidikan_nomor_sttb', 100)->nullable()->after('akhir_pendidikan_tamat');

            // Keterangan setelah selesai pendidikan (J)
            $table->text('selesai_melanjutkan_di')->nullable()->after('akhir_pendidikan_nomor_sttb');
            $table->date('selesai_bekerja_tanggal')->nullable()->after('selesai_melanjutkan_di');
            $table->text('selesai_bekerja_perusahaan')->nullable()->after('selesai_bekerja_tanggal');
            $table->string('selesai_bekerja_penghasilan', 100)->nullable()->after('selesai_bekerja_perusahaan');

            // Catatan prestasi (K) & Lain-lain (L)
            $table->json('catatan_prestasi')->nullable()->after('selesai_bekerja_penghasilan');
            $table->text('lain_lain')->nullable()->after('catatan_prestasi');
        });

        // 2. Tambah kolom pada tabel nilai_akademik (Sikap KI-1 & KI-2)
        Schema::table('nilai_akademik', function (Blueprint $table) {
            $table->string('sikap_dalam_mapel')->default('B')->after('nilai_sikap');
            $table->string('sikap_antar_mapel')->default('B')->after('sikap_dalam_mapel');
        });

        // 3. Tambah kolom pada tabel rapor_akademik (Ekskul, Prestasi, Akhlak, Kehadiran, Kenaikan)
        Schema::table('rapor_akademik', function (Blueprint $table) {
            $table->json('ekstrakurikuler')->nullable()->after('alpa');
            $table->json('prestasi')->nullable()->after('ekstrakurikuler');
            $table->string('akhlak_nilai')->nullable()->after('prestasi');
            $table->text('akhlak_keterangan')->nullable()->after('akhlak_nilai');
            $table->string('keterampilan_nilai')->nullable()->after('akhlak_keterangan');
            $table->text('keterampilan_keterangan')->nullable()->after('keterampilan_nilai');
            $table->string('kenaikan_keputusan')->nullable()->after('keputusan_akhir'); // Naik Kelas, Tinggal di Kelas, Lulus, dll
            $table->string('kenaikan_kelas_tujuan')->nullable()->after('kenaikan_keputusan');
            $table->date('kenaikan_tanggal')->nullable()->after('kenaikan_kelas_tujuan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rapor_akademik', function (Blueprint $table) {
            $table->dropColumn([
                'ekstrakurikuler',
                'prestasi',
                'akhlak_nilai',
                'akhlak_keterangan',
                'keterampilan_nilai',
                'keterampilan_keterangan',
                'kenaikan_keputusan',
                'kenaikan_kelas_tujuan',
                'kenaikan_tanggal',
            ]);
        });

        Schema::table('nilai_akademik', function (Blueprint $table) {
            $table->dropColumn([
                'sikap_dalam_mapel',
                'sikap_antar_mapel',
            ]);
        });

        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->dropColumn([
                'nama_panggilan',
                'anak_keberapa',
                'jumlah_saudara_kandung',
                'jumlah_saudara_tiri',
                'jumlah_saudara_angkat',
                'status_yatim',
                'bahasa_harian',
                'tinggal_dengan',
                'jarak_sekolah',
                'golongan_darah',
                'penyakit_diderita',
                'kelainan_jasmani',
                'tinggi_badan',
                'berat_badan',
                'pendidikan_sebelumnya_lulusan',
                'pendidikan_sebelumnya_tanggal_sttb',
                'pendidikan_sebelumnya_nomor_sttb',
                'pendidikan_sebelumnya_lama_belajar',
                'pindahan_dari_sekolah',
                'pindahan_alasan',
                'diterima_di_tingkat',
                'diterima_di_kelompok',
                'diterima_di_jurusan',
                'diterima_di_tanggal',
                'tempat_lahir_ayah',
                'tanggal_lahir_ayah',
                'agama_ayah',
                'kewarganegaraan_ayah',
                'pendidikan_ayah',
                'penghasilan_ayah',
                'alamat_ayah',
                'telepon_ayah',
                'status_hidup_ayah',
                'tempat_lahir_ibu',
                'tanggal_lahir_ibu',
                'agama_ibu',
                'kewarganegaraan_ibu',
                'pendidikan_ibu',
                'penghasilan_ibu',
                'alamat_ibu',
                'telepon_ibu',
                'status_hidup_ibu',
                'tempat_lahir_wali',
                'tanggal_lahir_wali',
                'agama_wali',
                'kewarganegaraan_wali',
                'pendidikan_wali',
                'pekerjaan_wali',
                'penghasilan_wali',
                'alamat_wali',
                'telepon_wali',
                'hobi_kesenian',
                'hobi_olahraga',
                'hobi_organisasi',
                'hobi_lainnya',
                'perkembangan_beasiswa',
                'meninggalkan_sekolah_tanggal',
                'meninggalkan_sekolah_alasan',
                'akhir_pendidikan_tamat',
                'akhir_pendidikan_nomor_sttb',
                'selesai_melanjutkan_di',
                'selesai_bekerja_tanggal',
                'selesai_bekerja_perusahaan',
                'selesai_bekerja_penghasilan',
                'catatan_prestasi',
                'lain_lain',
            ]);
        });
    }
};
