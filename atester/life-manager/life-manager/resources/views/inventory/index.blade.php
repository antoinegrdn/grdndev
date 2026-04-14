@extends('layouts.app')
@section('title', 'Inventaire')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-boxes me-2 text-success"></i>Inventaire</h4>
        <p class="text-muted mb-0">{{ $items->count() }} article(s) dans {{ $byCategory->count() }} catégorie(s)</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="bi bi-plus-lg me-1"></i>Ajouter un article
    </button>
</div>

@if($expiringSoon->count() > 0)
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0"></i>
    <div>
        <strong>{{ $expiringSoon->count() }} article(s) expirent dans moins de 7 jours :</strong>
        {{ $expiringSoon->pluck('name')->implode(', ') }}
    </div>
</div>
@endif

@php
$categoryConfig = [
    'pharmacie'   => ['icon' => 'bi-capsule',       'color' => '#dcfce7', 'text' => '#15803d', 'label' => '💊 Pharmacie'],
    'frigo'       => ['icon' => 'bi-thermometer-low','color' => '#dbeafe', 'text' => '#1d4ed8', 'label' => '🥶 Frigo'],
    'congelateur' => ['icon' => 'bi-snow',           'color' => '#e0f2fe', 'text' => '#0369a1', 'label' => '🧊 Congélateur'],
    'placard'     => ['icon' => 'bi-archive',        'color' => '#fef9c3', 'text' => '#854d0e', 'label' => '🍞 Placard'],
    'cave'        => ['icon' => 'bi-house-door',     'color' => '#fce7f3', 'text' => '#9d174d', 'label' => '🍷 Cave'],
    'garage'      => ['icon' => 'bi-tools',          'color' => '#f3f4f6', 'text' => '#374151', 'label' => '🔧 Garage'],
    'autre'       => ['icon' => 'bi-box',            'color' => '#ede9fe', 'text' => '#5b21b6', 'label' => '📦 Autre'],
];
@endphp

@if($byCategory->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-boxes display-4 d-block mb-3"></i>
        <p class="mb-2">Inventaire vide</p>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addItemModal">
            Ajouter un premier article
        </button>
    </div>
</div>
@else
<div class="row g-4">
    @foreach($byCategory as $category => $catItems)
    @php $cfg = $categoryConfig[$category] ?? $categoryConfig['autre']; @endphp
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-header py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stat-icon" style="width:36px;height:36px;border-radius:8px;background:{{ $cfg['color'] }};color:{{ $cfg['text'] }};font-size:1rem">
                            <i class="bi {{ $cfg['icon'] }}"></i>
                        </div>
                        <h6 class="fw-semibold mb-0">{{ $cfg['label'] }}</h6>
                    </div>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $catItems->count() }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                @foreach($catItems as $item)
                @php
                    $expiring = $item->expiry_date && \Carbon\Carbon::parse($item->expiry_date)->diffInDays(now(), false) > -7;
                    $expired  = $item->expiry_date && \Carbon\Carbon::parse($item->expiry_date)->isPast();
                @endphp
                <div class="d-flex align-items-center gap-2 p-3 border-bottom {{ $expired ? 'bg-danger bg-opacity-5' : ($expiring ? 'bg-warning bg-opacity-5' : '') }}">
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold small text-truncate">{{ $item->name }}</div>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            @if($item->brand)
                                <span class="text-muted" style="font-size:.72rem">{{ $item->brand }}</span>
                            @endif
                            @if($item->quantity)
                                <span class="badge bg-light text-dark border" style="font-size:.68rem">{{ $item->quantity }} {{ $item->unit }}</span>
                            @endif
                            @if($item->location)
                                <span class="text-muted" style="font-size:.7rem"><i class="bi bi-geo-alt me-1"></i>{{ $item->location }}</span>
                            @endif
                        </div>
                        @if($item->expiry_date)
                        <div class="{{ $expired ? 'text-danger' : ($expiring ? 'text-warning' : 'text-muted') }}" style="font-size:.72rem">
                            <i class="bi bi-calendar-x me-1"></i>
                            {{ $expired ? 'Expiré' : 'Expire' }} {{ \Carbon\Carbon::parse($item->expiry_date)->isoFormat('D MMM YYYY') }}
                        </div>
                        @endif
                        @if($item->warranty_expiry)
                        <div class="text-muted" style="font-size:.7rem">
                            <i class="bi bi-shield-check me-1"></i>Garantie jusqu'au {{ \Carbon\Carbon::parse($item->warranty_expiry)->isoFormat('D MMM YYYY') }}
                        </div>
                        @endif
                    </div>
                    <div class="d-flex flex-column gap-1">
                        <button class="btn btn-sm btn-outline-secondary p-1" style="line-height:1"
                                data-bs-toggle="modal" data-bs-target="#editItem{{ $item->id }}Modal">
                            <i class="bi bi-pencil" style="font-size:.75rem"></i>
                        </button>
                        <form action="{{ route('inventory.destroy', $item) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger p-1" style="line-height:1">
                                <i class="bi bi-trash" style="font-size:.75rem"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Modals édition --}}
    @foreach($catItems as $item)
    <div class="modal fade" id="editItem{{ $item->id }}Modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier – {{ $item->name }}</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('inventory.update', $item) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nom *</label>
                            <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catégorie *</label>
                            <select name="category" class="form-select" required>
                                @foreach($categoryConfig as $cat => $c)
                                <option value="{{ $cat }}" {{ $item->category === $cat ? 'selected' : '' }}>{{ $c['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Quantité</label>
                                <input type="number" name="quantity" class="form-control" value="{{ $item->quantity }}" min="0" step="0.1">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Date d'expiration</label>
                                <input type="date" name="expiry_date" class="form-control" value="{{ $item->expiry_date?->format('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Garantie jusqu'au</label>
                            <input type="date" name="warranty_expiry" class="form-control" value="{{ $item->warranty_expiry?->format('Y-m-d') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" class="form-control" rows="2">{{ $item->notes }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                        <button class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
    @endforeach
</div>
@endif

{{-- Modal ajouter article --}}
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-box-seam me-2"></i>Nouvel article</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('inventory.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="Ex: Doliprane, Lait, Tournevis…">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                @foreach($categoryConfig as $cat => $c)
                                <option value="{{ $cat }}">{{ $c['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Marque</label>
                            <input type="text" name="brand" class="form-control" placeholder="Doliprane, Samsung…">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantité</label>
                            <input type="number" name="quantity" class="form-control" placeholder="1" min="0" step="0.1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Unité</label>
                            <input type="text" name="unit" class="form-control" placeholder="boîte, L, kg…">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Emplacement</label>
                            <input type="text" name="location" class="form-control" placeholder="Ex: Étagère du haut, Tiroir…">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prix</label>
                            <div class="input-group">
                                <input type="number" name="price" class="form-control" step="0.01" min="0" placeholder="0.00">
                                <span class="input-group-text">€</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date d'expiration</label>
                            <input type="date" name="expiry_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Garantie jusqu'au</label>
                            <input type="date" name="warranty_expiry" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">N° de série</label>
                            <input type="text" name="serial_number" class="form-control" placeholder="SN-XXXX">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
