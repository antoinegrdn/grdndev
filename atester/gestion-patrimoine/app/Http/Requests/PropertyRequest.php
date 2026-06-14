<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership géré au niveau Controller (where user_id...)
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            // type libre mais borné par taille (tu peux faire un in:... si tu veux)
            'type' => ['required', 'string', 'max:50'],

            'address_line1' => ['nullable', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'postal_code'   => ['nullable', 'string', 'max:20'],
            'city'          => ['nullable', 'string', 'max:255'],

            // ISO 3166-1 alpha-2 (FR)
            'country'       => ['nullable', 'string', 'size:2'],

            'surface_m2' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'rooms'      => ['nullable', 'integer', 'min:0', 'max:50'],

            // checkbox => boolean
            'furnished' => ['nullable', 'boolean'],

            'notes' => ['nullable', 'string', 'max:20000'],

            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du bien est obligatoire.',
            'country.size'  => 'Le pays doit être au format ISO (2 lettres), ex: FR.',
            'surface_m2.numeric' => 'La surface doit être un nombre.',
            'rooms.integer' => 'Le nombre de pièces doit être un entier.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Normalisations légères
        $this->merge([
            'country' => $this->country ? strtoupper((string)$this->country) : null,
        ]);
    }
}