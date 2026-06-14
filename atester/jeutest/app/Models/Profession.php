<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'name', 'tree', 'bonuses'])]
class Profession extends Model
{
    protected function casts(): array
    {
        return ['bonuses' => 'array'];
    }

    public function unlocks(): HasMany
    {
        return $this->hasMany(ProfessionUnlock::class)->orderBy('level');
    }

    public function specializations(): HasMany
    {
        return $this->hasMany(ProfessionSpecialization::class)->orderBy('required_level');
    }
}
