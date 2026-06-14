<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'opening_hours' => ['nullable', 'string'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'whatsapp_message' => ['nullable', 'string', 'max:255'],
            'hero_badge' => ['nullable', 'string', 'max:100'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string'],
            'hero_button_text' => ['nullable', 'string', 'max:100'],
            'hero_button_url' => ['nullable', 'string', 'max:255'],
            'phone_button_text' => ['nullable', 'string', 'max:100'],
            'whatsapp_button_text' => ['nullable', 'string', 'max:100'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_text' => ['nullable', 'string'],
            'about_card_title' => ['nullable', 'string', 'max:255'],
            'about_card_items' => ['nullable', 'string'],
            'services_title' => ['nullable', 'string', 'max:255'],
            'zone_title' => ['nullable', 'string', 'max:255'],
            'zone_text' => ['nullable', 'string'],
            'gallery_title' => ['nullable', 'string', 'max:255'],
            'testimonials_title' => ['nullable', 'string', 'max:255'],
            'faq_title' => ['nullable', 'string', 'max:255'],
            'contact_title' => ['nullable', 'string', 'max:255'],
            'contact_text' => ['nullable', 'string'],
            'contact_form_title' => ['nullable', 'string', 'max:255'],
            'contact_form_recipient_email' => ['nullable', 'email', 'max:255'],
            'contact_success_message' => ['nullable', 'string', 'max:255'],
            'map_embed' => ['nullable', 'string'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:255'],
            'show_gallery' => ['nullable', 'boolean'],
            'show_testimonials' => ['nullable', 'boolean'],
            'show_faq' => ['nullable', 'boolean'],
        ];
    }
}
