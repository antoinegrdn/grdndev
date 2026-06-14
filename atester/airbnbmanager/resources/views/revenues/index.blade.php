@extends('layouts.app')
@section('title', 'Gains')
@section('content')
<div class="page-hero d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <div class="metric-label mb-2">Rentabilite</div>
        <h1 class="h2 mb-2">Gains des locations</h1>
        <p class="text-muted mb-0">{{ $period->locale('fr')->translatedFormat('F Y') }} - revenus par reservation et par bien.</p>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary align-self-lg-start">Nouvelle reservation</a>
</div>

<form class="card p-3 mb-4" method="GET" action="{{ route('revenues.index') }}">
    <div class="row g-2 align-items-end">
        <div class="col-md-4 col-lg-3">
            <label class="form-label">Mois</label>
            <input class="form-control" type="month" name="month" value="{{ $month }}">
        </div>
        <div class="col-md-5 col-lg-4">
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
            <a class="btn btn-outline-secondary" href="{{ route('revenues.index') }}">Reset</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">CA</div><div class="metric-value">{{ number_format($totals['total_amount'], 0, ',', ' ') }} EUR</div><div class="text-muted mt-2">Montant brut</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Net</div><div class="metric-value">{{ number_format($totals['net_amount'], 0, ',', ' ') }} EUR</div><div class="text-muted mt-2">Apres frais</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Frais</div><div class="metric-value">{{ number_format($totals['cleaning_fee'] + $totals['platform_fee'], 0, ',', ' ') }} EUR</div><div class="text-muted mt-2">Menage + commissions</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Reservations</div><div class="metric-value">{{ $totals['reservations_count'] }}</div><div class="text-muted mt-2">Sur la periode</div></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="card p-4">
            <h2 class="h5 mb-3">Revenus par bien</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Bien</th><th>CA</th><th>Net</th><th>Res.</th></tr></thead>
                    <tbody>
                    @forelse($byProperty as $line)
                        <tr>
                            <td>{{ $line->property->name }}</td>
                            <td>{{ number_format($line->total_amount, 2, ',', ' ') }} EUR</td>
                            <td><strong>{{ number_format($line->net_amount, 2, ',', ' ') }} EUR</strong></td>
                            <td>{{ $line->reservations_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Aucun revenu sur cette periode.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="card p-4">
            <h2 class="h5 mb-3">Reservations de la periode</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Voyageur</th><th>Bien</th><th>Dates</th><th>CA</th><th>Net</th></tr></thead>
                    <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->guest_name }}</td>
                            <td>{{ $reservation->property->name }}</td>
                            <td>{{ $reservation->checkin_date->format('d/m') }} - {{ $reservation->checkout_date->format('d/m') }}</td>
                            <td>{{ number_format($reservation->total_amount, 2, ',', ' ') }} EUR</td>
                            <td><strong>{{ number_format($reservation->net_amount, 2, ',', ' ') }} EUR</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Aucune reservation sur cette periode.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $reservations->links() }}
        </div>
    </div>
</div>
@endsection
