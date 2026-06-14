<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use BelongsToOrganization;

    protected $fillable = [
        'organization_id','warehouse_id','item_id','user_id',
        'type','quantity','quantity_before','quantity_after','note'
    ];

    public function warehouse(){ return $this->belongsTo(Warehouse::class); }
    public function item(){ return $this->belongsTo(Item::class); }
    public function user(){ return $this->belongsTo(User::class); }
}
