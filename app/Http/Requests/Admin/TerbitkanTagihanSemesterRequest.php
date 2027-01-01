<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TerbitkanTagihanSemesterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $bersihkanAngka = static function (mixed $nilai): mixed {
            if ($nilai === null || $nilai === '') {
                return null;
            }
            if (is_numeric($nilai)) {
                return (float) $nilai;
            }
            $hanyaDigit = preg_replace('/[^0-9]/', '', (string) $nilai);

            return $hanyaDigit === '' ? null : (float) $hanyaDigit;
        };

        $dataBaru = [];

        foreach (['nominal_per_bulan', 'nominal_total_semester'] as $field) {
            if ($this->has($field)) {
                $dataBaru[$field] = $bersihkanAngka($this->input($field));
            }
        }

        if (is_array($this->input('nominal_bulan'))) {
            $arr = [];
            foreach ($this->input('nominal_bulan') as $k => $v) {
                $arr[$k] = $bersihkanAngka($v) ?? 0;
            }
            $dataBaru['nominal_bulan'] = $arr;
        }

        if (! $this->filled('murid_id') && $this->filled('peserta_didik_id')) {
            $dataBaru['murid_id'] = $this->input('peserta_didik_id');
        }

        if (! $this->filled('tipe_paket')) {
            // Backwards-compatible: bila tidak dikirim, deteksi dari mode_nominal
            $dataBaru['tipe_paket'] = 'spp';
        }

        if (! empty($dataBaru)) {
            $this->merge($dataBaru);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isSemester3Bln = strtolower((string) $this->input('tipe_paket', 'spp')) === 'semester';

        return [
            'tipe_paket' => ['required', 'in:semester,spp'],
            'mode_target' => ['required', 'in:murid,keluarga,rombel,semua_aktif'],
            'murid_id' => ['required_if:mode_target,murid', 'nullable', 'exists:murid,id'],
            'wali_id' => ['required_if:mode_target,keluarga', 'nullable', 'exists:pengguna,id'],
            'rombel_id' => ['required_if:mode_target,rombel', 'nullable', 'exists:rombel,id'],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajaran,id'],
            'semester' => ['required', 'in:ganjil,genap'],
            'bulan_mulai' => ['nullable', 'integer', 'between:1,12'],
            'entitas_tujuan_id' => ['required', 'exists:tagihan_entitas_tujuan,id'],
            'mode_nominal' => $isSemester3Bln ? ['nullable', 'in:per_bulan,total_semester,kustom'] : ['required', 'in:per_bulan,total_semester,kustom'],
            'nominal_per_bulan' => $isSemester3Bln ? ['nullable', 'numeric', 'min:0'] : ['required_if:mode_nominal,per_bulan', 'nullable', 'numeric', 'min:1000'],
            'nominal_total_semester' => $isSemester3Bln ? ['required', 'numeric', 'min:1000'] : ['required_if:mode_nominal,total_semester', 'nullable', 'numeric', 'min:1000'],
            'nominal_bulan' => $isSemester3Bln ? ['nullable', 'array'] : ['required_if:mode_nominal,kustom', 'nullable', 'array', 'size:6'],
            'nominal_bulan.*' => ['nullable', 'numeric', 'min:0'],
            'bulan_aktif' => ['nullable', 'array'],
            'bulan_aktif.*' => ['integer', 'between:1,6'],
            'hari_jatuh_tempo' => ['nullable', 'integer', 'between:1,28'],
            'tanggal_surat' => ['nullable', 'date'],
            'judul_prefix' => ['nullable', 'string', 'max:80'],
            'program_layanan' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mode_target.required' => 'Pilih sasaran penerbitan tagihan semester terlebih dahulu.',
            'murid_id.required_if' => 'Pilih murid yang akan diterbitkan tagihan semesternya.',
            'wali_id.required_if' => 'Pilih orang tua / wali keluarga terlebih dahulu.',
            'rombel_id.required_if' => 'Pilih rombongan belajar terlebih dahulu.',
            'semester.required' => 'Pilih semester Ganjil atau Genap.',
            'entitas_tujuan_id.required' => 'Pilih rekening bank tujuan pembayaran.',
            'nominal_per_bulan.required_if' => 'Masukkan nominal tagihan per bulan.',
            'nominal_per_bulan.min' => 'Nominal per bulan minimal Rp 1.000.',
            'nominal_total_semester.required_if' => 'Masukkan nominal total 1 semester.',
            'nominal_total_semester.min' => 'Nominal total semester minimal Rp 1.000.',
            'nominal_bulan.required_if' => 'Lengkapi rincian nominal kustom 6 bulan.',
        ];
    }
}
