<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'brand'            => 'nullable|string|max:100',
            'model'            => 'nullable|string|max:100',
            'year'             => 'nullable|integer',
            'plate'            => 'nullable|string|max:20',
            'color'            => 'nullable|string|max:50',
            'mileage'          => 'nullable|integer',
            'insurance_expiry' => 'nullable|date',
            'ct_date'          => 'nullable|date',
            'next_ct_date'     => 'nullable|date',
            'notes'            => 'nullable|string',
        ];
    }
}
