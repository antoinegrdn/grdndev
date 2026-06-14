@extends('layouts.app')
@section('content')
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Stock</h1>
        <p class="text-muted mb-0">Consommables classes par bien.</p>
    </div>
    <a class="btn btn-primary align-self-lg-start" href="{{ route('stocks.create') }}">Ajouter</a>
</div>

<form class="card p-3 mb-3" method="GET" action="{{ route('stocks.index') }}">
    <div class="row g-2 align-items-end">
        <div class="col-md-6 col-lg-4">
            <label class="form-label">Filtrer par bien</label>
            <select class="form-select" name="property_id">
                <option value="">Tous les biens</option>
                @foreach($properties as $property)
                    <option value="{{ $property->id }}" @selected($selectedPropertyId === $property->id)>{{ $property->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto">
            <button class="btn btn-outline-secondary">Filtrer</button>
            <a class="btn btn-outline-secondary" href="{{ route('stocks.index') }}">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nom</th><th>Bien</th><th>Quantite</th><th>Alerte</th><th></th></tr></thead>
            <tbody>
            @forelse($stocks as $stock)
                <tr>
                    <td>{{ $stock->name }}</td>
                    <td>{{ $stock->property->name }}</td>
                    <td>{{ $stock->quantity }} / min {{ $stock->min_quantity }}</td>
                    <td>@if($stock->isLow())<span class="badge text-bg-danger">A recharger</span>@else<span class="badge text-bg-success">OK</span>@endif</td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('stocks.edit', $stock) }}">Modifier</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Aucun stock.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $stocks->links() }}
</div>
@endsection
