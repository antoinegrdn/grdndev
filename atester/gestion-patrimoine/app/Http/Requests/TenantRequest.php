<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],

            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],

            'birthdate' => ['nullable', 'date'],

            'current_address' => ['nullable', 'string', 'max:20000'],
            'notes' => ['nullable', 'string', 'max:20000'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required'  => 'Le nom est obligatoire.',
            'email.email'         => 'Email invalide.',
            'birthdate.date'      => 'Date de naissance invalide.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Trim + email en minuscule si fourni
        $this->merge([
            'first_name' => $this->first_name ? trim((string)$this->first_name) : null,
            'last_name'  => $this->last_name ? trim((string)$this->last_name) : null,
            'email'      => $this->email ? strtolower(trim((string)$this->email)) : null,
            'phone'      => $this->phone ? trim((string)$this->phone) : null,
        ]);
    }
}