<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleMaintenance extends Model
{
    protected $fillable = ['vehicle_id','type','date','mileage','cost','garage','notes','next_date','next_mileage'];
    protected $casts = ['date' => 'date', 'next_date' => 'date', 'cost' => 'decimal:2'];

    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
}
