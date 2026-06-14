<?php

namespace Database\Seeders;

use App\Models\Race;
use Illuminate\Database\Seeder;

class RaceSeeder extends Seeder
{
    public function run(): void
    {
        $races = [
            [
                'key'              => 'humain',
                'name'             => 'Humain',
                'description'      => 'Généraliste adaptable. Aucun domaine d\'excellence mais aucune faiblesse.',
                'lore'             => 'Les humains dominent les royaumes grâce à leur capacité à s\'organiser et à s\'adapter à toutes les situations.',
                'base_force'       => 4,
                'base_agilite'     => 4,
                'base_endurance'   => 4,
                'base_intelligence'=> 4,
                'base_charisme'    => 4,
                'racial_traits'    => [
                    'adaptation'         => true,  // +10% XP sur toutes les stats
                    'leadership_naturel' => true,  // Charisme compte comme +1 pour taille groupe
                ],
            ],
            [
                'key'              => 'elfe',
                'name'             => 'Elfe',
                'description'      => 'Agile et intelligent, mais fragile et peu endurci.',
                'lore'             => 'Les elfes vivent en marge des grands royaumes et préservent des savoirs anciens liés à la nature.',
                'base_force'       => 2,
                'base_agilite'     => 6,
                'base_endurance'   => 3,
                'base_intelligence'=> 6,
                'base_charisme'    => 3,
                'racial_traits'    => [
                    'affinite_nature'   => true,  // +20% rendement herbes/plantes
                    'sens_aiguises'     => true,  // Détection et Discrétion +1
                    'memoire_ancienne'  => true,  // +5% XP professionnel herbalist/hunter/alchemist
                ],
            ],
            [
                'key'              => 'nain',
                'name'             => 'Nain',
                'description'      => 'Fort et résistant, artisan-né, mais lent et peu diplomate.',
                'lore'             => 'Les nains sont réputés pour leurs forges, leurs mines et leur résilience légendaire face à l\'adversité.',
                'base_force'       => 6,
                'base_agilite'     => 2,
                'base_endurance'   => 6,
                'base_intelligence'=> 4,
                'base_charisme'    => 2,
                'racial_traits'    => [
                    'peau_de_pierre'         => true,  // -1 dégât physique reçu
                    'artisan_de_naissance'   => true,  // +5% XP miner/blacksmith/mason/stonemason
                    'instinct_des_profondeurs' => true, // +10% rendement dans les mines
                    'frappe_lourde'          => true,  // Si Force >= 8 → +1 dégât physique
                ],
            ],
        ];

        foreach ($races as $data) {
            Race::updateOrCreate(['key' => $data['key']], $data);
        }

        // Races spéciales non sélectionnables à la création
        $special = [
            [
                'key'               => 'saigne',
                'name'              => 'Saigné',
                'is_selectable'     => false,
                'description'       => 'Adepte de la magie du sang. Puissant et maudit.',
                'lore'              => 'Les Saignés ont volontairement suivi la voie de la magie du sang, acceptant la corruption pour gagner un pouvoir redoutable.',
                'base_force'        => 2,  // -2 par rapport à départ
                'base_agilite'      => 4,  // 0
                'base_endurance'    => 2,  // -2
                'base_intelligence' => 9,  // +5
                'base_charisme'     => 3,  // -1 (avant sacrifice de 3 Charisme au rituel)
                'racial_traits'     => [
                    'magie_du_sang'   => true, // dégâts magiques ×3
                    'carapace_de_sang'=> true, // PV max +30%
                    'sens_occultes'   => true, // détecte Lykhans et Obscurs-nés à 2km
                    'soif_de_sang'    => true, // doit tuer 1 joueur/jour ou perd 1% PV max permanent
                ],
            ],
            [
                'key'               => 'obscur_ne',
                'name'              => 'Obscurs-né',
                'is_selectable'     => false,
                'description'       => 'Mort revenu à la vie par magie noire. Endurant et lucide, mais rejeté.',
                'lore'              => 'Les Obscurs-nés sont le résultat extrêmement rare d\'un rituel de résurrection par magie noire. Ils gardent leur mémoire mais perdent tout le reste.',
                'base_force'        => 5,
                'base_agilite'      => 5,
                'base_endurance'    => 7,
                'base_intelligence' => 7,
                'base_charisme'     => 2,
                'racial_traits'     => [
                    'immunite_faim'    => true, // ne consomme pas de nourriture
                    'vision_des_morts' => true, // voit les corps des joueurs morts sur la carte
                    'rejet_social'     => true, // ne peut pas rejoindre une guilde pendant 90 jours
                    'fragilite_lumiere'=> true, // -2 Agilité effective le jour
                ],
            ],
            [
                'key'               => 'lykhan',
                'name'              => 'Lykhan',
                'is_selectable'     => false,
                'description'       => 'Porteur d\'un gène ancien et dormant, éveillé par un événement traumatique.',
                'lore'              => 'Les Lykhans descendent d\'expériences interdites sur des druides change-peaux. Le gène sommeille jusqu\'à un événement déclencheur.',
                'base_force'        => 8,  // +4
                'base_agilite'      => 7,  // +3
                'base_endurance'    => 6,  // +2
                'base_intelligence' => 2,  // -2 (min)
                'base_charisme'     => 2,  // -3 mais min 2
                'racial_traits'     => [
                    'instinct_predateur' => true, // détection ×2 nuit, discrétion réduite le jour
                    'regeneration'       => true, // +2 PV/heure naturellement
                    'faim_acceleree'     => true, // 2× consommation nourriture
                    'marque'             => true, // Charisme effectif -2 vs inconnus
                ],
            ],
        ];

        foreach ($special as $data) {
            Race::updateOrCreate(['key' => $data['key']], $data);
        }
    }
}
