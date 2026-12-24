<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RelawanController extends Controller
{
    public function antrean(Request $request)
    {
        // lokasi relawan
        $lat = (float) $request->query('lat', -7.747);
        $lng = (float) $request->query('lng', 110.355);

        // data contoh, nanti diganti data dari database
        $laporan = [
            ['id' => 1, 'hewan' => 'Kucing', 'lat' => -7.801, 'lng' => 110.364],
            ['id' => 2, 'hewan' => 'Anjing', 'lat' => -7.750, 'lng' => 110.360],
            ['id' => 3, 'hewan' => 'Kucing', 'lat' => -7.770, 'lng' => 110.410],
        ];

        $antrean = collect($laporan)
            ->map(function ($item) use ($lat, $lng) {
                $item['jarak_km'] = round($this->hitungJarak($lat, $lng, $item['lat'], $item['lng']), 2);
                return $item;
            })
            ->sortBy('jarak_km')
            ->values();

        return response()->json($antrean);
    }

    // rumus Haversine: jarak dua titik di bumi (km)
    private function hitungJarak($lat1, $lng1, $lat2, $lng2)
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 6371 * 2 * asin(sqrt($a));
    }
}