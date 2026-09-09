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
        Schema::table('dokumen_peserta_didik', function (Blueprint $table) {
            $table->unsignedBigInteger('peserta_didik_id')->nullable()->change();
            $table->foreignId('pendaftaran_pmb_id')
                ->nullable()
                ->after('peserta_didik_id')
                ->constrained('pendaftaran_pmb')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dokumen_peserta_didik', function (Blueprint $table) {
            $table->dropForeign(['pendaftaran_pmb_id']);
            $table->dropColumn('pendaftaran_pmb_id');
            $table->unsignedBigInteger('peserta_didik_id')->nullable(false)->change();
        });
    }
};
