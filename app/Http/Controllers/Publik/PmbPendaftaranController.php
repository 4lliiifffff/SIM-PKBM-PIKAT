<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\DokumenMurid;
use App\Models\PendaftaranPmb;
use App\Models\ProgramPendidikan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PmbPendaftaranController extends Controller
{
    public function index(): View
    {
        $programs = ProgramPendidikan::where('is_aktif', true)->orderBy('urutan')->get();

        return view('publik.pmb.daftar', compact('programs'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16'],
            'nisn' => ['nullable', 'digits:10'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'nomor_wa' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\s\-()]+$/'],
            'kategori_pendaftar' => ['required', 'in:calon_murid,calon_siswa,orang_tua'],
            'tujuan_program' => ['required', 'string', 'max:255'],
            'daerah_asal' => ['required', 'string', 'max:255'],
            'domisili_saat_ini' => ['required', 'string', 'max:255'],
            'nama_ayah' => ['nullable', 'string', 'max:150'],
            'nama_ibu' => ['nullable', 'string', 'max:150'],
            'nama_wali' => ['nullable', 'string', 'max:150'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'apakah_luar_negeri' => ['nullable', 'boolean'],
            'catatan_pmb' => ['nullable', 'string', 'max:2000'],
            'berkas_pasfoto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'berkas_kk' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_akta' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_ktp_murid' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_ktp_siswa' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_ktp_ayah' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_ktp_ibu' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_ktp_wali' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_ijazah' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_rapor' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'berkas_surat_psikolog' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap calon murid wajib diisi.',
            'nik.digits' => 'NIK calon murid harus terdiri dari tepat 16 digit angka.',
            'nisn.digits' => 'NISN harus terdiri dari tepat 10 digit angka.',
            'jenis_kelamin.in' => 'Pilih jenis kelamin Laki-laki (L) atau Perempuan (P).',
            'nomor_wa.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'nomor_wa.regex' => 'Format nomor WhatsApp tidak valid. Masukkan nomor telepon yang benar.',
            'nomor_wa.min' => 'Nomor WhatsApp minimal 9 digit.',
            'kategori_pendaftar.required' => 'Pilih kategori pendaftar (calon murid atau orang tua/wali).',
            'tujuan_program.required' => 'Pilih program pendidikan yang dituju.',
            'daerah_asal.required' => 'Daerah asal wajib diisi.',
            'domisili_saat_ini.required' => 'Domisili saat ini wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir calon murid wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'berkas_pasfoto.mimes' => 'Pasfoto harus berformat JPG, JPEG, PNG, atau WebP.',
            'berkas_pasfoto.max' => 'Ukuran berkas pasfoto maksimal 5 MB.',
        ]);

        $nomorPendaftaran = PendaftaranPmb::buatNomorPendaftaranUnik();

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => $nomorPendaftaran,
            'nama_lengkap' => $request->nama_lengkap,
            'nik' => $request->nik ?: null,
            'nisn' => $request->nisn ?: null,
            'jenis_kelamin' => $request->jenis_kelamin ?: null,
            'tempat_lahir' => $request->tempat_lahir ?: null,
            'nomor_wa' => $request->nomor_wa,
            'kategori_pendaftar' => $request->kategori_pendaftar,
            'tujuan_program' => $request->tujuan_program,
            'daerah_asal' => $request->daerah_asal,
            'domisili_saat_ini' => $request->domisili_saat_ini,
            'nama_ayah' => $request->nama_ayah ?: null,
            'nama_ibu' => $request->nama_ibu ?: null,
            'nama_wali' => $request->nama_wali ?: null,
            'tanggal_lahir' => $request->tanggal_lahir,
            'apakah_luar_negeri' => $request->boolean('apakah_luar_negeri'),
            'catatan_pmb' => $request->catatan_pmb,
            'status' => 'baru',
            'pengguna_id' => null,
        ]);

        // Simpan Berkas Dokumen Pendukung PMB
        $mapDokumen = [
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

        foreach ($mapDokumen as $inputName => $jenis) {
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

        return view('publik.pmb.sukses', compact('pmb'));
    }
}
