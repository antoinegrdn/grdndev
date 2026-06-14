<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
        'site_id',
        'title',
        'description',
        'icon',
        'is_highlighted',
        'sort_order'
    ];

    protected $casts = [
        'is_highlighted' => 'boolean',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
