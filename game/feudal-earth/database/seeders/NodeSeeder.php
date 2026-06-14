<?php

namespace Database\Seeders;

use App\Models\Node;
use Illuminate\Database\Seeder;

class NodeSeeder extends Seeder
{
    public function run(): void
    {
        // Points exemples autour des Alpes-Maritimes
        // radius_m = rayon en mètres dans lequel le joueur doit se trouver pour interagir
        $nodes = [
            [
                'key'      => 'forest_1',
                'type'     => 'FOREST',
                'lat'      => 43.6712000,
                'lng'      => 7.1523000,
                'radius_m' => 100,
                'cooldown_seconds' => 10,
                'loot_table_json' => [
                    'rolls' => 1,
                    'drops' => [
                        ['resource' => 'wood', 'min' => 1, 'max' => 3, 'chance' => 1.0],
                    ],
                ],
            ],
            [
                'key'      => 'mine_iron',
                'type'     => 'MINE',
                'lat'      => 43.6059000,
                'lng'      => 7.0717000,
                'radius_m' => 100,
                'cooldown_seconds' => 12,
                'loot_table_json' => [
                    'rolls' => 1,
                    'drops' => [
                        ['resource' => 'stone', 'min' => 1, 'max' => 3, 'chance' => 0.8],
                        [
                            'type' => 'weighted_pool',
                            'chance' => 0.2,
                            'min' => 1,
                            'max' => 2,
                            'pool' => [
                                ['resource' => 'iron_ore', 'weight' => 70],
                                ['resource' => 'copper_ore', 'weight' => 20],
                                ['resource' => 'silver_ore', 'weight' => 9],
                                ['resource' => 'gold_ore', 'weight' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'key'      => 'hunt_1',
                'type'     => 'HUNT',
                'lat'      => 43.7006000,
                'lng'      => 7.2661000,
                'radius_m' => 100,
                'cooldown_seconds' => 15,
                'loot_table_json' => [
                    'rolls' => 1,
                    'drops' => [
                        ['resource' => 'meat', 'min' => 1, 'max' => 2, 'chance' => 1.0],
                        ['resource' => 'hide', 'min' => 1, 'max' => 1, 'chance' => 0.7],
                    ],
                ],
            ],
            [
                'key'      => 'field_1',
                'type'     => 'FIELD',
                'lat'      => 43.6589000,
                'lng'      => 7.0081000,
                'radius_m' => 100,
                'cooldown_seconds' => 10,
                'loot_table_json' => [
                    'rolls' => 1,
                    'drops' => [
                        ['resource' => 'wheat', 'min' => 1, 'max' => 3, 'chance' => 1.0],
                    ],
                ],
            ],
        ];

        foreach ($nodes as $n) {
            Node::updateOrCreate(['key' => $n['key']], $n);
        }
    }
}
