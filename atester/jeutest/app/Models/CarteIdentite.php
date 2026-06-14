<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['dead_character_id', 'dead_character_name', 'dead_character_race', 'holder_character_id', 'held_since', 'consumed_in_ritual_id', 'consumed_at'])]
class CarteIdentite extends Model
{
    protected $table = 'carte_identite';

    protected function casts(): array
    {
        return [
            'held_since'   => 'datetime',
            'consumed_at'  => 'datetime',
        ];
    }

    public function deadCharacter(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'dead_character_id');
    }

    public function holder(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'holder_character_id');
    }

    public function isHeld(): bool
    {
        return $this->holder_character_id !== null;
    }

    public function isConsumed(): bool
    {
        return $this->consumed_at !== null;
    }

    public function isUsable(): bool
    {
        return !$this->isConsumed() && $this->isHeld();
    }
}
