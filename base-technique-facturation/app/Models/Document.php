<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'tenant_id','client_id',
        'type','number','year','sequence',
        'status','issue_date','due_date','currency',
        'subtotal','tax_total','total',
        'notes','pdf_path','sent_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'sent_at' => 'datetime',
    ];

    public function tenant() { return $this->belongsTo(Tenant::class); }
    public function client() { return $this->belongsTo(Client::class); }
    public function lines()  { return $this->hasMany(DocumentLine::class); }
}
