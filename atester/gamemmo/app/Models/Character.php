<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Character extends Model
{
    protected $fillable = [
        'user_id', 'name', 'pos_x', 'pos_y', 'speed', 'carry_capacity', 'settlement_id',
    ];

    protected $casts = [
        'pos_x' => 'float',
        'pos_y' => 'float',
        'speed' => 'integer',
        'carry_capacity' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activeMovement(): HasOne
    {
        return $this->hasOne(Movement::class)->latestOfMany();
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function activeHarvest(): HasOne
    {
        return $this->hasOne(HarvestAction::class)->where('completed', false)->latestOfMany();
    }

    public function activeBuildAction(): HasOne
    {
        return $this->hasOne(BuildAction::class)->latestOfMany();
    }

    /**
     * Calcule la position actuelle par interpolation linéaire.
     * Résout automatiquement le mouvement terminé.
     */
    public function getCurrentPosition(): array
    {
        $movement = $this->activeMovement()->first();

        if (!$movement) {
            return ['x' => (float) $this->pos_x, 'y' => (float) $this->pos_y];
        }

        $now = now();

        if ($now->gte($movement->arrives_at)) {
            $this->update(['pos_x' => $movement->to_x, 'pos_y' => $movement->to_y]);
            $movement->delete();
            return ['x' => (float) $movement->to_x, 'y' => (float) $movement->to_y];
        }

        $totalSeconds = $movement->started_at->diffInSeconds($movement->arrives_at);
        $elapsedSeconds = $movement->started_at->diffInSeconds($now);
        $progress = $totalSeconds > 0 ? min(1.0, $elapsedSeconds / $totalSeconds) : 1.0;

        return [
            'x' => round((float) $movement->from_x + ((float) $movement->to_x - (float) $movement->from_x) * $progress, 2),
            'y' => round((float) $movement->from_y + ((float) $movement->to_y - (float) $movement->from_y) * $progress, 2),
        ];
    }

    public function isBusy(): bool
    {
        if ($this->activeMovement()->exists()) return true;
        if ($this->activeHarvest()->exists()) return true;
        return false;
    }

    public function getInventoryWeight(): int
    {
        return (int) $this->inventoryItems()->sum('quantity');
    }

    public function hasEnoughCapacity(int $qty): bool
    {
        return ($this->getInventoryWeight() + $qty) <= $this->carry_capacity;
    }

    public function distanceTo(float $x, float $y): float
    {
        $pos = $this->getCurrentPosition();
        return sqrt(($pos['x'] - $x) ** 2 + ($pos['y'] - $y) ** 2);
    }
}
