<?php

/**
 * Configuration des types de bâtiments.
 *
 * production_rate : unités produites par heure (par niveau)
 * storage_cap     : capacité de stockage max (par niveau)
 * resource_key    : ressource produite
 * node_type       : type de node compatible
 * profession_key  : profession requise
 */

return [

    'lumber_camp' => [
        'name'            => 'Cabane de bûcheron',
        'node_type'       => 'FOREST',
        'profession_key'  => 'woodcutter',
        'resource_key'    => 'wood',
        'production_rate' => 10,   // 10 bois/h au niveau 1
        'storage_cap'     => 100,  // max 100 bois stockés au niveau 1
    ],

    'mine_shaft' => [
        'name'            => 'Puits de mine',
        'node_type'       => 'MINE',
        'profession_key'  => 'miner',
        'resource_key'    => 'stone',
        'production_rate' => 8,
        'storage_cap'     => 80,
    ],

    'hunting_post' => [
        'name'            => 'Poste de chasse',
        'node_type'       => 'HUNT',
        'profession_key'  => 'hunter',
        'resource_key'    => 'meat',
        'production_rate' => 6,
        'storage_cap'     => 60,
    ],

    'farmstead' => [
        'name'            => 'Ferme',
        'node_type'       => 'FIELD',
        'profession_key'  => 'farmer',
        'resource_key'    => 'wheat',
        'production_rate' => 12,
        'storage_cap'     => 120,
    ],

];
