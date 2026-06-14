<?php

namespace App\Http\Requests\Meal;

use Illuminate\Foundation\Http\FormRequest;

class StoreMealRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'week_start'  => 'required|date',
            'day_of_week' => 'required|integer|between:0,6',
            'meal_type'   => 'required|in:breakfast,lunch,dinner',
            'title'       => 'required|string|max:255',
            'notes'       => 'nullable|string',
        ];
    }
}
