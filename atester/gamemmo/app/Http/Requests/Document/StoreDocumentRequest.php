<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'category'    => 'required|in:administratif,sante,logement,travail,enfants,autre',
            'file'        => 'required|file|max:20480',
            'tags'        => 'nullable|string|max:500',
            'notes'       => 'nullable|string|max:2000',
            'expiry_date' => 'nullable|date',
        ];
    }
}
