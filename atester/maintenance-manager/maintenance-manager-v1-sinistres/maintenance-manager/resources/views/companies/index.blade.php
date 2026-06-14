@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Entreprises</h1>
    <div class="text-muted">Fiches contacts et factures</div>
  </div>
  @if(auth()->user()->isAgent())
    <a class="btn btn-primary" href="{{ route('companies.create') }}">+ Nouvelle entreprise</a>
  @endif
</div>

<form class="card p-3 mb-3" method="GET" action="{{ route('companies.index') }}">
  <div class="row g-2 align-items-end">
    <div class="col-md-5">
      <label class="form-label">Rechercher</label>
      <input type="text" name="q" class="form-control" placeholder="Nom de l'entreprise…" value="{{ $search }}">
    </div>
    <div class="col-auto">
      <button class="btn btn-outline-secondary">Rechercher</button>
      @if($search)
        <a class="btn btn-outline-danger ms-1" href="{{ route('companies.index') }}">Réinitialiser</a>
      @endif
    </div>
  </div>
</form>

<div class="card">
  @if($companies->isEmpty())
    <div class="p-4 text-muted">Aucune entreprise enregistrée.</div>
  @else
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Nom</th>
            <th>Contact</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th class="text-end">Factures</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($companies as $c)
            <tr>
              <td class="fw-semibold">{{ $c->name }}</td>
              <td>{{ $c->contact_name ?? '—' }}</td>
              <td>
                @if($c->phone)
                  <a href="tel:{{ $c->phone }}">{{ $c->phone }}</a>
                @else
                  —
                @endif
              </td>
              <td>
                @if($c->email)
                  <a href="mailto:{{ $c->email }}">{{ $c->email }}</a>
                @else
                  —
                @endif
              </td>
              <td class="text-end">
                <span class="badge bg-secondary">{{ $c->invoices_count ?? $c->invoices->count() }}</span>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('companies.show', $c) }}">Ouvrir</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="p-3">
      {{ $companies->links() }}
    </div>
  @endif
</div>
@endsection
