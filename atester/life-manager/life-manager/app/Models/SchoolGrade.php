<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolGrade extends Model
{
    protected $fillable = ['school_profile_id','subject','grade','max_grade','trimester','date','title','notes'];
    protected $casts = ['date' => 'date', 'grade' => 'decimal:2', 'max_grade' => 'decimal:2'];

    public function profile(): BelongsTo { return $this->belongsTo(SchoolProfile::class, 'school_profile_id'); }

    public function getOn20Attribute(): float
    {
        return round($this->grade / $this->max_grade * 20, 2);
    }
}
