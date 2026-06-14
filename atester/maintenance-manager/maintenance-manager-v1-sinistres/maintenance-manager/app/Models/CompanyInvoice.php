<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyInvoice extends Model
{
    protected $fillable = [
        'company_id',
        'organization_id',
        'original_name',
        'filename',
        'amount',
        'invoice_date',
        'description',
        'uploaded_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
