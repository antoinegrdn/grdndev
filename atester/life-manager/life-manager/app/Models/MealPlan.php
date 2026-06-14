<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlan extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id', 'week_start', 'day_of_week',
        'meal_type', 'title', 'notes',
    ];

    protected $casts = ['week_start' => 'date'];

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }
}
