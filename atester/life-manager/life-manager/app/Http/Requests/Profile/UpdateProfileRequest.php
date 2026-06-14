<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . auth()->id(),
            'timezone'     => 'nullable|timezone',
            'avatar_color' => 'nullable|string|max:7',
            'password'     => 'nullable|string|min:8|confirmed',
        ];
    }
}
