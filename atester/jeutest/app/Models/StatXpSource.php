<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['stat_key', 'action_key', 'xp_per_action', 'cooldown_seconds', 'daily_cap', 'description'])]
class StatXpSource extends Model
{
    protected $table = 'stat_xp_sources';
}
