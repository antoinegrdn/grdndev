<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Contract;
use App\Models\Equipment;
use App\Models\Intervention;
use App\Models\InterventionNote;
use App\Models\Organization;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo Organization
        $org = Organization::create([
            'name' => 'TechServices Pro',
            'slug' => 'techservices-pro',
            'email' => 'contact@techservices.fr',
            'phone' => '04 56 78 90 12',
            'address' => '15 rue de la Technologie',
            'city' => 'Lyon',
            'zip' => '69001',
            'plan' => 'pro',
            'plan_status' => 'active',
            'settings' => ['activity_type' => 'maintenance'],
        ]);

        // Owner
        $owner = User::create([
            'organization_id' => $org->id,
            'name' => 'Antoine Dupont',
            'email' => 'demo@maintflow.app',
            'password' => Hash::make('demo1234'),
            'role' => 'owner',
            'phone' => '06 12 34 56 78',
            'color' => '#4f46e5',
            'is_active' => true,
            'onboarding_completed' => true,
        ]);

        // Technicians
        $tech1 = User::create([
            'organization_id' => $org->id,
            'name' => 'Martin Leblanc',
            'email' => 'martin@techservices.fr',
            'password' => Hash::make('demo1234'),
            'role' => 'technician',
            'color' => '#10b981',
            'is_active' => true,
            'onboarding_completed' => true,
        ]);

        $tech2 = User::create([
            'organization_id' => $org->id,
            'name' => 'Sophie Laurent',
            'email' => 'sophie@techservices.fr',
            'password' => Hash::make('demo1234'),
            'role' => 'technician',
            'color' => '#f59e0b',
            'is_active' => true,
            'onboarding_completed' => true,
        ]);

        // Clients
        $clients = [];
        $clientsData = [
            ['Hôtel du Lac', 'Pierre Martin', '04 72 11 22 33', 'contact@hotellac.fr', 'Hôtellerie', 'Annecy'],
            ['Résidence Bellevue', 'Marie Fontaine', '04 76 33 44 55', 'syndic@bellevue.fr', 'Syndic', 'Grenoble'],
            ['SARL Électrotech', 'Paul Girard', '04 78 55 66 77', 'paul@electrotech.fr', 'Industrie', 'Lyon'],
            ['Piscine Municipale', 'Jean Renard', '04 72 88 99 00', 'piscine@ville.fr', 'Équipement public', 'Bourg-en-Bresse'],
            ['Clinique Saint-Jean', 'Dr. Moreau', '04 74 11 22 33', 'technique@clinique.fr', 'Santé', 'Villefranche'],
            ['Restaurant La Bonne Table', 'Chef Dubois', '04 72 77 88 99', 'info@labonnetable.fr', 'Restauration', 'Lyon'],
        ];

        foreach ($clientsData as $data) {
            $clients[] = Client::create([
                'organization_id' => $org->id,
                'company_name' => $data[0],
                'contact_name' => $data[1],
                'phone' => $data[2],
                'email' => $data[3],
                'activity_type' => $data[4],
                'city' => $data[5],
                'is_active' => true,
            ]);
        }

        // Contracts
        Contract::create([
            'organization_id' => $org->id,
            'client_id' => $clients[0]->id,
            'title' => 'Contrat maintenance annuelle — Hôtel du Lac',
            'type' => 'maintenance',
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
            'value' => 3600,
            'status' => 'active',
            'frequency' => 'monthly',
        ]);

        Contract::create([
            'organization_id' => $org->id,
            'client_id' => $clients[3]->id,
            'title' => 'Contrat entretien piscine municipale',
            'type' => 'maintenance',
            'start_date' => now()->subMonths(3),
            'end_date' => now()->addMonths(9),
            'value' => 5400,
            'status' => 'active',
            'frequency' => 'monthly',
        ]);

        // Equipments
        $eqData = [
            [$clients[0]->id, 'Pompe à chaleur Atlantique', 'pompe', 'Atlantic', 'Alféa Extensa+', 'PAC-2019-041'],
            [$clients[0]->id, 'Chaudière gaz principale', 'chaudiere', 'Saunier Duval', 'ThemaClassic F35', 'SD-2018-127'],
            [$clients[1]->id, 'Climatisation Daikin Hall', 'climatisation', 'Daikin', 'FTXS35K', 'DAI-2020-089'],
            [$clients[3]->id, 'Filtre piscine principal', 'filtre_piscine', 'Hayward', 'ProGrid 36', 'HW-FILT-001'],
            [$clients[3]->id, 'Pompe filtration', 'pompe', 'Pentair', 'SuperFlo VS', 'PEN-PUMP-001'],
            [$clients[2]->id, 'Tableau électrique principal', 'electrique', 'Schneider', 'Prisma', 'SCH-TB-2021'],
        ];

        foreach ($eqData as $eq) {
            Equipment::create([
                'organization_id' => $org->id,
                'client_id' => $eq[0],
                'name' => $eq[1],
                'type' => $eq[2],
                'brand' => $eq[3],
                'model' => $eq[4],
                'serial_number' => $eq[5],
                'installation_date' => now()->subYears(rand(1, 4)),
                'warranty_expires' => now()->addMonths(rand(-3, 24)),
                'last_maintenance' => now()->subMonths(rand(2, 8)),
                'next_maintenance' => now()->addMonths(rand(-1, 4)),
                'status' => 'operational',
            ]);
        }

        // Interventions
        $intData = [
            ['Entretien annuel PAC Hôtel du Lac', $clients[0]->id, $tech1->id, 'termine', 'normale', now()->subDays(5)],
            ['Remplacement filtre piscine', $clients[3]->id, $tech2->id, 'termine', 'haute', now()->subDays(3)],
            ['Vérification tableau électrique', $clients[2]->id, $tech1->id, 'en_cours', 'normale', now()->subHours(2)],
            ['Entretien chaudière gaz mensuel', $clients[0]->id, $tech2->id, 'en_cours', 'normale', now()],
            ['Inspection climatisation hall', $clients[1]->id, $tech1->id, 'en_attente', 'basse', now()->addDay()],
            ['Maintenance préventive restaurant', $clients[5]->id, $tech2->id, 'en_attente', 'normale', now()->addDays(2)],
            ['URGENT — Panne chauffe-eau', $clients[4]->id, $tech1->id, 'urgent', 'critique', now()],
            ['Réglage système filtration', $clients[3]->id, $tech2->id, 'en_attente', 'normale', now()->addDays(3)],
            ['Entretien mensuel PAC', $clients[0]->id, $tech1->id, 'en_attente', 'normale', now()->addDays(5)],
            ['Contrôle installation électrique', $clients[2]->id, null, 'en_attente', 'haute', now()->subDays(2)],
        ];

        foreach ($intData as $idx => $data) {
            $intervention = Intervention::create([
                'organization_id' => $org->id,
                'client_id' => $data[1],
                'technician_id' => $data[2],
                'title' => $data[0],
                'status' => $data[3],
                'priority' => $data[4],
                'scheduled_at' => $data[5],
                'description' => 'Intervention de maintenance planifiée selon contrat. Vérification état général et entretien préventif.',
                'reference' => sprintf('INT-%d-%05d', now()->year, $idx + 1),
                'completed_at' => $data[3] === 'termine' ? $data[5]->copy()->addHours(2) : null,
                'duration_minutes' => $data[3] === 'termine' ? rand(45, 180) : null,
                'report' => $data[3] === 'termine' ? 'Intervention réalisée conformément au planning. Équipement en bon état. Remplacement filtres effectué.' : null,
            ]);

            if ($data[3] === 'termine') {
                InterventionNote::create([
                    'intervention_id' => $intervention->id,
                    'user_id' => $data[2] ?? $owner->id,
                    'content' => 'Intervention terminée avec succès. Client satisfait.',
                    'type' => 'update',
                ]);
            }
        }

        // Reminders
        foreach ([
            ['Renouvellement contrat Hôtel du Lac', $clients[0]->id, now()->addDays(15), 'contract'],
            ['Maintenance PAC — Résidence Bellevue', $clients[1]->id, now()->addDays(7), 'maintenance'],
            ['Visite contrôle trimestriel piscine', $clients[3]->id, now()->addDays(3), 'maintenance'],
        ] as $r) {
            Reminder::create([
                'organization_id' => $org->id,
                'user_id' => $owner->id,
                'client_id' => $r[1],
                'title' => $r[0],
                'remind_at' => $r[2],
                'type' => $r[3],
                'is_sent' => false,
            ]);
        }

        $this->command->info('');
        $this->command->info('✅ Données de démo créées avec succès !');
        $this->command->info('📧 Email : demo@maintflow.app');
        $this->command->info('🔑 Mot de passe : demo1234');
        $this->command->info('');
    }
}
