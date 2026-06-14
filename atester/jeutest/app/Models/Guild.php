<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['city_id', 'name', 'banner_color', 'guild_master_character_id'])]
class Guild extends Model
{
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function guildMaster(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'guild_master_character_id');
    }

    public function groups(): HasMany
    {
        return $this->hasMany(GuildGroup::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(GuildMember::class);
    }

    public function joinRequests(): HasMany
    {
        return $this->hasMany(GuildJoinRequest::class);
    }
}
