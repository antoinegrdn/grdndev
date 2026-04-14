<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    private function household()
    {
        return auth()->user()->currentHousehold();
    }

    public function upsert(Request $request)
    {
        $household = $this->household();

        $data = $request->validate([
            'budgets'          => 'required|array',
            'budgets.*.category' => 'required|in:courses,loyer,sante,transport,loisirs,ecole,autre',
            'budgets.*.amount'   => 'required|numeric|min:0',
        ]);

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
