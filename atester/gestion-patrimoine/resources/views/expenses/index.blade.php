@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Charges</h1>
        <div class="subtitle">Suivi des dépenses locatives</div>
    </div>
    <a class="btn btn-primary" href="{{ route('expenses.create') }}">+ Nouvelle charge</a>
</div>

<form class="card p-3 mb-3" method="GET">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Catégorie</label>
            <input class="form-control" name="category" value="{{ request('category') }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Bien</label>
            <select class="form-select" name="property_id">
                <option value="">Tous</option>
                @foreach($properties as $property)
                    <option value="{{ $property->id }}" @selected((string) request('property_id') === (string) $property->id)>
                        {{ $property->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Du</label>
            <input class="form-control" type="date" name="from" value="{{ request('from') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">Au</label>
            <input class="form-control" type="date" name="to" value="{{ request('to') }}">
        </div>

        <div class="col-md-2 actions-inline">
            <button class="btn btn-outline-primary">Filtrer</button>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Date</th>
                <th>Bien</th>
                <th>Catégorie</th>
                <th>Libellé</th>
                <th class="text-end">Montant</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td><a href="{{ route('expenses.show', $expense) }}">{{ $expense->expense_date->format('d/m/Y') }}</a></td>
                    <td>{{ $expense->property->name ?? '-' }}</td>
                    <td>{{ $expense->category }}</td>
                    <td>{{ $expense->label }}</td>
                    <td class="text-end">{{ number_format($expense->amount, 2, ',', ' ') }} €</td>
                    <td class="text-end">
                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                        <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cette charge ?">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-row">Aucune charge.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $expenses->links() }}</div>
@endsection