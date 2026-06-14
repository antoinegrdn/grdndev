<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meter extends Model
{
    use BelongsToOrganization;

    protected $fillable = [
        'organization_id','name','type','unit','location_note','alert_delta_threshold','is_active'
    ];

    protected $casts = ['is_active' => 'bool'];

    public function readings(): HasMany { return $this->hasMany(MeterReading::class); }
    public function location()
{
    return $this->belongsTo(Location::class);
}

}
