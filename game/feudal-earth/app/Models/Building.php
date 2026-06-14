<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Building extends Model
{
    protected $fillable = ['user_id', 'node_id', 'building_type_key', 'level', 'last_collected_at'];

    protected $casts = [
        'last_collected_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(Node::class);
    }

    /** Quantité actuellement stockée (plafonnée au cap). */
    public function storedAmount(): int
    {
        $config = config("buildings.{$this->building_type_key}");
        if (!$config) return 0;

        $rate    = $config['production_rate'] * $this->level;   // unités/heure
        $cap     = $config['storage_cap']     * $this->level;

        $hours   = $this->last_collected_at->diffInSeconds(now()) / 3600.0;
        $produced = $rate * $hours;

        return (int) min($produced, $cap);
    }

    /** Config du bâtiment depuis buildings.php */
    public function config(): array
    {
        return config("buildings.{$this->building_type_key}", []);
    }
}
