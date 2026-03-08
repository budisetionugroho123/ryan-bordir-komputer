<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonMLService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('ml.python_api_url', 'http://127.0.0.1:5000');
    }

    public function predict(array $data): array
    {
        try {
            $response = Http::timeout(10)->post("{$this->baseUrl}/predict", [
                'jenis_kain'     => (int) $data['jenis_kain'],
                'ukuran_desain'  => (int) $data['ukuran_desain'],
                'jumlah_warna'   => (int) $data['jumlah_warna'],
                'stitch_count'   => (float) $data['stitch_count'],
                'jumlah_pesanan' => (int) $data['jumlah_pesanan'],
                'kompleksitas'   => (int) $data['kompleksitas'],
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('ML API error: ' . $response->body());
            return $this->fallbackPrediction($data);

        } catch (\Exception $e) {
            Log::error('ML API unreachable: ' . $e->getMessage());
            return $this->fallbackPrediction($data);
        }
    }

    public function getMetrics(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/metrics");
            return $response->json();
        } catch (\Exception $e) {
            return ['error' => 'ML API tidak tersedia'];
        }
    }

    public function retrain(): array
    {
        try {
            return Http::timeout(120)->post("{$this->baseUrl}/retrain")->json();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function fallbackPrediction(array $d): array
    {
        $base = ($d['stitch_count'] * 0.6) + ($d['jumlah_pesanan'] * 0.18)
              + ($d['jumlah_warna'] * 0.8) + ($d['ukuran_desain'] * 1.5)
              + ($d['kompleksitas'] * 2.4) + ($d['jenis_kain'] * 0.3);

        return [
            'success'            => true,
            'prediksi_jam'       => round($base, 1),
            'interval_bawah'     => round($base * 0.92, 1),
            'interval_atas'      => round($base * 1.08, 1),
            'confidence'         => 75.0,
            'feature_importance' => [],
            '_source'            => 'fallback'
        ];
    }
}