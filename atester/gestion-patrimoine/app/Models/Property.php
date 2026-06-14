<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Property extends Model
{
  protected $fillable = [
    'user_id','name','type','address_line1','address_line2','postal_code','city','country',
    'surface_m2','rooms','furnished','notes','is_active'
  ];

  protected $casts = [
    'surface_m2' => 'decimal:2',
    'furnished' => 'boolean',
    'is_active' => 'boolean',
  ];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function leases(): HasMany { return $this->hasMany(Lease::class); }
  public function expenses(): HasMany { return $this->hasMany(Expense::class); }
  public function documents(): HasMany { return $this->hasMany(Document::class); }
}