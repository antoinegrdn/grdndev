<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HarvestAction extends Model
{
    protected $fillable = [
        'character_id', 'resource_node_id', 'quantity_to_harvest',
        'started_at', 'completes_at', 'completed',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completes_at' => 'datetime',
        'completed' => 'boolean',
        'quantity_to_harvest' => 'integer',
    ];

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function resourceNode(): BelongsTo
    {
        return $this->belongsTo(ResourceNode::class);
    }

    public function isComplete(): bool
    {
        return $this->completed || now()->gte($this->completes_at);
    }

    public function getRemainingSecondsAttribute(): int
    {
        return max(0, (int) now()->diffInSeconds($this->completes_at, false));
    }

    public function getProgressAttribute(): float
    {
        $total = $this->started_at->diffInSeconds($this->completes_at);
        $elapsed = $this->started_at->diffInSeconds(now());
        return $total > 0 ? min(1.0, round($elapsed / $total, 4)) : 1.0;
    }
}
