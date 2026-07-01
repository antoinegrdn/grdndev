<?php

namespace App\Http\Requests\Shopping;

use Illuminate\Foundation\Http\FormRequest;

class StoreShoppingItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:255',
            'aisle'        => 'nullable|string|max:100',
            'quantity'     => 'nullable|numeric|min:0.1',
            'unit'         => 'nullable|string|max:30',
            'is_recurring' => 'boolean',
        ];
    }
}
