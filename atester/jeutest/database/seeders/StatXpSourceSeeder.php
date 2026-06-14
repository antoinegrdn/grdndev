<?php

namespace Database\Seeders;

use App\Models\StatXpSource;
use Illuminate\Database\Seeder;

class StatXpSourceSeeder extends Seeder
{
    public function run(): void
    {
        $sources = [
            // FORCE
            ['force',        'combat_melee_round',   30,  0,    3000, 'Round de combat au corps-à-corps'],
            ['force',        'build_building',        50,  1800, 500,  'Construction d\'un bâtiment'],
            ['force',        'carry_heavy',           5,   0,    1000, 'Porter une charge lourde (> 80% capacité)'],
            ['force',        'mining_action',         20,  0,    2000, 'Action de minage complétée'],

            // AGILITE
            ['agilite',      'distance_km',           20,  0,    2000, '1 km parcouru sur la carte'],
            ['agilite',      'combat_ranged_round',   30,  0,    3000, 'Round de combat à distance'],
            ['agilite',      'stealth_action',        40,  300,  800,  'Action de discrétion réussie'],
            ['agilite',      'gathering_action',      15,  0,    1500, 'Action de récolte complétée'],

            // ENDURANCE
            ['endurance',    'long_travel',           25,  0,    2500, 'Voyage long (> 5 km)'],
            ['endurance',    'combat_survive_round',  20,  0,    2000, 'Survivre à un round de combat'],
            ['endurance',    'hunger_managed',        10,  3600, 500,  'Gérer la faim pendant un effort'],

            // INTELLIGENCE
            ['intelligence', 'craft_success',         40,  0,    4000, 'Craft réussi'],
            ['intelligence', 'recipe_discovered',     100, 0,    200,  'Recette découverte'],
            ['intelligence', 'alchemy_action',        60,  0,    2000, 'Action d\'alchimie complétée'],
            ['intelligence', 'research_action',       80,  3600, 1000, 'Action de recherche complétée'],

            // CHARISME
            ['charisme',     'market_sale',           60,  3600, 600,  'Vente réussie sur le marché'],
            ['charisme',     'trade_completed',       80,  0,    800,  'Échange entre joueurs complété'],
            ['charisme',     'group_command',         100, 3600, 300,  'Commander un groupe actif'],
            ['charisme',     'guild_request_accepted',150, 0,    150,  'Demande de guilde acceptée (maire)'],
            ['charisme',     'diplomatic_action',     120, 7200, 240,  'Action diplomatique (alliance, traité)'],
        ];

        foreach ($sources as [$statKey, $actionKey, $xpPerAction, $cooldown, $dailyCap, $description]) {
            StatXpSource::updateOrCreate(
                ['action_key' => $actionKey],
                [
                    'stat_key'       => $statKey,
                    'xp_per_action'  => $xpPerAction,
                    'cooldown_seconds' => $cooldown,
                    'daily_cap'      => $dailyCap,
                    'description'    => $description,
                ]
            );
        }
    }
}
