<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!auth()->user()->organization_id, 403);

        $search = $request->string('q')->toString();

        $companies = Company::orderBy('name')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->paginate(20)
            ->withQueryString();

        return view('companies.index', compact('companies', 'search'));
    }

    public function create()
    {
        
        return view('companies.create');
    }

    public function store(Request $request)
    {
        
        abort_if(!auth()->user()->organization_id, 403);

        $data = $request->validate([
            'name'         => ['required', 'string', 'max:200'],
            'contact_name' => ['nullable', 'string', 'max:150'],
            'email'        => ['nullable', 'email', 'max:200'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'address'      => ['nullable', 'string', 'max:300'],
            'siret'        => ['nullable', 'string', 'max:20'],
            'notes'        => ['nullable', 'string'],
        ]);

        $company = Company::create($data);

        return redirect()->route('companies.show', $company)->with('ok', 'Entreprise créée.');
    }

    public function show(Company $company)
    {
        abort_if(!auth()->user()->organization_id, 403);

        $company->load('invoices');
        return view('companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        

        $data = $request->validate([
            'name'         => ['required', 'string', 'max:200'],
            'contact_name' => ['nullable', 'string', 'max:150'],
            'email'        => ['nullable', 'email', 'max:200'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'address'      => ['nullable', 'string', 'max:300'],
            'siret'        => ['nullable', 'string', 'max:20'],
            'notes'        => ['nullable', 'string'],
        ]);

        $company->update($data);

        return redirect()->route('companies.show', $company)->with('ok', 'Entreprise mise à jour.');
    }

    public function destroy(Company $company)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        // Supprime les fichiers physiques des factures
        foreach ($company->invoices as $invoice) {
            Storage::disk('local')->delete($invoice->filename);
        }

        $company->delete();

        return redirect()->route('companies.index')->with('ok', 'Entreprise supprimée.');
    }

    // --- Factures ---

    public function storeInvoice(Request $request, Company $company)
    {
        

        $data = $request->validate([
            'pdf'          => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'amount'       => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'invoice_date' => ['nullable', 'date'],
            'description'  => ['nullable', 'string', 'max:300'],
        ]);

        $file = $request->file('pdf');
        $storedName = 'invoices/' . Str::uuid() . '.pdf';
        $file->storeAs('', $storedName, 'local');

        CompanyInvoice::create([
            'company_id'      => $company->id,
            'organization_id' => auth()->user()->organization_id,
            'original_name'   => $file->getClientOriginalName(),
            'filename'        => $storedName,
            'amount'          => $data['amount'] ?? null,
            'invoice_date'    => $data['invoice_date'] ?? null,
            'description'     => $data['description'] ?? null,
            'uploaded_by'     => auth()->id(),
        ]);

        return back()->with('ok', 'Facture ajoutée.');
    }

    public function downloadInvoice(Company $company, CompanyInvoice $invoice)
    {
        abort_if(!auth()->user()->organization_id, 403);
        // Vérifie que la facture appartient bien à l'entreprise et à l'org
        abort_unless($invoice->company_id === $company->id, 404);
        abort_unless($invoice->organization_id === auth()->user()->organization_id, 403);

        abort_unless(Storage::disk('local')->exists($invoice->filename), 404);

        return Storage::disk('local')->download($invoice->filename, $invoice->original_name);
    }

    public function destroyInvoice(Company $company, CompanyInvoice $invoice)
    {
        
        abort_unless($invoice->company_id === $company->id, 404);

        Storage::disk('local')->delete($invoice->filename);
        $invoice->delete();

        return back()->with('ok', 'Facture supprimée.');
    }
}
