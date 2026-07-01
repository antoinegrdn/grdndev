<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'category'        => 'required|in:pharmacie,frigo,congelateur,placard,cave,garage,autre',
            'location'        => 'nullable|string|max:100',
            'quantity'        => 'nullable|numeric|min:0',
            'unit'            => 'nullable|string|max:20',
            'expiry_date'     => 'nullable|date',
            'price'           => 'nullable|numeric',
            'brand'           => 'nullable|string|max:100',
            'serial_number'   => 'nullable|string|max:100',
            'warranty_expiry' => 'nullable|date',
            'notes'           => 'nullable|string',
        ];
    }
}
