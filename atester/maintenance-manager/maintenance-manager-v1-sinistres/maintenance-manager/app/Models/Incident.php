<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incident extends Model
{
    use BelongsToOrganization;

    public const STATUS_EN_ATTENTE = 'en_attente';
    public const STATUS_EN_COURS = 'en_cours';
    public const STATUS_FAIT = 'fait';
    public const STATUS_FAIT_PAR_ENTREPRISE = 'fait_par_entreprise';

    protected $fillable = [
        'organization_id',
        'location_id',
        'ref',
        'zone',
        'remarks',
        'status',
        'company_name',
        'created_by',
        'updated_by',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(IncidentPhoto::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(IncidentTask::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function refreshStatusFromTasks(): void
{
    // si aucune observation, on ne force rien
    if (!$this->tasks()->exists()) return;

    $total = $this->tasks()->count();

    $done = $this->tasks()
        ->whereIn('status', [
            \App\Models\IncidentTask::STATUS_FAIT,
            \App\Models\IncidentTask::STATUS_FAIT_PAR_ENTREPRISE,
        ])->count();

    if ($total > 0 && $done === $total) {
        // tout est fait => incident fait
        $this->status = self::STATUS_FAIT;
        $this->company_name = null; // optionnel : l'entreprise est au niveau observation
        $this->updated_by = auth()->id() ?? $this->updated_by;
        $this->save();
    }
}

}
