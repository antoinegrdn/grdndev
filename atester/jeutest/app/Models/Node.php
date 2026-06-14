<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['map_tile_id', 'resource_id', 'type', 'quantity', 'quality', 'depleted_until'])]
class Node extends Model
{
    protected function casts(): array
    {
        return ['depleted_until' => 'datetime'];
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }
}
