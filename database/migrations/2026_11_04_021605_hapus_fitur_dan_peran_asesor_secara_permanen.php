<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Menghapus tabel penilaian akreditasi asesor,
     * mencabut peran Spatie asesor, dan menstandarisasikan enum peran pengguna
     * menjadi 5 peran resmi SIMPIKAT: admin, kepala_sekolah, tutor, murid, orang_tua.
     */
    public function up(): void
    {
        // 1. Hapus tabel penilaian_akreditasi_asesor jika ada
        Schema::dropIfExists('penilaian_akreditasi_asesor');

        // 2. Alihkan data pengguna jika masih ada yang berstatus peran 'asesor'
        DB::table('pengguna')->where('peran', 'asesor')->delete();

        // 3. Hapus Spatie Role 'asesor'
        $roleAsesor = Role::where('name', 'asesor')->first();
        if ($roleAsesor) {
            DB::table('model_has_roles')->where('role_id', $roleAsesor->id)->delete();
            $roleAsesor->delete();
        }

        // 4. Perbarui enum peran pengguna menjadi tepat 5 peran resmi
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'kepala_sekolah', 'tutor', 'murid', 'orang_tua') NOT NULL DEFAULT 'murid'");
        }
    }

    /**
     * Kembalikan migrasi jika diperlukan.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua') NOT NULL DEFAULT 'murid'");
        }
    }
};
