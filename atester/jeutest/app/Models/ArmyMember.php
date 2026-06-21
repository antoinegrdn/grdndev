<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['army_id', 'character_id', 'rank'])]
class ArmyMember extends Model
{
    public function army(): BelongsTo { return $this->belongsTo(Army::class); }
    public function character(): BelongsTo { return $this->belongsTo(GameCharacter::class, 'character_id'); }
}
