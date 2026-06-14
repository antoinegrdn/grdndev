<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Lease extends Model
{
  protected $fillable = [
    'user_id','property_id','tenant_id','status','start_date','end_date',
    'rent_amount','charges_amount','deposit_amount','payment_day',
    'payment_method','lease_type','notes'
  ];

  protected $casts = [
    'start_date' => 'date',
    'end_date' => 'date',
    'rent_amount' => 'decimal:2',
    'charges_amount' => 'decimal:2',
    'deposit_amount' => 'decimal:2',
    'payment_day' => 'integer',
  ];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function property(): BelongsTo { return $this->belongsTo(Property::class); }
  public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class); }

  public function rentDues(): HasMany { return $this->hasMany(RentDue::class); }
  public function payments(): HasMany { return $this->hasMany(Payment::class); }
  public function expenses(): HasMany { return $this->hasMany(Expense::class); }
  public function documents(): HasMany { return $this->hasMany(Document::class); }

  public function getMonthlyTotalAttribute(): float {
    return (float)$this->rent_amount + (float)$this->charges_amount;
  }
}