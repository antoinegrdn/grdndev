<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\RentDue;
use App\Services\RentDueService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::where('user_id', $request->user()->id)
            ->with(['lease.property', 'lease.tenant', 'rentDue'])
            ->orderByDesc('paid_at')
            ->paginate(20)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $uid = $request->user()->id;

        $leases = Lease::where('user_id', $uid)
            ->with(['property', 'tenant'])
            ->orderByDesc('id')
            ->get();

        $dues = RentDue::where('user_id', $uid)
            ->whereIn('status', ['due', 'late', 'partial'])
            ->with(['lease.property', 'lease.tenant'])
            ->orderBy('due_date')
            ->get();

        return view('payments.create', compact('leases', 'dues'));
    }

    public function store(PaymentRequest $request, RentDueService $rentDueService)
    {
        $uid = $request->user()->id;

        $lease = Lease::where('user_id', $uid)->findOrFail($request->lease_id);

        $due = null;
        if ($request->filled('rent_due_id')) {
            $due = RentDue::where('user_id', $uid)->findOrFail($request->rent_due_id);

            abort_unless($due->lease_id === $lease->id, 422, "Cette échéance ne correspond pas à ce bail.");
        }

        Payment::create([
            ...$request->validated(),
            'user_id' => $uid,
            'lease_id' => $lease->id,
            'rent_due_id' => $due?->id,
        ]);

        if ($due) {
            $rentDueService->refreshStatus($due->fresh());
        }

        return redirect()
            ->route('rent-dues.index')
            ->with('ok', 'Encaissement enregistré.');
    }

    public function show(Request $request, Payment $payment)
    {
        abort_unless($payment->user_id === $request->user()->id, 403);

        $payment->load(['lease.property', 'lease.tenant', 'rentDue']);

        return view('payments.show', compact('payment'));
    }

    public function destroy(Request $request, Payment $payment, RentDueService $rentDueService)
    {
        abort_unless($payment->user_id === $request->user()->id, 403);

        $due = $payment->rentDue;

        $payment->delete();

        if ($due && $due->user_id === $request->user()->id) {
            $rentDueService->refreshStatus($due->fresh());
        }

        return redirect()
            ->route('payments.index')
            ->with('ok', 'Encaissement supprimé.');
    }
}