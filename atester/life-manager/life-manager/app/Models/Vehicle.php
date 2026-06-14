<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id','user_id','name','type','brand','model','year','plate',
        'color','vin','mileage','insurance_expiry','ct_date','next_ct_date','notes',
    ];
    protected $casts = ['insurance_expiry' => 'date', 'ct_date' => 'date', 'next_ct_date' => 'date'];

    public function household(): BelongsTo { return $this->belongsTo(Household::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function maintenances(): HasMany { return $this->hasMany(VehicleMaintenance::class)->orderBy('date','desc'); }

    public function isInsuranceExpiringSoon(): bool
    {
        return $this->insurance_expiry && $this->insurance_expiry->isFuture()
            && $this->insurance_expiry->diffInDays(now()) <= 30;
    }
    public function isCtExpiringSoon(): bool
    {
        return $this->next_ct_date && $this->next_ct_date->isFuture()
            && $this->next_ct_date->diffInDays(now()) <= 60;
    }
}
