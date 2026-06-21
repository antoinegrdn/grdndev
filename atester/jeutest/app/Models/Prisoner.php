<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['character_id', 'captor_character_id', 'combat_log_id', 'release_at', 'is_released', 'equipment_looted'])]
class Prisoner extends Model
{
    protected $casts = ['release_at' => 'datetime', 'is_released' => 'boolean', 'equipment_looted' => 'boolean'];

    public function character(): BelongsTo { return $this->belongsTo(GameCharacter::class, 'character_id'); }
    public function captor(): BelongsTo { return $this->belongsTo(GameCharacter::class, 'captor_character_id'); }
    public function combatLog(): BelongsTo { return $this->belongsTo(CombatLog::class); }
}
