<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Butir 69, 70, 71, 72: Penghargaan (polimorfik)
        Schema::create('penghargaan', function (Blueprint $table) {
            $table->id();
            $table->enum('penerima_tipe', ['pendidik', 'peserta_didik', 'tendik', 'lembaga'])
                ->default('lembaga');
            $table->unsignedBigInteger('penerima_id')->nullable()
                ->comment('ID dari tabel pengguna atau peserta_didik');
            $table->string('nama_penerima')->nullable()     // fallback jika tidak ada relasi
                ->comment('Nama bebas (untuk lembaga atau penerima luar)');
            $table->string('nama_penghargaan');
            $table->string('pemberi');                      // nama instansi pemberi
            $table->enum('tingkat', ['lokal', 'regional', 'nasional', 'internasional'])->default('lokal');
            $table->integer('tahun');
            $table->date('tanggal')->nullable();
            $table->string('dokumen_url')->nullable();      // scan sertifikat/piagam
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['penerima_tipe', 'penerima_id'], 'idx_penerima');
        });

        // Butir 65: Keikutsertaan Ujian Nasional / Asesmen
        Schema::create('keikutsertaan_ujian_nasional', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->enum('jenis', ['UN', 'UNPK', 'Asesmen_Nasional', 'Evaluasi_Akhir'])->default('UNPK');
            $table->string('program_pendidikan')->nullable(); // Paket A, B, C
            $table->integer('jumlah_peserta')->default(0);
            $table->integer('jumlah_lulus')->default(0);
            $table->decimal('persentase_kelulusan', 5, 2)->virtualAs('IF(jumlah_peserta > 0, ROUND(jumlah_lulus / jumlah_peserta * 100, 2), 0)');
            $table->string('dokumen_url')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keikutsertaan_ujian_nasional');
        Schema::dropIfExists('penghargaan');
    }
};
