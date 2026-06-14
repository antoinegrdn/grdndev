<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'type'             => 'required|in:voiture,moto,autre',
            'brand'            => 'nullable|string|max:100',
            'model'            => 'nullable|string|max:100',
            'year'             => 'nullable|integer|min:1900|max:2100',
            'plate'            => 'nullable|string|max:20',
            'color'            => 'nullable|string|max:50',
            'vin'              => 'nullable|string|max:50',
            'mileage'          => 'nullable|integer|min:0',
            'insurance_expiry' => 'nullable|date',
            'ct_date'          => 'nullable|date',
            'next_ct_date'     => 'nullable|date',
            'user_id'          => 'nullable|exists:users,id',
            'notes'            => 'nullable|string',
        ];
    }
}
