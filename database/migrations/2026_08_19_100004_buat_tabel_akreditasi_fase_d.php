<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Butir 24, 27: Inventaris Peralatan Pembelajaran & Praktik
        Schema::create('inventaris_peralatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat');
            $table->string('kode_alat', 50)->nullable();
            $table->enum('jenis', ['pembelajaran', 'praktik', 'kantor', 'lainnya'])->default('pembelajaran')
                ->comment('Butir 24 = pembelajaran, Butir 27 = praktik');
            $table->integer('jumlah')->default(1);
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->year('tahun_pengadaan')->nullable();
            $table->string('sumber_pengadaan')->nullable(); // APBN, swadana, hibah
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Butir 25, 26: Bahan Ajar
        Schema::create('bahan_ajar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_pelajaran_id')->nullable()->constrained('mata_pelajaran')->nullOnDelete();
            $table->string('judul');
            $table->enum('jenis', ['buku', 'modul', 'lks', 'digital', 'lainnya'])->default('buku');
            $table->string('pengarang')->nullable();
            $table->string('penerbit')->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->integer('jumlah_eksemplar')->default(1);
            $table->string('isbn', 30)->nullable();
            $table->string('dokumen_url')->nullable();      // scan/digital
            $table->timestamps();
        });

        // Butir 28: Ruangan
        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruangan');
            $table->enum('jenis', ['kantor', 'belajar', 'praktik', 'perpustakaan', 'toilet', 'gudang', 'lainnya'])
                ->default('belajar');
            $table->decimal('luas_m2', 8, 2)->nullable();
            $table->integer('kapasitas')->nullable();
            $table->enum('kondisi', ['baik', 'cukup', 'kurang'])->default('baik');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Butir 29: Status Kepemilikan Lahan/Gedung
        Schema::create('kepemilikan_gedung', function (Blueprint $table) {
            $table->id();
            $table->string('nama_gedung');
            $table->string('alamat')->nullable();
            $table->enum('status', ['milik_sendiri', 'pemerintah', 'sewa', 'pinjam', 'wakaf'])
                ->default('milik_sendiri');
            $table->decimal('luas_tanah_m2', 10, 2)->nullable();
            $table->decimal('luas_bangunan_m2', 10, 2)->nullable();
            $table->date('tanggal_sertifikat')->nullable();
            $table->string('nomor_sertifikat', 100)->nullable();
            $table->string('dokumen_url')->nullable();      // scan sertifikat
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kepemilikan_gedung');
        Schema::dropIfExists('ruangan');
        Schema::dropIfExists('bahan_ajar');
        Schema::dropIfExists('inventaris_peralatan');
    }
};
