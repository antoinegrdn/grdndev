<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['character_id', 'from_x', 'from_y', 'to_x', 'to_y', 'path', 'mode', 'speed_kmh', 'started_at', 'arrives_at', 'completed_at'])]
class Movement extends Model
{
    protected function casts(): array
    {
        return ['path' => 'array', 'speed_kmh' => 'float', 'started_at' => 'datetime', 'arrives_at' => 'datetime', 'completed_at' => 'datetime'];
    }
}
