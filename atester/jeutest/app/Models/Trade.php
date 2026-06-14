<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trade extends Model
{
    protected $fillable = [
        'initiator_id', 'receiver_id', 'status',
        'confirmed_by_initiator', 'confirmed_by_receiver', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'confirmed_by_initiator' => 'boolean',
            'confirmed_by_receiver'  => 'boolean',
            'expires_at'             => 'datetime',
        ];
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'initiator_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'receiver_id');
    }

    public function slots(): HasMany
    {
        return $this->hasMany(TradeSlot::class);
    }

    public function initiatorSlots(): HasMany
    {
        return $this->hasMany(TradeSlot::class)->where('side', 'initiator');
    }

    public function receiverSlots(): HasMany
    {
        return $this->hasMany(TradeSlot::class)->where('side', 'receiver');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending'
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
