@extends('layouts.app')
@section('title', 'Planning')
@section('content')
<div class="page-hero d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <div class="metric-label mb-2">Aujourd'hui</div>
        <h1 class="h2 mb-2">Planning simple</h1>
        <p class="text-muted mb-0">{{ now()->locale('fr')->translatedFormat('l d F Y') }}</p>
    </div>
    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary align-self-lg-start">Voir les taches</a>
</div>
@forelse($tasks as $date => $dayTasks)
    <div class="card p-3 mb-3"><h2 class="h5">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</h2>@include('partials.list_tasks', ['tasks' => $dayTasks])</div>
@empty
    <div class="card p-3 text-muted">Aucune tache planifiee.</div>
@endforelse
@endsection
