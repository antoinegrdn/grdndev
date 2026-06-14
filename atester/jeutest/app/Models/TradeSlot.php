<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradeSlot extends Model
{
    protected $fillable = [
        'trade_id', 'side', 'type',
        'item_id', 'quantity', 'quality',
        'claim_building_id',
    ];

    public function trade(): BelongsTo
    {
        return $this->belongsTo(Trade::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function claimBuilding(): BelongsTo
    {
        return $this->belongsTo(ClaimBuilding::class);
    }
}
