<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['guild_id', 'character_id', 'group_id', 'rank'])]
class GuildMember extends Model
{
    public function guild(): BelongsTo
    {
        return $this->belongsTo(Guild::class);
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'character_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(GuildGroup::class, 'group_id');
    }
}
