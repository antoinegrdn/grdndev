<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = [
        'site_id',
        'author_name',
        'author_job',
        'content',
        'rating'
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
