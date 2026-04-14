<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\ExpenseSplit;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    private function household()
    {
        return auth()->user()->currentHousehold();
    }

    public function index(Request $request)
    {
        $household = $this->household();
        $members   = $household->members;

        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $expenses = $household->expenses()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->with(['paidBy', 'splits.user'])
            ->orderBy('date', 'desc')
            ->get();

        $totalMonth = $expenses->sum('amount');

        // Balances (type Tricount)
        $balances = [];
        foreach ($members as $member) {
            $paid  = $expenses->where('paid_by', $member->id)->sum('amount');
            $owed  = $expenses->flatMap->splits->where('user_id', $member->id)->sum('amount');
            $balances[$member->id] = [
                'user'    => $member,
                'paid'    => $paid,
                'owed'    => $owed,
                'balance' => round($paid - $owed, 2),
            ];
        }

        // Budgets du foyer
        $budgets = Budget::where('household_id', $household->id)->get();

        return view('expenses.index', compact(
            'expenses', 'household', 'members', 'totalMonth',
            'balances', 'month', 'year', 'budgets'
        ));
    }

    public function store(Request $request)
    {
        $household = $this->household();
        $members   = $household->members;

        $data = $request->validate([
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
        ]);

        $expense = Expense::create([
            'household_id'        => $household->id,
            'paid_by'             => $data['paid_by'],
            'title'               => $data['title'],
            'description'         => $data['description'] ?? null,
            'amount'              => $data['amount'],
            'category'            => $data['category'],
            'date'                => $data['date'],
            'is_recurring'        => $request->boolean('is_recurring'),
            'recurring_frequency' => $data['recurring_frequency'] ?? null,
            'recurring_day'       => $data['recurring_day'] ?? null,
            'recurring_end_date'  => $data['recurring_end_date'] ?? null,
        ]);

        $this->createSplits($expense, $data, $members);

        return back()->with('success', 'Dépense ajoutée !');
    }

    private function createSplits(Expense $expense, array $data, $members): void
    {
        if ($data['split_type'] === 'equal') {
            $share = round($data['amount'] / $members->count(), 2);
            foreach ($members as $member) {
                ExpenseSplit::create([
                    'expense_id' => $expense->id,
                    'user_id'    => $member->id,
                    'amount'     => $share,
                    'settled'    => $member->id == $data['paid_by'],
                ]);
            }
        } else {
            foreach (($data['splits'] ?? []) as $userId => $amount) {
                if ($amount > 0) {
                    ExpenseSplit::create([
                        'expense_id' => $expense->id,
                        'user_id'    => $userId,
                        'amount'     => $amount,
                        'settled'    => $userId == $data['paid_by'],
                    ]);
                }
            }
        }
    }

    public function destroy(Expense $expense)
    {
        abort_if($expense->household_id !== $this->household()->id, 403);
        $expense->splits()->delete();
        $expense->delete();

        return back()->with('success', 'Dépense supprimée.');
    }

    public function settle(Request $request, Expense $expense)
    {
        abort_if($expense->household_id !== $this->household()->id, 403);

        $expense->splits()->where('user_id', auth()->id())->update(['settled' => true]);

        return back()->with('success', 'Remboursement marqué.');
    }

    public function export(Request $request)
    {
        $household = $this->household();

        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        $expenses = $household->expenses()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->with(['paidBy'])
            ->orderBy('date', 'desc')
            ->get();

        $filename = "depenses_{$year}_{$month}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($expenses) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 pour Excel
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Date', 'Titre', 'Catégorie', 'Montant (€)', 'Payé par', 'Récurrent'], ';');
            foreach ($expenses as $exp) {
                fputcsv($handle, [
                    $exp->date->format('d/m/Y'),
                    $exp->title,
                    ucfirst($exp->category),
                    number_format($exp->amount, 2, ',', ''),
                    $exp->paidBy->name,
                    $exp->is_recurring ? 'Oui' : 'Non',
                ], ';');
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
