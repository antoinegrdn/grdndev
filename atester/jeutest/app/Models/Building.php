<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['owner_id', 'region_id', 'building_type', 'city_id', 'owner_user_id', 'key', 'name', 'category', 'x', 'y', 'world_x', 'world_y', 'rotation', 'size', 'width_tiles', 'height_tiles', 'level', 'quality', 'storage_capacity', 'storage_slots', 'durability', 'upkeep_due_at', 'bonuses'])]
class Building extends Model
{
    protected function casts(): array
    {
        return ['bonuses' => 'array'];
    }

    public function inventory(): HasMany
    {
        return $this->hasMany(BuildingInventory::class);
    }

    public function city(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\City::class);
    }
}
