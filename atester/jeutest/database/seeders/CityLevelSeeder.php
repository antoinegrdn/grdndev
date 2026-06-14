<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CityLevelSeeder extends Seeder
{
    public function run(): void
    {
        // Définition des niveaux de ville (progression camp → capitale)
        // largeur/hauteur en KM, batiments_max = nb total de bâtiments autorisés
        $levels = [
            ['code' => 'camp',        'nom' => 'Camp',      'largeur_km' => 1,  'hauteur_km' => 1,  'batiments_max' => 10],
            ['code' => 'hamlet',      'nom' => 'Hameau',    'largeur_km' => 3,  'hauteur_km' => 3,  'batiments_max' => 30],
            ['code' => 'village',     'nom' => 'Village',   'largeur_km' => 6,  'hauteur_km' => 6,  'batiments_max' => 60],
            ['code' => 'market_town', 'nom' => 'Bourg',     'largeur_km' => 12, 'hauteur_km' => 12, 'batiments_max' => 120],
            ['code' => 'town',        'nom' => 'Ville',     'largeur_km' => 16, 'hauteur_km' => 16, 'batiments_max' => 160],
            ['code' => 'city',        'nom' => 'Cité',      'largeur_km' => 20, 'hauteur_km' => 20, 'batiments_max' => 200],
            ['code' => 'capital',     'nom' => 'Capitale',  'largeur_km' => 24, 'hauteur_km' => 24, 'batiments_max' => 240],
        ];

        foreach ($levels as $order => $level) {
            DB::table('city_levels')->updateOrInsert(
                ['code' => $level['code']],
                [
                    'nom'          => $level['nom'],
                    'largeur_km'   => $level['largeur_km'],
                    'hauteur_km'   => $level['hauteur_km'],
                    'batiments_max'=> $level['batiments_max'],
                    'ordre'        => $order + 1,
                    'updated_at'   => now(),
                    'created_at'   => now(),
                ]
            );
        }
    }
}
