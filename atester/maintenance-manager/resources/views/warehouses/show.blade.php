@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
  <div>
    <h1 class="h4 mb-1">{{ $warehouse->name }}</h1>
    <div class="text-muted">{{ $warehouse->location_note }}</div>
  </div>
  <a class="btn btn-outline-secondary" href="{{ route('warehouses.index') }}">← Stocks</a>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card p-3">
      <div class="fw-semibold mb-2">Mouvement de stock</div>

      <form method="POST" action="{{ route('warehouses.move',$warehouse) }}">
        @csrf
        <div class="mb-2">
          <label class="form-label">Article</label>
          <select class="form-select" name="item_id" required>
            <option value="">-- choisir --</option>
            @foreach($items as $it)
              <option value="{{ $it->id }}">{{ $it->name }} ({{ $it->unit }})</option>
            @endforeach
          </select>
        </div>

        <div class="mb-2">
          <label class="form-label">Type</label>
          <select class="form-select" name="type" required>
            <option value="IN">Entrée</option>
            <option value="OUT">Sortie</option>
            <option value="ADJUST">Ajuster (valeur exacte)</option>
          </select>
        </div>

        <div class="mb-2">
          <label class="form-label">Quantité</label>
          <input class="form-control" type="number" step="0.001" name="quantity" required>
          <div class="form-text">Si “Ajuster”, la quantité = nouvelle valeur.</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Note</label>
          <input class="form-control" name="note">
        </div>

        @can('create', App\Models\StockMovement::class)
          <button class="btn btn-primary w-100">Valider</button>
        @else
          <div class="alert alert-warning mb-0">Droits insuffisants.</div>
        @endcan
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card p-3">
      <form class="d-flex gap-2 mb-3" method="GET">
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Rechercher article (nom ou SKU)">
        <button class="btn btn-outline-secondary">Rechercher</button>
      </form>

      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Article</th>
              <th>SKU</th>
              <th class="text-end">Quantité</th>
            </tr>
          </thead>
          <tbody>
            @forelse($levels as $lvl)
              <tr>
                <td class="fw-semibold">{{ $lvl->item->name }}</td>
                <td class="text-muted">{{ $lvl->item->sku }}</td>
                <td class="text-end">{{ $lvl->quantity }} <span class="text-muted">{{ $lvl->item->unit }}</span></td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-muted">Aucun article dans ce stock.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-3">{{ $levels->links() }}</div>
    </div>
  </div>
</div>
@endsection
