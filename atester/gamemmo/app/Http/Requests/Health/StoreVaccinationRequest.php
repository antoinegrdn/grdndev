<?php

namespace App\Http\Requests\Health;

use Illuminate\Foundation\Http\FormRequest;

class StoreVaccinationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'date'      => 'required|date',
            'next_date' => 'nullable|date',
            'lot'       => 'nullable|string|max:50',
            'notes'     => 'nullable|string',
        ];
    }
}
