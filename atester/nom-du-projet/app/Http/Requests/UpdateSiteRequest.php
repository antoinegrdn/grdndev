<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'],
'slug' => ['nullable', 'string', 'max:255'],
'template_key' => ['nullable', 'string', 'max:100'],
'primary_color' => ['required', 'string', 'max:20'],
'secondary_color' => ['required', 'string', 'max:20'],
'text_color' => ['required', 'string', 'max:20'],
'background_color' => ['required', 'string', 'max:20'],
'logo' => ['nullable', 'image', 'max:4096'],
'hero_image' => ['nullable', 'image', 'max:4096'],
'is_published' => ['nullable', 'boolean'],
        ];
    }
}
