<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['city_id', 'created_by_user_id', 'name'])]
class Army extends Model
{
    public function city(): BelongsTo { return $this->belongsTo(City::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by_user_id'); }
    public function members(): HasMany { return $this->hasMany(ArmyMember::class); }
    public function groups(): HasMany { return $this->hasMany(MilitaryGroup::class); }
}
