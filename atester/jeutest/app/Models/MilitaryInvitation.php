<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['type', 'target_id', 'character_id', 'invited_by_character_id', 'status'])]
class MilitaryInvitation extends Model
{
    public function character(): BelongsTo { return $this->belongsTo(GameCharacter::class, 'character_id'); }
    public function invitedBy(): BelongsTo { return $this->belongsTo(GameCharacter::class, 'invited_by_character_id'); }
}
