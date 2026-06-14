<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'name', 'description', 'lore', 'base_force', 'base_agilite', 'base_endurance', 'base_intelligence', 'base_charisme', 'racial_traits'])]
class Race extends Model
{
    protected function casts(): array
    {
        return ['racial_traits' => 'array'];
    }

    public function characters(): HasMany
    {
        return $this->hasMany(GameCharacter::class);
    }

    public function baseStats(): array
    {
        return [
            'force'        => $this->base_force,
            'agilite'      => $this->base_agilite,
            'endurance'    => $this->base_endurance,
            'intelligence' => $this->base_intelligence,
            'charisme'     => $this->base_charisme,
        ];
    }
}
