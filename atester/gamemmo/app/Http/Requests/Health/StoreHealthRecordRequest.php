<?php

namespace App\Http\Requests\Health;

use Illuminate\Foundation\Http\FormRequest;

class StoreHealthRecordRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id'             => 'required|exists:users,id',
            'blood_type'          => 'nullable|string|max:10',
            'allergies'           => 'nullable|string',
            'chronic_conditions'  => 'nullable|string',
            'current_medications' => 'nullable|string',
            'birth_date'          => 'nullable|date',
            'social_security'     => 'nullable|string|max:20',
            'mutual_insurance'    => 'nullable|string|max:100',
            'notes'               => 'nullable|string',
        ];
    }
}
