<?php

namespace Database\Seeders;

use App\Models\MiningZone;
use Illuminate\Database\Seeder;

class MiningZoneSeeder extends Seeder
{
    // Quantités de base par type
    // La pierre se ramasse via le système de récolte (collines/montagnes) — pas ici
    private const QUANTITIES = [
        'copper' => 30000,
        'coal'   => 25000,
        'iron'   => 20000,
        'silver' => 8000,
        'gold'   => 3000,
    ];

    private const RADII = [
        'copper' => 5,
        'coal'   => 5,
        'iron'   => 4,
        'silver' => 3,
        'gold'   => 3,
    ];

    // Zones positionnées sur la carte (autour de l'origine 0,0)
    private const ZONES = [
        // ── Cuivre (zones montagneuses/collines) ──
        ['copper',  10,  8],
        ['copper',  -9,  5],
        ['copper',  16, -6],
        ['copper',  -15, 12],
        ['copper',   4, -16],
        ['copper',  22,  3],

        // ── Charbon ──
        ['coal',    7,  6],
        ['coal',  -13,  9],
        ['coal',   18,  7],
        ['coal',  -6, -13],
        ['coal',  11, -10],

        // ── Fer ──
        ['iron',   12, 10],
        ['iron',  -11,  8],
        ['iron',   -7, -15],
        ['iron',   19, -8],
        ['iron',  -22, 11],

        // ── Argent (rare) ──
        ['silver', 15, 14],
        ['silver', -18, -9],
        ['silver',  8, -22],

        // ── Or (très rare) ──
        ['gold',  -16, 16],
        ['gold',   20, -18],
    ];

    public function run(): void
    {
        if (MiningZone::count() > 0) {
            $this->command->info('Mining zones already seeded, skipping.');
            return;
        }

        foreach (self::ZONES as [$type, $x, $y]) {
            $base = self::QUANTITIES[$type];
            // Variation de ±20% par zone
            $seed  = abs(crc32("zone:{$type}:{$x}:{$y}")) % 40;
            $qty   = (int) round($base * (0.80 + $seed / 100));
            $radius = self::RADII[$type];

            MiningZone::create([
                'resource_type'     => $type,
                'x'                 => $x,
                'y'                 => $y,
                'radius'            => $radius,
                'quantite_totale'   => $qty,
                'quantite_restante' => $qty,
                'is_exhausted'      => false,
            ]);
        }

        $this->command->info('Mining zones seeded: ' . count(self::ZONES) . ' zones.');
    }
}
