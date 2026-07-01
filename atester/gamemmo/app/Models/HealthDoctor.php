<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthDoctor extends Model
{
    use HasFactory;
    protected $fillable = ['household_id','name','specialty','phone','address','city','notes','is_family_doctor'];
    protected $casts = ['is_family_doctor' => 'boolean'];

    public function household(): BelongsTo { return $this->belongsTo(Household::class); }
}
