<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShoppingItem extends Model
{
    use HasFactory;
    protected $fillable = ['shopping_list_id','added_by','name','aisle','quantity','unit','is_checked','is_recurring'];
    protected $casts = ['is_checked' => 'boolean', 'is_recurring' => 'boolean', 'quantity' => 'decimal:2'];

    public function list(): BelongsTo { return $this->belongsTo(ShoppingList::class, 'shopping_list_id'); }
    public function addedBy(): BelongsTo { return $this->belongsTo(User::class, 'added_by'); }
}
