<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['x', 'y', 'terrain', 'resource_quality', 'difficulty', 'owner_city_id', 'resources', 'has_road'])]
class MapTile extends Model
{
    protected function casts(): array
    {
        return ['resources' => 'array', 'has_road' => 'boolean'];
    }

    public function nodes(): HasMany
    {
        return $this->hasMany(Node::class);
    }

    public function resourceNodes(): HasMany
    {
        return $this->hasMany(ResourceNode::class, 'tile_id');
    }
}
