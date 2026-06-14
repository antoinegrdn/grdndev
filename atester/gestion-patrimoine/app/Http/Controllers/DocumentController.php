<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Models\Document;
use App\Models\Lease;
use App\Models\Property;
use App\Models\RentDue;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;

        $q = Document::where('user_id', $uid)
            ->with(['property', 'tenant', 'lease.property', 'rentDue']);

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        if ($request->filled('property_id')) {
            $q->where('property_id', (int) $request->property_id);
        }

        $documents = $q->latest()
            ->paginate(20)
            ->withQueryString();

        $properties = Property::where('user_id', $uid)->orderBy('name')->get();

        return view('documents.index', compact('documents', 'properties'));
    }

    public function create(Request $request)
    {
        $uid = $request->user()->id;

        $properties = Property::where('user_id', $uid)->orderBy('name')->get();
        $tenants = Tenant::where('user_id', $uid)->orderBy('last_name')->orderBy('first_name')->get();
        $leases = Lease::where('user_id', $uid)->with(['property', 'tenant'])->orderByDesc('start_date')->get();
        $rentDues = RentDue::where('user_id', $uid)->with(['lease.property', 'lease.tenant'])->orderByDesc('due_date')->get();

        return view('documents.create', compact('properties', 'tenants', 'leases', 'rentDues'));
    }

    public function store(DocumentRequest $request)
    {
        $uid = $request->user()->id;

        $propertyId = null;
        if ($request->filled('property_id')) {
            $propertyId = Property::where('user_id', $uid)->findOrFail($request->property_id)->id;
        }

        $tenantId = null;
        if ($request->filled('tenant_id')) {
            $tenantId = Tenant::where('user_id', $uid)->findOrFail($request->tenant_id)->id;
        }

        $leaseId = null;
        if ($request->filled('lease_id')) {
            $leaseId = Lease::where('user_id', $uid)->findOrFail($request->lease_id)->id;
        }

        $rentDueId = null;
        if ($request->filled('rent_due_id')) {
            $rentDueId = RentDue::where('user_id', $uid)->findOrFail($request->rent_due_id)->id;
        }

        $filePath = $request->input('file_path');

        if ($request->hasFile('document_file')) {
            $filePath = $request->file('document_file')->store('documents', 'public');
        }

        $document = Document::create([
            ...$request->validated(),
            'user_id' => $uid,
            'property_id' => $propertyId,
            'tenant_id' => $tenantId,
            'lease_id' => $leaseId,
            'rent_due_id' => $rentDueId,
            'file_path' => $filePath,
        ]);

        return redirect()
            ->route('documents.show', $document)
            ->with('ok', 'Document ajouté.');
    }

    public function show(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        $document->load(['property', 'tenant', 'lease.property', 'lease.tenant', 'rentDue']);

        return view('documents.show', compact('document'));
    }

    public function edit(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        $uid = $request->user()->id;

        $properties = Property::where('user_id', $uid)->orderBy('name')->get();
        $tenants = Tenant::where('user_id', $uid)->orderBy('last_name')->orderBy('first_name')->get();
        $leases = Lease::where('user_id', $uid)->with(['property', 'tenant'])->orderByDesc('start_date')->get();
        $rentDues = RentDue::where('user_id', $uid)->with(['lease.property', 'lease.tenant'])->orderByDesc('due_date')->get();

        return view('documents.edit', compact('document', 'properties', 'tenants', 'leases', 'rentDues'));
    }

    public function update(DocumentRequest $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        $uid = $request->user()->id;

        $propertyId = null;
        if ($request->filled('property_id')) {
            $propertyId = Property::where('user_id', $uid)->findOrFail($request->property_id)->id;
        }

        $tenantId = null;
        if ($request->filled('tenant_id')) {
            $tenantId = Tenant::where('user_id', $uid)->findOrFail($request->tenant_id)->id;
        }

        $leaseId = null;
        if ($request->filled('lease_id')) {
            $leaseId = Lease::where('user_id', $uid)->findOrFail($request->lease_id)->id;
        }

        $rentDueId = null;
        if ($request->filled('rent_due_id')) {
            $rentDueId = RentDue::where('user_id', $uid)->findOrFail($request->rent_due_id)->id;
        }

        $filePath = $document->file_path;

        if ($request->hasFile('document_file')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            $filePath = $request->file('document_file')->store('documents', 'public');
        } elseif ($request->filled('file_path')) {
            $filePath = $request->input('file_path');
        }

        $document->update([
            ...$request->validated(),
            'property_id' => $propertyId,
            'tenant_id' => $tenantId,
            'lease_id' => $leaseId,
            'rent_due_id' => $rentDueId,
            'file_path' => $filePath,
        ]);

        return redirect()
            ->route('documents.show', $document)
            ->with('ok', 'Document mis à jour.');
    }

    public function destroy(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()
            ->route('documents.index')
            ->with('ok', 'Document supprimé.');
    }

    public function download(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        abort_unless($document->file_path, 404);
        abort_unless(Storage::disk('public')->exists($document->file_path), 404);

        return Storage::disk('public')->download($document->file_path, $document->name);
    }
}