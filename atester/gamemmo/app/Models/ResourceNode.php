<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResourceNode extends Model
{
    protected $fillable = [
        'type', 'biome', 'pos_x', 'pos_y', 'quantity', 'max_quantity', 'respawn_at',
    ];

    protected $casts = [
        'pos_x' => 'float',
        'pos_y' => 'float',
        'quantity' => 'integer',
        'max_quantity' => 'integer',
        'respawn_at' => 'datetime',
    ];

    public function harvestActions(): HasMany
    {
        return $this->hasMany(HarvestAction::class);
    }

    public function isDepleted(): bool
    {
        return $this->quantity <= 0;
    }

    public function checkRespawn(): void
    {
        if ($this->quantity <= 0 && $this->respawn_at && now()->gte($this->respawn_at)) {
            $this->update(['quantity' => $this->max_quantity, 'respawn_at' => null]);
        }
    }
}
