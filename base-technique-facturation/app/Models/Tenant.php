<?php

namespace App\Models;

use App\Models\TenantPdpConnection;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        // Identité
        'name','email','phone',
        'address_line1','address_line2','postal_code','city','country',
        'siret','vat_number',

        // Numérotation
        'quote_prefix','invoice_prefix',

        // Branding / email
        'logo_path',
        'email_from_name','email_from_address',

        // Site vitrine (contenu)
        'hero_title','hero_subtitle','about_text','service_area',

        // Thème
        'theme_primary','theme_secondary','theme_bg_soft',

        // Listes (JSON)
        'services_list','services_detailed','projects_list',
    ];

    protected $casts = [
        'services_list' => 'array',
        'services_detailed' => 'array',
        'projects_list' => 'array',
    ];


    public function pdpConnections()
        {
            return $this->hasMany(TenantPdpConnection::class);
        }

    public function activePdpConnection()
        {
            return $this->hasOne(TenantPdpConnection::class)->where('status', 'active');
        }

}
