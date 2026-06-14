@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Charge #{{ $expense->id }}</h1>
        <div class="subtitle">Détail de la charge</div>
    </div>

    <div class="actions-inline">
        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-outline-secondary">Modifier</a>

        @if($expense->document_path)
            <a href="{{ route('expenses.download', $expense) }}" class="btn btn-primary">Télécharger pièce</a>
        @endif
    </div>
</div>

<div class="card p-3">
    <div class="row g-3">
        <div class="col-md-6"><strong>Bien :</strong> {{ $expense->property->name ?? '-' }}</div>
        <div class="col-md-6"><strong>Bail :</strong> {{ $expense->lease ? '#'.$expense->lease->id : '-' }}</div>
        <div class="col-md-6"><strong>Catégorie :</strong> {{ $expense->category }}</div>
        <div class="col-md-6"><strong>Libellé :</strong> {{ $expense->label }}</div>
        <div class="col-md-6"><strong>Montant :</strong> {{ number_format($expense->amount, 2, ',', ' ') }} €</div>
        <div class="col-md-6"><strong>Date :</strong> {{ $expense->expense_date->format('d/m/Y') }}</div>
        <div class="col-md-6"><strong>Récurrent :</strong> {{ $expense->is_recurring ? 'Oui' : 'Non' }}</div>
        <div class="col-md-6"><strong>Règle :</strong> {{ $expense->recurrence_rule ?: '-' }}</div>
        <div class="col-md-6"><strong>Fournisseur :</strong> {{ $expense->vendor ?: '-' }}</div>
        <div class="col-md-6"><strong>Pièce :</strong> {{ $expense->document_path ?: '-' }}</div>
    </div>
</div>
@endsection