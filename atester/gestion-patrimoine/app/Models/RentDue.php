<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class RentDue extends Model
{
  protected $fillable = [
    'user_id','lease_id','period_year','period_month','due_date',
    'rent_amount','charges_amount','total_amount','status','paid_at','receipt_path'
  ];

  protected $casts = [
    'period_year' => 'integer',
    'period_month' => 'integer',
    'due_date' => 'date',
    'rent_amount' => 'decimal:2',
    'charges_amount' => 'decimal:2',
    'total_amount' => 'decimal:2',
    'paid_at' => 'datetime',
  ];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function lease(): BelongsTo { return $this->belongsTo(Lease::class); }
  public function payments(): HasMany { return $this->hasMany(Payment::class); }

  public function getLabelAttribute(): string {
    return sprintf('%02d/%d', $this->period_month, $this->period_year);
  }

  public function getPaidSumAttribute(): float {
    return (float)$this->payments()->sum('amount');
  }

  public function getBalanceAttribute(): float {
    return max(0, (float)$this->total_amount - $this->paid_sum);
  }
}