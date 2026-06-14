@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-hero d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <div class="metric-label mb-2">Operations courte duree</div>
        <h1 class="h2 mb-2">Tableau de bord</h1>
        <p class="text-muted mb-0">{{ now()->locale('fr')->translatedFormat('l d F Y') }} - les arrivees, departs, taches et alertes importantes au meme endroit.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tasks.planning') }}" class="btn btn-outline-secondary">Voir le planning</a>
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">Nouvelle reservation</a>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">CA du mois</div><div class="metric-value">{{ number_format($monthlyRevenue, 0, ',', ' ') }} EUR</div><div class="text-muted mt-2">Reservations du mois</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Net du mois</div><div class="metric-value">{{ number_format($monthlyNetRevenue, 0, ',', ' ') }} EUR</div><div class="text-muted mt-2">Apres menage et commissions</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Reservations</div><div class="metric-value">{{ $monthlyReservationsCount }}</div><div class="text-muted mt-2">Ce mois-ci</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Top bien</div><div class="fs-5 fw-bold mt-3">{{ optional(optional($topProperty)->property)->name ?: '-' }}</div><div class="text-muted mt-2">{{ $topProperty ? number_format($topProperty->net_total, 0, ',', ' ').' EUR net' : 'Aucun revenu ce mois' }}</div></div></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Biens</div><div class="metric-value">{{ $propertiesCount }}</div><div class="text-muted mt-2">Logements actifs</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Aujourd'hui</div><div class="metric-value">{{ $todayTasks->count() }}</div><div class="text-muted mt-2">Taches a suivre</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Incidents</div><div class="metric-value">{{ $openIncidents->count() }}</div><div class="text-muted mt-2">Dossiers ouverts</div></div></div>
    <div class="col-md"><div class="card metric-card p-4"><div class="metric-label">Stock</div><div class="metric-value">{{ $stockAlerts->count() }}</div><div class="text-muted mt-2">Alertes seuil bas</div></div></div>
</div>
<div class="row g-4">
    <div class="col-xl-6"><div class="card p-4"><h2 class="h5 mb-3">Reservations a venir</h2>@include('partials.list_reservations', ['reservations' => $upcomingReservations])</div></div>
    <div class="col-xl-6"><div class="card p-4"><h2 class="h5 mb-3">Taches du jour</h2>@include('partials.list_tasks', ['tasks' => $todayTasks])</div></div>
    <div class="col-xl-6"><div class="card p-4"><h2 class="h5 mb-3">Incidents ouverts</h2>@forelse($openIncidents as $incident)<div class="border-bottom py-3"><strong>{{ $incident->title }}</strong><div class="small text-muted">{{ $incident->property->name }} - {{ $incident->priority }}</div></div>@empty<p class="text-muted mb-0">Aucun incident ouvert.</p>@endforelse</div></div>
    <div class="col-xl-6"><div class="card p-4"><h2 class="h5 mb-3">Alertes stock</h2>@forelse($stockAlerts as $stock)<div class="border-bottom py-3"><strong>{{ $stock->name }}</strong><div class="small text-danger">{{ $stock->property->name }} - {{ $stock->quantity }}/{{ $stock->min_quantity }}</div></div>@empty<p class="text-muted mb-0">Aucune alerte stock.</p>@endforelse</div></div>
</div>
@endsection
