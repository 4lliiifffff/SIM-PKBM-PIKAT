<?php

declare(strict_types=1);

use App\Models\Pengguna;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Menstandarisasikan enum peran pengguna dan Spatie Roles
     * menjadi tepat 6 role resmi: admin, kepala_sekolah, asesor, tutor, murid, orang_tua.
     */
    public function up(): void
    {
        // 1. Migrasikan data pengguna yang ada
        DB::table('pengguna')->where('peran', 'super_admin')->update(['peran' => 'admin']);
        DB::table('pengguna')->where('peran', 'peserta_didik')->update(['peran' => 'murid']);

        // 2. Perbarui enum peran pada tabel pengguna
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua') NOT NULL DEFAULT 'murid'");
        }

        // 3. Daftarkan 6 Spatie Roles resmi
        $enamRoleResmi = ['admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua'];
        foreach ($enamRoleResmi as $namaRole) {
            Role::firstOrCreate(['name' => $namaRole, 'guard_name' => 'web']);
        }

        // 4. Sinkronkan Spatie Roles untuk role lama super_admin & peserta_didik
        $roleMurid = Role::where('name', 'murid')->first();
        $roleAdmin = Role::where('name', 'admin')->first();

        $rolePesertaDidikLama = Role::where('name', 'peserta_didik')->first();
        if ($rolePesertaDidikLama && $roleMurid) {
            DB::table('model_has_roles')->where('role_id', $rolePesertaDidikLama->id)->update(['role_id' => $roleMurid->id]);
            $rolePesertaDidikLama->delete();
        }

        $roleSuperAdminLama = Role::where('name', 'super_admin')->first();
        if ($roleSuperAdminLama && $roleAdmin) {
            DB::table('model_has_roles')->where('role_id', $roleSuperAdminLama->id)->update(['role_id' => $roleAdmin->id]);
            $roleSuperAdminLama->delete();
        }

        // 5. Pastikan semua akun memiliki relasi Spatie role yang sesuai
        $semuaPengguna = DB::table('pengguna')->get();
        foreach ($semuaPengguna as $p) {
            $roleTarget = Role::where('name', $p->peran)->first();
            if ($roleTarget) {
                DB::table('model_has_roles')->updateOrInsert(
                    ['model_type' => Pengguna::class, 'model_id' => $p->id],
                    ['role_id' => $roleTarget->id]
                );
            }
        }
    }

    /**
     * Kembalikan migrasi.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengguna MODIFY COLUMN peran ENUM('admin', 'kepala_sekolah', 'super_admin', 'tutor', 'peserta_didik', 'murid', 'orang_tua', 'asesor') NOT NULL DEFAULT 'murid'");
        }
    }
};
