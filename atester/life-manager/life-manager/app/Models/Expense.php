<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends Model
{
    use HasFactory;
    protected $fillable = [
        'household_id', 'paid_by', 'title', 'description',
        'amount', 'category', 'date',
        'is_recurring', 'recurring_frequency', 'recurring_day', 'recurring_end_date',
    ];

    protected $casts = [
        'amount'             => 'decimal:2',
        'date'               => 'date',
        'is_recurring'       => 'boolean',
        'recurring_end_date' => 'date',
    ];

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function splits(): HasMany
    {
        return $this->hasMany(ExpenseSplit::class);
    }
}
