<?php

declare(strict_types=1);

namespace App\Http\Requests\Publik;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request validation untuk formulir kontak publik.
 * Field yang wajib diisi berbeda berdasarkan kategori pengirim.
 */
class FormKontakRequest extends FormRequest
{
    /**
     * Semua pengguna publik diizinkan mengisi formulir.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi.
     */
    public function rules(): array
    {
        $kategori = $this->input('kategori');

        $aturan = [
            'kategori'    => ['required', 'in:calon_siswa,orang_tua,lembaga,umum'],
            'nama_pengirim' => ['required', 'string', 'max:100'],
            'nomor_wa'    => ['required', 'string', 'max:20', 'regex:/^[0-9\s\+\-\(\)]+$/'],
            'isi_pesan'   => ['nullable', 'string', 'max:2000'],
        ];

        // Field khusus untuk kategori calon siswa / orang tua
        if (in_array($kategori, ['calon_siswa', 'orang_tua'], true)) {
            $aturan = array_merge($aturan, [
                'daerah_asal'        => ['nullable', 'string', 'max:100'],
                'domisili_saat_ini'  => ['nullable', 'string', 'max:100'],
                'tanggal_lahir'      => ['nullable', 'date', 'before:today'],
                'apakah_luar_negeri' => ['sometimes', 'boolean'],
                'tujuan_program'     => ['required', 'string', 'in:Paket A,Paket B,Paket C,Kursus Vokasi,Lainnya'],
            ]);
        }

        // Field khusus untuk lembaga / umum
        if (in_array($kategori, ['lembaga', 'umum'], true)) {
            $aturan['nama_instansi'] = ['nullable', 'string', 'max:150'];
            $aturan['isi_pesan']     = ['required', 'string', 'max:2000'];
        }

        return $aturan;
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'kategori.required'      => 'Kategori pengirim wajib dipilih.',
            'kategori.in'            => 'Kategori pengirim tidak valid.',
            'nama_pengirim.required' => 'Nama lengkap wajib diisi.',
            'nama_pengirim.max'      => 'Nama maksimal 100 karakter.',
            'nomor_wa.required'      => 'Nomor WhatsApp wajib diisi.',
            'nomor_wa.regex'         => 'Format nomor WhatsApp tidak valid. Gunakan format: 0812xxxxxxxx atau +62812xxxxxxxx.',
            'tujuan_program.required'=> 'Program yang dituju wajib dipilih.',
            'tujuan_program.in'      => 'Program tidak tersedia. Pilih dari daftar yang tersedia.',
            'tanggal_lahir.date'     => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before'   => 'Tanggal lahir harus sebelum hari ini.',
            'isi_pesan.required'     => 'Isi pesan/pertanyaan wajib diisi.',
            'isi_pesan.max'          => 'Pesan maksimal 2000 karakter.',
        ];
    }
}
