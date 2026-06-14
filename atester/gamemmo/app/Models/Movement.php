<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movement extends Model
{
    protected $fillable = [
        'character_id', 'from_x', 'from_y', 'to_x', 'to_y', 'started_at', 'arrives_at',
    ];

    protected $casts = [
        'from_x' => 'float',
        'from_y' => 'float',
        'to_x' => 'float',
        'to_y' => 'float',
        'started_at' => 'datetime',
        'arrives_at' => 'datetime',
    ];

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function getProgressAttribute(): float
    {
        $now = now();
        if ($now->gte($this->arrives_at)) return 1.0;
        $total = $this->started_at->diffInSeconds($this->arrives_at);
        $elapsed = $this->started_at->diffInSeconds($now);
        return $total > 0 ? min(1.0, round($elapsed / $total, 4)) : 1.0;
    }

    public function getRemainingSecondsAttribute(): int
    {
        return max(0, (int) now()->diffInSeconds($this->arrives_at, false));
    }
}
