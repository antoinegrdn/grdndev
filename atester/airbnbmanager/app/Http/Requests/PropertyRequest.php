<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nightly_price' => $this->normalizeMoneyInput($this->input('nightly_price')),
            'platform_fee_percent' => $this->normalizeMoneyInput($this->input('platform_fee_percent')),
            'cleaning_cost' => $this->normalizeMoneyInput($this->input('cleaning_cost')),
            'supplies_cost' => $this->normalizeMoneyInput($this->input('supplies_cost')),
        ]);
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:255'],
            'rooms' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'integer', 'min:1'],
            'checkin_time' => ['required', 'date_format:H:i'],
            'checkout_time' => ['required', 'date_format:H:i'],
            'nightly_price' => ['nullable', 'numeric', 'min:0'],
            'platform_fee_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cleaning_cost' => ['nullable', 'numeric', 'min:0'],
            'supplies_cost' => ['nullable', 'numeric', 'min:0'],
            'wifi_info' => ['nullable', 'string'],
            'access_instructions' => ['nullable', 'string'],
        ];
    }

    private function normalizeMoneyInput(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_string($value)) {
            return str_replace(',', '.', $value);
        }

        return $value;
    }
}
