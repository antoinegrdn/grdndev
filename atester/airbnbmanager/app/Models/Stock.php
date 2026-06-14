<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = ['property_id', 'name', 'quantity', 'min_quantity'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function isLow(): bool
    {
        return $this->quantity < $this->min_quantity;
    }
}
