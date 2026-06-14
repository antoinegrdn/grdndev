@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Dashboard</h1>
        <div class="subtitle">Vue d'ensemble de votre activité locative</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="small-muted">Biens</div>
            <div class="display-6">{{ $propertiesCount }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="small-muted">Baux actifs</div>
            <div class="display-6">{{ $activeLeasesCount }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="small-muted">Retards</div>
            <div class="display-6">{{ $lateCount }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="small-muted">Cashflow du mois</div>
            <div class="display-6">{{ number_format($cashflowThisMonth, 2, ',', ' ') }} €</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted">Attendu ce mois</div>
            <div class="h4 mb-0">{{ number_format($expectedThisMonth, 2, ',', ' ') }} €</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted">Encaissé ce mois</div>
            <div class="h4 mb-0">{{ number_format($paidThisMonth + $partialThisMonth, 2, ',', ' ') }} €</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted">Charges ce mois</div>
            <div class="h4 mb-0">{{ number_format($expensesThisMonth, 2, ',', ' ') }} €</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card section-card">
            <div class="card-header">Échéances à suivre</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Période</th>
                        <th>Bien</th>
                        <th>Locataire</th>
                        <th>Échéance</th>
                        <th>Statut</th>
                        <th class="text-end">Reste</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($nextDues as $d)
                        <tr>
                            <td><a href="{{ route('rent-dues.show', $d) }}">{{ $d->label }}</a></td>
                            <td>{{ $d->lease->property->name ?? '-' }}</td>
                            <td>{{ $d->lease->tenant->full_name ?? '-' }}</td>
                            <td>{{ $d->due_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $d->status === 'late' ? 'badge-status-late' : ($d->status === 'partial' ? 'badge-status-partial' : 'badge-status-due') }}">
                                    {{ $d->status }}
                                </span>
                            </td>
                            <td class="text-end">{{ number_format($d->balance, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">Aucune échéance en attente.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card section-card">
            <div class="card-header">Derniers encaissements</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Bien</th>
                        <th class="text-end">Montant</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($recentPayments as $p)
                        <tr>
                            <td><a href="{{ route('payments.show', $p) }}">{{ $p->paid_at->format('d/m/Y') }}</a></td>
                            <td>{{ $p->lease->property->name ?? '-' }}</td>
                            <td class="text-end">{{ number_format($p->amount, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">Aucun encaissement.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection