<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SimpanBospTransaksiRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki hak akses untuk request ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk transaksi pembukuan BOSP.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bosp_lpj_id'         => ['required', 'exists:bosp_lpj,id'],
            'rkas_id'             => ['nullable', 'exists:bosp_rkas,id'],
            'tanggal'             => ['required', 'date'],
            'nomor_bukti'         => ['required', 'string', 'max:100'],
            'jenis_arus'          => ['required', 'in:masuk,keluar'],
            'metode_pembayaran'   => ['required', 'in:tunai,bank'],
            'uraian'              => ['required', 'string'],
            'penerima_pembayar'   => ['nullable', 'string', 'max:255'],
            'nominal'             => ['required', 'integer', 'min:1'],
            'kena_pajak'          => ['nullable', 'boolean'],
            'jenis_pajak'         => ['nullable', 'string', 'max:50'],
            'nominal_pajak'       => ['nullable', 'integer', 'min:0'],
            'ntpn_billing'        => ['nullable', 'string', 'max:100'],
            'tanggal_setor_pajak' => ['nullable', 'date'],
            'komponen_bosp'       => ['nullable', 'string', 'max:255'],
            'kategori_belanja'    => ['nullable', 'string', 'max:255'],
            'file_kuitansi'       => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'file_faktur'         => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'file_foto'           => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * Kustomisasi pesan validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bosp_lpj_id.required'       => 'ID LPJ BOSP wajib disertakan.',
            'tanggal.required'           => 'Tanggal transaksi wajib diisi.',
            'nomor_bukti.required'       => 'Nomor bukti / kuitansi transaksi wajib diisi.',
            'jenis_arus.required'        => 'Jenis arus kas (masuk/keluar) wajib dipilih.',
            'metode_pembayaran.required' => 'Metode pembayaran (tunai/bank) wajib dipilih.',
            'uraian.required'            => 'Uraian rincian pembelanjaan / penerimaan wajib diisi.',
            'nominal.required'           => 'Nominal transaksi wajib diisi.',
            'nominal.min'                => 'Nominal transaksi minimal Rp 1.',
            'file_kuitansi.max'          => 'Ukuran berkas kuitansi tidak boleh lebih dari 5MB.',
        ];
    }
}
