<?php

namespace Database\Seeders;

use App\Models\Profession;
use Illuminate\Database\Seeder;

class ProfessionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['key' => 'woodcutter', 'name' => 'Bûcheron'],
            ['key' => 'miner',      'name' => 'Mineur'],
            ['key' => 'hunter',     'name' => 'Chasseur'],
            ['key' => 'farmer',     'name' => 'Fermier'],
        ];

        foreach ($data as $p) {
            Profession::updateOrCreate(['key' => $p['key']], $p);
        }
    }
}
