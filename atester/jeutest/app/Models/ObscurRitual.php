<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['target_character_id', 'initiated_by_character_id', 'participants', 'started_at', 'zone_seconds', 'status', 'result_notes', 'completed_at'])]
class ObscurRitual extends Model
{
    protected $table = 'obscur_rituals';

    protected function casts(): array
    {
        return [
            'participants' => 'array',
            'started_at'   => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function target(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'target_character_id');
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(GameCharacter::class, 'initiated_by_character_id');
    }

    public function secondsNeeded(): int
    {
        return 6 * 3600; // 6 heures
    }

    public function participantCount(): int
    {
        return count($this->participants ?? []);
    }

    public function allGoldPaid(): bool
    {
        foreach ($this->participants ?? [] as $p) {
            if (empty($p['gold_paid'])) return false;
        }
        return $this->participantCount() >= 4;
    }
}
