<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['character_id', 'profession_id', 'level', 'xp', 'specialized', 'selected_at'])]
class Skill extends Model
{
    protected function casts(): array
    {
        return ['specialized' => 'boolean', 'selected_at' => 'datetime'];
    }

    public function profession(): BelongsTo
    {
        return $this->belongsTo(Profession::class);
    }
}
