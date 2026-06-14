<?php

namespace App\Http\Controllers;

use App\Http\Requests\Budget\SaveBudgetRequest;
use App\Models\Budget;

class BudgetController extends Controller
{
    public function upsert(SaveBudgetRequest $request)
    {
        $household = $this->household();
        $data      = $request->validated();

        foreach ($data['budgets'] as $item) {
            if ($item['amount'] > 0) {
                Budget::updateOrCreate(
                    ['household_id' => $household->id, 'category' => $item['category']],
                    ['amount' => $item['amount']]
                );
            } else {
                Budget::where('household_id', $household->id)
                    ->where('category', $item['category'])
                    ->delete();
            }
        }

        return back()->with('success', 'Budgets mis à jour !');
    }
}
