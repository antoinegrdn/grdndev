<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class StockLevel extends Model
{
    use BelongsToOrganization;

    protected $fillable = [
        'organization_id','warehouse_id','item_id','quantity','low_stock_threshold'
    ];

    public function warehouse(){ return $this->belongsTo(Warehouse::class); }
    public function item(){ return $this->belongsTo(Item::class); }
}
