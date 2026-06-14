<?php

namespace Database\Seeders;

use App\Models\GatheringZone;
use Illuminate\Database\Seeder;

class SpecialLocationSeeder extends Seeder
{
    // Cryptes pour le rituel Saigné (Phase 3 - L'Épreuve)
    // Autels pour le rituel Obscurs-né
    // Coordonnées provisoires — à ajuster selon la carte finale
    public function run(): void
    {
        $locations = [
            ['code' => 'crypte_nord',   'type' => 'crypte',     'center_x_km' => 30.0, 'center_y_km' => 15.0, 'radius_km' => 1.0, 'qualite' => 0],
            ['code' => 'crypte_sud',    'type' => 'crypte',     'center_x_km' => 70.0, 'center_y_km' => 85.0, 'radius_km' => 1.0, 'qualite' => 0],
            ['code' => 'autel_ouest',   'type' => 'autel_noir', 'center_x_km' => 20.0, 'center_y_km' => 50.0, 'radius_km' => 1.0, 'qualite' => 0],
            ['code' => 'autel_est',     'type' => 'autel_noir', 'center_x_km' => 80.0, 'center_y_km' => 50.0, 'radius_km' => 1.0, 'qualite' => 0],
        ];

        foreach ($locations as $loc) {
            GatheringZone::updateOrCreate(['code' => $loc['code']], $loc);
        }
    }
}
