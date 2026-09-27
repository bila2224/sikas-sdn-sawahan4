<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanSekolah extends Model
{
    protected $table = 'pengaturan_sekolah';
    protected $fillable = ['latitude', 'longitude', 'radius_meter'];

    /**
     * Ambil satu-satunya baris pengaturan (dibuat kalau belum ada, dengan
     * koordinat default lokasi SDN Sawahan 4 Surabaya).
     */
    public static function ambil(): self
    {
        return static::firstOrCreate([], [
            'latitude'     => -7.267812794745,
            'longitude'    => 112.71796731477,
            'radius_meter' => 100,
        ]);
    }

    /**
     * Hitung jarak (meter) dari titik lokasi ke sekolah pakai rumus Haversine.
     */
    public function jarakDari(float $lat, float $lng): int
    {
        $R = 6371000; // radius bumi dalam meter
        $lat1 = deg2rad((float) $this->latitude);
        $lat2 = deg2rad($lat);
        $deltaLat = deg2rad($lat - (float) $this->latitude);
        $deltaLng = deg2rad($lng - (float) $this->longitude);

        $a = sin($deltaLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($deltaLng / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($R * $c);
    }
}
