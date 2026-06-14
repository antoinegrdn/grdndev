<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['mayor_user_id', 'name', 'level', 'center_x', 'center_y', 'territory_radius', 'tax_rate', 'permissions', 'stats'])]
class City extends Model
{
    protected function casts(): array
    {
        return ['permissions' => 'array', 'stats' => 'array'];
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class);
    }

    public function guild(): HasOne
    {
        return $this->hasOne(Guild::class);
    }
}
