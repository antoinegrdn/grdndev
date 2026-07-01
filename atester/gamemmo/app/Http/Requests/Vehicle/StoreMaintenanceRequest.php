<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaintenanceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'type'         => 'required|string|max:255',
            'date'         => 'required|date',
            'mileage'      => 'nullable|integer',
            'cost'         => 'nullable|numeric',
            'garage'       => 'nullable|string|max:255',
            'next_date'    => 'nullable|date',
            'next_mileage' => 'nullable|integer',
            'notes'        => 'nullable|string',
        ];
    }
}
