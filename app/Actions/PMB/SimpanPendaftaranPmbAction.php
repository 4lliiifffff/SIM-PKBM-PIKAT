<?php

declare(strict_types=1);

namespace App\Actions\PMB;

use App\Models\DokumenMurid;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Notifications\NotifikasiSistem;
use Illuminate\Http\Request;

class SimpanPendaftaranPmbAction
{
    private const MAP_DOKUMEN = [
        'berkas_pasfoto' => 'pasfoto',
        'berkas_kk' => 'kk',
        'berkas_akta' => 'akta',
        'berkas_ktp_murid' => 'ktp_murid',
        'berkas_ktp_siswa' => 'ktp_murid',
        'berkas_ktp_ayah' => 'ktp_ayah',
        'berkas_ktp_ibu' => 'ktp_ibu',
        'berkas_ktp_wali' => 'ktp_wali',
        'berkas_ijazah' => 'ijazah_terakhir',
        'berkas_rapor' => 'rapor_sebelumnya',
        'berkas_surat_psikolog' => 'surat_psikolog',
    ];

    /**
     * Simpan pendaftaran PMB baru beserta berkas pendukung secara terpadu.
     */
    public function execute(Request $request, ?int $penggunaId = null, ?string $defaultKategori = null): PendaftaranPmb
    {
        $nomorPendaftaran = PendaftaranPmb::buatNomorPendaftaranUnik();
        $kategori = $defaultKategori ?? (string) $request->input('kategori_pendaftar', 'calon_murid');

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => $nomorPendaftaran,
            'nama_lengkap' => (string) $request->input('nama_lengkap'),
            'nik' => $request->input('nik') ?: null,
            'nisn' => $request->input('nisn') ?: null,
            'jenis_kelamin' => $request->input('jenis_kelamin') ?: null,
            'tempat_lahir' => $request->input('tempat_lahir') ?: null,
            'nomor_wa' => (string) $request->input('nomor_wa'),
            'kategori_pendaftar' => $kategori,
            'tujuan_program' => (string) $request->input('tujuan_program'),
            'daerah_asal' => (string) $request->input('daerah_asal'),
            'domisili_saat_ini' => (string) $request->input('domisili_saat_ini'),
            'nama_ayah' => $request->input('nama_ayah') ?: null,
            'nama_ibu' => $request->input('nama_ibu') ?: null,
            'nama_wali' => $request->input('nama_wali') ?: null,
            'tanggal_lahir' => $request->input('tanggal_lahir'),
            'apakah_luar_negeri' => $request->boolean('apakah_luar_negeri'),
            'catatan_pmb' => $request->input('catatan_pmb'),
            'status' => 'baru',
            'pengguna_id' => $penggunaId,
        ]);

        foreach (self::MAP_DOKUMEN as $inputName => $jenis) {
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                $namaBerkas = $file->getClientOriginalName();
                $format = $file->getClientOriginalExtension();
                $disk = ($jenis === 'pasfoto') ? 'public' : 'local';
                $path = $file->store('dokumen_pmb', $disk);

                DokumenMurid::create([
                    'pendaftaran_pmb_id' => $pmb->id,
                    'jenis_dokumen' => $jenis,
                    'nama_berkas' => $namaBerkas,
                    'path_berkas' => $path,
                    'format_berkas' => $format,
                ]);
            }
        }

        hapus_cache_badge_admin();

        try {
            $admins = Pengguna::where('peran', 'admin')->where('status', 'aktif')->get();
            foreach ($admins as $admin) {
                $admin->notify(new NotifikasiSistem(
                    judul: 'Pendaftaran PMB Baru: ' . $pmb->nama_lengkap,
                    pesan: "Nomor pendaftaran {$pmb->nomor_pendaftaran} ({$pmb->tujuan_program}) menunggu verifikasi berkas.",
                    tautan: route('admin.pmb.index', ['q' => $pmb->nomor_pendaftaran]),
                    kategori: 'pmb'
                ));
            }
        } catch (\Throwable) {
            // Abaikan bila tabel notifikasi belum siap pada environment pengujian tertentu
        }

        return $pmb;
    }
}
