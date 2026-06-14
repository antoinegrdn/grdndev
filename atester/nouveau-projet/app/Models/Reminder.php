<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id', 'user_id', 'client_id', 'intervention_id',
        'equipment_id', 'title', 'message', 'remind_at', 'type',
        'is_sent', 'is_dismissed', 'send_email',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'is_sent' => 'boolean',
        'is_dismissed' => 'boolean',
        'send_email' => 'boolean',
    ];

    public function organization(): BelongsTo { return $this->belongsTo(Organization::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function intervention(): BelongsTo { return $this->belongsTo(Intervention::class); }
    public function equipment(): BelongsTo { return $this->belongsTo(Equipment::class); }

    public function scopePending($query)
    {
        return $query->where('is_sent', false)->where('is_dismissed', false);
    }

    public function scopeDue($query)
    {
        return $query->pending()->where('remind_at', '<=', now());
    }

    public function scopeUpcoming($query, int $days = 7)
    {
        return $query->pending()->whereBetween('remind_at', [now(), now()->addDays($days)]);
    }
}
