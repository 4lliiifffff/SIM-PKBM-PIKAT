<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pendaftaran_pmb', function (Blueprint $table) {
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
        });

        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->foreignId('wali_id')->nullable()->constrained('pengguna')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peserta_didik', function (Blueprint $table) {
            $table->dropForeign(['wali_id']);
            $table->dropColumn('wali_id');
        });

        Schema::table('pendaftaran_pmb', function (Blueprint $table) {
            $table->dropForeign(['pengguna_id']);
            $table->dropColumn('pengguna_id');
        });
    }
};
