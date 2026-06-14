<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockMoveRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'item_id' => ['required','integer','exists:items,id'],
            'type' => ['required','in:IN,OUT,ADJUST'],
            'quantity' => ['required','numeric','gt:0'],
            'note' => ['nullable','string','max:255'],
        ];
    }
}
