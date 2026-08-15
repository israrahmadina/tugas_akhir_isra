<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    private function fetchWilayah($emsifaUrl, $wilayahIdUrl)
    {
        // Try emsifa first (typically much faster and reliable)
        try {
            $response = Http::withoutVerifying()->timeout(5)->get($emsifaUrl);
            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data)) {
                    $formatted = [];
                    foreach ($data as $item) {
                        $formatted[] = [
                            'code' => $item['id'] ?? '',
                            'name' => ucwords(strtolower($item['name'] ?? '')),
                        ];
                    }
                    return $formatted;
                }
            }
        } catch (\Exception $e) {
            // fallback
        }

        // Fallback to wilayah.id
        try {
            $response = Http::withoutVerifying()->timeout(8)->get($wilayahIdUrl);
            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }
        } catch (\Exception $e) {
            // fail silently
        }

        return [];
    }

    public function provinsi()
    {
        $data = $this->fetchWilayah(
            'https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json',
            'https://wilayah.id/api/provinces.json'
        );
        return response()->json($data);
    }

    public function kabupaten($kode)
    {
        $data = $this->fetchWilayah(
            "https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$kode}.json",
            "https://wilayah.id/api/regencies/{$kode}.json"
        );
        return response()->json($data);
    }

    public function kecamatan($kode)
    {
        $data = $this->fetchWilayah(
            "https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$kode}.json",
            "https://wilayah.id/api/districts/{$kode}.json"
        );
        return response()->json($data);
    }

    public function desa($kode)
    {
        $data = $this->fetchWilayah(
            "https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$kode}.json",
            "https://wilayah.id/api/villages/{$kode}.json"
        );
        return response()->json($data);
    }
}