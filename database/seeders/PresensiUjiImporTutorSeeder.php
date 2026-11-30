<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\PenggajianTutor;
use App\Models\Pengguna;
use App\Models\SkPenggajianTutor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class PresensiUjiImporTutorSeeder extends Seeder
{
    /**
     * Seeder pasangan di SIMPIKAT untuk uji coba impor data kehadiran mengajar (KBM)
     * dan rapat tutor dari Presensi Pikat (SimpikatPayrollUjiSeeder).
     *
     * Jalankan di folder simpikat:
     * php artisan db:seed --class=PresensiUjiImporTutorSeeder
     */
    public function run(): void
    {
        $this->call([
            SkPenggajianTutorSeeder::class,
        ]);

        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $tutor = Pengguna::updateOrCreate(
            ['email' => 'ahmad.tutor.simpikat@pkbmpikat.sch.id'],
            [
                'nama' => 'Ahmad Fauzi, S.Pd.',
                'nama_pengguna' => 'ahmad_fauzi_uji',
                'kata_sandi' => Hash::make('password123'),
                'peran' => 'tutor',
                'status' => 'aktif',
            ]
        );

        if (! $tutor->hasRole('tutor')) {
            $tutor->assignRole('tutor');
        }

        $skAktif = SkPenggajianTutor::where('is_aktif', true)->latest('id')->firstOrFail();

        $now = Carbon::now('Asia/Jakarta');
        $penggajian = PenggajianTutor::firstOrCreate(
            [
                'tutor_id' => $tutor->id,
                'periode_bulan' => $now->month,
                'periode_tahun' => $now->year,
            ],
            [
                'sk_penggajian_tutor_id' => $skAktif->id,
                'status' => 'draf',
            ]
        );

        if ($this->command) {
            $periode = sprintf('%04d-%02d', $now->year, $now->month);
            $this->command->info("Tutor uji 'Ahmad Fauzi, S.Pd.' & draf penggajian {$periode} siap di SIMPIKAT!");
            $this->command->line("  ID Pengguna SIMPIKAT : {$tutor->id} (ahmad.tutor.simpikat@pkbmpikat.sch.id)");
            $this->command->line("  ID Draf Penggajian   : {$penggajian->id} (Status: {$penggajian->status})");
        }
    }
}
