<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZoneResource extends Model
{
    protected $fillable = ['zone_id', 'item_key', 'item_nom', 'profession_key', 'niveau_min', 'duree_secondes', 'rendement_unite'];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(GatheringZone::class, 'zone_id');
    }
}
