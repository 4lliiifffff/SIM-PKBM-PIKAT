<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan relasi tutor pembimbing (pengampuan langsung) pada tabel peserta_didik.
     */
    public function up(): void
    {
        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->foreignId('tutor_id')->nullable()->after('pengguna_id')->constrained('pengguna')->nullOnDelete();
        });
    }

    /**
     * Membatalkan perubahan.
     */
    public function down(): void
    {
        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->dropForeign(['tutor_id']);
            $table->dropColumn('tutor_id');
        });
    }
};
