<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Profession;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    // Mapping noms CSV → clés DB des professions
    private array $profMap = [
        'forgeron'              => 'blacksmith',
        'charpentier'           => 'carpenter',
        'tisserand'             => 'tanner',
        'agriculteur'           => 'farmer',
        'alchimiste'            => 'alchemist',
        'cuisinier'             => 'cook',
        'tanneur'               => 'tanner',
        'batisseur'             => 'builder',
        'herboriste'            => 'herbalist',
        'chasseur'              => 'hunter',
        'pas besoin de metier'  => null,
    ];

    // Mapping noms ateliers CSV → clés station DB
    private array $stationMap = [
        'forge'                     => 'forge',
        'atelier de charpentier'    => 'carpenter_workshop',
        'atelier de couture'        => 'sewing_workshop',
        'moulin'                    => 'mill',
        "laboratoire d'alchimie"    => 'alchemy_lab',
        'taverne'                   => 'tavern',
        'tannerie'                  => 'tannery',
        "atelier de depeçage"       => 'depeçage_workshop',
        'town_hall'                 => 'town_hall',
    ];

    // Mapping noms ingrédients CSV → clés item DB
    private array $itemMap = [
        'fibre de lin'          => 'RES-015',
        'etoffe de lin'         => 'CRA-016',
        'blé'                   => 'RES-018',
        'ble'                   => 'RES-018',
        'bois'                  => 'RES-006',
        'champignon'            => 'RES-023',
        'herbe comestible'      => 'RES-024',
        'graine de blé'         => 'RES-017',
        'graine de lin'         => 'RES-014',
        'petit gibier'          => 'RES-020',
        'gibier moyen'          => 'RES-021',
        'gros gibier'           => 'RES-022',
        'morceau de cuivre'     => 'CRA-024',
        "morceau d'argent"      => 'CRA-027',
        "morceau d'or"          => 'CRA-030',
        'minerai de fer'        => 'RES-002',
        'charbon'               => 'RES-036',
        'minerai de cuivre'     => 'RES-003',
        "minerai d'argent"      => 'RES-004',
        "minerai d'or"          => 'RES-005',
        'morceau de fer'        => 'CRA-021',
        'barre de fer'          => 'CRA-022',
        'lingot de fer'         => 'CRA-023',
        'morceau de cuivre'     => 'CRA-024',
        'barre de cuivre'       => 'CRA-025',
        'lingot de cuivre'      => 'CRA-026',
        "morceau d'argent"      => 'CRA-027',
        "barre d'argent"        => 'CRA-028',
        "lingot d'argent"       => 'CRA-029',
        "morceau d'or"          => 'CRA-030',
        "barre d'or"            => 'CRA-031',
        "lingot d'or"           => 'CRA-032',
        'clou'                  => 'CRA-033',
        'bande de metal'        => 'CRA-034',
        'feuille de metal'      => 'CRA-035',
        'poignée'               => 'CRA-038',
        'poutre'                => 'CRA-040',
        'buche'                 => 'CRA-041',
        'planche'               => 'CRA-042',
        'cuir'                  => 'CRA-052',
        'plan vierge'           => 'CRA-103',
        "lingot d'acier"        => 'CRA-104',
        'rondins de bois'       => 'RES-006',
        'rondin'                => 'RES-039',
        'branche'               => 'RES-037',
        'pierre'                => 'RES-001',
        'viande'                => 'RES-011',
        'peau'                  => 'RES-012',
        'poisson'               => 'RES-013',
        'menthe sauvage'        => 'RES-007',
        'aquila'                => 'RES-008',
        'aconite'               => 'RES-009',
        'saltare diabolus'      => 'RES-010',
    ];

    public function run(): void
    {
        // [recipe_code, nom, profession, niveau, atelier, item_resultat, qte, temps_minutes, ingredients, outil_requis, xp]
        // ingredients = [[nom_item, qte], ...]
        // Recettes vides (ration, acte, titre, contrat) : TODO - ingrédients à définir plus tard
        $recipes = [
            ['REC-001', 'etoffe de lin',                'tisserand',   1,  'atelier de couture',      'CRA-016',  1,   5,  [['fibre de lin', 10]],                                                     null, null],
            ['REC-002', 'farine',                       'agriculteur', 1,  'moulin',                  'CRA-020', 10,   5,  [['blé', 100]],                                                              null, null],
            ['REC-003', 'morceau de fer',               'forgeron',    1,  'forge',                   'CRA-021',  1,   1,  [['minerai de fer', 1], ['charbon', 1]],                                     null, null],
            ['REC-004', 'barre de fer',                 'forgeron',    1,  'forge',                   'CRA-022',  1,   2,  [['minerai de fer', 5], ['charbon', 2]],                                     null, null],
            ['REC-005', 'lingot de fer',                'forgeron',    1,  'forge',                   'CRA-023',  1,   5,  [['minerai de fer', 20], ['charbon', 5]],                                    null, null],
            ['REC-006', 'morceau de cuivre',            'forgeron',   20,  'forge',                   'CRA-024',  1,   1,  [['minerai de cuivre', 1], ['charbon', 1]],                                  null, null],
            ['REC-007', 'barre de cuivre',              'forgeron',   20,  'forge',                   'CRA-025',  1,   2,  [['minerai de cuivre', 5], ['charbon', 2]],                                  null, null],
            ['REC-008', 'lingot de cuivre',             'forgeron',   20,  'forge',                   'CRA-026',  1,   5,  [['minerai de cuivre', 20], ['charbon', 5]],                                 null, null],
            ['REC-009', "morceau d'argent",             'forgeron',   50,  'forge',                   'CRA-027',  1,   1,  [["minerai d'argent", 1], ['charbon', 1]],                                   null, null],
            ['REC-010', "barre d'argent",               'forgeron',   50,  'forge',                   'CRA-028',  1,   2,  [["minerai d'argent", 5], ['charbon', 2]],                                   null, null],
            ['REC-011', "lingot d'argent",              'forgeron',   50,  'forge',                   'CRA-029',  1,   5,  [["minerai d'argent", 20], ['charbon', 5]],                                  null, null],
            ['REC-012', "morceau d'or",                 'forgeron',   80,  'forge',                   'CRA-030',  1,   1,  [["minerai d'or", 5], ['charbon', 1]],                                       null, null],
            ['REC-013', "barre d'or",                   'forgeron',   80,  'forge',                   'CRA-031',  1,   2,  [["minerai d'or", 20], ['charbon', 2]],                                      null, null],
            ['REC-014', "lingot d'or",                  'forgeron',   80,  'forge',                   'CRA-032',  1,   5,  [["minerai d'or", 80], ['charbon', 5]],                                      null, null],
            ['REC-015', 'clou',                         'forgeron',    1,  'forge',                   'CRA-033',100,   1,  [['morceau de fer', 100], ['charbon', 1]],                                   null, null],
            ['REC-016', 'bande de metal',               'forgeron',   20,  'forge',                   'CRA-034', 10,   2,  [['barre de fer', 10], ['charbon', 2]],                                      null, null],
            ['REC-017', 'feuille de metal',             'forgeron',   50,  'forge',                   'CRA-035',  1,   5,  [['lingot de fer', 1], ['charbon', 5]],                                      null, null],
            ['REC-018', 'buche',                        'charpentier', 1,  'atelier de charpentier',  'CRA-041',  5,   1,  [['rondins de bois', 1]],                                                    'OUT-102', null],
            ['REC-019', 'planche',                      'charpentier', 1,  'atelier de charpentier',  'CRA-042', 10,   5,  [['rondins de bois', 1]],                                                    'OUT-102', null],
            ['REC-020', 'poutre',                       'charpentier', 1,  'atelier de charpentier',  'CRA-040',  1,  10,  [['rondins de bois', 1]],                                                    'OUT-102', null],
            ['REC-021', 'potion de soin',               'alchimiste',  1,  "laboratoire d'alchimie",  'CRA-043',  1,  10,  [['menthe sauvage', 10], ['aquila', 10]],                                    null, null],
            ['REC-022', "potion d'endurance",           'alchimiste', 50,  "laboratoire d'alchimie",  'CRA-044',  1,  30,  [['aquila', 50], ['aconite', 50]],                                           null, null],
            ['REC-023', 'potion de force',              'alchimiste', 50,  "laboratoire d'alchimie",  'CRA-045',  1,  30,  [['aconite', 50], ['saltare diabolus', 50]],                                 null, null],
            ['REC-024', "potion d'agilité",             'alchimiste', 50,  "laboratoire d'alchimie",  'CRA-046',  1,  30,  [['saltare diabolus', 50], ['menthe sauvage', 50]],                          null, null],
            ['REC-025', 'potion de magie',              'alchimiste', 50,  "laboratoire d'alchimie",  'CRA-047',  1,  30,  [['menthe sauvage', 50], ['saltare diabolus', 50]],                          null, null],
            ['REC-026', 'ration',                       null,          0,  null,                       'CRA-048',  1,  30,  [['champignon', 1], ['herbe comestible', 1]],                            null, 1],
            ['REC-027', 'pain',                         'cuisinier',   1,  'taverne',                 'CRA-049', 10,  60,  [['blé', 100]],                                                              null, null],
            ['REC-028', 'viande cuite',                 'cuisinier',   1,  'taverne',                 'CRA-050', 10,  30,  [['viande', 10]],                                                            null, null],
            ['REC-029', 'poisson cuit',                 'cuisinier',   1,  'taverne',                 'CRA-051', 10,  30,  [['poisson', 10]],                                                           null, null],
            ['REC-030', 'cuir',                         'tanneur',     1,  'tannerie',                'CRA-052',  1,   5,  [['peau', 2]],                                                               null, null],
            ['REC-031', 'pioche en pierre',             null,          0,  null,                      'OUT-053',  1,   5,  [['branche', 1], ['pierre', 1]],                                             null, null],
            ['REC-032', 'pioche en fer',                'forgeron',   30,  'forge',                   'OUT-054',  1,  20,  [['poignée', 3], ['lingot de fer', 2]],                                      null, null],
            ['REC-033', 'pioche en acier',              'forgeron',   80,  'forge',                   'OUT-055',  1,  60,  [['poignée', 3], ["lingot d'acier", 2]],                                     null, null],
            ['REC-034', 'hache en pierre',              null,          0,  null,                      'OUT-056',  1,   5,  [['branche', 1], ['pierre', 2]],                                             null, null],
            ['REC-035', 'hache en fer',                 'forgeron',   30,  'forge',                   'OUT-057',  1,  20,  [['poignée', 3], ['lingot de fer', 2]],                                      null, null],
            ['REC-036', 'hache en acier',               'forgeron',   80,  'forge',                   'OUT-058',  1,  60,  [['poignée', 3], ["lingot d'acier", 2]],                                     null, null],
            ['REC-037', 'scie en pierre',               null,          0,  null,                      'OUT-059',  1,   5,  [['branche', 1], ['pierre', 5]],                                             null, null],
            ['REC-038', 'scie en fer',                  'forgeron',   30,  'forge',                   'OUT-060',  1,  20,  [['poignée', 1], ['lingot de fer', 2]],                                      null, null],
            ['REC-039', 'scie en acier',                'forgeron',   80,  'forge',                   'OUT-061',  1,  60,  [['poignée', 1], ["lingot d'acier", 2]],                                     null, null],
            ['REC-040', 'serpe en pierre',              null,          0,  null,                      'OUT-062',  1,   5,  [['branche', 1], ['pierre', 1]],                                             null, null],
            ['REC-041', 'serpe en fer',                 'forgeron',   30,  'forge',                   'OUT-063',  1,  20,  [['poignée', 1], ['barre de fer', 2]],                                       null, null],
            ['REC-042', 'serpe en acier',               'forgeron',   80,  'forge',                   'OUT-064',  1,  60,  [['poignée', 1], ["lingot d'acier", 2]],                                     null, null],
            ['REC-043', 'canne a peche',                'charpentier', 0,  'atelier de charpentier',  'OUT-065',  1,  20,  [['branche', 3]],                                                            null, null],
            ['REC-044', 'filet de peche',               'tisserand',   0,  'atelier de couture',      'OUT-066',  1,  60,  [['fibre de lin', 60]],                                                      null, null],
            ['REC-045', 'couteau en pierre',            null,          0,  null,                      'OUT-067',  1,   5,  [['branche', 1], ['pierre', 1]],                                             null, null],
            ['REC-046', 'couteau en fer',               'forgeron',   30,  'forge',                   'OUT-068',  1,  20,  [['poignée', 1], ['barre de fer', 1]],                                       null, null],
            ['REC-047', 'couteau en acier',             'forgeron',   80,  'forge',                   'OUT-069',  1,  60,  [['poignée', 1], ["lingot d'acier", 1], ['feuille de metal', 1]],            null, null],
            ['REC-048', 'épée nordique',                'forgeron',   20,  'forge',                   'ARM-070',  1, 120,  [['poignée', 1], ['lingot de fer', 5], ['feuille de metal', 1]],             null, null],
            ['REC-049', 'épée de chevalier',            'forgeron',   20,  'forge',                   'ARM-071',  1, 120,  [['poignée', 1], ['lingot de fer', 5], ['feuille de metal', 1]],             null, null],
            ['REC-050', 'couperet',                     'forgeron',   30,  'forge',                   'ARM-072',  1,  60,  [['poignée', 1], ['lingot de fer', 2], ['bande de metal', 1]],               null, null],
            ['REC-051', 'hache de guerre',              'forgeron',   60,  'forge',                   'ARM-073',  1, 180,  [['poignée', 5], ['lingot de fer', 10], ['feuille de metal', 2]],            null, null],
            ['REC-052', 'hache de bataille',            'forgeron',   60,  'forge',                   'ARM-074',  1, 180,  [['poignée', 5], ['lingot de fer', 10], ['feuille de metal', 2]],            null, null],
            ['REC-053', 'arc',                          'charpentier',30,  'atelier de charpentier',  'ARM-075',  1, 120,  [['rondin', 5], ['fibre de lin', 50]],                                       null, null],
            ['REC-054', 'arbalete',                     'charpentier',30,  'atelier de charpentier',  'ARM-076',  1, 180,  [['planche', 5], ['fibre de lin', 100]],                                     null, null],
            ['REC-055', 'baton (feu)',                  'charpentier',80,  'atelier de charpentier',  'ARM-077',  1, 360,  [['poutre', 1], ['fibre de lin', 50], ['aconite', 100]],                     null, null],
            ['REC-056', 'baton (eau)',                  'charpentier',80,  'atelier de charpentier',  'ARM-078',  1, 360,  [['poutre', 1], ['fibre de lin', 50], ['menthe sauvage', 100]],              null, null],
            ['REC-057', 'baton (air)',                  'charpentier',80,  'atelier de charpentier',  'ARM-079',  1, 360,  [['poutre', 1], ['fibre de lin', 50], ['saltare diabolus', 100]],            null, null],
            ['REC-058', 'baton (terre)',                'charpentier',80,  'atelier de charpentier',  'ARM-080',  1, 360,  [['poutre', 1], ['fibre de lin', 50], ['aquila', 100]],                      null, null],
            ['REC-059', 'robe en tissu',                'tisserand',  20,  'atelier de couture',      'DEF-081',  1, 120,  [['fibre de lin', 200]],                                                     null, null],
            ['REC-060', 'capuchon en tissu',            'tisserand',  20,  'atelier de couture',      'DEF-082',  1, 120,  [['fibre de lin', 200]],                                                     null, null],
            ['REC-061', 'pantalon en tissu',            'tisserand',  20,  'atelier de couture',      'DEF-083',  1, 120,  [['fibre de lin', 200]],                                                     null, null],
            ['REC-062', 'botte en tissu',               'tisserand',  20,  'atelier de couture',      'DEF-084',  1, 120,  [['fibre de lin', 200]],                                                     null, null],
            ['REC-063', 'casque de cuir',               'tanneur',    50,  'tannerie',                'DEF-085',  1, 360,  [['cuir', 100], ['fibre de lin', 40]],                                       null, null],
            ['REC-064', 'torse de cuir',                'tanneur',    50,  'tannerie',                'DEF-086',  1, 360,  [['cuir', 100], ['fibre de lin', 40]],                                       null, null],
            ['REC-065', 'jambiere de cuir',             'tanneur',    50,  'tannerie',                'DEF-087',  1, 360,  [['cuir', 100], ['fibre de lin', 40]],                                       null, null],
            ['REC-066', 'bottes de cuir',               'tanneur',    50,  'tannerie',                'DEF-088',  1, 360,  [['cuir', 100], ['fibre de lin', 40]],                                       null, null],
            ['REC-067', 'casque en fer',                'forgeron',   60,  'forge',                   'DEF-089',  1, 720,  [['lingot de fer', 10], ['bande de metal', 30], ['feuille de metal', 20]],   null, null],
            ['REC-068', 'torse en fer',                 'forgeron',   60,  'forge',                   'DEF-090',  1, 720,  [['lingot de fer', 10], ['bande de metal', 30], ['feuille de metal', 20]],   null, null],
            ['REC-069', 'jambiere en fer',              'forgeron',   60,  'forge',                   'DEF-091',  1, 720,  [['lingot de fer', 10], ['bande de metal', 30], ['feuille de metal', 20]],   null, null],
            ['REC-070', 'bottes en fer',                'forgeron',   60,  'forge',                   'DEF-092',  1, 720,  [['lingot de fer', 10], ['bande de metal', 30], ['feuille de metal', 20]],   null, null],
            ['REC-071', 'plan de forge',                'batisseur',   1,  null,                      'PLA-093',  1,1080,  [['plan vierge', 1], ['minerai de fer', 100], ['minerai de cuivre', 50], ["minerai d'argent", 30]], null, null],
            ['REC-072', 'plan de tannerie',             'batisseur',   1,  null,                      'PLA-094',  1,1080,  [['plan vierge', 1], ['peau', 100]],                                          null, null],
            ['REC-073', "plan d'alchimie",              'batisseur',   1,  null,                      'PLA-095',  1,1080,  [['plan vierge', 1], ['aconite', 100], ['menthe sauvage', 100], ['saltare diabolus', 100]], null, null],
            ['REC-074', 'plan de taverne',              'batisseur',   1,  null,                      'PLA-096',  1,1080,  [['plan vierge', 1], ['viande', 100], ['poisson', 100]],                      null, null],
            ['REC-075', "plan d'atelier de charpentier",'batisseur',  1,  null,                      'PLA-097',  1,1080,  [['plan vierge', 1], ['poutre', 10], ['planche', 50], ['rondin', 100]],        null, null],
            ['REC-076', "plan d'atelier de couture",    'batisseur',   1,  null,                      'PLA-101',  1,1080,  [['plan vierge', 1], ['fibre de lin', 400]],                                  null, null],
            ['REC-077', 'poignée',                      'charpentier', 1,  'atelier de charpentier',  'CRA-038',  1,   5,  [['branche', 2]],                                                             'OUT-102', 2],
            ['REC-078', 'plan vierge',                  'batisseur',   1,  null,                      'CRA-103',  1,  10,  [['fibre de lin', 5]],                                                        null, 3],
            ['REC-079', 'acte de propriété',            null,          0,  null,                      'DOC-098',  1,1080,  [],                                                                            null, null], // TODO: ingrédients à définir
            ['REC-080', 'titre de maire',               null,          0,  null,                      'DOC-099',  1,   0,  [],                                                                            null, null], // TODO: ingrédients à définir
            ['REC-081', 'contrat commercial',           null,          0,  null,                      'DOC-100',  1,   0,  [],                                                                            null, null], // TODO: ingrédients à définir
            ['REC-082', "lingot d'acier",               'forgeron',   80,  'forge',                   'CRA-104',  1,  10,  [['lingot de fer', 1], ['charbon', 10]],                                      null, 10],
            ['REC-083', 'plan de moulin',      'batisseur', 1, null, 'PLA-106', 1,    0, [['plan vierge', 1], ['fibre de lin', 200], ['blé', 200]], null, null],
            ['REC-084', 'plan de mairie',  'batisseur', 1, null, 'PLA-107', 1, 1080, [['plan vierge', 1], ['minerai de fer', 100], ['bois', 100], ['viande', 100], ['peau', 100]], null, null],
            ['REC-085', "plan d'entrepot",'batisseur', 1, null, 'PLA-108', 1, 1080, [['plan vierge', 1], ['lingot de fer', 50], ['poutre', 50], ['etoffe de lin', 50]],              null, null],
            ['REC-086', 'plan de marche', 'batisseur', 1, null, 'PLA-109', 1, 1080, [['plan vierge', 1], ["lingot d'argent", 50], ['poutre', 50], ['planche', 100], ['etoffe de lin', 50]], null, null],
            // Dépeçage — résultat primaire viande, peau en secondary_output (meta)
            ['REC-087', 'dépeçage petit gibier',  'chasseur',  1, "atelier de depeçage", 'RES-011', 1,  30, [['petit gibier', 1]], ['secondary_output' => ['item_key' => 'RES-012', 'quantity' => 1]], 5],
            ['REC-088', 'dépeçage gibier moyen',  'chasseur', 20, "atelier de depeçage", 'RES-011', 3,  60, [['gibier moyen',  1]], ['secondary_output' => ['item_key' => 'RES-012', 'quantity' => 2]], 15],
            ['REC-089', 'dépeçage gros gibier',   'chasseur', 40, "atelier de depeçage", 'RES-011', 8, 120, [['gros gibier',   1]], ['secondary_output' => ['item_key' => 'RES-012', 'quantity' => 4]], 30],
            // Frappe de monnaie — mairie uniquement, pas de métier requis
            ['REC-090', 'frappe pièce de cuivre', null, 0, 'town_hall', 'MON-001', 1,  5, [['morceau de cuivre',  1]], null, null],
            ['REC-091', "frappe pièce d'argent",  null, 0, 'town_hall', 'MON-002', 1,  5, [["morceau d'argent",   1]], null, null],
            ['REC-092', "frappe pièce d'or",      null, 0, 'town_hall', 'MON-003', 1,  5, [["morceau d'or",       1]], null, null],
            // Extraction de graines
            ['REC-093', 'extraction graines de blé', 'agriculteur',  1, null, 'RES-017', 10, 60, [['blé',          1]], null, 2],
            ['REC-094', 'extraction graines de lin', 'agriculteur',  1, null, 'RES-014', 10, 60, [['fibre de lin',  1]], null, 2],
            ['REC-095', 'plan de champs',            'batisseur',    1, null, 'PLA-111',  1, 300, [['plan vierge', 1], ['graine de blé', 50], ['graine de lin', 50]], null, null],
        ];

        foreach ($recipes as [$code, $name, $profNom, $level, $atelier, $resultKey, $qty, $minutes, $ingredients, $outilKey, $xp]) {
            $professionId = null;
            if ($profNom && isset($this->profMap[$profNom])) {
                $profKey = $this->profMap[$profNom];
                if ($profKey) {
                    $professionId = Profession::where('key', $profKey)->value('id');
                }
            }

            $stationKey = null;
            if ($atelier && isset($this->stationMap[$atelier])) {
                $stationKey = $this->stationMap[$atelier];
            }

            $meta = [];
            if ($outilKey) {
                $meta['outil_requis'] = $outilKey;
            }
            if ($xp) {
                $meta['xp_gain'] = $xp;
            }
            if (str_contains($name, 'TODO') || empty($ingredients) && in_array($code, ['REC-079', 'REC-080', 'REC-081'])) {
                $meta['todo'] = 'ingrédients à définir';
            }

            $recipe = Recipe::updateOrCreate(['key' => $code], [
                'name'              => $name,
                'type'              => 'craft',
                'profession_id'     => $professionId,
                'result_item_id'    => Item::where('key', $resultKey)->value('id'),
                'result_quantity'   => $qty,
                'craft_seconds'     => $minutes * 60,
                'required_level'    => $level,
                'station_key'       => $stationKey,
                'meta'              => $meta ?: null,
            ]);

            $recipe->ingredients()->delete();
            foreach ($ingredients as [$ingredientNom, $ingredientQty]) {
                $itemKey = $this->itemMap[$ingredientNom] ?? null;
                if (!$itemKey) {
                    continue;
                }
                $itemId = Item::where('key', $itemKey)->value('id');
                if ($itemId) {
                    $recipe->ingredients()->create(['item_id' => $itemId, 'quantity' => $ingredientQty]);
                }
            }
        }

        $this->buildingRecipes();
    }

    private function buildingRecipes(): void
    {
        // Recettes de construction dans les claims (type=building, result_building_key = clé dans BuildingService::DEFINITIONS)
        $buildings = [
            // [key, name, result_building_key, craft_seconds, ingredients = [[item_key, qty], ...]]
            ['BUILD-chest', 'Coffre de chantier', 'chest', 30, []],
        ];

        foreach ($buildings as [$key, $name, $buildingKey, $seconds, $ingredients]) {
            $recipe = Recipe::updateOrCreate(['key' => $key], [
                'name'                => $name,
                'type'                => 'building',
                'result_building_key' => $buildingKey,
                'result_item_id'      => null,
                'result_quantity'     => 1,
                'craft_seconds'       => $seconds,
                'required_level'      => 0,
                'profession_id'       => null,
                'station_key'         => null,
            ]);

            $recipe->ingredients()->delete();
            foreach ($ingredients as [$itemKey, $qty]) {
                $itemId = Item::where('key', $itemKey)->value('id');
                if ($itemId) {
                    $recipe->ingredients()->create(['item_id' => $itemId, 'quantity' => $qty]);
                }
            }
        }
    }
}
