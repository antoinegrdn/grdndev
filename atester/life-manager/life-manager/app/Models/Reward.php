<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reward extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id', 'created_by', 'title', 'description',
        'icon', 'points_required', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(RewardClaim::class);
    }

    public function pendingClaims(): HasMany
    {
        return $this->hasMany(RewardClaim::class)->where('status', 'pending');
    }
}
