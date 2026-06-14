<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\IncidentPhoto;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\IncidentTask;


class IncidentController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!auth()->user()->organization_id, 403, 'Aucune structure liée au compte.');

        $locationId = $request->integer('location_id');
        $status = $request->string('status')->toString();

        $locations = Location::orderBy('name')->get();

        $q = Incident::with(['location','photos','creator'])->orderByDesc('created_at');

        if ($locationId) $q->where('location_id', $locationId);
        if ($status) $q->where('status', $status);

        $incidents = $q->paginate(15)->withQueryString();

        return view('incidents.index', compact('incidents', 'locations', 'locationId', 'status'));
    }

    public function create()
    {
        abort_if(!auth()->user()->organization_id, 403, 'Aucune structure liée au compte.');

        $locations = Location::orderBy('name')->get();
        abort_if($locations->isEmpty(), 403, 'Aucune localisation. Demandez à un admin de créer une localisation.');

        return view('incidents.create', compact('locations'));
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->organization_id, 403, 'Aucune structure liée au compte.');

        $data = $request->validate([
            'location_id' => ['required', Rule::exists('locations','id')],
            'zone' => ['required','string','max:140'],

            // ✅ tâches
            'tasks' => ['nullable','array'],
            'tasks.*' => ['nullable','string','max:255'],

            'remarks' => ['nullable','string'],
            'photos' => ['nullable','array','max:6'],
            'photos.*' => ['image','max:4096'],
        ]);

        // Assure que la localisation appartient bien à l'org (global scope)
        $location = Location::findOrFail($data['location_id']);

        $incident = new Incident();
        $incident->location_id = $location->id;
        $incident->ref = $this->generateRef();
        $incident->zone = $data['zone'];
        $incident->remarks = $data['remarks'] ?? null;
        $incident->status = Incident::STATUS_EN_ATTENTE;
        $incident->created_by = auth()->id();
        $incident->save();

        // ✅ Enregistrer les tâches (ignore vides)
        $tasks = collect($data['tasks'] ?? [])
            ->map(fn($t) => trim((string)$t))
            ->filter(fn($t) => $t !== '')
            ->values();

        foreach ($tasks as $text) {
            IncidentTask::create([
                'incident_id' => $incident->id,
                'text' => $text,
            ]);
            // ou: $incident->tasks()->create(['text' => $text]);
        }

        if (!empty($data['photos'])) {
            foreach ($data['photos'] as $file) {
                $path = $file->store('incidents', 'public');
                IncidentPhoto::create([
                    'incident_id' => $incident->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('incidents.show', $incident)->with('ok', 'Sinistre créé.');
    }


    public function show(Incident $incident)
    {
        $incident->load(['location','photos','creator','tasks']);
        return view('incidents.show', compact('incident'));
    }


    public function edit(Incident $incident)
    {
        // Tous peuvent éditer zone/remarques si admin ou créateur (option simple V1)
        abort_unless(auth()->user()->isAdmin() || $incident->created_by === auth()->id(), 403);

        $locations = Location::orderBy('name')->get();
        return view('incidents.edit', compact('incident','locations'));
    }

    public function update(Request $request, Incident $incident)
    {
        abort_unless(auth()->user()->isAdmin() || $incident->created_by === auth()->id(), 403);

        $data = $request->validate([
            'location_id' => ['required', Rule::exists('locations','id')],
            'zone' => ['required','string','max:140'],
            'remarks' => ['nullable','string'],
            'photos' => ['nullable','array','max:6'],
            'photos.*' => ['image','max:15360'],
        ]);

        $location = Location::findOrFail($data['location_id']);

        $incident->update([
            'location_id' => $location->id,
            'zone' => $data['zone'],
            'remarks' => $data['remarks'] ?? null,
            'updated_by' => auth()->id(),
        ]);

        if (!empty($data['photos'])) {
            foreach ($data['photos'] as $file) {
                $path = $file->store('incidents', 'public');
                IncidentPhoto::create([
                    'incident_id' => $incident->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('incidents.show', $incident)->with('ok', 'Sinistre modifié.');
    }

    public function updateStatus(Request $request, Incident $incident)
    {
        // Seuls maintenance + admin peuvent changer le statut
        abort_unless(auth()->user()->isMaintenance(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in([
                Incident::STATUS_EN_ATTENTE,
                Incident::STATUS_EN_COURS,
                Incident::STATUS_FAIT,
                Incident::STATUS_FAIT_PAR_ENTREPRISE,
            ])],
            'company_name' => ['nullable','string','max:140'],
        ]);

        if ($data['status'] === Incident::STATUS_FAIT_PAR_ENTREPRISE) {
            if (empty($data['company_name'])) {
                return back()->withErrors(['company_name' => "Le nom de l'entreprise est obligatoire pour 'fait par entreprise'."]);
            }
        } else {
            $data['company_name'] = null;
        }

        $incident->update([
            'status' => $data['status'],
            'company_name' => $data['company_name'] ?? null,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('ok', 'Statut mis à jour.');
    }

    private function generateRef(): string
    {
        $year = now()->format('Y');

        $last = Incident::where('ref', 'like', "SIN-$year-%")
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($last && preg_match('/SIN-' . $year . '-(\d{4})/', $last->ref, $m)) {
            $next = ((int)$m[1]) + 1;
        }

        return sprintf('SIN-%s-%04d', $year, $next);
    }
    public function updateTaskStatus(Request $request, Incident $incident, IncidentTask $task)
    {
        abort_unless(auth()->user()->isMaintenance(), 403);

        // sécurité : la tâche doit appartenir au sinistre
        abort_unless((int)$task->incident_id === (int)$incident->id, 404);

        $data = $request->validate([
            'status' => ['required', Rule::in([
                IncidentTask::STATUS_EN_ATTENTE,
                IncidentTask::STATUS_EN_COURS,
                IncidentTask::STATUS_FAIT,
                IncidentTask::STATUS_FAIT_PAR_ENTREPRISE,
            ])],
            'company_name' => ['nullable','string','max:140'],
        ]);

        if ($data['status'] === IncidentTask::STATUS_FAIT_PAR_ENTREPRISE && empty($data['company_name'])) {
            return back()->withErrors(['company_name' => "Le nom de l'entreprise est obligatoire pour 'fait par entreprise'."]);
        }

        if ($data['status'] !== IncidentTask::STATUS_FAIT_PAR_ENTREPRISE) {
            $data['company_name'] = null;
        }

        $task->update([
            'status' => $data['status'],
            'company_name' => $data['company_name'] ?? null,
        ]);

        // ✅ auto-update incident si toutes obs = done
        $incident->refreshStatusFromTasks();

        return back()->with('ok', 'Observation mise à jour.');
    }

}
