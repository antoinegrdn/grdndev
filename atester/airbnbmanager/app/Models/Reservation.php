<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'user_id',
        'guest_name',
        'guest_count',
        'platform',
        'checkin_date',
        'checkout_date',
        'surplus_amount',
        'total_amount',
        'cleaning_fee',
        'platform_fee',
        'net_amount',
        'notes',
    ];

    protected $casts = [
        'checkin_date' => 'date',
        'checkout_date' => 'date',
        'surplus_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'cleaning_fee' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (Reservation $reservation) {
            if ($reservation->property_id && $reservation->checkin_date && $reservation->checkout_date) {
                $reservation->applyPropertyPricing();
            }
        });
    }

    public function applyPropertyPricing(?Property $property = null): void
    {
        $property = $property ?: Property::find($this->property_id);

        if (! $property || ! $this->checkin_date || ! $this->checkout_date) {
            return;
        }

        $nights = max(1, Carbon::parse($this->checkin_date)->diffInDays(Carbon::parse($this->checkout_date)));
        $surplus = (float) ($this->surplus_amount ?? 0);
        $total = ($nights * (float) ($property->nightly_price ?? 0)) + $surplus;
        $fixedFees = (float) ($property->cleaning_cost ?? 0) + (float) ($property->supplies_cost ?? 0);
        $platformFee = $total * ((float) ($property->platform_fee_percent ?? 0) / 100);

        $this->total_amount = $total;
        $this->cleaning_fee = $fixedFees;
        $this->platform_fee = $platformFee;
        $this->net_amount = max(0, $total - $fixedFees - $platformFee);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }
}
