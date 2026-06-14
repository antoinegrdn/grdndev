<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:255'],
'author_job' => ['nullable', 'string', 'max:255'],
'content' => ['required', 'string'],
'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
        ];
    }
}
