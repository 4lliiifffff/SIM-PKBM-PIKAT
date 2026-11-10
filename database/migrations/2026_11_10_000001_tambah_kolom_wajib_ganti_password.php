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
        if (! Schema::hasColumn('pengguna', 'wajib_ganti_password')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->boolean('wajib_ganti_password')->default(false)->after('status')->comment('Penanda bahwa pengguna wajib mengganti kata sandi sementara saat login pertama');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pengguna', 'wajib_ganti_password')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->dropColumn('wajib_ganti_password');
            });
        }
    }
};

