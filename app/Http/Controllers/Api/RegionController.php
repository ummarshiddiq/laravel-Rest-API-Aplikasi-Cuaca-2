<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\JsonResponse;
use Throwable;

class RegionController extends Controller
{
    // Mengambil semua provinsi
    public function provinces(): JsonResponse
    {
        try {
            $data = Cache::remember(
                'wilayah_provinces',
                now()->addDay(),
                function () {
                    $response = Http::acceptJson()
                        ->connectTimeout(5)
                        ->timeout(10)
                        ->get('https://wilayah.id/api/provinces.json');

                    $response->throw();

                    return $response->json('data', []);
                }
            );

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data provinsi.',
            ], 502);
        }
    }

    // Mengambil kabupaten/kota berdasarkan provinsi
    public function regencies(string $provinceCode): JsonResponse
    {
        if (!preg_match('/^\d{2}$/', $provinceCode)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode provinsi tidak valid.',
            ], 422);
        }

        try {
            $data = Cache::remember(
                'wilayah_regencies_' . $provinceCode,
                now()->addDay(),
                function () use ($provinceCode) {
                    $response = Http::acceptJson()
                        ->connectTimeout(5)
                        ->timeout(10)
                        ->get(
                            "https://wilayah.id/api/regencies/{$provinceCode}.json"
                        );

                    $response->throw();

                    return $response->json('data', []);
                }
            );

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kabupaten/kota.',
            ], 502);
        }
    }
}