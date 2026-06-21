<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['army_id', 'leader_character_id', 'name'])]
class MilitaryGroup extends Model
{
    public function army(): BelongsTo { return $this->belongsTo(Army::class); }
    public function leader(): BelongsTo { return $this->belongsTo(GameCharacter::class, 'leader_character_id'); }
    public function members(): HasMany { return $this->hasMany(MilitaryGroupMember::class, 'group_id'); }
}
