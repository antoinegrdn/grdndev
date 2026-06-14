<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmergencyContact extends Model
{
    use HasFactory;
    protected $fillable = ['household_id','name','phone','relationship','email','address','notes','is_emergency','order'];
    protected $casts = ['is_emergency' => 'boolean'];

    public function household(): BelongsTo { return $this->belongsTo(Household::class); }
}
