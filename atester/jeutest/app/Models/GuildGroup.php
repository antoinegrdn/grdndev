<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['guild_id', 'name', 'leader_character_id', 'max_size'])]
class GuildGroup extends Model
{
    public function guild(): BelongsTo
    {
        return $this->belongsTo(Guild::class);
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'leader_character_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(GuildMember::class, 'group_id');
    }
}
