<?php

declare(strict_types=1);

namespace App\Jobs\Bosp;

use App\Models\BospBundelTahunan;
use App\Models\LogAudit;
use App\Services\LayananPenggabungPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class KompilasiBundelBospJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Jumlah percobaan maksimal sebelum job dianggap gagal.
     */
    public int $tries = 3;

    /**
     * Batas waktu eksekusi job dalam detik (5 menit untuk penggabungan dokumen tebal).
     */
    public int $timeout = 300;

    /**
     * Buat instance job kompilasi bundel BOSP baru.
     */
    public function __construct(
        public int $tahun,
        public array $berkasPayload,
        public array $metadata,
        public ?int $userId = null
    ) {}

    /**
     * Eksekusi proses kompilasi bundel PDF di antrean latar belakang.
     */
    public function handle(LayananPenggabungPdf $mergerService): void
    {
        try {
            // Perbarui status draf awal sebelum kompilasi
            BospBundelTahunan::updateOrCreate(
                ['tahun_anggaran' => $this->tahun, 'tahap' => 'tahunan'],
                [
                    'nama_bundel' => "Bundel Lengkap LPJ Kesetaraan {$this->tahun}",
                    'status_kelengkapan' => 'draf',
                    'dikompilasi_oleh' => $this->userId,
                ]
            );

            // Eksekusi penggabungan berkas PDF dengan cover dinamis
            $hasilKompilasi = $mergerService->gabungkanPdf($this->berkasPayload, $this->metadata);

            // Simpan hasil kompilasi ke catatan basis data & ajukan ke Kepala Sekolah untuk pengesahan
            $bundel = BospBundelTahunan::updateOrCreate(
                ['tahun_anggaran' => $this->tahun, 'tahap' => 'tahunan'],
                [
                    'nama_bundel' => "Bundel Lengkap LPJ Kesetaraan {$this->tahun}",
                    'file_bundel_pdf_path' => $hasilKompilasi['file_path'],
                    'total_halaman' => $hasilKompilasi['total_halaman'],
                    'total_lampiran_digabung' => count($this->berkasPayload),
                    'ukuran_file_byte' => $hasilKompilasi['ukuran_byte'],
                    'status_kelengkapan' => 'lengkap',
                    'status_pengesahan_kepsek' => 'menunggu',
                    'catatan_kepsek' => null,
                    'metadata_cover' => $this->metadata,
                    'tanggal_kompilasi' => now(),
                    'dikompilasi_oleh' => $this->userId,
                ]
            );

            hapus_cache_badge_kepala_sekolah();

            try {
                $daftarKepsek = \App\Models\Pengguna::where('peran', 'kepala_sekolah')
                    ->where('status', 'aktif')
                    ->get();
                foreach ($daftarKepsek as $kepsek) {
                    $kepsek->notify(new \App\Notifications\NotifikasiSistem(
                        judul: "Bundel LPJ BOSP {$this->tahun} Menunggu Pengesahan",
                        pesan: "Kompilasi {$bundel->total_lampiran_digabung} berkas ({$bundel->total_halaman} halaman) telah selesai dan siap ditinjau serta disahkan oleh Kepala Sekolah.",
                        tautan: route('kepala_sekolah.persetujuan.index', ['tab' => 'bosp']),
                        kategori: 'keuangan'
                    ));
                }
            } catch (\Throwable) {
            }

            LogAudit::catat(
                'gabungkan_bundel_bosp',
                "Menggabungkan {$bundel->total_lampiran_digabung} lampiran PDF menjadi 1 file bundel LPJ {$this->tahun} ({$bundel->total_halaman} Halaman) dengan cover dinamis"
            );
        } catch (\Throwable $e) {
            Log::error("KompilasiBundelBospJob gagal untuk Tahun {$this->tahun}: ".$e->getMessage(), [
                'exception' => $e,
            ]);

            BospBundelTahunan::updateOrCreate(
                ['tahun_anggaran' => $this->tahun, 'tahap' => 'tahunan'],
                [
                    'nama_bundel' => "Bundel Lengkap LPJ Kesetaraan {$this->tahun}",
                    'status_kelengkapan' => 'draf',
                    'dikompilasi_oleh' => $this->userId,
                ]
            );

            throw $e;
        }
    }
}
