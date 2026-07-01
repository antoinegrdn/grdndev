<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolProfile extends Model
{
    use HasFactory;
    protected $fillable = ['household_id','user_id','school_name','class','class_teacher','notes'];

    public function household(): BelongsTo { return $this->belongsTo(Household::class); }
    public function child(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function grades(): HasMany { return $this->hasMany(SchoolGrade::class)->orderBy('date','desc'); }
    public function teachers(): HasMany { return $this->hasMany(SchoolTeacher::class)->orderBy('subject'); }
    public function homeworks(): HasMany { return $this->hasMany(SchoolHomework::class)->orderBy('due_date')->orderBy('created_at'); }

    public function averageBySubject(): array
    {
        return $this->grades()
            ->get()
            ->groupBy('subject')
            ->map(fn($g) => round($g->avg(fn($r) => $r->grade / $r->max_grade * 20), 2))
            ->toArray();
    }
}
