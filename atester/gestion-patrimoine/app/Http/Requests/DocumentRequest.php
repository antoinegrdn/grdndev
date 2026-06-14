<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Un document peut être rattaché à plusieurs objets (ou aucun)
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
            'tenant_id'   => ['nullable', 'integer', 'exists:tenants,id'],
            'lease_id'    => ['nullable', 'integer', 'exists:leases,id'],
            'rent_due_id' => ['nullable', 'integer', 'exists:rent_dues,id'],

            'type' => ['required', 'string', 'max:50'], // bail|etat_des_lieux|assurance|dpe|quittance|facture_travaux|autre
            'name' => ['required', 'string', 'max:255'],

            // Selon ta stratégie :
            // - soit tu stockes juste un chemin après upload (string)
            // - soit tu valides un fichier uploadé (file)
            //
            // Je te donne les DEUX options :
            // 1) "file" si tu fais upload direct depuis le formulaire :
            // 'file' => ['required','file','max:10240','mimes:pdf,jpg,jpeg,png,webp'],
            //
            // 2) "file_path" si tu fais upload dans controller puis tu stockes le chemin :
            'file_path' => ['required', 'string', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Le type de document est obligatoire.',
            'name.required' => 'Le nom du document est obligatoire.',
            'file_path.required' => 'Le chemin du fichier est obligatoire.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'type' => $this->type ? trim((string)$this->type) : null,
            'name' => $this->name ? trim((string)$this->name) : null,
        ]);
    }
}