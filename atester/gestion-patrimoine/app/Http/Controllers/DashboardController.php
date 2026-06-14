<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Lease;
use App\Models\Property;
use App\Models\RentDue;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;

        $propertiesCount = Property::where('user_id', $uid)->count();

        $activeLeasesCount = Lease::where('user_id', $uid)
            ->where('status', 'active')
            ->count();

        $lateCount = RentDue::where('user_id', $uid)
            ->where('status', 'late')
            ->count();

        $year = now()->year;
        $month = now()->month;

        $expectedThisMonth = RentDue::where('user_id', $uid)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->sum('total_amount');

        $paidThisMonth = RentDue::where('user_id', $uid)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->where('status', 'paid')
            ->sum('total_amount');

        $partialThisMonth = RentDue::where('user_id', $uid)
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->where('status', 'partial')
            ->get()
            ->sum(fn ($due) => $due->payments()->sum('amount'));

        $expensesThisMonth = Expense::where('user_id', $uid)
            ->whereYear('expense_date', $year)
            ->whereMonth('expense_date', $month)
            ->sum('amount');

        $cashflowThisMonth = ((float) $paidThisMonth + (float) $partialThisMonth) - (float) $expensesThisMonth;

        $nextDues = RentDue::where('user_id', $uid)
            ->whereIn('status', ['due', 'late', 'partial'])
            ->with(['lease.property', 'lease.tenant'])
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        $recentPayments = \App\Models\Payment::where('user_id', $uid)
            ->with(['lease.property', 'lease.tenant', 'rentDue'])
            ->latest('paid_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'propertiesCount',
            'activeLeasesCount',
            'lateCount',
            'expectedThisMonth',
            'paidThisMonth',
            'partialThisMonth',
            'expensesThisMonth',
            'cashflowThisMonth',
            'nextDues',
            'recentPayments'
        ));
    }
}