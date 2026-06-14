<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShoppingList extends Model
{
    use HasFactory;
    protected $fillable = ['household_id', 'name'];

    public function household(): BelongsTo { return $this->belongsTo(Household::class); }
    public function items(): HasMany { return $this->hasMany(ShoppingItem::class)->orderBy('aisle')->orderBy('name'); }
    public function pendingItems(): HasMany { return $this->hasMany(ShoppingItem::class)->where('is_checked', false); }
}
