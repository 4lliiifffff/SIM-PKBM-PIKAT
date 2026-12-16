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
        return auth()->check() && in_array(auth()->user()->peran, ['admin', 'kepala_sekolah'], true);
    }

    /**
     * Siapkan kompatibilitas nama input antara murid_id dan peserta_didik_id.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->filled('peserta_didik_id') && $this->filled('murid_id')) {
            $this->merge(['peserta_didik_id' => $this->input('murid_id')]);
        }

        if (! $this->filled('murid_id') && $this->filled('peserta_didik_id')) {
            $this->merge(['murid_id' => $this->input('peserta_didik_id')]);
        }

        if (! $this->filled('tipe_target') && ($this->filled('murid_id') || $this->filled('peserta_didik_id'))) {
            $this->merge(['tipe_target' => 'single']);
        }

        if ($this->has('nominal_tagihan') && ! is_numeric($this->input('nominal_tagihan'))) {
            $digit = preg_replace('/[^0-9]/', '', (string) $this->input('nominal_tagihan'));
            $this->merge(['nominal_tagihan' => $digit === '' ? null : (float) $digit]);
        }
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
            'tipe_target' => $isUpdate ? ['nullable', 'in:single'] : ['required', 'in:single,rombel'],
            'murid_id' => ['nullable', 'exists:murid,id'],
            'peserta_didik_id' => ['required_if:tipe_target,single', 'nullable', 'exists:murid,id'],
            'rombel_id' => ['required_if:tipe_target,rombel', 'nullable', 'exists:rombel,id'],
            'judul_tagihan' => ['required', 'string', 'max:150'],
            'kategori_label_id' => ['nullable', 'exists:keuangan_kategori_label,id'],
            'nominal_tagihan' => ['required', 'numeric', 'min:1000'],
            'tanggal_tagihan' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_tagihan'],
            'periode_bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
            'periode_tahun' => ['nullable', 'integer', 'min:2020', 'max:2040'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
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
            'peserta_didik_id.required_if' => 'Pilih murid yang akan diberikan tagihan.',
            'rombel_id.required_if' => 'Pilih rombel untuk penerbitan tagihan massal.',
            'judul_tagihan.required' => 'Judul tagihan wajib diisi.',
            'nominal_tagihan.required' => 'Nominal tagihan wajib diisi.',
            'nominal_tagihan.min' => 'Nominal tagihan minimal Rp 1.000.',
            'tanggal_tagihan.required' => 'Tanggal tagihan wajib ditentukan.',
            'tanggal_jatuh_tempo.required' => 'Tanggal jatuh tempo wajib ditentukan.',
            'tanggal_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh mendahului tanggal tagihan.',
        ];
    }
}
