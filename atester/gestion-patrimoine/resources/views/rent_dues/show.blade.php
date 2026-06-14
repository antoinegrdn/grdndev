@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Échéance {{ $rentDue->label }}</h1>
        <div class="subtitle">{{ $rentDue->lease->property->name }} · {{ $rentDue->lease->tenant->full_name }}</div>
    </div>

    <div class="actions-inline">
        <a class="btn btn-primary" href="{{ route('payments.create') }}">+ Encaissement</a>

        @if($rentDue->status === 'paid')
            <form method="POST" action="{{ route('rent-dues.receipt.generate', $rentDue) }}">
                @csrf
                <button class="btn btn-outline-secondary">Générer quittance</button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card p-3">
            <h2 class="h5">Informations</h2>
            <div><strong>Période :</strong> {{ $rentDue->label }}</div>
            <div><strong>Échéance :</strong> {{ $rentDue->due_date->format('d/m/Y') }}</div>
            <div><strong>Statut :</strong> {{ $rentDue->status }}</div>
            <div><strong>Loyer HC :</strong> {{ number_format($rentDue->rent_amount, 2, ',', ' ') }} €</div>
            <div><strong>Charges :</strong> {{ number_format($rentDue->charges_amount, 2, ',', ' ') }} €</div>
            <div><strong>Total :</strong> {{ number_format($rentDue->total_amount, 2, ',', ' ') }} €</div>
            <div><strong>Payé :</strong> {{ number_format($rentDue->paid_sum, 2, ',', ' ') }} €</div>
            <div><strong>Reste :</strong> {{ number_format($rentDue->balance, 2, ',', ' ') }} €</div>

            <hr>

            <div><strong>Bien :</strong> {{ $rentDue->lease->property->name }}</div>
            <div><strong>Locataire :</strong> {{ $rentDue->lease->tenant->full_name }}</div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card section-card">
            <div class="card-header">Encaissements liés</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Méthode</th>
                        <th>Référence</th>
                        <th class="text-end">Montant</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($rentDue->payments as $payment)
                        <tr>
                            <td><a href="{{ route('payments.show', $payment) }}">{{ $payment->paid_at->format('d/m/Y H:i') }}</a></td>
                            <td>{{ $payment->method ?: '-' }}</td>
                            <td>{{ $payment->reference ?: '-' }}</td>
                            <td class="text-end">{{ number_format($payment->amount, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">Aucun encaissement lié.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection