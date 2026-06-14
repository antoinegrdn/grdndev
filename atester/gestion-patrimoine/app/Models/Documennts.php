<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
  protected $fillable = [
    'user_id','property_id','tenant_id','lease_id','rent_due_id','type','name','file_path'
  ];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function property(): BelongsTo { return $this->belongsTo(Property::class); }
  public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class); }
  public function lease(): BelongsTo { return $this->belongsTo(Lease::class); }
  public function rentDue(): BelongsTo { return $this->belongsTo(RentDue::class); }
}