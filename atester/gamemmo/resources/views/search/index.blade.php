@extends('layouts.app')
@section('title', 'Recherche')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-3"><i class="bi bi-search me-2"></i>Recherche globale</h4>
    <form action="{{ route('search') }}" method="GET">
        <div class="input-group input-group-lg shadow-sm">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="q" class="form-control border-start-0 ps-0"
                   value="{{ $q }}"
                   placeholder="Chercher dans documents, tâches, dépenses, notes…"
                   autofocus>
            <button class="btn btn-primary px-4" type="submit">Rechercher</button>
        </div>
    </form>
</div>

@if($q && strlen($q) >= 2)

@if(isset($totalCount) && $totalCount === 0)
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-search display-4 d-block mb-3"></i>
        <p class="mb-0">Aucun résultat pour <strong>« {{ $q }} »</strong></p>
    </div>
</div>
@else

@php
$sections = [
    'documents' => ['icon'=>'bi-folder2-open',   'color'=>'#dbeafe', 'text'=>'#1d4ed8', 'label'=>'Documents',         'route'=>'documents.show'],
    'tasks'     => ['icon'=>'bi-check2-square',   'color'=>'#dcfce7', 'text'=>'#15803d', 'label'=>'Tâches',            'route'=>'tasks.show'],
    'events'    => ['icon'=>'bi-calendar3',       'color'=>'#fef9c3', 'text'=>'#854d0e', 'label'=>'Événements',        'route'=>null],
    'expenses'  => ['icon'=>'bi-cash-stack',      'color'=>'#fce7f3', 'text'=>'#9d174d', 'label'=>'Dépenses',          'route'=>null],
    'notes'     => ['icon'=>'bi-sticky',          'color'=>'#fef9c3', 'text'=>'#92400e', 'label'=>'Notes',             'route'=>null],
    'contacts'  => ['icon'=>'bi-person-lines-fill','color'=>'#fee2e2','text'=>'#dc2626', 'label'=>"Contacts d'urgence",'route'=>null],
    'vehicles'  => ['icon'=>'bi-car-front',       'color'=>'#ede9fe', 'text'=>'#5b21b6', 'label'=>'Véhicules',         'route'=>'vehicles.show'],
    'inventory' => ['icon'=>'bi-boxes',           'color'=>'#dcfce7', 'text'=>'#15803d', 'label'=>'Inventaire',        'route'=>null],
];
@endphp

<p class="text-muted mb-4">
    <strong>{{ $totalCount }}</strong> résultat(s) pour <em>« {{ $q }} »</em>
</p>

@foreach($sections as $key => $cfg)
@if(isset($results[$key]) && $results[$key]->count() > 0)
<div class="card mb-4">
    <div class="card-header py-3">
        <div class="d-flex align-items-center gap-2">
            <div class="stat-icon" style="width:32px;height:32px;border-radius:8px;background:{{ $cfg['color'] }};color:{{ $cfg['text'] }};font-size:.9rem">
                <i class="bi {{ $cfg['icon'] }}"></i>
            </div>
            <h6 class="fw-semibold mb-0">{{ $cfg['label'] }}</h6>
            <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $results[$key]->count() }}</span>
        </div>
    </div>
    <div class="card-body p-0">
        @foreach($results[$key] as $item)
        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
            <div class="flex-grow-1">
                @switch($key)
                @case('documents')
                    <div class="fw-semibold">{{ $item->title }}</div>
                    @if($item->tags) <div class="text-muted small">{{ $item->tags }}</div> @endif
                    @break
                @case('tasks')
                    <div class="fw-semibold">{{ $item->title }}</div>
                    <div class="d-flex gap-2 mt-1">
                        <span class="badge {{ $item->status === 'done' ? 'bg-success' : 'bg-primary' }} bg-opacity-10 text-dark" style="font-size:.72rem">
                            {{ $item->status }}
                        </span>
                        @if($item->assignedTo)
                            <span class="text-muted small">{{ $item->assignedTo->name }}</span>
                        @endif
                    </div>
                    @break
                @case('events')
                    <div class="fw-semibold">{{ $item->title }}</div>
                    <div class="text-muted small">
                        <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($item->start_at)->isoFormat('D MMM YYYY [à] HH:mm') }}
                        @if($item->location) · <i class="bi bi-geo-alt me-1"></i>{{ $item->location }} @endif
                    </div>
                    @break
                @case('expenses')
                    <div class="fw-semibold">{{ $item->title }}</div>
                    <div class="text-muted small">{{ number_format($item->amount, 2, ',', ' ') }} € · {{ \Carbon\Carbon::parse($item->date)->isoFormat('D MMM YYYY') }}</div>
                    @break
                @case('notes')
                    <div class="fw-semibold">{{ $item->title }}</div>
                    @if($item->content) <div class="text-muted small">{{ Str::limit($item->content, 100) }}</div> @endif
                    @break
                @case('contacts')
                    <div class="fw-semibold">{{ $item->name }}</div>
                    <div class="text-muted small">{{ $item->phone }} @if($item->relationship) · {{ $item->relationship }} @endif</div>
                    @break
                @case('vehicles')
                    <div class="fw-semibold">{{ $item->name }}</div>
                    <div class="text-muted small">{{ $item->brand }} {{ $item->model }} @if($item->plate) · {{ $item->plate }} @endif</div>
                    @break
                @case('inventory')
                    <div class="fw-semibold">{{ $item->name }}</div>
                    <div class="text-muted small">{{ ucfirst($item->category) }} @if($item->brand) · {{ $item->brand }} @endif</div>
                    @break
                @endswitch
            </div>
            @if($cfg['route'] && method_exists($item, 'getKey'))
            <a href="{{ route($cfg['route'], $item) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-arrow-right"></i>
            </a>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif
@endforeach

@endif

@elseif(strlen($q) === 1)
<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>Saisissez au moins 2 caractères pour lancer la recherche.
</div>
@else
{{-- État initial --}}
<div class="row g-4 mt-2">
    <div class="col-12">
        <p class="text-muted">Recherchez dans tous vos contenus : documents, tâches, événements, dépenses, notes, contacts, véhicules et inventaire.</p>
    </div>
    @php
    $shortcuts = [
        ['icon'=>'bi-folder2-open',    'label'=>'Documents',    'route'=>'documents.index'],
        ['icon'=>'bi-check2-square',   'label'=>'Tâches',       'route'=>'tasks.index'],
        ['icon'=>'bi-calendar3',       'label'=>'Calendrier',   'route'=>'calendar.index'],
        ['icon'=>'bi-cash-stack',      'label'=>'Dépenses',     'route'=>'expenses.index'],
        ['icon'=>'bi-sticky',          'label'=>'Notes',        'route'=>'notes.index'],
        ['icon'=>'bi-person-lines-fill','label'=>'Contacts',    'route'=>'contacts.index'],
        ['icon'=>'bi-car-front',       'label'=>'Véhicules',    'route'=>'vehicles.index'],
        ['icon'=>'bi-boxes',           'label'=>'Inventaire',   'route'=>'inventory.index'],
    ];
    @endphp
    @foreach($shortcuts as $s)
    <div class="col-6 col-md-3">
        <a href="{{ route($s['route']) }}" class="card text-decoration-none h-100">
            <div class="card-body text-center py-4">
                <i class="bi {{ $s['icon'] }} display-6 text-primary mb-2"></i>
                <div class="fw-semibold text-dark">{{ $s['label'] }}</div>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endif
@endsection
