<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LayananEkstraksiDokumen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller Admin untuk Layanan Ekstraksi Dokumen Cerdas Berbasis Vision AI.
 */
class EkstraksiDokumenAdminController extends Controller
{
    /**
     * Endpoint AJAX untuk memindai dokumen (KK / Akta / Ijazah) dan mengekstrak datanya.
     */
    public function ekstrak(Request $request, LayananEkstraksiDokumen $layanan): JsonResponse
    {
        $request->validate([
            'dokumen' => ['required', 'file', 'mimes:jpeg,jpg,png,webp,pdf', 'max:5120'], // Max 5MB
            'target_nama' => ['nullable', 'string', 'max:255'],
            'target_nik' => ['nullable', 'string', 'max:32'],
            'target_tanggal_lahir' => ['nullable', 'string', 'max:20'],
        ], [
            'dokumen.required' => 'Silakan pilih berkas dokumen yang akan dipindai.',
            'dokumen.mimes' => 'Format berkas harus berupa gambar (JPG, PNG, WebP) atau dokumen PDF.',
            'dokumen.max' => 'Ukuran berkas maksimal adalah 5 Megabyte.',
        ]);

        $berkas = $request->file('dokumen');
        if (! $berkas || ! $berkas->isValid()) {
            return response()->json([
                'sukses' => false,
                'pesan' => 'Berkas dokumen gagal diunggah ke server. Periksa ukuran berkas (maks. 5 MB) lalu coba lagi.',
            ], 422);
        }

        $konteksTarget = [
            'nama_lengkap' => $request->input('target_nama'),
            'nik' => $request->input('target_nik'),
            'tanggal_lahir' => $request->input('target_tanggal_lahir'),
        ];

        try {
            $hasil = $layanan->ekstrakDokumen($berkas, $konteksTarget);
        } catch (\Throwable $e) {
            return response()->json([
                'sukses' => false,
                'pesan' => 'Terjadi kesalahan saat memproses dokumen: ' . $e->getMessage(),
            ], 500);
        }

        if (! $hasil['sukses']) {
            return response()->json([
                'sukses' => false,
                'pesan' => $hasil['pesan'],
            ], 422);
        }

        return response()->json([
            'sukses' => true,
            'pesan' => $hasil['pesan'],
            'data' => $hasil['data'] ?? [],
        ]);
    }

    /**
     * Endpoint AJAX untuk menguji keabsahan Kunci API Gemini.
     */
    public function ujiKoneksi(Request $request, LayananEkstraksiDokumen $layanan): JsonResponse
    {
        try {
            $apiKey = $request->input('api_key');
            $model = $request->input('model');

            $hasil = $layanan->ujiKoneksi(
                is_string($apiKey) ? $apiKey : null,
                is_string($model) ? $model : null
            );

            return response()->json($hasil, $hasil['sukses'] ? 200 : 422);
        } catch (\Throwable $e) {
            return response()->json([
                'sukses' => false,
                'pesan' => 'Terjadi kesalahan saat menguji koneksi AI: ' . $e->getMessage(),
            ], 500);
        }
    }
}

