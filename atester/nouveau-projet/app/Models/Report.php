<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = ['organization_id', 'intervention_id', 'path', 'filename', 'type', 'generated_at'];

    protected $casts = ['generated_at' => 'datetime'];

    public function organization(): BelongsTo { return $this->belongsTo(Organization::class); }
    public function intervention(): BelongsTo { return $this->belongsTo(Intervention::class); }

    public function getUrlAttribute(): string
    {
        return route('reports.download', $this);
    }
}
