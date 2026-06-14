<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'surplus_amount' => $this->normalizeMoneyInput($this->input('surplus_amount')),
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
            'property_id' => ['required', 'exists:properties,id'],
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'platform' => ['required', 'in:airbnb,booking,direct'],
            'checkin_date' => ['required', 'date'],
            'checkout_date' => ['required', 'date', 'after:checkin_date'],
            'surplus_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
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
