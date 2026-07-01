<?php

namespace App\Http\Requests\Budget;

use Illuminate\Foundation\Http\FormRequest;

class SaveBudgetRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'budgets'              => 'required|array',
            'budgets.*.category'   => 'required|in:courses,loyer,sante,transport,loisirs,ecole,autre',
            'budgets.*.amount'     => 'required|numeric|min:0',
        ];
    }
}
