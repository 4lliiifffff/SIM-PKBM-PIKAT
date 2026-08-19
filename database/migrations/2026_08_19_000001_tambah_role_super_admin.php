<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Tambah nilai enum 'super_admin' pada kolom peran tabel pengguna.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('super_admin', 'admin', 'tutor', 'peserta_didik', 'orang_tua') NOT NULL DEFAULT 'peserta_didik'");
        }
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'tutor', 'peserta_didik', 'orang_tua') NOT NULL DEFAULT 'peserta_didik'");
        }
    }
};
