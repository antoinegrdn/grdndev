<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentLine extends Model
{
    protected $fillable = [
        'document_id','label','qty','unit_price','tax_rate','line_total',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
        'tax_rate' => 'decimal:2',
    ];

    public function document() { return $this->belongsTo(Document::class); }
}
