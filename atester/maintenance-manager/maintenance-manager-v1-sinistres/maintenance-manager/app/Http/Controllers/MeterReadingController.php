<?php

namespace App\Http\Controllers;

use App\Models\Meter;
use App\Models\MeterReading;
use Illuminate\Http\Request;

class MeterReadingController extends Controller
{
    public function index(Meter $meter)
    {
        // visible par tous
        $this->authorize('viewAny', MeterReading::class);

        $readings = $meter->readings()
            ->orderByDesc('reading_date')
            ->orderByDesc('id')
            ->paginate(20);

        return view('readings.index', compact('meter', 'readings'));
    }

    public function store(Request $request, Meter $meter)
    {
        // saisie uniquement maintenance/admin
        $this->authorize('create', MeterReading::class);

        $data = $request->validate([
            'reading_date' => ['required','date'],
            'value' => ['required','numeric'],
            'note' => ['nullable','string','max:255'],
        ]);

        $meter->readings()->create([
            'reading_date' => $data['reading_date'],
            'value' => $data['value'],
            'note' => $data['note'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return back()->with('ok', 'Relevé ajouté.');
    }
}
