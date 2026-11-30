<?php

declare(strict_types=1);

use App\Models\BospKategori;
use App\Models\Faq;
use App\Models\GaleriMedia;
use App\Models\KeuanganKategoriLabel;
use App\Models\MataPelajaran;
use App\Models\ProfilPimpinan;
use App\Models\ProgramPendidikan;
use App\Models\StrukturOrganisasi;
use App\Models\TagihanEntitasTujuan;
use App\Services\LayananUrutan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Merapikan dan menormalisasi seluruh nomor urutan eksisting pada berbagai modul
     * agar unik dan sekuensial rapat (1, 2, 3, ..., N) tanpa duplikasi maupun celah.
     */
    public function up(): void
    {
        // 1. Galeri Media: pisahkan per tipe ('hero_slide' & 'foto_galeri')
        if (Schema::hasTable('galeri_media')) {
            $tipeList = GaleriMedia::query()->distinct()->pluck('tipe')->filter()->all();
            foreach ($tipeList as $tipe) {
                LayananUrutan::rapikanUrutan(GaleriMedia::class, ['tipe' => $tipe]);
            }
        }

        // 2. FAQ Publik
        if (Schema::hasTable('faq')) {
            LayananUrutan::rapikanUrutan(Faq::class);
        }

        // 3. Program Pendidikan
        if (Schema::hasTable('program_pendidikan')) {
            LayananUrutan::rapikanUrutan(ProgramPendidikan::class);
        }

        // 4. Mata Pelajaran: pisahkan per program
        if (Schema::hasTable('mata_pelajaran')) {
            $programList = MataPelajaran::query()->distinct()->pluck('program')->all();
            foreach ($programList as $program) {
                LayananUrutan::rapikanUrutan(MataPelajaran::class, ['program' => $program]);
            }
        }

        // 5. Profil Pimpinan & Struktur Organisasi (Akreditasi)
        if (Schema::hasTable('profil_pimpinan')) {
            LayananUrutan::rapikanUrutan(ProfilPimpinan::class);
        }

        if (Schema::hasTable('struktur_organisasi')) {
            LayananUrutan::rapikanUrutan(StrukturOrganisasi::class);
        }

        // 6. Kategori Lampiran BOSP
        if (Schema::hasTable('bosp_kategori')) {
            LayananUrutan::rapikanUrutan(BospKategori::class);
        }

        // 7. Kategori Label Keuangan: pisahkan per jenis ('masuk' & 'keluar')
        if (Schema::hasTable('keuangan_kategori_label')) {
            $jenisList = KeuanganKategoriLabel::query()->distinct()->pluck('jenis')->filter()->all();
            foreach ($jenisList as $jenis) {
                LayananUrutan::rapikanUrutan(KeuanganKategoriLabel::class, ['jenis' => $jenis]);
            }
        }

        // 8. Entitas Rekening Tujuan Tagihan
        if (Schema::hasTable('tagihan_entitas_tujuan')) {
            LayananUrutan::rapikanUrutan(TagihanEntitasTujuan::class);
        }
    }

    /**
     * Tidak perlu rollback untuk normalisasi data urutan yang aman.
     */
    public function down(): void
    {
        // Tidak ada perubahan skema kolom yang perlu dibatalkan.
    }
};
