<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use BelongsToOrganization;

    public const STATUS_PLANIFIE  = 'planifie';
    public const STATUS_CONFIRME  = 'confirme';
    public const STATUS_ANNULE    = 'annule';
    public const STATUS_TERMINE   = 'termine';

    public const STATUTS = [
        self::STATUS_PLANIFIE => 'Planifié',
        self::STATUS_CONFIRME => 'Confirmé',
        self::STATUS_ANNULE   => 'Annulé',
        self::STATUS_TERMINE  => 'Terminé',
    ];

    public const STATUT_BADGES = [
        self::STATUS_PLANIFIE => 'bg-secondary',
        self::STATUS_CONFIRME => 'bg-primary',
        self::STATUS_ANNULE   => 'bg-danger',
        self::STATUS_TERMINE  => 'bg-success',
    ];

    protected $fillable = [
        'organization_id',
        'company_id',
        'location_id',
        'title',
        'description',
        'start_at',
        'end_at',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at'   => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
