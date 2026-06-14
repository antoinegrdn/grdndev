<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReminderLog extends Model
{
  protected $fillable = [
    'user_id','rent_due_id','channel','template','sent_at','status','error'
  ];

  protected $casts = ['sent_at' => 'datetime'];

  public function user(): BelongsTo { return $this->belongsTo(User::class); }
  public function rentDue(): BelongsTo { return $this->belongsTo(RentDue::class); }
}