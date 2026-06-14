<?php

namespace App\Http\Requests\Contact;

use Illuminate\Foundation\Http\FormRequest;

class EmergencyContactRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'relationship' => 'nullable|string|max:100',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string|max:255',
            'is_emergency' => 'boolean',
            'notes'        => 'nullable|string',
        ];
    }
}
