<?php

namespace App\Http\Controllers;

use App\Models\RentDue;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RentDueController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;

        $q = RentDue::where('user_id', $uid)
            ->with(['lease.property', 'lease.tenant']);

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        if ($request->filled('year')) {
            $q->where('period_year', (int) $request->year);
        }

        if ($request->filled('month')) {
            $q->where('period_month', (int) $request->month);
        }

        if ($request->filled('lease_id')) {
            $q->where('lease_id', (int) $request->lease_id);
        }

        $rentDues = $q->orderBy('due_date')
            ->paginate(15)
            ->withQueryString();

        return view('rent_dues.index', compact('rentDues'));
    }

    public function show(Request $request, RentDue $rentDue)
    {
        abort_unless($rentDue->user_id === $request->user()->id, 403);

        $rentDue->load([
            'lease.property',
            'lease.tenant',
            'payments' => function ($q) {
                $q->orderByDesc('paid_at');
            },
        ]);

        return view('rent_dues.show', compact('rentDue'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $uid = $request->user()->id;
        $year = (int) ($request->get('year', now()->year));

        $rows = RentDue::where('user_id', $uid)
            ->where('period_year', $year)
            ->with(['lease.property', 'lease.tenant'])
            ->orderBy('period_month')
            ->orderBy('due_date')
            ->get();

        $filename = "revenus_loyers_{$year}.csv";

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['Période', 'Bien', 'Locataire', 'Échéance', 'Statut', 'Total', 'Payé', 'Reste'], ';');

            foreach ($rows as $d) {
                fputcsv($out, [
                    $d->label,
                    $d->lease->property->name ?? '',
                    $d->lease->tenant->full_name ?? '',
                    optional($d->due_date)->format('d/m/Y'),
                    $d->status,
                    number_format((float) $d->total_amount, 2, ',', ' '),
                    number_format((float) $d->paid_sum, 2, ',', ' '),
                    number_format((float) $d->balance, 2, ',', ' '),
                ], ';');
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}