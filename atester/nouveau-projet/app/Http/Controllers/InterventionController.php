<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Intervention;
use App\Services\InterventionService;
use App\Services\PhotoService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InterventionController extends Controller
{
    public function __construct(
        private InterventionService $interventionService,
        private PhotoService $photoService,
        private ReportService $reportService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $org = $user->organization;

        $query = Intervention::forOrganization($org->id)
            ->with(['client', 'technician']);

        // Technicians only see their own
        if ($user->isTechnician()) {
            $query->where('technician_id', $user->id);
        }

        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->priority) {
            $query->where('priority', $request->priority);
        }
        if ($request->technician_id) {
            $query->where('technician_id', $request->technician_id);
        }
        if ($request->client_id) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->date_from) {
            $query->where('scheduled_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->where('scheduled_at', '<=', $request->date_to . ' 23:59:59');
        }
        if ($request->search) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%$s%")
                  ->orWhere('reference', 'like', "%$s%")
                  ->orWhereHas('client', fn($q) => $q->where('company_name', 'like', "%$s%"));
            });
        }

        $interventions = $query->orderBy('scheduled_at', 'desc')->paginate(15)->withQueryString();

        $technicians = $org->getTechnicians();

        return view('interventions.index', compact('interventions', 'technicians'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Intervention::class);

        $org = Auth::user()->organization;
        $clients = Client::forOrganization($org->id)->active()->orderBy('company_name')->get();
        $technicians = $org->getTechnicians();
        $selectedClient = $request->client_id ? Client::find($request->client_id) : null;

        return view('interventions.create', compact('clients', 'technicians', 'selectedClient'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Intervention::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'client_id' => ['required', 'exists:clients,id'],
            'technician_id' => ['nullable', 'exists:users,id'],
            'contract_id' => ['nullable', 'exists:contracts,id'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:en_attente,en_cours,termine,annule,urgent'],
            'priority' => ['required', 'in:basse,normale,haute,critique'],
            'scheduled_at' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $intervention = $this->interventionService->create($validated, Auth::user()->organization);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'intervention' => $intervention]);
        }

        return redirect()->route('interventions.show', $intervention)
                         ->with('success', 'Intervention créée avec succès.');
    }

    public function show(Intervention $intervention)
    {
        $this->authorize('view', $intervention);
        $intervention->load(['client', 'technician', 'photos', 'notes.user', 'contract', 'reports']);

        return view('interventions.show', compact('intervention'));
    }

    public function edit(Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $org = Auth::user()->organization;
        $clients = Client::forOrganization($org->id)->active()->orderBy('company_name')->get();
        $technicians = $org->getTechnicians();

        return view('interventions.edit', compact('intervention', 'clients', 'technicians'));
    }

    public function update(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'client_id' => ['sometimes', 'required', 'exists:clients,id'],
            'technician_id' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:en_attente,en_cours,termine,annule,urgent'],
            'priority' => ['sometimes', 'in:basse,normale,haute,critique'],
            'scheduled_at' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'report' => ['nullable', 'string'],
            'materials_used' => ['nullable', 'string'],
            'client_name_signed' => ['nullable', 'string', 'max:255'],
            'client_satisfied' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['materials_used']) && is_string($validated['materials_used'])) {
            $validated['materials_used'] = array_filter(
                array_map('trim', explode(',', $validated['materials_used']))
            );
        }

        $updated = $this->interventionService->update($intervention, $validated);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'intervention' => $updated]);
        }

        return redirect()->route('interventions.show', $intervention)
                         ->with('success', 'Intervention mise à jour.');
    }

    public function destroy(Intervention $intervention)
    {
        $this->authorize('delete', $intervention);
        $intervention->delete();
        return redirect()->route('interventions.index')
                         ->with('success', 'Intervention supprimée.');
    }

    // Photo upload
    public function uploadPhoto(Request $request, Intervention $intervention)
    {
        $this->authorize('uploadPhotos', $intervention);

        $request->validate([
            'photos.*' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            'type' => ['in:before,after,general'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $uploaded = [];
        foreach ($request->file('photos', []) as $file) {
            $photo = $this->photoService->upload($file, $intervention, $request->type ?? 'general', $request->caption);
            $uploaded[] = [
                'id' => $photo->id,
                'url' => $photo->url,
                'thumbnail_url' => $photo->thumbnail_url,
                'type' => $photo->type,
                'caption' => $photo->caption,
            ];
        }

        return response()->json(['success' => true, 'photos' => $uploaded]);
    }

    // Delete photo
    public function deletePhoto(Request $request, Intervention $intervention, int $photoId)
    {
        $this->authorize('uploadPhotos', $intervention);

        $photo = $intervention->photos()->findOrFail($photoId);
        $this->photoService->delete($photo);

        return response()->json(['success' => true]);
    }

    // Save signature
    public function saveSignature(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $request->validate([
            'signature' => ['required', 'string'], // base64 data URL
            'client_name' => ['required', 'string', 'max:255'],
        ]);

        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->signature));
        $filename = 'signatures/' . $intervention->organization_id . '/sig-' . $intervention->id . '.png';
        Storage::disk('public')->put($filename, $imageData);

        $intervention->update([
            'signature_path' => $filename,
            'client_name_signed' => $request->client_name,
        ]);

        return response()->json(['success' => true, 'path' => $filename]);
    }

    // Generate PDF report
    public function generateReport(Intervention $intervention)
    {
        $this->authorize('view', $intervention);

        $report = $this->reportService->generateInterventionReport($intervention);

        return redirect()->route('reports.download', $report)
                         ->with('success', 'Rapport PDF généré avec succès.');
    }

    // Quick status update (AJAX)
    public function updateStatus(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $request->validate(['status' => ['required', 'in:en_attente,en_cours,termine,annule,urgent']]);

        $this->interventionService->update($intervention, ['status' => $request->status]);

        return response()->json(['success' => true, 'status' => $request->status]);
    }
}
