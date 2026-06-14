<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['character_id', 'phase', 'witness_id', 'phase3_started_at', 'phase3_zone_seconds', 'result', 'completed_at'])]
class SaigneRitual extends Model
{
    protected $table = 'saigne_rituals';

    protected function casts(): array
    {
        return ['phase3_started_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'character_id');
    }

    public function witness(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'witness_id');
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    public function phase3SecondsNeeded(): int
    {
        return 48 * 3600; // 48 heures
    }

    public function phase3Progress(): float
    {
        return min(1.0, $this->phase3_zone_seconds / $this->phase3SecondsNeeded());
    }
}
