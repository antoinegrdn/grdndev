@extends('layouts.app')
@section('title', 'Liste de courses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-cart3 me-2"></i>Liste de courses</h4>
        <p class="text-muted mb-0">{{ $items->count() }} article(s) · {{ $items->where('is_checked', true)->count() }} cochés</p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('shopping.reset') }}" method="POST" onsubmit="return confirm('Remettre tous les articles à zéro ?')">
            @csrf
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise me-1"></i>Réinitialiser</button>
        </form>
        <form action="{{ route('shopping.clear') }}" method="POST">
            @csrf
            <button class="btn btn-outline-warning btn-sm"><i class="bi bi-trash me-1"></i>Vider cochés</button>
        </form>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
            <i class="bi bi-plus-lg me-1"></i>Ajouter
        </button>
    </div>
</div>

<div class="row g-4">
    {{-- Liste par rayon --}}
    <div class="col-lg-8">
        @forelse($byAisle as $aisle => $aisleItems)
        <div class="card mb-3">
            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0">{{ $aisle }}</h6>
                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                    {{ $aisleItems->where('is_checked', false)->count() }} / {{ $aisleItems->count() }}
                </span>
            </div>
            <div class="card-body p-0">
                @foreach($aisleItems->sortBy('is_checked') as $item)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom {{ $item->is_checked ? 'opacity-50' : '' }}">
                    <form action="{{ route('shopping.toggle', $item) }}" method="POST" class="m-0">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $item->is_checked ? 'btn-success' : 'btn-outline-secondary' }} rounded-circle" style="width:32px;height:32px;padding:0">
                            <i class="bi bi-check"></i>
                        </button>
                    </form>
                    <div class="flex-grow-1">
                        <span class="{{ $item->is_checked ? 'text-decoration-line-through text-muted' : 'fw-semibold' }}">
                            {{ $item->name }}
                        </span>
                        @if($item->quantity || $item->unit)
                            <span class="text-muted small ms-2">{{ $item->quantity }} {{ $item->unit }}</span>
                        @endif
                        @if($item->is_recurring)
                            <span class="badge bg-info bg-opacity-10 text-info ms-2" style="font-size:.7rem"><i class="bi bi-arrow-repeat"></i> Récurrent</span>
                        @endif
                    </div>
                    @if($item->addedBy)
                        <span class="text-muted small d-none d-md-inline">{{ $item->addedBy->name }}</span>
                    @endif
                    <form action="{{ route('shopping.destroy', $item) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-cart-x display-4 d-block mb-3"></i>
                <p class="mb-0">La liste est vide – ajoutez votre premier article !</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Sidebar infos --}}
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-bar-chart me-2"></i>Résumé</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Total articles</span>
                    <span class="fw-semibold">{{ $items->count() }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">À acheter</span>
                    <span class="fw-semibold text-primary">{{ $items->where('is_checked', false)->count() }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted small">Cochés</span>
                    <span class="fw-semibold text-success">{{ $items->where('is_checked', true)->count() }}</span>
                </div>
                @if($items->count() > 0)
                @php $pct = round($items->where('is_checked', true)->count() / $items->count() * 100) @endphp
                <div class="progress" style="height:8px">
                    <div class="progress-bar bg-success" style="width:{{ $pct }}%"></div>
                </div>
                <div class="text-muted small text-end mt-1">{{ $pct }}% complété</div>
                @endif
            </div>
        </div>

        {{-- Ajout rapide --}}
        <div class="card">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-lightning-charge me-2 text-warning"></i>Ajout rapide</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('shopping.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="name" class="form-control" placeholder="Nom de l'article *" required autofocus>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <input type="number" name="quantity" class="form-control form-control-sm" placeholder="Qté" min="0.1" step="0.1">
                        </div>
                        <div class="col-7">
                            <input type="text" name="unit" class="form-control form-control-sm" placeholder="Unité (kg, L…)">
                        </div>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="aisle" class="form-control form-control-sm" placeholder="Rayon (ex: Épicerie, Frais…)">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_recurring" value="1" id="recurringQuick">
                        <label class="form-check-label small" for="recurringQuick">Article récurrent</label>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Ajouter</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Ajouter --}}
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-cart-plus me-2"></i>Nouvel article</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('shopping.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Ex: Lait, Pain, Pommes…">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Quantité</label>
                            <input type="number" name="quantity" class="form-control" placeholder="1" min="0.1" step="0.1">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Unité</label>
                            <input type="text" name="unit" class="form-control" placeholder="kg, L, pièces…">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rayon</label>
                        <input type="text" name="aisle" class="form-control" placeholder="Ex: Épicerie, Produits frais, Surgelés…">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_recurring" value="1" id="recurringModal">
                        <label class="form-check-label" for="recurringModal">Article récurrent (ne sera pas supprimé lors du nettoyage)</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Ajouter à la liste</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
