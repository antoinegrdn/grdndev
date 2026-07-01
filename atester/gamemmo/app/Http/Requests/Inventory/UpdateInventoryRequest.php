<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'category'        => 'required|in:pharmacie,frigo,congelateur,placard,cave,garage,autre',
            'quantity'        => 'nullable|numeric',
            'expiry_date'     => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'notes'           => 'nullable|string',
        ];
    }
}
