<?php

namespace Database\Seeders;

use App\Models\GatheringZone;
use App\Models\ZoneResource;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zonesFile     = database_path('seeders/data/zones.csv');
        $resourcesFile = database_path('seeders/data/zone_resources.csv');

        if (! file_exists($zonesFile)) {
            $this->command?->warn('zones.csv introuvable dans database/seeders/data/ — ZoneSeeder ignoré.');
            $this->command?->info('Copiez vos CSV dans database/seeders/data/ puis relancez.');

            return;
        }

        ZoneResource::truncate();
        GatheringZone::truncate();

        $zones = $this->parseCsv($zonesFile);
        foreach ($zones as $row) {
            GatheringZone::create([
                'code'        => $row['code'],
                'type'        => $row['type'],
                'center_x_km' => ($row['center_x_km'] ?? '') !== '' ? (float) $row['center_x_km'] : null,
                'center_y_km' => ($row['center_y_km'] ?? '') !== '' ? (float) $row['center_y_km'] : null,
                'radius_km'   => (float) ($row['radius_km'] ?? 1.0),
                'qualite'     => (int) ($row['qualite'] ?? 50),
            ]);
        }

        if (! file_exists($resourcesFile)) {
            return;
        }

        $zoneIndex = GatheringZone::all()->keyBy('code');
        $resources = $this->parseCsv($resourcesFile);

        foreach ($resources as $row) {
            $zone = $zoneIndex[$row['zone_code']] ?? null;
            if (! $zone) {
                $this->command?->warn("Zone inconnue: {$row['zone_code']} — ligne ignorée.");
                continue;
            }

            // Accepte rendement_units (CSV) ou rendement_unite (standard)
            $rendement = $row['rendement_unite'] ?? $row['rendement_units'] ?? 1;

            ZoneResource::create([
                'zone_id'         => $zone->id,
                'item_key'        => $this->normalizeItemKey($row['item_key']),
                'item_nom'        => $row['item_nom'],
                'profession_key'  => ($row['profession_key'] ?? '') !== '' ? $row['profession_key'] : null,
                'niveau_min'      => (int) ($row['niveau_min'] ?? 0),
                'duree_secondes'  => (int) ($row['duree_secondes'] ?? 60),
                'rendement_unite' => (int) $rendement,
            ]);
        }

        $this->command?->info('ZoneSeeder terminé : ' . GatheringZone::count() . ' zones, ' . ZoneResource::count() . ' ressources.');
    }

    /** RES-20 → RES-020  (3 chiffres minimum après le tiret) */
    private function normalizeItemKey(string $key): string
    {
        return preg_replace_callback('/^([A-Z]+-?)(\d+)$/', function ($m) {
            return $m[1] . str_pad($m[2], 3, '0', STR_PAD_LEFT);
        }, trim($key));
    }

    private function parseCsv(string $path): array
    {
        $rows   = [];
        $handle = fopen($path, 'r');

        // Détecte le séparateur (virgule ou point-virgule)
        $firstLine = fgets($handle);
        rewind($handle);
        $sep = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $headers = fgetcsv($handle, 0, $sep);
        $headers = array_map('trim', $headers);

        while (($line = fgetcsv($handle, 0, $sep)) !== false) {
            if (! $line || $line === [null]) continue;
            // Complète si moins de colonnes que de headers (colonnes vides en fin de ligne)
            while (count($line) < count($headers)) {
                $line[] = '';
            }
            $rows[] = array_combine($headers, array_map('trim', array_slice($line, 0, count($headers))));
        }

        fclose($handle);

        return $rows;
    }
}
