<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id', 'client_id', 'name', 'type', 'brand', 'model',
        'serial_number', 'notes', 'installation_date', 'warranty_expires',
        'last_maintenance', 'next_maintenance', 'status', 'metadata',
    ];

    protected $casts = [
        'installation_date' => 'date',
        'warranty_expires' => 'date',
        'last_maintenance' => 'date',
        'next_maintenance' => 'date',
        'metadata' => 'array',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    public function scopeForOrganization($query, int $orgId)
    {
        return $query->where('organization_id', $orgId);
    }

    public function scopeMaintenanceDue($query, int $days = 30)
    {
        return $query->whereNotNull('next_maintenance')
                     ->where('next_maintenance', '<=', now()->addDays($days));
    }

    public function isMaintenanceDue(): bool
    {
        return $this->next_maintenance && $this->next_maintenance->isPast();
    }

    public function isUnderWarranty(): bool
    {
        return $this->warranty_expires && $this->warranty_expires->isFuture();
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'pompe' => 'Pompe',
            'climatisation' => 'Climatisation',
            'chaudiere' => 'Chaudière',
            'filtre_piscine' => 'Filtre piscine',
            'electrique' => 'Électrique',
            'autre' => 'Autre',
            default => $this->type,
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'pompe' => 'bi-droplet',
            'climatisation' => 'bi-wind',
            'chaudiere' => 'bi-fire',
            'filtre_piscine' => 'bi-water',
            'electrique' => 'bi-lightning',
            default => 'bi-tools',
        };
    }
}
