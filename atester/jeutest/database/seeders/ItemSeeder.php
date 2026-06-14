<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Resource;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $this->resources();
        $this->craftItems();
        $this->tools();
        $this->weapons();
        $this->armors();
        $this->plans();
        $this->documents();
    }

    private function resources(): void
    {
        // [key, name, category, weight]
        $resources = [
            ['RES-001', 'pierre',           'nature',      1.0],
            ['RES-002', 'minerai de fer',   'ore',         0.1],
            ['RES-003', 'minerai de cuivre','ore',         0.1],
            ['RES-004', "minerai d'argent", 'ore',         0.1],
            ['RES-005', "minerai d'or",     'ore',         0.1],
            ['RES-006', 'rondins de bois',  'nature',     10.0],
            ['RES-007', 'menthe sauvage',   'herb',        0.1],
            ['RES-008', 'aquila',           'herb',        0.1],
            ['RES-009', 'aconite',          'herb',        0.1],
            ['RES-010', 'saltare diabolus', 'herb',        0.1],
            ['RES-011', 'viande',           'animal',      1.0],
            ['RES-012', 'peau',             'animal',      1.0],
            ['RES-013', 'poisson',          'animal',      1.0],
            ['RES-014', 'graine de lin',    'agriculture', 0.1],
            ['RES-015', 'fibre de lin',     'agriculture', 0.5],
            ['RES-017', 'graine de blé',    'agriculture', 0.1],
            ['RES-018', 'blé',              'agriculture', 0.5],
            ['RES-019', 'paille',           'agriculture', 0.5],
            ['RES-023', 'champignon',       'food',        0.1],
            ['RES-024', 'herbe comestible','food',        0.1],
            ['RES-020', 'petit gibier',     'animal',      2.0],
            ['RES-021', 'gibier moyen',     'animal',      8.0],
            ['RES-022', 'gros gibier',      'animal',     25.0],
            ['MON-001', 'pièce de cuivre',  'currency',    0.01],
            ['MON-002', "pièce d'argent",   'currency',    0.01],
            ['MON-003', "pièce d'or",       'currency',    0.01],
            ['RES-036', 'charbon',          'ore',         1.0],
            ['RES-037', 'branche',          'nature',      0.2],
            ['RES-039', 'rondin',           'nature',      2.0],
            ['RES-040', 'gemme',            'ore',         0.1],
        ];

        foreach ($resources as [$key, $name, $category, $weight]) {
            $resource = Resource::updateOrCreate(['key' => $key], [
                'name'      => $name,
                'category'  => $category,
                'base_weight' => $weight,
            ]);
            Item::updateOrCreate(['key' => $key], [
                'name'         => $name,
                'type'         => 'resource',
                'resource_id'  => $resource->id,
                'weight'       => $weight,
                'base_quality' => 1,
            ]);
        }
    }

    private function craftItems(): void
    {
        // [key, name, weight, meta]
        $items = [
            ['CRA-016', 'etoffe de lin',       1.0, null],
            ['CRA-020', 'farine',               1.0, null],
            ['CRA-021', 'morceau de fer',       0.1, null],
            ['CRA-022', 'barre de fer',         0.5, null],
            ['CRA-023', 'lingot de fer',        1.0, null],
            ['CRA-024', 'morceau de cuivre',    0.1, null],
            ['CRA-025', 'barre de cuivre',      0.5, null],
            ['CRA-026', 'lingot de cuivre',     1.0, null],
            ['CRA-027', "morceau d'argent",     0.1, null],
            ['CRA-028', "barre d'argent",       0.5, null],
            ['CRA-029', "lingot d'argent",      1.0, null],
            ['CRA-030', "morceau d'or",         0.1, null],
            ['CRA-031', "barre d'or",           0.5, null],
            ['CRA-032', "lingot d'or",          1.0, null],
            ['CRA-033', 'clou',                 0.1, null],
            ['CRA-034', 'bande de metal',       0.5, null],
            ['CRA-035', 'feuille de metal',     1.0, null],
            ['CRA-038', 'poignée',              0.2, null],
            ['CRA-040', 'poutre',               5.0, null],
            ['CRA-041', 'buche',                2.0, null],
            ['CRA-042', 'planche',              1.0, null],
            ['CRA-052', 'cuir',                 1.0, null],
            ['CRA-103', 'plan vierge',          0.1, null],
            ['CRA-104', "lingot d'acier",       1.0, null],
            ['CRA-043', 'potion de soin',       0.1, ['effet_1' => 'PV',         'valeur_1' => 25]],
            ['CRA-044', "potion d'endurance",   0.1, ['effet_1' => 'endurance',  'valeur_1' => 2]],
            ['CRA-045', 'potion de force',      0.1, ['effet_1' => 'force',      'valeur_1' => 2]],
            ['CRA-046', "potion d'agilité",     0.1, ['effet_1' => 'agilite',    'valeur_1' => 2]],
            ['CRA-047', 'potion de magie',      0.1, ['effet_1' => 'magie',      'valeur_1' => 2]],
            ['CRA-048', 'ration',               0.5, ['effet_1' => 'nourriture', 'valeur_1' => 10]],
            ['CRA-049', 'pain',                 0.5, ['effet_1' => 'nourriture', 'valeur_1' => 20]],
            ['CRA-050', 'viande cuite',         1.0, ['effet_1' => 'nourriture', 'valeur_1' => 50]],
            ['CRA-051', 'poisson cuit',         1.0, ['effet_1' => 'nourriture', 'valeur_1' => 50]],
        ];

        foreach ($items as [$key, $name, $weight, $meta]) {
            Item::updateOrCreate(['key' => $key], [
                'name'         => $name,
                'type'         => 'craft',
                'weight'       => $weight,
                'base_quality' => 1,
                'meta'         => $meta,
            ]);
        }
    }

    private function tools(): void
    {
        // [key, name, weight, durability, profession_required, niveau_requis, bonus_recolte, bonus_vitesse, effet]
        $tools = [
            ['OUT-053', 'pioche en pierre',  5, 100, 'miner',      1,  0,  0, 'recolte'],
            ['OUT-054', 'pioche en fer',     4, 100, 'miner',     30,  5,  0, 'recolte'],
            ['OUT-055', 'pioche en acier',   3, 100, 'miner',     80, 20,  0, 'recolte'],
            ['OUT-056', 'hache en pierre',   5, 100, 'lumberjack', 1,  0,  0, 'recolte'],
            ['OUT-057', 'hache en fer',      4, 100, 'lumberjack',30,  5,  0, 'recolte'],
            ['OUT-058', 'hache en acier',    3, 100, 'lumberjack',80, 20,  0, 'recolte'],
            ['OUT-059', 'scie en pierre',    4, 100, 'carpenter',  1,  0,  0, 'transforme'],
            ['OUT-060', 'scie en fer',       3, 100, 'carpenter', 30,  5,  0, 'transforme'],
            ['OUT-061', 'scie en acier',     2, 100, 'carpenter', 80, 20,  0, 'transforme'],
            ['OUT-062', 'serpe en pierre',   3, 100, 'herbalist',  1,  0,  0, 'recolte'],
            ['OUT-063', 'serpe en fer',      2, 100, 'herbalist', 30,  5,  0, 'recolte'],
            ['OUT-064', 'serpe en acier',    1, 100, 'herbalist', 80, 20,  0, 'recolte'],
            ['OUT-065', 'canne a peche',     2, 100, 'fisher',     1,  0,  0, 'recolte'],
            ['OUT-066', 'filet de peche',    2, 100, 'fisher',    20, 20,  0, 'recolte'],
            ['OUT-067', 'couteau en pierre', 3, 100, 'hunter',     1,  0,  0, 'recolte'],
            ['OUT-068', 'couteau en fer',    2, 100, 'hunter',    30,  5,  0, 'recolte'],
            ['OUT-069', 'couteau en acier',  1, 100, 'hunter',    80, 20,  0, 'recolte'],
            ['OUT-102', 'scie',              3, 100, 'carpenter',  1,  0,  0, 'transforme'],
        ];

        foreach ($tools as [$key, $name, $weight, $durability, $profession, $niveau, $bonus_recolte, $bonus_vitesse, $effet]) {
            Item::updateOrCreate(['key' => $key], [
                'name'         => $name,
                'type'         => 'tool',
                'weight'       => $weight,
                'base_quality' => 1,
                'durability'   => $durability,
                'meta'         => [
                    'slot'               => 'outil',
                    'profession_required'=> $profession,
                    'niveau_requis'      => $niveau,
                    'effet'              => $effet,
                    'bonus_recolte'      => $bonus_recolte,
                    'bonus_vitesse'      => $bonus_vitesse,
                ],
            ]);
        }
    }

    private function weapons(): void
    {
        // [key, name, weight, slot, effet_1, valeur_1, effet_2, valeur_2]
        $weapons = [
            ['ARM-070', 'épée nordique',    5, 'main_droite', 'force',   2, 'agilite',   -1],
            ['ARM-071', 'épée de chevalier',5, 'main_droite', 'force',   2, 'agilite',   -1],
            ['ARM-072', 'couperet',         3, 'main_droite', 'force',   1, 'agilite',   -1],
            ['ARM-073', 'hache de guerre',  7, 'main_droite', 'force',   3, 'agilite',   -2],
            ['ARM-074', 'hache de bataille',7, 'main_droite', 'force',   3, 'agilite',   -2],
            ['ARM-075', 'arc',              3, 'deux_mains',  'agilite', 2, 'endurance', -1],
            ['ARM-076', 'arbalete',         5, 'deux_mains',  'agilite', 3, 'endurance', -1],
            ['ARM-077', 'baton (feu)',      4, 'deux_mains',  'magie',   2, 'endurance', -1],
            ['ARM-078', 'baton (eau)',      4, 'deux_mains',  'magie',   2, 'endurance', -1],
            ['ARM-079', 'baton (air)',      4, 'deux_mains',  'magie',   2, 'endurance', -1],
            ['ARM-080', 'baton (terre)',    4, 'deux_mains',  'magie',   2, 'endurance', -1],
        ];

        foreach ($weapons as [$key, $name, $weight, $slot, $e1, $v1, $e2, $v2]) {
            Item::updateOrCreate(['key' => $key], [
                'name'         => $name,
                'type'         => 'weapon',
                'weight'       => $weight,
                'base_quality' => 1,
                'durability'   => 100,
                'meta'         => ['slot' => $slot, 'effet_1' => $e1, 'valeur_1' => $v1, 'effet_2' => $e2, 'valeur_2' => $v2],
            ]);
        }
    }

    private function armors(): void
    {
        // [key, name, weight, slot, effet_1, valeur_1, armure]
        $armors = [
            ['DEF-081', 'robe en tissu',      1, 'torse',  'magie',    2, 0],
            ['DEF-082', 'capuchon en tissu',  1, 'tete',   'magie',    2, 0],
            ['DEF-083', 'pantalon en tissu',  1, 'jambes', 'magie',    2, 0],
            ['DEF-084', 'botte en tissu',     1, 'pieds',  'magie',    2, 0],
            ['DEF-085', 'casque de cuir',     2, 'tete',   'agilite',  2, 1],
            ['DEF-086', 'torse de cuir',      2, 'torse',  'agilite',  2, 1],
            ['DEF-087', 'jambiere de cuir',   2, 'jambes', 'agilite',  2, 1],
            ['DEF-088', 'bottes de cuir',     2, 'pieds',  'agilite',  2, 1],
            ['DEF-089', 'casque en fer',      3, 'tete',   'endurance',2, 2],
            ['DEF-090', 'torse en fer',       3, 'torse',  'endurance',2, 2],
            ['DEF-091', 'jambiere en fer',    3, 'jambes', 'endurance',2, 2],
            ['DEF-092', 'bottes en fer',      3, 'pieds',  'endurance',2, 2],
        ];

        foreach ($armors as [$key, $name, $weight, $slot, $e1, $v1, $armure]) {
            Item::updateOrCreate(['key' => $key], [
                'name'         => $name,
                'type'         => 'armor',
                'weight'       => $weight,
                'base_quality' => 1,
                'durability'   => 100,
                'meta'         => ['slot' => $slot, 'effet_1' => $e1, 'valeur_1' => $v1, 'armure' => $armure],
            ]);
        }
    }

    private function plans(): void
    {
        // Construction resources mapping nom → item key
        $resMap = [
            'pierre'        => 'RES-001',
            'poutre'        => 'CRA-040',
            'planche'       => 'CRA-042',
            'clou'          => 'CRA-033',
            'etoffe de lin' => 'CRA-016',
            'graine de ble' => 'RES-017',
            'paille'        => 'RES-019',
        ];

        // [key, name, building_key, categorie, largeur, hauteur, stockage_kg, construction_resources]
        // construction_resources = [[nom_item, qte], ...]
        $plans = [
            ['PLA-093', 'plan de forge',                 'forge',               'atelier',     1, 1,  300,  [['pierre', 100], ['poutre', 8],  ['planche', 50],  ['clou', 100]]],
            ['PLA-094', 'plan de tannerie',              'tannerie',            'atelier',     1, 1,  300,  [['pierre', 50],  ['poutre', 16], ['planche', 100], ['clou', 100]]],
            ['PLA-095', "plan d'alchimie",               'alchemy_lab',         'atelier',     1, 1,  300,  [['pierre', 20],  ['poutre', 24], ['planche', 100], ['clou', 100]]],
            ['PLA-096', 'plan de taverne',               'tavern',              'social',      2, 2,  300,  [['pierre', 200], ['poutre', 24], ['planche', 120], ['clou', 240]]],
            ['PLA-097', "plan d'atelier de charpentier", 'carpenter_workshop',  'atelier',     1, 1,  300,  [['poutre', 16],  ['planche', 100], ['clou', 120]]],
            ['PLA-101', "plan d'atelier de couture",     'sewing_workshop',     'atelier',     1, 1,  300,  [['pierre', 20],  ['poutre', 8],  ['planche', 50],  ['clou', 100]]],
            ['PLA-105', 'plan de bateau de peche',       'fishing_boat',        'special_eau', 1, 1,  200,  [['poutre', 50], ['planche', 200], ['clou', 3000], ['etoffe de lin', 100]]],
            ['PLA-111', 'plan de champs',               'farming_field',       'agriculture', 1, 1,  500,  [['graine de ble', 50], ['paille', 20]]],
            ['PLA-106', 'plan de moulin',                'mill',                'atelier',     1, 1,  300,  [['pierre', 240], ['poutre', 8],  ['planche', 100], ['etoffe de lin', 100]]],
            ['PLA-107', 'plan de mairie',                'town_hall',           'ville',       3, 2, 1000,  [['pierre', 360], ['poutre', 42], ['planche', 240]]],
            ['PLA-108', "plan d'entrepot",               'warehouse',           'stockage',    2, 1, 2200,  [['pierre', 240], ['poutre', 22], ['planche', 120]]],
            ['PLA-109', 'plan de marche',                  'market',              'ville',       2, 2, 3500,  [['pierre', 420], ['poutre', 26], ['planche', 260]]],
            ['PLA-110', "plan d'atelier de depeçage",   'depeçage_workshop',   'atelier',     1, 1,  200,  [['pierre', 50],  ['poutre', 8],  ['planche', 50],  ['clou', 50]]],
        ];

        foreach ($plans as [$key, $name, $buildingKey, $categorie, $largeur, $hauteur, $stockageKg, $constructionResources]) {
            $resources = array_map(
                fn($r) => ['item_key' => $resMap[$r[0]] ?? $r[0], 'qty' => $r[1]],
                $constructionResources
            );

            Item::updateOrCreate(['key' => $key], [
                'name'         => $name,
                'type'         => 'plan',
                'weight'       => 0.1,
                'base_quality' => 1,
                'meta'         => [
                    'building_key'           => $buildingKey,
                    'categorie'              => $categorie,
                    'largeur_tuiles'         => $largeur,
                    'hauteur_tuiles'         => $hauteur,
                    'stockage_kg'            => $stockageKg,
                    'construction_resources' => $resources,
                ],
            ]);
        }
    }

    private function documents(): void
    {
        // [key, name, rarity]
        $docs = [
            ['DOC-098', 'acte de propriété', 'commun'],
            ['DOC-099', 'titre de maire',    'rare'],
            ['DOC-100', 'contrat commercial','commun'],
        ];

        foreach ($docs as [$key, $name, $rarity]) {
            Item::updateOrCreate(['key' => $key], [
                'name'         => $name,
                'type'         => 'document',
                'weight'       => 0.1,
                'base_quality' => 1,
                'meta'         => ['rarity' => $rarity],
            ]);
        }
    }
}
