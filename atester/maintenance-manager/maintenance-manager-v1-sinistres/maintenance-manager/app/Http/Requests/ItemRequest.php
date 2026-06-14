<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => ['required','string','max:120'],
            'reference'  => ['nullable','string','max:80'],
            'category'   => ['nullable','string','max:80'],
            'unit'       => ['nullable','string','max:30'],
            'min_stock'  => ['nullable','numeric','min:0'],

            // ✅ stocks autorisés
            'warehouse_ids'   => ['required','array','min:1'],
            'warehouse_ids.*' => ['integer','distinct','exists:warehouses,id'],
        ];
    }
}