<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SimpanTagihanRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak melakukan permintaan ini.
     */
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->peran, ['admin', 'super_admin', 'kepala_sekolah'], true);
    }

    /**
     * Aturan validasi untuk pembuatan atau pembaruan tagihan.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'tipe_target'         => $isUpdate ? ['nullable', 'in:single'] : ['required', 'in:single,rombel'],
            'peserta_didik_id'    => ['required_if:tipe_target,single', 'nullable', 'exists:peserta_didik,id'],
            'rombel_id'           => ['required_if:tipe_target,rombel', 'nullable', 'exists:rombel,id'],
            'judul_tagihan'       => ['required', 'string', 'max:150'],
            'kategori_label_id'   => ['nullable', 'exists:keuangan_kategori_label,id'],
            'nominal_tagihan'     => ['required', 'numeric', 'min:1000'],
            'tanggal_tagihan'     => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_tagihan'],
            'periode_bulan'       => ['nullable', 'integer', 'min:1', 'max:12'],
            'periode_tahun'       => ['nullable', 'integer', 'min:2020', 'max:2040'],
            'catatan_admin'       => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan kesalahan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'peserta_didik_id.required_if'    => 'Pilih warga belajar yang akan diberikan tagihan.',
            'rombel_id.required_if'            => 'Pilih rombel untuk penerbitan tagihan massal.',
            'judul_tagihan.required'           => 'Judul tagihan wajib diisi.',
            'nominal_tagihan.required'         => 'Nominal tagihan wajib diisi.',
            'nominal_tagihan.min'              => 'Nominal tagihan minimal Rp 1.000.',
            'tanggal_tagihan.required'         => 'Tanggal tagihan wajib ditentukan.',
            'tanggal_jatuh_tempo.required'     => 'Tanggal jatuh tempo wajib ditentukan.',
            'tanggal_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh mendahului tanggal tagihan.',
        ];
    }
}
