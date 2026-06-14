<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
  protected $fillable = [
    'user_id','property_id','lease_id','category','label','amount','expense_date',
    'is_recurring','recurrence_rule','vendor','document_path'
  ];

  protected $casts = [
    'amount' => 'decimal:2',
    'expense_date' => 'date',
    'is_recurring' => 'boolean',
  ];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function property(): BelongsTo { return $this->belongsTo(Property::class); }
  public function lease(): BelongsTo { return $this->belongsTo(Lease::class); }
}