<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Settlement extends Model
{
    public const LEVEL_NAMES = [
        1 => 'Camp',
        2 => 'Hameau',
        3 => 'Village',
        4 => 'Bourg',
        5 => 'Ville',
    ];

    public const LEVEL_THRESHOLDS = [
        1 => 1,
        2 => 3,
        3 => 10,
        4 => 20,
        5 => 50,
    ];

    protected $fillable = [
        'name', 'mayor_id', 'pos_x', 'pos_y', 'radius', 'level', 'player_count',
    ];

    protected $casts = [
        'pos_x' => 'float',
        'pos_y' => 'float',
        'level' => 'integer',
        'player_count' => 'integer',
        'radius' => 'integer',
    ];

    public function mayor(): BelongsTo
    {
        return $this->belongsTo(Character::class, 'mayor_id');
    }

    public function residents(): HasMany
    {
        return $this->hasMany(Character::class);
    }

    public function getLevelNameAttribute(): string
    {
        return self::LEVEL_NAMES[$this->level] ?? 'Inconnu';
    }

    public function updateLevel(): void
    {
        $count = $this->residents()->count();
        $this->player_count = $count;

        $newLevel = 1;
        foreach (self::LEVEL_THRESHOLDS as $level => $threshold) {
            if ($count >= $threshold) {
                $newLevel = $level;
            }
        }

        $this->level = $newLevel;
        $this->save();
    }
}
