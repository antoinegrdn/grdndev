<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    protected $fillable = [
        'site_id',
        'title',
        'image_path',
        'sort_order'
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
