@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <a class="btn btn-sm btn-outline-secondary mb-2" href="{{ route('companies.index') }}">&larr; Retour</a>
    <h1 class="h4 mb-0">{{ $company->name }}</h1>
    @if($company->siret)
      <div class="text-muted small">SIRET : {{ $company->siret }}</div>
    @endif
  </div>
  @if(auth()->user()->isAgent())
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary btn-sm" href="{{ route('companies.edit', $company) }}">Modifier</a>
      @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('companies.destroy', $company) }}"
              onsubmit="return confirm('Supprimer cette entreprise et toutes ses factures ?')">
          @csrf @method('DELETE')
          <button class="btn btn-outline-danger btn-sm">Supprimer</button>
        </form>
      @endif
    </div>
  @endif
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card p-3 h-100">
      <div class="fw-semibold mb-3">Informations</div>
      <dl class="row mb-0">
        <dt class="col-sm-4 text-muted">Contact</dt>
        <dd class="col-sm-8">{{ $company->contact_name ?? '—' }}</dd>

        <dt class="col-sm-4 text-muted">Téléphone</dt>
        <dd class="col-sm-8">
          @if($company->phone)
            <a href="tel:{{ $company->phone }}">{{ $company->phone }}</a>
          @else —
          @endif
        </dd>

        <dt class="col-sm-4 text-muted">Email</dt>
        <dd class="col-sm-8">
          @if($company->email)
            <a href="mailto:{{ $company->email }}">{{ $company->email }}</a>
          @else —
          @endif
        </dd>

        <dt class="col-sm-4 text-muted">Adresse</dt>
        <dd class="col-sm-8">{{ $company->address ?? '—' }}</dd>
      </dl>
    </div>
  </div>

  @if($company->notes)
    <div class="col-md-6">
      <div class="card p-3 h-100">
        <div class="fw-semibold mb-2">Notes</div>
        <div class="text-muted" style="white-space:pre-wrap">{{ $company->notes }}</div>
      </div>
    </div>
  @endif
</div>

{{-- Factures --}}
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold">Factures ({{ $company->invoices->count() }})</span>
  </div>

  @if($company->invoices->isNotEmpty())
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Fichier</th>
            <th>Date</th>
            <th class="text-end">Montant</th>
            <th>Description</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($company->invoices->sortByDesc('invoice_date') as $inv)
            <tr>
              <td>{{ $inv->original_name }}</td>
              <td>{{ $inv->invoice_date?->format('d/m/Y') ?? '—' }}</td>
              <td class="text-end">
                @if($inv->amount !== null)
                  {{ number_format((float)$inv->amount, 2, ',', ' ') }} €
                @else —
                @endif
              </td>
              <td class="text-muted small">{{ $inv->description ?? '—' }}</td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-secondary"
                   href="{{ route('companies.invoices.download', [$company, $inv]) }}">
                  Télécharger
                </a>
                @if(auth()->user()->isAgent())
                  <form method="POST" class="d-inline"
                        action="{{ route('companies.invoices.destroy', [$company, $inv]) }}"
                        onsubmit="return confirm('Supprimer cette facture ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="p-3 text-muted">Aucune facture.</div>
  @endif
</div>

{{-- Ajout facture --}}
@if(auth()->user()->isAgent())
  <div class="card p-4" style="max-width:560px">
    <div class="fw-semibold mb-3">Ajouter une facture (PDF)</div>
    <form method="POST" action="{{ route('companies.invoices.store', $company) }}" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label">Fichier PDF <span class="text-danger">*</span></label>
        <input type="file" name="pdf" accept=".pdf" class="form-control @error('pdf') is-invalid @enderror" required>
        @error('pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Montant (€)</label>
          <input type="number" name="amount" step="0.01" min="0"
                 class="form-control @error('amount') is-invalid @enderror"
                 value="{{ old('amount') }}">
          @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Date de facture</label>
          <input type="date" name="invoice_date"
                 class="form-control @error('invoice_date') is-invalid @enderror"
                 value="{{ old('invoice_date') }}">
          @error('invoice_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <input type="text" name="description" maxlength="300"
               class="form-control @error('description') is-invalid @enderror"
               value="{{ old('description') }}">
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer la facture</button>
    </form>
  </div>
@endif
@endsection
