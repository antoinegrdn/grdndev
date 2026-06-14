<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tile_id', 'region_id', 'type', 'x', 'y', 'radius', 'biome', 'profile', 'resource_type', 'quality', 'reserve_total', 'reserve_remaining', 'regen_rate', 'rarity', 'last_regenerated_at'])]
class ResourceNode extends Model
{
    protected function casts(): array
    {
        return ['last_regenerated_at' => 'datetime'];
    }

    public function tile(): BelongsTo
    {
        return $this->belongsTo(MapTile::class, 'tile_id');
    }
}
