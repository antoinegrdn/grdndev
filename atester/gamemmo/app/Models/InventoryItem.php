<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    protected $fillable = ['character_id', 'resource_type', 'quantity'];

    protected $casts = ['quantity' => 'integer'];

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }
}
