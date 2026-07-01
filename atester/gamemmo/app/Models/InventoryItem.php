<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id','user_id','name','category','location','quantity','unit',
        'expiry_date','price','brand','serial_number','warranty_expiry','notes',
    ];
    protected $casts = ['expiry_date' => 'date', 'warranty_expiry' => 'date', 'price' => 'decimal:2'];

    public function household(): BelongsTo { return $this->belongsTo(Household::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function isExpiringSoon(): bool
    {
        return $this->expiry_date && $this->expiry_date->isFuture()
            && $this->expiry_date->diffInDays(now()) <= 7;
    }
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }
}
