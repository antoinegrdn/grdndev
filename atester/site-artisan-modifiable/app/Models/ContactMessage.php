<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = [
        'site_id',
        'name',
        'email',
        'phone',
        'message',
        'source',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
