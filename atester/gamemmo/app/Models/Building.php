<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    // Coût en ressources par type
    public const COSTS = [
        'camp'      => ['wood' => 10, 'stone' => 5],
        'house'     => ['wood' => 20, 'stone' => 10],
        'warehouse' => ['wood' => 15, 'stone' => 20],
        'wall'      => ['wood' => 0,  'stone' => 15],
        'workshop'  => ['wood' => 25, 'stone' => 15],
    ];

    // Durée de construction en secondes (1 builder)
    public const BUILD_TIMES = [
        'camp'      => 120,
        'house'     => 300,
        'warehouse' => 480,
        'wall'      => 180,
        'workshop'  => 600,
    ];

    protected $fillable = [
        'name', 'type', 'pos_x', 'pos_y', 'built_by', 'settlement_id',
        'health', 'max_health', 'is_complete', 'build_started_at', 'build_completes_at',
    ];

    protected $casts = [
        'pos_x' => 'float',
        'pos_y' => 'float',
        'health' => 'integer',
        'max_health' => 'integer',
        'is_complete' => 'boolean',
        'build_started_at' => 'datetime',
        'build_completes_at' => 'datetime',
    ];

    public function builder(): BelongsTo
    {
        return $this->belongsTo(Character::class, 'built_by');
    }

    public function buildActions(): HasMany
    {
        return $this->hasMany(BuildAction::class);
    }

    public function checkCompletion(): void
    {
        if (!$this->is_complete && $this->build_completes_at && now()->gte($this->build_completes_at)) {
            $this->update(['is_complete' => true]);
        }
    }

    public function getBuildProgressAttribute(): float
    {
        if ($this->is_complete) return 1.0;
        if (!$this->build_started_at || !$this->build_completes_at) return 0.0;
        $total = $this->build_started_at->diffInSeconds($this->build_completes_at);
        $elapsed = $this->build_started_at->diffInSeconds(now());
        return $total > 0 ? min(1.0, round($elapsed / $total, 4)) : 0.0;
    }
}
