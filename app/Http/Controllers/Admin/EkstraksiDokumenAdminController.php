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
        ], [
            'dokumen.required' => 'Silakan pilih berkas dokumen yang akan dipindai.',
            'dokumen.mimes' => 'Format berkas harus berupa gambar (JPG, PNG, WebP) atau dokumen PDF.',
            'dokumen.max' => 'Ukuran berkas maksimal adalah 5 Megabyte.',
        ]);

        $berkas = $request->file('dokumen');
        $hasil = $layanan->ekstrakDokumen($berkas);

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
        $apiKey = $request->input('api_key');
        $model = $request->input('model');

        $hasil = $layanan->ujiKoneksi($apiKey, $model);

        return response()->json($hasil, $hasil['sukses'] ? 200 : 422);
    }
}

