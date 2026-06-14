<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Intervention extends Model
{
    use HasFactory, SoftDeletes;

    const STATUS_PENDING = 'en_attente';
    const STATUS_IN_PROGRESS = 'en_cours';
    const STATUS_DONE = 'termine';
    const STATUS_CANCELLED = 'annule';
    const STATUS_URGENT = 'urgent';

    const PRIORITY_LOW = 'basse';
    const PRIORITY_NORMAL = 'normale';
    const PRIORITY_HIGH = 'haute';
    const PRIORITY_CRITICAL = 'critique';

    protected $fillable = [
        'organization_id', 'client_id', 'technician_id', 'contract_id',
        'reference', 'title', 'description', 'status', 'priority', 'location',
        'scheduled_at', 'started_at', 'completed_at', 'duration_minutes',
        'report', 'materials_used', 'signature_path', 'client_name_signed',
        'client_satisfied', 'labor_cost', 'materials_cost', 'metadata',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'materials_used' => 'array',
        'metadata' => 'array',
        'client_satisfied' => 'boolean',
    ];

    // Relations
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(InterventionPhoto::class)->orderBy('order');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(InterventionNote::class)->latest();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    // Scopes
    public function scopeForOrganization($query, int $orgId)
    {
        return $query->where('organization_id', $orgId);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_at', today());
    }

    public function scopeOverdue($query)
    {
        return $query->where('scheduled_at', '<', now())
                     ->whereNotIn('status', [self::STATUS_DONE, self::STATUS_CANCELLED]);
    }

    public function scopeUpcoming($query, int $days = 7)
    {
        return $query->whereBetween('scheduled_at', [now(), now()->addDays($days)]);
    }

    // Helpers
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'En attente',
            self::STATUS_IN_PROGRESS => 'En cours',
            self::STATUS_DONE => 'Terminé',
            self::STATUS_CANCELLED => 'Annulé',
            self::STATUS_URGENT => 'Urgent',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_IN_PROGRESS => 'info',
            self::STATUS_DONE => 'success',
            self::STATUS_CANCELLED => 'secondary',
            self::STATUS_URGENT => 'danger',
            default => 'secondary',
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            self::PRIORITY_LOW => 'Basse',
            self::PRIORITY_NORMAL => 'Normale',
            self::PRIORITY_HIGH => 'Haute',
            self::PRIORITY_CRITICAL => 'Critique',
            default => $this->priority,
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            self::PRIORITY_LOW => 'secondary',
            self::PRIORITY_NORMAL => 'primary',
            self::PRIORITY_HIGH => 'warning',
            self::PRIORITY_CRITICAL => 'danger',
            default => 'secondary',
        };
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_DONE;
    }

    public function isOverdue(): bool
    {
        return $this->scheduled_at &&
               $this->scheduled_at->isPast() &&
               !in_array($this->status, [self::STATUS_DONE, self::STATUS_CANCELLED]);
    }

    public function generateReference(): string
    {
        $prefix = 'INT';
        $year = now()->format('Y');
        $count = static::whereYear('created_at', $year)
                        ->where('organization_id', $this->organization_id)
                        ->count() + 1;
        return sprintf('%s-%s-%05d', $prefix, $year, $count);
    }
}
