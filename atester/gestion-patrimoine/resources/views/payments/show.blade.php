@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Encaissement #{{ $payment->id }}</h1>
        <div class="subtitle">Détail du paiement</div>
    </div>

    <form method="POST" action="{{ route('payments.destroy', $payment) }}">
        @csrf
        @method('DELETE')
        <button class="btn btn-outline-danger" data-confirm="Supprimer cet encaissement ?">Supprimer</button>
    </form>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card p-3">
            <h2 class="h5">Paiement</h2>
            <div><strong>Date :</strong> {{ $payment->paid_at->format('d/m/Y H:i') }}</div>
            <div><strong>Montant :</strong> {{ number_format($payment->amount, 2, ',', ' ') }} €</div>
            <div><strong>Méthode :</strong> {{ $payment->method ?: '-' }}</div>
            <div><strong>Référence :</strong> {{ $payment->reference ?: '-' }}</div>

            <hr>

            <div><strong>Notes :</strong></div>
            <div class="text-muted">{{ $payment->notes ?: 'Aucune note.' }}</div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-3">
            <h2 class="h5">Contexte</h2>
            <div><strong>Bien :</strong> {{ $payment->lease->property->name ?? '-' }}</div>
            <div><strong>Locataire :</strong> {{ $payment->lease->tenant->full_name ?? '-' }}</div>
            <div><strong>Bail :</strong> <a href="{{ route('leases.show', $payment->lease) }}">#{{ $payment->lease->id }}</a></div>
            <div>
                <strong>Échéance liée :</strong>
                @if($payment->rentDue)
                    <a href="{{ route('rent-dues.show', $payment->rentDue) }}">{{ $payment->rentDue->label }}</a>
                @else
                    -
                @endif
            </div>
        </div>
    </div>
</div>
@endsection