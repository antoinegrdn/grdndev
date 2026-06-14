<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['character_id', 'position', 'posture', 'skill_primary', 'skill_secondary', 'auto_potion_threshold', 'auto_retreat_threshold'])]
class CharacterCombatConfig extends Model
{
    protected $table = 'character_combat_configs';

    public function character(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'character_id');
    }
}
