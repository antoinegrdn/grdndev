<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
  protected $fillable = [
    'user_id','lease_id','rent_due_id','amount','paid_at','method','reference','notes'
  ];

  protected $casts = [
    'amount' => 'decimal:2',
    'paid_at' => 'datetime',
  ];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function lease(): BelongsTo { return $this->belongsTo(Lease::class); }
  public function rentDue(): BelongsTo { return $this->belongsTo(RentDue::class); }
}