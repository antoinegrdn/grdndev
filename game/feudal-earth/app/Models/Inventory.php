<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = ['user_id','resource_id','quantity'];

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public static function addForUser(int $userId, int $resourceId, int $qty): void
    {
        $row = self::firstOrCreate(
            ['user_id' => $userId, 'resource_id' => $resourceId],
            ['quantity' => 0]
        );

        $row->increment('quantity', max(0, $qty));
    }
}
