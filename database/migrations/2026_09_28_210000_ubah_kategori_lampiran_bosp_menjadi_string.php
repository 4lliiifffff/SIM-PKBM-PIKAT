<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Ubah kolom kategori_lampiran dari ENUM menjadi VARCHAR(100)
     * pada MySQL fisik agar mendukung penambahan kategori kustom dinamis tanpa batasan.
     */
    public function up(): void
    {
        if (Schema::hasTable('bosp_lampiran_pdf') && DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `bosp_lampiran_pdf` MODIFY `kategori_lampiran` VARCHAR(100) NOT NULL;');
        }
    }

    /**
     * Kembalikan perubahan migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('bosp_lampiran_pdf') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `bosp_lampiran_pdf` MODIFY `kategori_lampiran` ENUM('sk_tim','sptjm','rkas','rekening_bank','kuitansi_nota','setor_pajak','bast_dokumentasi','lainnya') NOT NULL;");
        }
    }
};
