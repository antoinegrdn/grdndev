<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['attacker_group_id', 'defender_group_id', 'winner', 'action_type', 'status', 'round_count', 'next_round_at', 'details'])]
class CombatLog extends Model
{
    protected $casts = [
        'details'       => 'array',
        'next_round_at' => 'datetime',
    ];

    public function attackerGroup(): BelongsTo { return $this->belongsTo(MilitaryGroup::class, 'attacker_group_id'); }
    public function defenderGroup(): BelongsTo { return $this->belongsTo(MilitaryGroup::class, 'defender_group_id'); }
}
