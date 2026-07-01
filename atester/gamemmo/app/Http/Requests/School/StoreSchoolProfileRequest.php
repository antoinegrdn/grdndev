<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id'       => 'required|exists:users,id',
            'school_name'   => 'nullable|string|max:255',
            'class'         => 'nullable|string|max:50',
            'class_teacher' => 'nullable|string|max:255',
            'notes'         => 'nullable|string',
        ];
    }
}
