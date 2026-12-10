<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use Throwable;

class WeatherController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(5)
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => -6.2088,
                    'longitude' => 106.8456,
                    'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                    'timezone' => 'Asia/Jakarta',
                ]);

            $response->throw();

            $current = $response->json('current');

            if (!is_array($current) ||
                !isset($current['temperature_2m'], $current['weather_code'])) {
                throw new \RuntimeException('Data cuaca tidak lengkap.');
            }

            return response()->json([
                'success' => true,
                'source' => 'open-meteo',
                'data' => [
                    'city' => 'Jakarta',
                    'temperature' => $current['temperature_2m'],
                    'humidity' => $current['relative_humidity_2m'] ?? null,
                    'weather_code' => $current['weather_code'],
                    'wind_speed' => $current['wind_speed_10m'] ?? null,
                    'time' => $current['time'] ?? null,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'source' => 'fallback',
                'message' => 'Informasi cuaca sementara tidak tersedia.',
                'data' => [
                    'city' => 'Jakarta',
                    'temperature' => null,
                    'description' => 'Cuaca tidak dapat dimuat. Silakan coba kembali.',
                ],
            ], 200);
        }
    }
}