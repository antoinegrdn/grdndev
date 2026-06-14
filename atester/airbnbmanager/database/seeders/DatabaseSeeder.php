<?php

namespace Database\Seeders;

use App\Models\ChecklistItem;
use App\Models\MessageTemplate;
use App\Models\Property;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'demo@airbnbops.test'],
            [
                'name' => 'Demo Admin',
                'password' => 'password',
                'role' => 'admin',
                'is_subscribed' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@airbnbops.test'],
            [
                'name' => 'Staff Menage',
                'password' => 'password',
                'role' => 'staff',
                'is_subscribed' => true,
            ]
        );

        $property = Property::firstOrCreate(
            ['user_id' => $admin->id, 'name' => 'Appartement Centre Ville'],
            [
                'address' => '12 rue des Lilas',
                'city' => 'Paris',
                'postal_code' => '75010',
                'country' => 'France',
                'rooms' => 2,
                'capacity' => 4,
                'checkin_time' => '15:00',
                'checkout_time' => '11:00',
                'wifi_info' => 'WiFi: AirbnbOps / Mot de passe: welcome2026',
                'access_instructions' => 'Boite a clefs dans le hall, code 1234.',
            ]
        );

        foreach (['Changer les draps', 'Nettoyer salle de bain', 'Verifier cuisine', 'Sortir les poubelles'] as $title) {
            ChecklistItem::firstOrCreate(['property_id' => $property->id, 'title' => $title]);
        }

        foreach ([['Papier toilette', 3, 6], ['Savon mains', 2, 3], ['Capsules cafe', 20, 15]] as [$name, $quantity, $minimum]) {
            Stock::firstOrCreate(['property_id' => $property->id, 'name' => $name], ['quantity' => $quantity, 'min_quantity' => $minimum]);
        }

        MessageTemplate::firstOrCreate(
            ['user_id' => $admin->id, 'title' => 'Message arrivee'],
            ['content' => "Bonjour,\nVotre logement est pret. L arrivee se fait a partir de 15h. Bonne installation !"]
        );
    }
}
