<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['resource_type', 'x', 'y', 'radius', 'quantite_totale', 'quantite_restante', 'is_exhausted'])]
class MiningZone extends Model
{
    protected $casts = ['is_exhausted' => 'boolean'];

    public function actions(): HasMany
    {
        return $this->hasMany(MiningAction::class, 'zone_id');
    }

    public function distanceTo(float $x, float $y): float
    {
        return sqrt(($this->x - $x) ** 2 + ($this->y - $y) ** 2);
    }

    public function containsPoint(float $x, float $y): bool
    {
        return $this->distanceTo($x, $y) <= $this->radius;
    }
}
