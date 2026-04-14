<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthVaccination extends Model
{
    protected $fillable = ['health_record_id','name','date','next_date','lot','notes'];
    protected $casts = ['date' => 'date', 'next_date' => 'date'];

    public function record(): BelongsTo { return $this->belongsTo(HealthRecord::class, 'health_record_id'); }
}
