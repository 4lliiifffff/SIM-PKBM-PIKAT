<?php

declare(strict_types=1);

namespace App\Jobs\Kearsipan;

use App\Services\Kearsipan\LayananEkstraksiDokumenTerpadu;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class EkstraksiTeksDokumenJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 180;

    /**
     * Buat instance job ekstraksi teks kearsipan baru.
     */
    public function __construct(
        public Model $model,
        public string $pathBerkas,
        public array $opsi = []
    ) {}

    /**
     * Eksekusi ekstraksi teks dan OCR kearsipan di latar belakang.
     */
    public function handle(LayananEkstraksiDokumenTerpadu $ekstraktor): void
    {
        try {
            $ekstraktor->ekstrakDanSimpanKeModel($this->model, $this->pathBerkas, $this->opsi);
        } catch (\Throwable $e) {
            Log::warning("EkstraksiTeksDokumenJob gagal mengekstrak berkas [{$this->pathBerkas}]: ".$e->getMessage());
        }
    }
}
