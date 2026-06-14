<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['event_type', 'character_id', 'character_name', 'description', 'is_public', 'occurred_at'])]
class SpecialRaceEvent extends Model
{
    protected $table = 'special_race_events';

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime', 'is_public' => 'boolean'];
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'character_id');
    }

    public static function log(string $type, ?GameCharacter $character, string $description, bool $public = true): void
    {
        static::create([
            'event_type'     => $type,
            'character_id'   => $character?->id,
            'character_name' => $character?->name,
            'description'    => $description,
            'is_public'      => $public,
            'occurred_at'    => now(),
        ]);
    }
}
