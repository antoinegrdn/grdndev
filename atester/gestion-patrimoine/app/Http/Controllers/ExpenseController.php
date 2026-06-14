<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Models\Lease;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;

        $q = Expense::where('user_id', $uid)
            ->with(['property', 'lease.tenant', 'lease.property']);

        if ($request->filled('category')) {
            $q->where('category', $request->category);
        }

        if ($request->filled('property_id')) {
            $q->where('property_id', (int) $request->property_id);
        }

        if ($request->filled('from')) {
            $q->whereDate('expense_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $q->whereDate('expense_date', '<=', $request->to);
        }

        $expenses = $q->orderByDesc('expense_date')
            ->paginate(15)
            ->withQueryString();

        $properties = Property::where('user_id', $uid)->orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'properties'));
    }

    public function create(Request $request)
    {
        $uid = $request->user()->id;

        $properties = Property::where('user_id', $uid)->orderBy('name')->get();
        $leases = Lease::where('user_id', $uid)
            ->with(['property', 'tenant'])
            ->orderByDesc('start_date')
            ->get();

        return view('expenses.create', compact('properties', 'leases'));
    }

    public function store(ExpenseRequest $request)
    {
        $uid = $request->user()->id;

        $propertyId = null;
        if ($request->filled('property_id')) {
            $propertyId = Property::where('user_id', $uid)->findOrFail($request->property_id)->id;
        }

        $leaseId = null;
        if ($request->filled('lease_id')) {
            $leaseId = Lease::where('user_id', $uid)->findOrFail($request->lease_id)->id;
        }

        $documentPath = $request->input('document_path');

        if ($request->hasFile('document_file')) {
            $documentPath = $request->file('document_file')->store('expenses', 'public');
        }

        $expense = Expense::create([
            ...$request->validated(),
            'user_id' => $uid,
            'property_id' => $propertyId,
            'lease_id' => $leaseId,
            'document_path' => $documentPath,
            'is_recurring' => (bool) $request->boolean('is_recurring', false),
        ]);

        return redirect()
            ->route('expenses.show', $expense)
            ->with('ok', 'Charge enregistrée.');
    }

    public function show(Request $request, Expense $expense)
    {
        abort_unless($expense->user_id === $request->user()->id, 403);

        $expense->load(['property', 'lease.property', 'lease.tenant']);

        return view('expenses.show', compact('expense'));
    }

    public function edit(Request $request, Expense $expense)
    {
        abort_unless($expense->user_id === $request->user()->id, 403);

        $uid = $request->user()->id;

        $properties = Property::where('user_id', $uid)->orderBy('name')->get();
        $leases = Lease::where('user_id', $uid)
            ->with(['property', 'tenant'])
            ->orderByDesc('start_date')
            ->get();

        return view('expenses.edit', compact('expense', 'properties', 'leases'));
    }

    public function update(ExpenseRequest $request, Expense $expense)
    {
        abort_unless($expense->user_id === $request->user()->id, 403);

        $uid = $request->user()->id;

        $propertyId = null;
        if ($request->filled('property_id')) {
            $propertyId = Property::where('user_id', $uid)->findOrFail($request->property_id)->id;
        }

        $leaseId = null;
        if ($request->filled('lease_id')) {
            $leaseId = Lease::where('user_id', $uid)->findOrFail($request->lease_id)->id;
        }

        $documentPath = $expense->document_path;

        if ($request->hasFile('document_file')) {
            if ($documentPath && Storage::disk('public')->exists($documentPath)) {
                Storage::disk('public')->delete($documentPath);
            }

            $documentPath = $request->file('document_file')->store('expenses', 'public');
        } elseif ($request->filled('document_path')) {
            $documentPath = $request->input('document_path');
        }

        $expense->update([
            ...$request->validated(),
            'property_id' => $propertyId,
            'lease_id' => $leaseId,
            'document_path' => $documentPath,
            'is_recurring' => (bool) $request->boolean('is_recurring', false),
        ]);

        return redirect()
            ->route('expenses.show', $expense)
            ->with('ok', 'Charge mise à jour.');
    }

    public function destroy(Request $request, Expense $expense)
    {
        abort_unless($expense->user_id === $request->user()->id, 403);

        if ($expense->document_path && Storage::disk('public')->exists($expense->document_path)) {
            Storage::disk('public')->delete($expense->document_path);
        }

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('ok', 'Charge supprimée.');
    }

    public function download(Request $request, Expense $expense)
    {
        abort_unless($expense->user_id === $request->user()->id, 403);

        abort_unless($expense->document_path, 404);
        abort_unless(Storage::disk('public')->exists($expense->document_path), 404);

        return Storage::disk('public')->download($expense->document_path);
    }
}