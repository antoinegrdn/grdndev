<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    use HasFactory;
    protected $fillable = ['household_id', 'category', 'amount'];

    protected $casts = ['amount' => 'decimal:2'];

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }
}
