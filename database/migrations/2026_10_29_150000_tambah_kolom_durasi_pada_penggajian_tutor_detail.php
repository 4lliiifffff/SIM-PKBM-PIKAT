<?php

declare(strict_types=1);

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
        Schema::table('penggajian_tutor_detail', function (Blueprint $table) {
            $table->integer('durasi_menit')->nullable()->after('deskripsi');
            $table->boolean('is_abk')->default(false)->after('durasi_menit');
            $table->integer('jumlah_rombel')->default(1)->after('is_abk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penggajian_tutor_detail', function (Blueprint $table) {
            $table->dropColumn(['durasi_menit', 'is_abk', 'jumlah_rombel']);
        });
    }
};
