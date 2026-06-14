<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantPdpConnection extends Model
{
    protected $fillable = [
        'tenant_id','provider','auth_type',
        'access_token','refresh_token','token_expires_at',
        'api_key','status',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        // Recommandé: casts chiffrés (Laravel 10+)
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'api_key' => 'encrypted',
    ];

    public function tenant() { return $this->belongsTo(Tenant::class); }

    public function isActive(): bool { return $this->status === 'active'; }
}
