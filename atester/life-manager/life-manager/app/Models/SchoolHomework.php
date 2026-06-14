<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolHomework extends Model
{
    protected $fillable = ['school_profile_id', 'subject', 'description', 'due_date', 'is_done'];

    protected $casts = ['due_date' => 'date', 'is_done' => 'boolean'];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(SchoolProfile::class, 'school_profile_id');
    }
}
