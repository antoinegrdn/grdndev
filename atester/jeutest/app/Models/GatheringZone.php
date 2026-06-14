<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GatheringZone extends Model
{
    protected $fillable = ['code', 'type', 'center_x_km', 'center_y_km', 'radius_km', 'qualite'];

    public function resources(): HasMany
    {
        return $this->hasMany(ZoneResource::class, 'zone_id');
    }
}
