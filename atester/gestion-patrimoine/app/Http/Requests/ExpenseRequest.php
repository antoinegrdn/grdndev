<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Liens optionnels : dépense globale, par bien, ou par bail
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
            'lease_id'    => ['nullable', 'integer', 'exists:leases,id'],

            'category' => ['required', 'string', 'max:50'],
            'label'    => ['required', 'string', 'max:255'],

            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999'],

            'expense_date' => ['required', 'date'],

            // récurrence (V1 simple)
            'is_recurring' => ['nullable', 'boolean'],
            'recurrence_rule' => ['nullable', 'string', 'max:50'], // monthly|yearly|custom

            'vendor' => ['nullable', 'string', 'max:255'],

            // chemin fichier si tu gères l'upload côté controller
            'document_path' => ['nullable', 'string', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'category.required' => 'La catégorie est obligatoire.',
            'label.required'    => 'Le libellé est obligatoire.',
            'amount.required'   => 'Le montant est obligatoire.',
            'amount.numeric'    => 'Le montant doit être un nombre.',
            'amount.min'        => 'Le montant doit être supérieur à 0.',
            'expense_date.required' => 'La date de dépense est obligatoire.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'label' => $this->label ? trim((string)$this->label) : null,
            'vendor' => $this->vendor ? trim((string)$this->vendor) : null,
            'category' => $this->category ? trim((string)$this->category) : null,

            // checkbox => bool
            'is_recurring' => $this->boolean('is_recurring'),
        ]);

        // Si pas récurrent, on ignore recurrence_rule (évite incohérences)
        if (!$this->boolean('is_recurring')) {
            $this->merge(['recurrence_rule' => null]);
        }
    }
}