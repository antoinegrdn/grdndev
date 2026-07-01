<?php

namespace App\Http\Requests\School;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'subject'   => 'required|string|max:100',
            'grade'     => 'required|numeric|min:0',
            'max_grade' => 'required|numeric|min:1',
            'trimester' => 'required|in:1,2,3',
            'date'      => 'required|date',
            'title'     => 'nullable|string|max:255',
            'notes'     => 'nullable|string',
        ];
    }
}
