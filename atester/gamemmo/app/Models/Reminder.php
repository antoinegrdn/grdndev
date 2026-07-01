<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Reminder extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id', 'user_id', 'title', 'description',
        'type', 'remind_at', 'is_done', 'remindable_id', 'remindable_type',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'is_done'   => 'boolean',
    ];

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function remindable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isUpcoming(): bool
    {
        return !$this->is_done && $this->remind_at->isFuture();
    }

    public function isOverdue(): bool
    {
        return !$this->is_done && $this->remind_at->isPast();
    }
}
