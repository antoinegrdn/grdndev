<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolTeacher extends Model
{
    protected $fillable = ['school_profile_id','name','subject','email','phone','notes'];

    public function profile(): BelongsTo { return $this->belongsTo(SchoolProfile::class, 'school_profile_id'); }
}
