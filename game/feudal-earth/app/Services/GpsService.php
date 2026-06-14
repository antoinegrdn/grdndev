<?php

namespace App\Services;

class GpsService
{
    /**
     * Distance en mètres entre deux points GPS (formule Haversine).
     */
    public static function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000; // mètres

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Vérifie si le joueur est dans le rayon d'une node.
     */
    public static function isInRange(float $playerLat, float $playerLng, float $nodeLat, float $nodeLng, int $radiusM): bool
    {
        return self::distance($playerLat, $playerLng, $nodeLat, $nodeLng) <= $radiusM;
    }
}
