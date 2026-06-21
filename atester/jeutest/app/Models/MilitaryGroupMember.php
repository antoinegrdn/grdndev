<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['group_id', 'character_id', 'follow_leader'])]
class MilitaryGroupMember extends Model
{
    public function group(): BelongsTo { return $this->belongsTo(MilitaryGroup::class, 'group_id'); }
    public function character(): BelongsTo { return $this->belongsTo(GameCharacter::class, 'character_id'); }
}
