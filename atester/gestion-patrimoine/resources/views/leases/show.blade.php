@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Bail #{{ $lease->id }}</h1>
        <div class="subtitle">{{ $lease->property->name }} · {{ $lease->tenant->full_name }}</div>
    </div>

    <div class="actions-inline">
        <a href="{{ route('leases.edit', $lease) }}" class="btn btn-outline-secondary">Modifier</a>
        <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Encaissement</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-4">
        <div class="card p-3">
            <h2 class="h5">Informations</h2>
            <div><strong>Bien :</strong> {{ $lease->property->name }}</div>
            <div><strong>Locataire :</strong> {{ $lease->tenant->full_name }}</div>
            <div><strong>Statut :</strong> {{ $lease->status }}</div>
            <div><strong>Début :</strong> {{ $lease->start_date->format('d/m/Y') }}</div>
            <div><strong>Fin :</strong> {{ $lease->end_date ? $lease->end_date->format('d/m/Y') : '-' }}</div>
            <div><strong>Type :</strong> {{ $lease->lease_type }}</div>
            <div><strong>Jour paiement :</strong> {{ $lease->payment_day }}</div>
            <div><strong>Mode :</strong> {{ $lease->payment_method ?: '-' }}</div>
            <div><strong>Loyer HC :</strong> {{ number_format($lease->rent_amount, 2, ',', ' ') }} €</div>
            <div><strong>Charges :</strong> {{ number_format($lease->charges_amount, 2, ',', ' ') }} €</div>
            <div><strong>Total :</strong> {{ number_format($lease->monthly_total, 2, ',', ' ') }} €</div>
            <div><strong>Dépôt :</strong> {{ number_format($lease->deposit_amount, 2, ',', ' ') }} €</div>

            <hr>

            <div><strong>Notes :</strong></div>
            <div class="text-muted">{{ $lease->notes ?: 'Aucune note.' }}</div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card section-card mb-3">
            <div class="card-header">Dernières échéances</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Période</th>
                        <th>Échéance</th>
                        <th>Statut</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Reste</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($lease->rentDues as $due)
                        <tr>
                            <td><a href="{{ route('rent-dues.show', $due) }}">{{ $due->label }}</a></td>
                            <td>{{ $due->due_date->format('d/m/Y') }}</td>
                            <td>{{ $due->status }}</td>
                            <td class="text-end">{{ number_format($due->total_amount, 2, ',', ' ') }} €</td>
                            <td class="text-end">{{ number_format($due->balance, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">Aucune échéance.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card section-card mb-3">
            <div class="card-header">Derniers encaissements</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Référence</th>
                        <th>Méthode</th>
                        <th class="text-end">Montant</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($lease->payments as $payment)
                        <tr>
                            <td><a href="{{ route('payments.show', $payment) }}">{{ $payment->paid_at->format('d/m/Y H:i') }}</a></td>
                            <td>{{ $payment->reference ?: '-' }}</td>
                            <td>{{ $payment->method ?: '-' }}</td>
                            <td class="text-end">{{ number_format($payment->amount, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">Aucun encaissement.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card section-card">
                    <div class="card-header">Charges liées</div>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                            <tr>
                                <th>Date</th>
                                <th>Libellé</th>
                                <th class="text-end">Montant</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($lease->expenses as $expense)
                                <tr>
                                    <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                                    <td>{{ $expense->label }}</td>
                                    <td class="text-end">{{ number_format($expense->amount, 2, ',', ' ') }} €</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-row">Aucune charge.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card section-card">
                    <div class="card-header">Documents</div>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Type</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($lease->documents as $document)
                                <tr>
                                    <td><a href="{{ route('documents.show', $document) }}">{{ $document->name }}</a></td>
                                    <td>{{ $document->type }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="empty-row">Aucun document.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection