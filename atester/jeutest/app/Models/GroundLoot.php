<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['x', 'y', 'items', 'dropped_by_character_id', 'dropped_by_name', 'expires_at'])]
class GroundLoot extends Model
{
    protected $table = 'ground_loot';

    protected function casts(): array
    {
        return [
            'items'      => 'array',
            'expires_at' => 'datetime',
        ];
    }

    public function droppedBy(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'dropped_by_character_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /** Retourne les loots non expirés dans un rayon (en km) autour d'un point */
    public static function nearPoint(float $x, float $y, float $radiusKm = 0.5): \Illuminate\Database\Eloquent\Collection
    {
        return static::whereNull('expires_at')
            ->orWhere('expires_at', '>', now())
            ->get()
            ->filter(fn ($loot) =>
                hypot((float) $loot->x - $x, (float) $loot->y - $y) <= $radiusKm
            )
            ->values();
    }
}
