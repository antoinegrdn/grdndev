<?php

namespace App\Http\Requests\Household;

use Illuminate\Foundation\Http\FormRequest;

class JoinHouseholdRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'invite_code' => 'required|string',
        ];
    }
}
