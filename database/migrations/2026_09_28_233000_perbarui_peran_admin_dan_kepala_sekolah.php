<?php

declare(strict_types=1);

use App\Models\Pengguna;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Perbarui enum peran pengguna untuk mendukung 'admin' (pengganti super_admin)
     * dan 'kepala_sekolah' (pengganti admin lama) agar selaras dengan SSO Presensi.
     */
    public function up(): void
    {
        // 1. Perluas enum peran pada tabel pengguna (MySQL)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'kepala_sekolah', 'super_admin', 'tutor', 'peserta_didik', 'orang_tua', 'asesor') NOT NULL DEFAULT 'peserta_didik'");
        }

        // 2. Migrasikan data pengguna yang ada
        // Akun admin lama menjadi kepala_sekolah
        DB::table('pengguna')->where('peran', 'admin')->update(['peran' => 'kepala_sekolah']);
        // Akun super_admin lama menjadi admin
        DB::table('pengguna')->where('peran', 'super_admin')->update(['peran' => 'admin']);

        // 3. Daftarkan / perbarui Spatie Roles
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'asesor', 'guard_name' => 'web']);

        // 4. Sinkronkan model_has_roles jika tabel relasi spatie ada
        $adminUsers = DB::table('pengguna')->where('peran', 'admin')->pluck('id');
        $kepalaUsers = DB::table('pengguna')->where('peran', 'kepala_sekolah')->pluck('id');

        $adminRole = Role::where('name', 'admin')->first();
        $kepalaRole = Role::where('name', 'kepala_sekolah')->first();

        if ($adminRole) {
            foreach ($adminUsers as $userId) {
                DB::table('model_has_roles')->updateOrInsert(
                    ['model_type' => Pengguna::class, 'model_id' => $userId],
                    ['role_id' => $adminRole->id]
                );
            }
        }

        if ($kepalaRole) {
            foreach ($kepalaUsers as $userId) {
                DB::table('model_has_roles')->updateOrInsert(
                    ['model_type' => Pengguna::class, 'model_id' => $userId],
                    ['role_id' => $kepalaRole->id]
                );
            }
        }
    }

    /**
     * Kembalikan migrasi.
     */
    public function down(): void
    {
        DB::table('pengguna')->where('peran', 'admin')->update(['peran' => 'super_admin']);
        DB::table('pengguna')->where('peran', 'kepala_sekolah')->update(['peran' => 'admin']);
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('super_admin', 'admin', 'tutor', 'peserta_didik', 'orang_tua', 'asesor') NOT NULL DEFAULT 'peserta_didik'");
        }
    }
};
