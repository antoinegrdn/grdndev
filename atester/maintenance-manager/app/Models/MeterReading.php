<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class MeterReading extends Model
{
    use BelongsToOrganization;

    protected $fillable = [
        'organization_id','meter_id','user_id','read_at','value','delta_from_prev','photo_path'
    ];

    protected $casts = ['read_at' => 'date'];

    public function meter(){ return $this->belongsTo(Meter::class); }
    public function user(){ return $this->belongsTo(User::class); }
}
