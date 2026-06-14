<?php

namespace App\Http\Controllers;

use App\Http\Requests\MeterReadingRequest;
use App\Models\Meter;
use App\Models\MeterReading;
use Illuminate\Support\Facades\Storage;

class MeterReadingController extends Controller
{
    public function index(Meter $meter)
    {
        $this->authorize('view', $meter);

        $readings = MeterReading::where('meter_id', $meter->id)
            ->orderByDesc('read_at')
            ->paginate(15);

        return view('meters.readings', compact('meter','readings'));
    }

    public function store(MeterReadingRequest $request, Meter $meter)
    {
        $this->authorize('view', $meter);
        $this->authorize('create', MeterReading::class);

        $prev = MeterReading::where('meter_id', $meter->id)
            ->orderByDesc('read_at')
            ->first();

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('meter_readings', 'public');
        }

        $value = (float)$request->value;
        $delta = $prev ? ($value - (float)$prev->value) : null;

        MeterReading::create([
            'meter_id' => $meter->id,
            'user_id' => (int)auth()->id(),
            'read_at' => $request->read_at,
            'value' => $value,
            'delta_from_prev' => $delta,
            'photo_path' => $photoPath,
        ]);

        return back()->with('ok', 'Relevé ajouté.');
    }

    public function destroy(Meter $meter, MeterReading $reading)
    {
        $this->authorize('delete', $reading);

        if ($reading->photo_path) {
            Storage::disk('public')->delete($reading->photo_path);
        }

        $reading->delete();
        return back()->with('ok','Relevé supprimé.');
    }
}
