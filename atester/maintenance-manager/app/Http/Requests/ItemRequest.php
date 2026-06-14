<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:140'],
            'sku' => ['nullable','string','max:80'],
            'unit' => ['required','string','max:20'],
            'category' => ['nullable','string','max:80'],
            'default_low_stock_threshold' => ['nullable','numeric','min:0'],
        ];
    }
}
