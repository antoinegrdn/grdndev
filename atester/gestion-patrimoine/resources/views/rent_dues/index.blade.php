@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Échéances</h1>
        <div class="subtitle">Suivi des loyers et impayés</div>
    </div>

    <div class="actions-inline">
        <a class="btn btn-outline-secondary" href="{{ route('rent-dues.export', ['year' => request('year', now()->year)]) }}">Export CSV</a>
        <a class="btn btn-primary" href="{{ route('payments.create') }}">+ Encaissement</a>
    </div>
</div>

<form class="card p-3 mb-3" method="GET">
    <div class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select class="form-select" name="status">
                <option value="">Tous</option>
                @foreach(['due','partial','paid','late','canceled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Année</label>
            <input class="form-control" name="year" value="{{ request('year') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">Mois</label>
            <input class="form-control" name="month" value="{{ request('month') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">Bail ID</label>
            <input class="form-control" name="lease_id" value="{{ request('lease_id') }}">
        </div>

        <div class="col-md-3 actions-inline">
            <button class="btn btn-outline-primary">Filtrer</button>
            <a href="{{ route('rent-dues.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Période</th>
                <th>Bien</th>
                <th>Locataire</th>
                <th>Échéance</th>
                <th>Statut</th>
                <th class="text-end">Total</th>
                <th class="text-end">Payé</th>
                <th class="text-end">Reste</th>
            </tr>
            </thead>
            <tbody>
            @forelse($rentDues as $d)
                <tr>
                    <td><a href="{{ route('rent-dues.show', $d) }}">{{ $d->label }}</a></td>
                    <td>{{ $d->lease->property->name ?? '-' }}</td>
                    <td>{{ $d->lease->tenant->full_name ?? '-' }}</td>
                    <td>{{ $d->due_date->format('d/m/Y') }}</td>
                    <td>{{ $d->status }}</td>
                    <td class="text-end">{{ number_format($d->total_amount, 2, ',', ' ') }} €</td>
                    <td class="text-end">{{ number_format($d->paid_sum, 2, ',', ' ') }} €</td>
                    <td class="text-end">{{ number_format($d->balance, 2, ',', ' ') }} €</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-row">Aucune échéance.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $rentDues->links() }}</div>
@endsection