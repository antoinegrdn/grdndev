<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentTask extends Model
{
    public const STATUS_EN_ATTENTE = 'en_attente';
    public const STATUS_EN_COURS = 'en_cours';
    public const STATUS_FAIT = 'fait';
    public const STATUS_FAIT_PAR_ENTREPRISE = 'fait_par_entreprise';

    protected $fillable = ['incident_id', 'text', 'status', 'company_name'];

    public function incident(): BelongsTo
    {
        return $this->belongsTo(Incident::class);
    }

    public function isDone(): bool
    {
        return in_array($this->status, [self::STATUS_FAIT, self::STATUS_FAIT_PAR_ENTREPRISE], true);
    }
}
