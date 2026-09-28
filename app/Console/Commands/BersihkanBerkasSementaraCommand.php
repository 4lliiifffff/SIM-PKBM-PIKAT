<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BersihkanBerkasSementaraCommand extends Command
{
    /**
     * Nama dan signature perintah konsol.
     *
     * @var string
     */
    protected $signature = 'arsip:bersihkan-temp {--jam=24 : Hapus berkas sementara yang lebih lama dari N jam}';

    /**
     * Deskripsi perintah konsol dalam Bahasa Indonesia.
     *
     * @var string
     */
    protected $description = 'Membersihkan berkas sementara hasil ekspor PDF, Excel, dan ZIP arsip yang sudah kedaluwarsa.';

    /**
     * Eksekusi perintah konsol.
     */
    public function handle(): int
    {
        $jam = (int) $this->option('jam');
        $batasWaktu = now()->subHours($jam)->timestamp;

        $this->info("Memulai pembersihan berkas sementara yang dibuat lebih dari {$jam} jam lalu...");

        $direktoriList = [
            storage_path('app/temp'),
            storage_path('app/public/temp'),
            storage_path('app/public/exports'),
            storage_path('framework/cache/data'),
        ];

        $totalTerhapus = 0;
        $totalUkuranByte = 0;

        foreach ($direktoriList as $dir) {
            if (!File::isDirectory($dir)) {
                continue;
            }

            $files = File::allFiles($dir);
            foreach ($files as $file) {
                if ($file->getMTime() < $batasWaktu) {
                    $ukuran = $file->getSize();
                    if (File::delete($file->getRealPath())) {
                        $totalTerhapus++;
                        $totalUkuranByte += $ukuran;
                    }
                }
            }
        }

        $ukuranMB = round($totalUkuranByte / (1024 * 1024), 2);

        $this->info("✅ Pembersihan selesai:");
        $this->line("   - Berkas terhapus : {$totalTerhapus} berkas");
        $this->line("   - Kapasitas bebas : {$ukuranMB} MB");

        return Command::SUCCESS;
    }
}
