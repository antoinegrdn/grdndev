<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HealthRecord extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id','user_id','blood_type','allergies','chronic_conditions',
        'current_medications','notes','birth_date','social_security','mutual_insurance',
    ];
    protected $casts = ['birth_date' => 'date'];

    public function household(): BelongsTo { return $this->belongsTo(Household::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function vaccinations(): HasMany { return $this->hasMany(HealthVaccination::class)->orderBy('date','desc'); }
}
