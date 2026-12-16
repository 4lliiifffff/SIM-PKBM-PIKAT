<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Keuangan\LayananPenangguhanMurid;
use Illuminate\Console\Command;

class EvaluasiPenangguhanTagihanCommand extends Command
{
    /**
     * Nama dan signature perintah Artisan.
     */
    protected $signature = 'tagihan:evaluasi-penangguhan {--tanggal= : Tanggal acuan evaluasi (format YYYY-MM-DD)}';

    /**
     * Deskripsi perintah Artisan.
     */
    protected $description = 'Evaluasi otomatis penangguhan dan pemulihan akun murid berdasarkan status pembayaran tagihan 1 semester.';

    public function handle(LayananPenangguhanMurid $layanan): int
    {
        $tanggalOption = $this->option('tanggal');
        $tanggalAcuan = $tanggalOption ? \Carbon\Carbon::parse((string) $tanggalOption) : now();

        $hasil = $layanan->evaluasiSemuaMuridAktif($tanggalAcuan);

        $this->info('Evaluasi penangguhan tagihan semester selesai.');
        $this->line("- Murid dievaluasi   : {$hasil['dievaluasi']}");
        $this->line("- Baru ditangguhkan  : {$hasil['baru_ditangguhkan']}");
        $this->line("- Dipulihkan aktif   : {$hasil['dipulihkan']}");
        $this->line("- Total ditangguhkan : {$hasil['total_ditangguhkan']}");

        return self::SUCCESS;
    }
}
