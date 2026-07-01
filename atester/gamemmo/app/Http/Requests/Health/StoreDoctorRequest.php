<?php

namespace App\Http\Requests\Health;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'specialty'        => 'required|string|max:100',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string|max:255',
            'city'             => 'nullable|string|max:100',
            'is_family_doctor' => 'boolean',
            'notes'            => 'nullable|string',
        ];
    }
}
