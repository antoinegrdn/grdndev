<?php

namespace App\Http\Requests\Calendar;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'category'      => 'required|in:rdv_medical,ecole,sport,sortie,ct_auto,ct_moto,rdv_garage,anniversaire,vacances,travail,maison,autre',
            'start_at'      => 'required|date',
            'end_at'        => 'nullable|date|after_or_equal:start_at',
            'all_day'       => 'boolean',
            'color'         => 'nullable|string|max:7',
            'location'      => 'nullable|string|max:255',
            'assigned_to'   => 'nullable|exists:users,id',
            'auto_reminder' => 'nullable|boolean',
        ];
    }
}
