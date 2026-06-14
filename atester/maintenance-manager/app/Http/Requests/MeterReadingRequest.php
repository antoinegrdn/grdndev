<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MeterReadingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'read_at' => ['required','date'],
            'value' => ['required','numeric','min:0'],
            'photo' => ['nullable','image','max:4096'],
        ];
    }
}
