<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketListing extends Model
{
    protected $fillable = [
        'building_id', 'seller_id', 'buyer_id',
        'item_id', 'quantity', 'price_copper',
        'status', 'expires_at', 'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'sold_at'    => 'datetime',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'seller_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'buyer_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->expires_at->isFuture();
    }
}
