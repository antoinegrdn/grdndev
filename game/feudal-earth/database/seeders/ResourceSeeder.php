<?php

namespace Database\Seeders;

use App\Models\Resource;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        $resources = [
            ['key' => 'wood',      'name' => 'Bois'],
            ['key' => 'stone',     'name' => 'Pierre'],
            ['key' => 'meat',      'name' => 'Viande'],
            ['key' => 'hide',      'name' => 'Peau'],
            ['key' => 'wheat',     'name' => 'Blé'],

            ['key' => 'iron_ore',   'name' => 'Minerai de fer'],
            ['key' => 'copper_ore', 'name' => 'Minerai de cuivre'],
            ['key' => 'silver_ore', 'name' => 'Minerai d\'argent'],
            ['key' => 'gold_ore',   'name' => 'Minerai d\'or'],
        ];

        foreach ($resources as $r) {
            Resource::updateOrCreate(['key' => $r['key']], [
                'name' => $r['name'],
                'category' => 'raw',
                'stackable' => true,
            ]);
        }
    }
}
