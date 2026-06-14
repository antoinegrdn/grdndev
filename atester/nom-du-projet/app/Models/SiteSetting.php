<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_id',
        'phone',
        'email',
        'address',
        'city',
        'postal_code',
        'opening_hours',
        'facebook_url',
        'instagram_url',
        'whatsapp_number',
        'whatsapp_message',
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'hero_button_text',
        'hero_button_url',
        'phone_button_text',
        'whatsapp_button_text',
        'about_title',
        'about_text',
        'about_card_title',
        'about_card_items',
        'services_title',
        'zone_title',
        'zone_text',
        'gallery_title',
        'testimonials_title',
        'faq_title',
        'contact_title',
        'contact_text',
        'contact_form_title',
        'contact_form_recipient_email',
        'contact_success_message',
        'map_embed',
        'footer_text',
        'seo_title',
        'seo_description',
        'show_gallery',
        'show_testimonials',
        'show_faq',
    ];

    protected $casts = [
        'show_gallery' => 'boolean',
        'show_testimonials' => 'boolean',
        'show_faq' => 'boolean',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
