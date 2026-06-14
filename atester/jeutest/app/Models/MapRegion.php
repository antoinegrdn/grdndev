<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'polygon', 'biome', 'owner_city_id', 'quality_modifier'])]
class MapRegion extends Model
{
    protected function casts(): array
    {
        return ['polygon' => 'array'];
    }
}
