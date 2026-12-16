<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\BospLampiranPdf;
use App\Models\DokumenAkreditasi;
use App\Models\InventarisPeralatan;
use App\Models\KeuanganTransaksiKas;
use App\Models\MitraKerjasama;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\Rombel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller untuk pencarian dokumen dan data terpadu (Spotlight Search Ctrl+K).
 */
class PencarianGlobalAdminController extends Controller
{
    /**
     * Jalankan pencarian global lintas seluruh modul sistem.
     */
    public function cari(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $user = auth()->user();
        $isKepsek = $user !== null && $user->isKepalaSekolah() && ! $user->isAdmin();
        $isAsesor = $user !== null && $user->isAsesor() && ! $user->isAdmin();

        if (mb_strlen($q) < 2) {
            return response()->json([
                'kata_kunci' => $q,
                'total_hasil' => 0,
                'kategori' => [],
            ]);
        }

        $hasil = [
            'buku_induk' => [],
            'pmb' => [],
            'tutor' => [],
            'rombel' => [],
            'bosp' => [],
            'akreditasi' => [],
            'kemitraan' => [],
            'keuangan' => [],
            'akademik' => [],
            'sarpras' => [],
        ];

        // 1. Pencarian Super Lengkap Buku Induk Murid (Dikecualikan untuk Asesor demi privasi PII)
        if (! $isAsesor) {
            $murid = Murid::cariCepat($q, [
            'nama_lengkap', 'nama_panggilan', 'nik', 'nisn', 'nomor_register', 'nomor_induk',
            'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'nomor_wa', 'email', 'alamat_lengkap', 'daerah_asal',
            'nama_ayah', 'pekerjaan_ayah', 'telepon_ayah',
            'nama_ibu', 'pekerjaan_ibu', 'telepon_ibu',
            'nama_wali', 'pekerjaan_wali', 'telepon_wali',
            'pendidikan_sebelumnya_lulusan', 'pindahan_dari_sekolah', 'pendidikan_sebelumnya_nomor_sttb',
            'akhir_pendidikan_nomor_sttb', 'beasiswa_dari_1', 'beasiswa_dari_2',
            'kelainan_jasmani', 'penyakit_diderita',
        ], 8);

        foreach ($murid as $item) {
            $subtextParts = [];
            $alasanCocok = null;

            // Deteksi kecocokan spesifik untuk informasi kontekstual yang jelas
            if ($item->nama_ayah && mb_stripos($item->nama_ayah, $q) !== false) {
                $alasanCocok = 'Ayah: '.$item->nama_ayah;
            } elseif ($item->nama_ibu && mb_stripos($item->nama_ibu, $q) !== false) {
                $alasanCocok = 'Ibu: '.$item->nama_ibu;
            } elseif ($item->nama_wali && mb_stripos($item->nama_wali, $q) !== false) {
                $alasanCocok = 'Wali: '.$item->nama_wali;
            } elseif ($item->pendidikan_sebelumnya_lulusan && mb_stripos($item->pendidikan_sebelumnya_lulusan, $q) !== false) {
                $alasanCocok = 'Asal Sekolah: '.$item->pendidikan_sebelumnya_lulusan;
            } elseif ($item->pendidikan_sebelumnya_nomor_sttb && mb_stripos($item->pendidikan_sebelumnya_nomor_sttb, $q) !== false) {
                $alasanCocok = 'No Ijazah: '.$item->pendidikan_sebelumnya_nomor_sttb;
            } elseif ($item->beasiswa_dari_1 && mb_stripos($item->beasiswa_dari_1, $q) !== false) {
                $alasanCocok = 'Beasiswa: '.$item->beasiswa_dari_1;
            } elseif ($item->nomor_wa && mb_stripos($item->nomor_wa, $q) !== false) {
                $alasanCocok = 'WA: '.$item->nomor_wa;
            } elseif ($item->alamat_lengkap && mb_stripos($item->alamat_lengkap, $q) !== false) {
                $alasanCocok = 'Domisili: '.$this->buatCuplikanTeks($item->alamat_lengkap, $q, 60);
            }

            if ($item->program_pendidikan) {
                $subtextParts[] = $item->program_pendidikan.' ('.($item->tingkat_kelas ?: 'Umum').')';
            }
            if ($alasanCocok) {
                $subtextParts[] = $alasanCocok;
            } else {
                if ($item->nama_ayah) {
                    $subtextParts[] = 'Ayah: '.$item->nama_ayah;
                } elseif ($item->nama_ibu) {
                    $subtextParts[] = 'Ibu: '.$item->nama_ibu;
                }
                if ($item->pendidikan_sebelumnya_lulusan) {
                    $subtextParts[] = 'Asal: '.$item->pendidikan_sebelumnya_lulusan;
                }
            }

            $hasil['buku_induk'][] = [
                'id' => $item->id,
                'judul' => $item->nama_lengkap,
                'kode' => $item->nomor_register ?: ($item->nisn ?: 'NISN: -'),
                'subtext' => implode(' • ', $subtextParts),
                'url' => $isKepsek
                    ? route('kepala_sekolah.kesiswaan.detail', $item->id, false)
                    : route('admin.buku_induk.tampil', $item->id, false),
                'kategori' => 'Buku Induk Murid',
                'ikon' => 'user',
            ];
            }

            // 2. Pencarian Pendaftar Calon Murid Baru (PMB Online)
            $pmb = PendaftaranPmb::cariCepat($q, [
                'nomor_pendaftaran', 'nama_lengkap', 'nomor_wa', 'tujuan_program', 'daerah_asal', 'domisili_saat_ini', 'catatan_pmb',
            ], 5);

            foreach ($pmb as $item) {
                $hasil['pmb'][] = [
                    'id' => $item->id,
                    'judul' => $item->nama_lengkap,
                    'kode' => $item->nomor_pendaftaran.' • Status: '.ucfirst($item->status ?: 'Menunggu Verifikasi'),
                    'subtext' => 'Program: '.($item->tujuan_program ?: 'Kesetaraan').($item->nomor_wa ? " • WA: {$item->nomor_wa}" : '').($item->daerah_asal ? " • Asal: {$item->daerah_asal}" : ''),
                    'url' => $isKepsek
                        ? route('kepala_sekolah.kesiswaan.index', ['tab' => 'pmb'], false)
                        : route('admin.pmb.index', [], false),
                    'kategori' => 'Pendaftaran Murid Baru (PMB)',
                    'ikon' => 'user-plus',
                ];
            }
        }

        // 3. Pencarian Pendidik, Tutor & Tenaga Kependidikan (PTK)
        $tutor = Pengguna::cariCepat($q, [
            'nama', 'nama_pengguna', 'email', 'nomor_nuptk', 'gelar_akademik', 'pendidikan_terakhir', 'institusi_pendidikan',
        ], 5);

        foreach ($tutor as $item) {
            if ($isAsesor && ! in_array($item->peran, ['tutor', 'admin', 'kepala_sekolah'], true)) {
                continue;
            }
            $labelPeran = $item->label_peran;
            $kode = ($item->nomor_nuptk ? "NUPTK: {$item->nomor_nuptk} • " : '').$labelPeran;
            $subtext = ($item->gelar_akademik ? "Gelar: {$item->gelar_akademik} • " : '').($item->pendidikan_terakhir ? "Pendidikan: {$item->pendidikan_terakhir}" : ($isAsesor ? 'Pendidik / Tenaga Kependidikan' : ($item->email ?: 'Pengguna SIMPIKAT')));

            $hasil['tutor'][] = [
                'id' => $item->id,
                'judul' => $item->nama,
                'kode' => $kode,
                'subtext' => $subtext,
                'url' => $isAsesor
                    ? route('asesor.ptk_sarpras', ['tab' => $item->peran === 'tutor' ? 'pendidik' : 'tendik'], false)
                    : ($isKepsek
                        ? route('kepala_sekolah.akademik', ['tab' => 'ptk'], false)
                        : route('admin.pengguna.index', [], false)),
                'kategori' => 'Pendidik & Tenaga Kependidikan',
                'ikon' => 'academic-cap',
            ];
        }

        // 4. Pencarian Rombongan Belajar (Rombel & Kelas Kesetaraan)
        $rombel = Rombel::cariCepat($q, [
            'nama_rombel', 'program', 'tingkat', 'pola_kelas',
        ], 4);

        foreach ($rombel as $item) {
            $wali = $item->waliTutor ? $item->waliTutor->nama : 'Belum Ditugaskan';
            $hasil['rombel'][] = [
                'id' => $item->id,
                'judul' => $item->nama_rombel,
                'kode' => "Program {$item->program} • Tingkat {$item->tingkat}",
                'subtext' => "Wali Tutor: {$wali} • Pola: ".ucfirst($item->pola_kelas ?: 'Reguler'),
                'url' => $isAsesor
                    ? route('asesor.kurikulum', ['tab' => 'kehadiran'], false)
                    : ($isKepsek
                        ? route('kepala_sekolah.akademik', [], false)
                        : route('admin.akademik.index', [], false)),
                'kategori' => 'Rombongan Belajar & Kelas',
                'ikon' => 'user-group',
            ];
        }

        // 5. Pencarian Dokumen BOSP (Judul, No Kuitansi, Nama Rekanan, Rincian Barang, dan Isi Teks Dokumen)
        $bosp = BospLampiranPdf::cariCepat($q, [
            'judul_dokumen', 'nomor_surat_berkas', 'nama_rekanan', 'rincian_item', 'isi_teks_dokumen', 'kategori_lampiran',
        ], 6);

        foreach ($bosp as $item) {
            $snippet = $this->buatCuplikanTeks($item->isi_teks_dokumen ?: ($item->rincian_item ?: $item->nama_rekanan), $q);

            $hasil['bosp'][] = [
                'id' => $item->id,
                'judul' => $item->judul_dokumen,
                'kode' => $item->nomor_surat_berkas ?: 'Tahun '.$item->tahun_anggaran,
                'subtext' => $snippet ?: ($item->nama_rekanan ? "Rekanan: {$item->nama_rekanan}" : "Kategori: {$item->label_kategori}"),
                'url' => $isAsesor
                    ? route('asesor.pembiayaan_penilaian', ['tab' => 'pembiayaan'], false)
                    : ($isKepsek
                        ? route('kepala_sekolah.keuangan', ['tab' => 'bosp', 'tahun' => $item->tahun_anggaran], false)
                        : route('admin.bosp.index', ['tahun' => $item->tahun_anggaran, 'tahap' => $item->tahap], false)),
                'unduh_url' => $isAsesor
                    ? route('asesor.berkas.buka', ['modul' => 'bosp-lampiran', 'id' => $item->id], false)
                    : $item->file_url,
                'kategori' => 'Dokumen & Kuitansi BOSP',
                'ikon' => 'document-text',
            ];
        }

        // 6. Pencarian Bukti Fisik Akreditasi 8 Standar (Standar, Butir, Judul, Isi Dokumen)
        $akreditasi = DokumenAkreditasi::cariCepat($q, [
            'judul', 'deskripsi', 'catatan_admin', 'isi_teks_dokumen',
        ], 6);

        foreach ($akreditasi as $item) {
            $snippet = $this->buatCuplikanTeks($item->isi_teks_dokumen ?: $item->deskripsi, $q);

            $hasil['akreditasi'][] = [
                'id' => $item->id,
                'judul' => $item->judul ?: "Bukti Fisik Butir ke-{$item->butir_ke}",
                'kode' => "Standar {$item->standar} • Butir {$item->butir_ke}",
                'subtext' => $snippet ?: ($item->deskripsi ?: 'Bukti fisik akreditasi terverifikasi.'),
                'url' => $isAsesor
                    ? route('asesor.butir', [], false)
                    : ($isKepsek
                        ? route('kepala_sekolah.akreditasi', [], false)
                        : route('admin.akreditasi.dashboard', [], false)),
                'unduh_url' => $item->file_url
                    ? ($isAsesor ? route('asesor.dokumen.buka', $item->id, false) : asset('storage/'.$item->file_url))
                    : null,
                'kategori' => 'Bukti Fisik 8 Standar Akreditasi',
                'ikon' => 'shield-check',
            ];
        }

        // 7. Pencarian Kemitraan & Naskah Kerjasama MoU
        $mitra = MitraKerjasama::cariCepat($q, [
            'nama_mitra', 'nomor_mou', 'jenis_kerjasama', 'keterangan', 'isi_teks_dokumen',
        ], 5);

        foreach ($mitra as $item) {
            $snippet = $this->buatCuplikanTeks($item->isi_teks_dokumen ?: $item->keterangan, $q);

            $hasil['kemitraan'][] = [
                'id' => $item->id,
                'judul' => $item->nama_mitra,
                'kode' => $item->nomor_mou ?: ($item->jenis_kerjasama ?: 'Kemitraan PKBM'),
                'subtext' => $snippet ?: ($item->keterangan ?: 'Perjanjian Kerjasama Status: '.ucfirst($item->status ?? 'Aktif')),
                'url' => $isAsesor
                    ? route('asesor.pengelolaan', ['tab' => 'mitra'], false)
                    : ($isKepsek
                        ? route('kepala_sekolah.akreditasi', [], false)
                        : route('admin.akreditasi.mitra_kerjasama', [], false)),
                'unduh_url' => $item->dokumen_mou_url
                    ? ($isAsesor ? route('asesor.berkas.buka', ['modul' => 'mitra', 'id' => $item->id], false) : asset('storage/'.$item->dokumen_mou_url))
                    : null,
                'kategori' => 'Naskah Kerjasama & MoU Lembaga',
                'ikon' => 'handshake',
            ];
        }

        // 8. Pencarian Buku Kas & Kuitansi Keuangan (Dikecualikan untuk Asesor agar terfokus pada ringkasan akreditasi & BOSP)
        if (! $isAsesor) {
            $kas = KeuanganTransaksiKas::cariCepat($q, [
                'nomor_transaksi', 'label_kategori', 'keterangan', 'nama_pihak',
            ], 5);

            foreach ($kas as $item) {
                $hasil['keuangan'][] = [
                    'id' => $item->id,
                    'judul' => ($item->jenis === 'masuk' ? '[KAS MASUK] ' : '[KAS KELUAR] ').($item->label_kategori ?: 'Transaksi Kas'),
                    'kode' => $item->nomor_transaksi.' • Rp '.number_format((float) $item->nominal, 0, ',', '.'),
                    'subtext' => $item->keterangan.($item->nama_pihak ? " (Pihak: {$item->nama_pihak})" : ''),
                    'url' => $isKepsek
                        ? route('kepala_sekolah.keuangan', ['tab' => 'kas_harian'], false)
                        : route('admin.keuangan.index', [], false),
                    'kategori' => 'Buku Kas & Transaksi Keuangan',
                    'ikon' => 'banknotes',
                ];
            }
        }

        // 9. Pencarian Akademik & Modul Pembelajaran
        $bahan = BahanAjar::cariCepat($q, [
            'judul', 'jenis', 'pengarang', 'penerbit', 'isi_teks_dokumen',
        ], 4);

        foreach ($bahan as $item) {
            $snippet = $this->buatCuplikanTeks($item->isi_teks_dokumen ?: ($item->pengarang ? "Pengarang: {$item->pengarang}" : ''), $q);

            $hasil['akademik'][] = [
                'id' => $item->id,
                'judul' => $item->judul,
                'kode' => ($item->mataPelajaran ? $item->mataPelajaran->nama_mapel : 'Bahan Ajar').' • '.ucfirst($item->jenis ?: 'Modul'),
                'subtext' => $snippet ?: ($item->penerbit ? "Penerbit: {$item->penerbit}" : 'Modul materi kurikulum pembelajaran.'),
                'url' => $isAsesor
                    ? route('asesor.ptk_sarpras', ['tab' => 'bahan'], false)
                    : ($isKepsek
                        ? route('kepala_sekolah.akademik', [], false)
                        : route('admin.akreditasi.sarpras.index', [], false)),
                'unduh_url' => $item->dokumen_url
                    ? ($isAsesor ? route('asesor.berkas.buka', ['modul' => 'bahan-ajar', 'id' => $item->id], false) : asset('storage/'.$item->dokumen_url))
                    : null,
                'kategori' => 'Modul Ajar & Akademik',
                'ikon' => 'book-open',
            ];
        }

        // 10. Pencarian Sarana Prasarana & Inventaris
        $sarpras = InventarisPeralatan::cariCepat($q, [
            'nama_alat', 'kode_alat', 'kondisi', 'sumber_pengadaan', 'keterangan',
        ], 4);

        foreach ($sarpras as $item) {
            $hasil['sarpras'][] = [
                'id' => $item->id,
                'judul' => $item->nama_alat ?: 'Peralatan Inventaris',
                'kode' => ($item->kode_alat ?: 'ASET').' • Kondisi: '.ucfirst($item->kondisi ?: 'Baik'),
                'subtext' => 'Sumber: '.($item->sumber_pengadaan ?: 'Lembaga').($item->keterangan ? " • {$item->keterangan}" : ''),
                'url' => $isAsesor
                    ? route('asesor.ptk_sarpras', ['tab' => 'inventaris'], false)
                    : ($isKepsek
                        ? route('kepala_sekolah.akreditasi', [], false)
                        : route('admin.akreditasi.sarpras.index', [], false)),
                'kategori' => 'Sarana & Prasarana Inventaris',
                'ikon' => 'cube',
            ];
        }

        $totalHasil = count($hasil['buku_induk'])
            + count($hasil['pmb'])
            + count($hasil['tutor'])
            + count($hasil['rombel'])
            + count($hasil['bosp'])
            + count($hasil['akreditasi'])
            + count($hasil['kemitraan'])
            + count($hasil['keuangan'])
            + count($hasil['akademik'])
            + count($hasil['sarpras']);

        return response()->json([
            'kata_kunci' => $q,
            'total_hasil' => $totalHasil,
            'kategori' => $hasil,
        ]);
    }

    /**
     * Helper menghasilkan cuplikan kalimat yang memuat kata kunci pencarian.
     */
    protected function buatCuplikanTeks(?string $teks, string $kataKunci, int $panjang = 130): ?string
    {
        if (empty($teks)) {
            return null;
        }

        $posisi = mb_stripos($teks, $kataKunci);
        if ($posisi === false) {
            return mb_substr($teks, 0, $panjang).(mb_strlen($teks) > $panjang ? '...' : '');
        }

        $awal = max(0, $posisi - 45);
        $cuplikan = mb_substr($teks, $awal, $panjang);

        $prefix = $awal > 0 ? '...' : '';
        $suffix = (mb_strlen($teks) > ($awal + $panjang)) ? '...' : '';

        return $prefix.trim($cuplikan).$suffix;
    }
}
