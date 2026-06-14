<?php

namespace Database\Seeders;

use App\Models\Profession;
use App\Models\ProfessionSpecialization;
use App\Models\ProfessionUnlock;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->professions();
        $this->call([
            RaceSeeder::class,
            StatXpSourceSeeder::class,
            SpecialLocationSeeder::class,
            ItemSeeder::class,
            RecipeSeeder::class,
            CityLevelSeeder::class,
            ZoneSeeder::class,
        ]);
    }

    private function resourcesLegacy(): void // conservé pour référence, non appelé
    {
        $resources = [
            ['wood', 'Bois', 'nature', 1.5], ['branches', 'Branches', 'nature', 0.4],
            ['stone', 'Pierre', 'nature', 2.2], ['clay', 'Argile', 'nature', 1.3],
            ['sand', 'Sable', 'nature', 1.1], ['water', 'Eau', 'nature', 1.0],
            ['plant_fibers', 'Fibres vegetales', 'nature', 0.2], ['herbs', 'Herbes', 'nature', 0.1],
            ['copper', 'Cuivre', 'ore', 2.5], ['iron', 'Fer', 'ore', 2.8],
            ['coal', 'Charbon', 'ore', 1.7], ['silver', 'Argent', 'ore', 2.7],
            ['gold', 'Or', 'ore', 3.0], ['meat', 'Viande', 'animal', 1.1],
            ['leather', 'Cuir', 'animal', 0.8], ['bone', 'Os', 'animal', 0.5],
            ['wool', 'Laine', 'animal', 0.4], ['wheat', 'Ble', 'agriculture', 0.6],
            ['vegetables', 'Legumes', 'agriculture', 0.7], ['flax', 'Lin', 'agriculture', 0.4],
        ];

        foreach ($resources as [$key, $name, $category, $weight]) {
            Resource::updateOrCreate(['key' => $key], ['name' => $name, 'category' => $category, 'base_weight' => $weight]);
        }
    }

    private function professions(): void
    {
        // Format : [key, nom, arbre, sigil, bonus_labels, bonus_systeme, unlocks]
        // unlocks : [[niveau, label], ...]  — niveau débloque cette ressource/capacité
        // bonus_systeme : niveau * 1% de bonus récolte/craft
        $professions = [
            // --- RECOLTE ---
            ['miner',      'Mineur',            'Recolte',        'MI', ['quantite minerai', 'qualite minerai'],          'niveau * 1% recolte', [[0, 'Minerai de fer'], [0, 'Pierre'], [10, 'Minerai de cuivre'], [25, "Minerai d'argent"], [50, "Minerai d'or"], [75, 'Charbon'], [90, 'Gemmes']]],
            ['lumberjack', 'Bucheron',           'Recolte',        'BU', ['quantite bois', 'qualite bois'],                'niveau * 1% recolte', [[0, 'Bois']]],
            ['hunter',     'Chasseur',           'Recolte',        'CH', ['quantite viande', 'qualite peau'],              'niveau * 1% recolte', [[0, 'Petit gibier'], [25, 'Gibier moyen'], [50, 'Gros gibier']]],
            ['fisher',     'Pecheur',            'Recolte',        'PE', ['quantite poisson', 'qualite poisson'],          'niveau * 1% recolte', [[0, 'Peche a la canne'], [50, 'Peche au filet'], [90, 'Bateau de peche']]],
            ['herbalist',  'Herboriste',         'Recolte',        'HE', ['quantite herbes', 'qualite herbes'],            'niveau * 1% recolte', [[0, 'Menthe sauvage'], [25, 'Aquila'], [50, 'Aconite'], [90, 'Saltare diabolus']]],
            // --- TRANSFORMATION ---
            ['blacksmith', 'Forgeron',           'Transformation', 'FO', ['qualite forge', 'durabilite outils/armes'],    'niveau * 1% qualite',   [
                [1,  'Fer (morceau, barre, lingot)'],
                [1,  'Clou'],
                [20, 'Cuivre (morceau, barre, lingot)'],
                [20, 'Bande de metal'],
                [20, 'Epees en fer'],
                [30, 'Outils en fer (pioche, hache, scie, serpe, couteau)'],
                [30, 'Couperet'],
                [50, "Argent (morceau, barre, lingot)"],
                [50, 'Feuille de metal'],
                [60, 'Armes lourdes (hache de guerre, hache de bataille)'],
                [60, 'Armures en fer'],
                [80, 'Or (morceau, barre, lingot)'],
                [80, 'Acier et outils en acier'],
            ]],
            ['carpenter',  'Charpentier',        'Transformation', 'CA', ['qualite craft bois', 'vitesse craft'],         'niveau * 1% qualite',   [
                [1,  'Buche, Planche, Poutre'],
                [1,  'Poignee, Canne a peche'],
                [30, 'Arc, Arbalete'],
                [80, 'Batons magiques (feu, eau, air, terre)'],
            ]],
            ['tanner',     'Tanneur/Couturier',  'Transformation', 'TA', ['qualite cuir', 'qualite tissu'],               'niveau * 1% qualite',   [
                [1,  'Cuir, Etoffe de lin'],
                [20, 'Vetements en tissu (robe, capuchon, pantalon, bottes)'],
                [50, 'Armures en cuir'],
            ]],
            ['alchemist',  'Alchimiste',         'Transformation', 'AL', ['efficacite potions', 'duree effets'],          'niveau * 1% efficacite',[
                [1,  'Potion de soin'],
                [50, "Potions avancees (endurance, force, agilite, magie)"],
            ]],
            // --- CONSTRUCTION ---
            ['builder',    'Batisseur',          'Construction',   'CO', ['qualite plans', 'variete plans'],              'niveau * 1% qualite',   [
                [1,  'Plans de batiments (forge, tannerie, alchimie, taverne, charpentier, couture, moulin, bateau)'],
            ]],
            // --- AGRICULTURE ---
            ['farmer',     'Fermier',            'Agriculture',    'FE', ['rendement cultures', 'vitesse pousse'],        'niveau * 1% rendement', []],
            ['cook',       'Cuisinier',          'Agriculture',    'CU', ['efficacite nourriture', 'duree buffs'],        'niveau * 1% efficacite',[
                [1,  'Pain, Viande cuite, Poisson cuit'],
            ]],
        ];

        $categoryOrder = ['Recolte' => 1, 'Transformation' => 2, 'Construction' => 3, 'Agriculture' => 4];

        foreach ($professions as $index => [$key, $name, $tree, $sigil, $bonusLabels, $bonusSysteme, $unlocks]) {
            $profession = Profession::updateOrCreate(['key' => $key], [
                'name' => $name,
                'tree' => $tree,
                'bonuses' => [
                    'visible'        => true,
                    'sigil'          => $sigil,
                    'order'          => $index + 1,
                    'category_order' => $categoryOrder[$tree],
                    'bonus_labels'   => $bonusLabels,
                    'bonus_systeme'  => $bonusSysteme,
                    'economic_role'  => $this->economicRole($key),
                ],
            ]);

            $profession->unlocks()->delete();
            foreach ($unlocks as [$level, $label]) {
                ProfessionUnlock::create([
                    'profession_id' => $profession->id,
                    'level'         => $level,
                    'label'         => $label,
                    'type'          => 'unlock',
                ]);
            }

            $profession->specializations()->delete();
        }

        Profession::whereNotIn('key', array_column($professions, 0))->get()->each(function (Profession $profession) {
            $meta = $profession->bonuses ?? [];
            $meta['visible'] = false;
            $profession->forceFill(['bonuses' => $meta])->save();
        });
    }

    private function itemsLegacy(): void // conservé pour référence, non appelé
    {
        foreach (Resource::all() as $resource) {
            Item::updateOrCreate(['key' => $resource->key], [
                'name' => $resource->name,
                'type' => 'resource',
                'resource_id' => $resource->id,
                'weight' => $resource->base_weight,
                'base_quality' => 25,
            ]);
        }

        $items = [
            ['planks', 'Planches', 'material', 1.2], ['cut_stone', 'Pierre taillee', 'material', 2.0],
            ['bricks', 'Briques', 'material', 1.8], ['ingot_iron', 'Lingot de fer', 'material', 2.4],
            ['rope', 'Corde', 'material', 0.3], ['fabric', 'Tissu', 'material', 0.4],
            ['charcoal', 'Charbon de bois', 'material', 0.8], ['wooden_handle', 'Manche en bois', 'component', 0.5],
            ['stone_axe', 'Hache de pierre', 'tool', 2.2, 55, 8], ['stone_pickaxe', 'Pioche de pierre', 'tool', 3.0, 45, 6],
            ['stone_shovel', 'Pelle de pierre', 'tool', 2.4, 45, 5],
            ['iron_pickaxe', 'Pioche en fer', 'tool', 3.8, 80, 14],
            ['sickle', 'Faucille', 'tool', 1.5, 55, 7], ['hammer', 'Marteau', 'tool', 2.5, 65, 6],
            ['sword', 'Epee', 'weapon', 3.0, 80, 10], ['bow', 'Arc', 'weapon', 2.0, 60, 8], ['shield', 'Bouclier', 'armor', 4.0, 90, 4],
        ];

        foreach ($items as $row) {
            Item::updateOrCreate(['key' => $row[0]], [
                'name' => $row[1],
                'type' => $row[2],
                'weight' => $row[3],
                'base_quality' => 35,
                'durability' => $row[4] ?? null,
                'efficiency' => $row[5] ?? 1,
            ]);
        }
    }

    private function recipesLegacy(): void // conservé pour référence, non appelé
    {
        $crafts = [
            ['planks', 'Scier des planches', 'craft', 'carpenter', 'planks', null, 2, 12, 1, [['wood', 2]], 'sawmill'],
            ['cut_stone', 'Tailler la pierre', 'craft', 'stonemason', 'cut_stone', null, 1, 14, 1, [['stone', 2]], 'quarry'],
            ['rope', 'Tresser une corde', 'craft', 'carpenter', 'rope', null, 2, 10, 1, [['plant_fibers', 3]]],
            ['charcoal', 'Faire du charbon de bois', 'craft', 'lumberjack', 'charcoal', null, 1, 18, 1, [['wood', 3]], 'campfire'],
            ['ingot_iron', 'Fondre du fer', 'craft', 'blacksmith', 'ingot_iron', null, 1, 28, 2, [['iron', 3], ['coal', 1]], 'forge'],
            ['stone_axe', 'Hache de pierre', 'craft', 'carpenter', 'stone_axe', null, 1, 30, 1, [['branches', 1], ['cut_stone', 2], ['rope', 1]]],
            ['stone_pickaxe', 'Pioche de pierre', 'craft', 'stonemason', 'stone_pickaxe', null, 1, 30, 1, [['branches', 1], ['cut_stone', 2], ['rope', 1]]],
            ['stone_shovel', 'Pelle de pierre', 'craft', 'stonemason', 'stone_shovel', null, 1, 30, 1, [['branches', 1], ['cut_stone', 1], ['rope', 1]]],
            ['iron_pickaxe', 'Pioche en fer', 'craft', 'blacksmith', 'iron_pickaxe', null, 1, 45, 2, [['wooden_handle', 1], ['ingot_iron', 3]], 'forge'],
            ['wooden_handle', 'Manche en bois', 'craft', 'carpenter', 'wooden_handle', null, 1, 12, 1, [['wood', 1]], 'sawmill'],
            ['fabric', 'Traiter le tissu', 'craft', 'tanner', 'fabric', null, 1, 18, 1, [['flax', 2]]],
            ['bricks', 'Cuire des briques', 'craft', 'stonemason', 'bricks', null, 2, 22, 1, [['clay', 2], ['sand', 1]], 'quarry'],
            ['campfire', 'Feu de camp', 'building', 'builder', null, 'campfire', 1, 20, 1, [['branches', 3], ['stone', 4]]],
            ['chest', 'Coffre', 'building', 'carpenter', null, 'chest', 1, 25, 1, [['planks', 6], ['rope', 1]]],
            ['tent', 'Tente', 'building', 'builder', null, 'tent', 1, 35, 1, [['fabric', 6], ['branches', 6], ['rope', 3]]],
            ['house_wood', 'Maison bois', 'building', 'builder', null, 'house', 1, 120, 2, [['planks', 40], ['stone', 20], ['rope', 10]]],
            ['forge', 'Forge', 'building', 'builder', null, 'forge', 1, 180, 2, [['stone', 80], ['clay', 40], ['coal', 20]]],
            ['sawmill', 'Scierie', 'building', 'builder', null, 'sawmill', 1, 160, 2, [['planks', 80], ['cut_stone', 20], ['rope', 15]]],
            ['town_hall', 'Mairie', 'building', 'architect', null, 'town_hall', 1, 400, 3, [['cut_stone', 200], ['wood', 300], ['iron', 50]]],
            ['market', 'Marche', 'building', 'merchant', null, 'market', 1, 180, 2, [['planks', 60], ['fabric', 20], ['cut_stone', 20]]],
            ['wall', 'Mur', 'building', 'mason', null, 'wall', 1, 90, 1, [['cut_stone', 35], ['clay', 10]]],
            ['guard_tower', 'Tour de garde', 'building', 'mason', null, 'guard_tower', 1, 130, 2, [['planks', 45], ['cut_stone', 35], ['rope', 8]]],
            ['warehouse', 'Entrepot', 'building', 'builder', null, 'warehouse', 1, 150, 2, [['planks', 80], ['cut_stone', 40], ['rope', 20]]],
        ];

        foreach ($crafts as $craft) {
            [$key, $name, $type, $professionKey, $resultItemKey, $buildingKey, $qty, $seconds, $level, $ingredients] = array_slice($craft, 0, 10);
            $stationKey = $craft[10] ?? null;
            $recipe = Recipe::updateOrCreate(['key' => $key], [
                'name' => $name,
                'type' => $type,
                'profession_id' => Profession::where('key', $professionKey)->value('id'),
                'result_item_id' => $resultItemKey ? Item::where('key', $resultItemKey)->value('id') : null,
                'result_building_key' => $buildingKey,
                'result_quantity' => $qty,
                'craft_seconds' => $seconds,
                'required_level' => $level,
                'station_key' => $stationKey,
            ]);

            $recipe->ingredients()->delete();
            foreach ($ingredients as [$itemKey, $quantity]) {
                $recipe->ingredients()->create(['item_id' => Item::where('key', $itemKey)->value('id'), 'quantity' => $quantity]);
            }
        }
    }

    private function economicRole(string $key): string
    {
        return match ($key) {
            'miner' => 'Alimente forgerons, macons et architectes en pierre, charbon et minerais.',
            'lumberjack' => 'Fournit bois, branches et charbon de bois aux charpentiers et constructeurs.',
            'hunter' => 'Produit viande, cuir, os et peaux pour tanneurs, cuisine et combat.',
            'fisher' => 'Apporte nourriture stable aux villes et voyageurs.',
            'blacksmith' => 'Transforme les minerais en outils, armes et equipements durables.',
            'carpenter' => 'Produit coffres, composants bois et structures utiles aux colonies.',
            'stonemason' => 'Transforme la pierre pour routes, murs et batiments solides.',
            'tanner' => 'Transforme peaux et fibres en cuir, tissu et armures souples.',
            'alchemist' => 'Valorise herbes et composants rares en potions et mixtures.',
            'builder' => 'Pose les premieres structures et les ateliers economiques.',
            'mason' => 'Construit defenses, tours et fortifications territoriales.',
            'architect' => 'Debloque urbanisme, bonus de ville et optimisation territoriale.',
            'farmer' => 'Produit cultures, fibres et nourriture de masse.',
            'breeder' => 'Fournit laine, animaux, montures et ressources d elevage.',
            'cook' => 'Convertit nourriture brute en endurance et buffs de groupe.',
            'soldier' => 'Tient les lignes, protege les recolteurs et defend les villes.',
            'archer' => 'Controle la portee et soutient les defenses.',
            'cavalier' => 'Apporte mobilite, charges et controle territorial.',
            'siege_engineer' => 'Permet les assauts de fortifications et les guerres de siege.',
            'merchant' => 'Relie les specialistes via marche, prix et caravanes.',
            'governor' => 'Organise taxes, permissions et production urbaine.',
            'diplomat' => 'Structure alliances, factions et commerce inter-villes.',
            default => 'Contribue a l economie locale.',
        };
    }
}
