<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Node extends Model
{
    protected $fillable = [
        'key','type','lat','lng','radius_m','cooldown_seconds','loot_table_json'
    ];

    protected $casts = [
        'loot_table_json' => 'array',
        'lat' => 'float',
        'lng' => 'float',
    ];
}
