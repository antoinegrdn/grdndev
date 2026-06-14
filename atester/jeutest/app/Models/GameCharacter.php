<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'city_id', 'race_id', 'name', 'x', 'y', 'precise_x', 'precise_y', 'destination_x', 'destination_y', 'movement_started_at', 'movement_ends_at', 'hunger', 'endurance', 'health', 'carry_weight', 'carry_capacity', 'meta'])]
class GameCharacter extends Model
{
    protected $table = 'characters';

    protected function casts(): array
    {
        return ['meta' => 'array', 'movement_started_at' => 'datetime', 'movement_ends_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function race(): BelongsTo
    {
        return $this->belongsTo(Race::class);
    }

    public function characterStats(): HasMany
    {
        return $this->hasMany(CharacterStat::class, 'character_id');
    }

    public function combatConfig(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CharacterCombatConfig::class, 'character_id');
    }

    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class, 'character_id');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'character_id');
    }

    public function guildMember(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(GuildMember::class, 'character_id');
    }
}
