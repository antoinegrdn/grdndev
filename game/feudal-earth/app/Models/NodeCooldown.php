<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NodeCooldown extends Model
{
    protected $fillable = ['user_id','node_id','available_at'];

    protected $casts = [
        'available_at' => 'datetime',
    ];
}
