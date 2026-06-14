<?php

namespace App\Http\Requests\Meal;

use Illuminate\Foundation\Http\FormRequest;

class AddToShoppingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'items'   => 'required|string',
            'list_id' => 'nullable|exists:shopping_lists,id',
        ];
    }
}
