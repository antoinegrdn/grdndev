<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'character_id', 'node_id', 'zone_id', 'type', 'search_resource_type', 'result_message', 'started_at', 'ends_at', 'completed', 'result'])]
class MiningAction extends Model
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ends_at'    => 'datetime',
            'completed'  => 'boolean',
            'result'     => 'array',
        ];
    }

    public function node(): BelongsTo
    {
        return $this->belongsTo(ResourceNode::class, 'node_id');
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(MiningZone::class, 'zone_id');
    }
}
