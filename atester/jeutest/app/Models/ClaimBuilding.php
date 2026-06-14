<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['claim_id', 'building_type', 'name', 'level', 'width_tiles', 'height_tiles', 'durability', 'max_durability', 'storage_slots'])]
class ClaimBuilding extends Model
{
    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }
}
