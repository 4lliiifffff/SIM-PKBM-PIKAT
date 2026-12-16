<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom is_abk (Anak Berkebutuhan Khusus / Inklusi) pada tabel peserta_didik.
     */
    public function up(): void
    {
        Schema::table('peserta_didik', function (Blueprint $table) {
            if (! Schema::hasColumn('peserta_didik', 'is_abk')) {
                $table->boolean('is_abk')->default(false)->after('status_siswa');
            }
        });
    }

    /**
     * Membatalkan perubahan.
     */
    public function down(): void
    {
        Schema::table('peserta_didik', function (Blueprint $table) {
            if (Schema::hasColumn('peserta_didik', 'is_abk')) {
                $table->dropColumn('is_abk');
            }
        });
    }
};
