<?php

declare(strict_types=1);

namespace App\Http\Requests\PMB;

use Illuminate\Foundation\Http\FormRequest;

class SimpanPendaftaranPmbRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16'],
            'nisn' => ['nullable', 'digits:10'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'nomor_wa' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\s\-()]+$/'],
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
        ];

        if ($this->routeIs('pmb.daftar.simpan')) {
            $rules['kategori_pendaftar'] = ['required', 'in:calon_murid,calon_siswa,orang_tua'];
        } else {
            $rules['kategori_pendaftar'] = ['nullable', 'in:calon_murid,calon_siswa,orang_tua'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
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
        ];
    }
}
