<?php

declare(strict_types=1);

namespace App\Http\Requests\OrangTua;

use Illuminate\Foundation\Http\FormRequest;

class KirimBuktiPembayaranRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak melakukan konfirmasi pembayaran.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->peran === 'orang_tua' || auth()->user()->hasRole('orang_tua'));
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nominal_dibayar') && ! is_numeric($this->input('nominal_dibayar'))) {
            $angka = preg_replace('/[^0-9]/', '', (string) $this->input('nominal_dibayar'));
            $this->merge([
                'nominal_dibayar' => $angka === '' ? null : (float) $angka,
            ]);
        }
    }

    /**
     * Aturan validasi konfirmasi pembayaran oleh orang tua.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nominal_dibayar' => ['required', 'numeric', 'min:1000'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
            'bank_pengirim' => ['required', 'string', 'max:80'],
            'nomor_rekening_pengirim' => ['nullable', 'string', 'max:60'],
            'file_bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'catatan_pembayar' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nominal_dibayar.required' => 'Nominal yang Anda bayarkan wajib diisi.',
            'nominal_dibayar.min' => 'Nominal pembayaran minimal Rp 1.000.',
            'tanggal_bayar.required' => 'Tanggal pembayaran transfer wajib dipilih.',
            'tanggal_bayar.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
            'bank_pengirim.required' => 'Pilih atau sebutkan bank/metode pengirim yang Anda gunakan.',
            'file_bukti_bayar.required' => 'Berkas foto/dokumen bukti transfer wajib diunggah.',
            'file_bukti_bayar.mimes' => 'Format berkas bukti transfer harus berupa JPG, PNG, atau PDF.',
            'file_bukti_bayar.max' => 'Ukuran berkas bukti transfer maksimal 5 MB.',
        ];
    }
}
