<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['character_id', 'flag_key', 'value'])]
class SpecialRaceFlag extends Model
{
    protected $table = 'special_race_flags';

    public function character(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'character_id');
    }

    public static function get(int $characterId, string $key, mixed $default = null): mixed
    {
        $flag = static::where('character_id', $characterId)->where('flag_key', $key)->first();

        return $flag ? $flag->value : $default;
    }

    public static function set(int $characterId, string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['character_id' => $characterId, 'flag_key' => $key],
            ['value' => (string) $value]
        );
    }
}
