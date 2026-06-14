<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'city',
        'postal_code',
        'country',
        'rooms',
        'capacity',
        'checkin_time',
        'checkout_time',
        'nightly_price',
        'platform_fee_percent',
        'cleaning_cost',
        'supplies_cost',
        'wifi_info',
        'access_instructions',
    ];

    protected $casts = [
        'nightly_price' => 'decimal:2',
        'platform_fee_percent' => 'decimal:2',
        'cleaning_cost' => 'decimal:2',
        'supplies_cost' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function checklistItems()
    {
        return $this->hasMany(ChecklistItem::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
