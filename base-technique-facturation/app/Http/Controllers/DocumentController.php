<?php

namespace App\Http\Controllers;

use App\Models\{Client, Document};
use App\Services\Documents\{DocumentBuilder, DocumentPdfService, DocumentSendService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = $request->user()->tenant_id;

        $documents = Document::with('client')
            ->where('tenant_id', $tenantId)
            ->orderByDesc('id')
            ->paginate(20);

        return view('documents.index', compact('documents'));
    }

    public function create(Request $request)
    {
        $tenantId = $request->user()->tenant_id;

        $clients = Client::where('tenant_id', $tenantId)->orderBy('company_name')->orderBy('full_name')->get();

        return view('documents.create', compact('clients'));
    }

    public function store(Request $request, DocumentBuilder $builder)
    {
        $tenantId = $request->user()->tenant_id;

        $data = $request->validate([
            'type' => 'required|in:quote,invoice',
            'client_id' => 'required|integer',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',

            'lines' => 'required|array|min:1',
            'lines.*.label' => 'required|string|max:255',
            'lines.*.qty' => 'required|numeric|min:0.01',
            'lines.*.unit_price_eur' => 'required|numeric|min:0',
            'lines.*.tax_rate' => 'required|numeric|min:0|max:100',
        ]);

        $client = Client::where('tenant_id', $tenantId)->where('id', $data['client_id'])->firstOrFail();

        $lines = array_map(function ($l) {
            return [
                'label' => $l['label'],
                'qty' => (float) $l['qty'],
                'unit_price' => (int) round(((float)$l['unit_price_eur']) * 100),
                'tax_rate' => (float) $l['tax_rate'],
            ];
        }, $data['lines']);

        $doc = $builder->create($client, $data['type'], $lines, [
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('documents.show', $doc)->with('success', 'Document créé');
    }

    public function show(Request $request, Document $document)
    {
        $this->authorizeTenant($request, $document->tenant_id);
        $document->load(['client','lines','tenant']);

        return view('documents.show', compact('document'));
    }

    public function edit(Request $request, Document $document)
    {
        $this->authorizeTenant($request, $document->tenant_id);

        // Pour la V1, on limite l’édition aux notes/dates/statut
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $this->authorizeTenant($request, $document->tenant_id);

        $data = $request->validate([
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:draft,sent,paid,cancelled',
        ]);

        $document->update($data);

        return redirect()->route('documents.show', $document)->with('success', 'Document mis à jour');
    }

    public function destroy(Request $request, Document $document)
    {
        $this->authorizeTenant($request, $document->tenant_id);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé');
    }

    public function pdf(Request $request, Document $document, DocumentPdfService $pdf)
    {
        $this->authorizeTenant($request, $document->tenant_id);
        $document->load(['client','lines','tenant']);

        $path = $pdf->generate($document, $request->boolean('refresh'));

        // renvoi du PDF
        return response()->file(storage_path('app/'.$path));
    }

    public function send(Request $request, Document $document, DocumentSendService $sender)
    {
        $this->authorizeTenant($request, $document->tenant_id);
        $document->load(['client','lines','tenant']);

        // plus tard: if PDP active => sendToPdp(), sinon email
        $sender->send($document);

        return back()->with('success', 'Document envoyé');
    }

    public function convertToInvoice(Request $request, Document $document, DocumentBuilder $builder)
    {
        $this->authorizeTenant($request, $document->tenant_id);

        abort_unless($document->type === 'quote', 400, 'Seuls les devis peuvent être convertis');

        $document->load(['client','lines','tenant']);

        $lines = $document->lines->map(fn($l) => [
            'label' => $l->label,
            'qty' => (float) $l->qty,
            'unit_price' => (int) $l->unit_price,
            'tax_rate' => (float) $l->tax_rate,
        ])->toArray();

        $invoice = $builder->create($document->client, 'invoice', $lines, [
            'issue_date' => now()->toDateString(),
            'due_date' => null,
            'notes' => $document->notes,
        ]);

        return redirect()->route('documents.show', $invoice)->with('success', 'Devis converti en facture');
    }

    private function authorizeTenant(Request $request, int $tenantId): void
    {
        abort_unless($request->user()->tenant_id === $tenantId, 404);
    }
}
