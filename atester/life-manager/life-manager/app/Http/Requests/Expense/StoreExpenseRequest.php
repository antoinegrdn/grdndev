<?php

namespace App\Http\Requests\Expense;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'               => 'required|string|max:255',
            'description'         => 'nullable|string',
            'amount'              => 'required|numeric|min:0.01',
            'category'            => 'required|in:courses,loyer,sante,transport,loisirs,ecole,autre',
            'date'                => 'required|date',
            'paid_by'             => 'required|exists:users,id',
            'split_type'          => 'required|in:equal,custom',
            'splits'              => 'nullable|array',
            'is_recurring'        => 'nullable|boolean',
            'recurring_frequency' => 'nullable|in:weekly,monthly,yearly',
            'recurring_day'       => 'nullable|integer|min:1|max:31',
            'recurring_end_date'  => 'nullable|date',
        ];
    }
}
