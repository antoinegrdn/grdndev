<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['owner_id', 'name', 'level', 'x', 'y', 'width_tiles', 'height_tiles'])]
class Claim extends Model
{
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(ClaimBuilding::class);
    }

    public function parcels(): HasMany
    {
        return $this->hasMany(ClaimParcel::class);
    }

    public function inventory(): HasMany
    {
        return $this->hasMany(ClaimInventory::class);
    }

    public function hasChest(): bool
    {
        return $this->buildings()->where('building_type', 'chest')->exists();
    }
}
