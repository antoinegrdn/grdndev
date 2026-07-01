<?php

namespace App\Http\Requests\Reward;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRewardRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string|max:500',
            'icon'            => 'required|string|max:10',
            'points_required' => 'required|integer|min:1',
            'is_active'       => 'boolean',
        ];
    }
}
