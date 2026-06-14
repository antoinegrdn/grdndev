<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'character_id', 'node_id', 'started_at', 'ends_at', 'completed', 'result'])]
class MiningAction extends Model
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ends_at' => 'datetime',
            'completed' => 'boolean',
            'result' => 'array',
        ];
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(ResourceNode::class, 'node_id');
    }
}
