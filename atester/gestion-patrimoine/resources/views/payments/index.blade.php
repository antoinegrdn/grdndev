@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Encaissements</h1>
        <div class="subtitle">Historique des paiements reçus</div>
    </div>
    <a class="btn btn-primary" href="{{ route('payments.create') }}">+ Nouvel encaissement</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Date</th>
                <th>Bien</th>
                <th>Locataire</th>
                <th>Échéance</th>
                <th>Méthode</th>
                <th class="text-end">Montant</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td><a href="{{ route('payments.show', $payment) }}">{{ $payment->paid_at->format('d/m/Y H:i') }}</a></td>
                    <td>{{ $payment->lease->property->name ?? '-' }}</td>
                    <td>{{ $payment->lease->tenant->full_name ?? '-' }}</td>
                    <td>{{ $payment->rentDue?->label ?: '-' }}</td>
                    <td>{{ $payment->method ?: '-' }}</td>
                    <td class="text-end">{{ number_format($payment->amount, 2, ',', ' ') }} €</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('payments.destroy', $payment) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cet encaissement ?">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">Aucun encaissement.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $payments->links() }}</div>
@endsection