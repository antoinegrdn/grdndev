<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'subject' => 'required|string|max:100',
            'email'   => 'nullable|email',
            'phone'   => 'nullable|string|max:20',
            'notes'   => 'nullable|string',
        ];
    }
}
