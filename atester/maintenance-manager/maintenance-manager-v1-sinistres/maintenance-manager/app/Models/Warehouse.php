<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use BelongsToOrganization;

    protected $fillable = ['organization_id','name','location_note','is_active'];
    protected $casts = ['is_active' => 'bool'];

    public function stockLevels(): HasMany
    {
        return $this->hasMany(StockLevel::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * ✅ Items autorisés dans ce stock.
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'warehouse_item')->withTimestamps();
    }
}