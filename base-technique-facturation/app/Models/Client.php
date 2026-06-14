<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'tenant_id','type','company_name','full_name',
        'email','phone',
        'address_line1','address_line2','postal_code','city','country',
        'notes',
    ];

    public function tenant() { return $this->belongsTo(Tenant::class); }
}
