<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Tenant extends Model
{
  protected $fillable = [
    'user_id','first_name','last_name','email','phone','birthdate','current_address','notes'
  ];

  protected $casts = ['birthdate' => 'date'];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function leases(): HasMany { return $this->hasMany(Lease::class); }

  public function getFullNameAttribute(): string {
    return trim($this->first_name.' '.$this->last_name);
  }
}