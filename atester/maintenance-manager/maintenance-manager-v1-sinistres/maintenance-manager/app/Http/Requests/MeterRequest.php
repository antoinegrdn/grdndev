<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MeterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:140'],
            'type' => ['required','in:water,electricity,gas'],
            'unit' => ['nullable','string','max:20'],
            'location_note' => ['nullable','string','max:255'],
            'alert_delta_threshold' => ['nullable','numeric','min:0'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
