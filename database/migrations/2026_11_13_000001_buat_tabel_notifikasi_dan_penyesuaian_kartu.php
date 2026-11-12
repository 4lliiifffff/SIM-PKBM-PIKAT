<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('kartu_pelajar_digital') && Schema::hasColumn('kartu_pelajar_digital', 'token_qr')) {
            Schema::table('kartu_pelajar_digital', function (Blueprint $table) {
                $table->string('token_qr')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
