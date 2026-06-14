<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // V1: structure créée par la plateforme (toi)
        $org = Organization::create([
            'name' => 'SCI Altaïr',
            'code' => 'ALTAIR-9F3K',
            'type' => null,
            'city' => 'Cagnes-sur-Mer',
            'country' => 'FR',
        ]);

        // Compte admin de démo (à changer en prod)
        User::create([
            'name' => 'Admin Altaïr',
            'email' => 'admin@altair.test',
            'phone' => '0600000000',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'organization_id' => $org->id,
        ]);
    }
}
