<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['key', 'name', 'type', 'resource_id', 'weight', 'base_quality', 'durability', 'efficiency', 'meta'])]
class Item extends Model
{
    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }
}
