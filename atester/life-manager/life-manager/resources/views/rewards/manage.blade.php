@extends('layouts.app')
@section('title', 'Gérer les récompenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-gear me-2"></i>Gérer les récompenses</h4>
        <p class="text-muted mb-0">Définissez les récompenses et validez les demandes</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('rewards.index') }}" class="btn btn-light">
            <i class="bi bi-eye me-1"></i>Vue enfant
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRewardModal">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle récompense
        </button>
    </div>
</div>

<div class="row g-4">
    {{-- Demandes en attente --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="fw-semibold mb-0"><i class="bi bi-bell me-2 text-warning"></i>Demandes en attente</h6>
                @if($pendingClaims->count() > 0)
                <span class="badge bg-warning text-dark">{{ $pendingClaims->count() }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                @forelse($pendingClaims as $claim)
                <div class="p-3 border-bottom">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span style="font-size:1.5rem">{{ $claim->reward->icon }}</span>
                        <div>
                            <div class="fw-semibold">{{ $claim->user->name }}</div>
                            <div class="text-muted small">veut : <strong>{{ $claim->reward->title }}</strong>
                                · ⭐ {{ $claim->reward->points_required }} pts</div>
                        </div>
                        <div class="text-muted small ms-auto">{{ $claim->created_at->diffForHumans() }}</div>
                    </div>
                    <form action="{{ route('rewards.claims.approve', $claim) }}" method="POST">
                        @csrf
                        <input type="text" name="note" class="form-control form-control-sm mb-2"
                               placeholder="Message optionnel (raison, conditions...)">
                        <div class="d-flex gap-2">
                            <button name="action" value="approve" class="btn btn-success btn-sm flex-grow-1">
                                <i class="bi bi-check-lg me-1"></i>Accorder 🎉
                            </button>
                            <button name="action" value="reject" class="btn btn-outline-danger btn-sm flex-grow-1">
                                <i class="bi bi-x me-1"></i>Refuser
                            </button>
                        </div>
                    </form>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-inbox fs-3 d-block mb-1 opacity-50"></i>
                    Aucune demande en attente
                </div>
                @endforelse
            </div>
        </div>

        {{-- Points par membre --}}
        <div class="card mt-4">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-star me-2 text-warning"></i>Points par membre</h6>
            </div>
            <div class="card-body p-0">
                @foreach($members as $member)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width:36px;height:36px;background:{{ $member->pivot->color }};font-size:.85rem">
                        {{ strtoupper(substr($member->name,0,1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $member->name }}</div>
                        <div class="text-muted small">{{ ['parent'=>'Parent','child'=>'Enfant','guest'=>'Invité'][$member->pivot->role] ?? ucfirst($member->pivot->role) }}</div>
                    </div>
                    <div class="fw-bold text-warning fs-5">⭐ {{ $member->pivot->points_total }}</div>
                    <button class="btn btn-sm btn-light" data-bs-toggle="modal"
                            data-bs-target="#adjustPoints{{ $member->id }}">
                        <i class="bi bi-plus-slash-minus"></i>
                    </button>
                </div>

                {{-- Modal ajustement points --}}
                <div class="modal fade" id="adjustPoints{{ $member->id }}" tabindex="-1">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header py-2">
                                <h6 class="modal-title">Points de {{ $member->name }}</h6>
                                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('rewards.points.adjust', $member->id) }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-2 text-center">
                                        <div class="fw-bold text-warning fs-3">⭐ {{ $member->pivot->points_total }}</div>
                                        <div class="text-muted small">points actuels</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small">Ajustement</label>
                                        <input type="number" name="points" class="form-control text-center fw-bold"
                                               placeholder="+10 ou -5" required>
                                        <div class="form-text text-center">Positif pour ajouter, négatif pour retirer</div>
                                    </div>
                                    <div class="mb-2">
                                        <input type="text" name="reason" class="form-control form-control-sm"
                                               placeholder="Raison (bonus, correction...)">
                                    </div>
                                </div>
                                <div class="modal-footer py-2">
                                    <button class="btn btn-primary btn-sm w-100">Appliquer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Catalogue récompenses --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-gift me-2"></i>Récompenses disponibles ({{ $rewards->count() }})</h6>
            </div>
            <div class="card-body p-0">
                @forelse($rewards as $reward)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <span style="font-size:2rem;flex-shrink:0">{{ $reward->icon }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold d-flex align-items-center gap-2">
                            {{ $reward->title }}
                            @if(!$reward->is_active)
                                <span class="badge bg-secondary">Désactivée</span>
                            @endif
                        </div>
                        @if($reward->description)
                        <div class="text-muted small">{{ $reward->description }}</div>
                        @endif
                        <div class="small text-warning fw-bold mt-1">⭐ {{ $reward->points_required }} points</div>
                        @if($reward->claims->count() > 0)
                        <div class="text-muted small">{{ $reward->claims->count() }} demande(s) en attente</div>
                        @endif
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-light" data-bs-toggle="modal"
                                data-bs-target="#editReward{{ $reward->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('rewards.destroy', $reward) }}" method="POST"
                              onsubmit="return confirm('Supprimer cette récompense ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>

                {{-- Modal édition récompense --}}
                <div class="modal fade" id="editReward{{ $reward->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header py-2">
                                <h6 class="modal-title">Modifier la récompense</h6>
                                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('rewards.update', $reward) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-body">
                                    @include('rewards._form', ['reward' => $reward])
                                    <div class="form-check mt-2">
                                        <input type="checkbox" name="is_active" class="form-check-input"
                                               id="active{{ $reward->id }}" value="1" @checked($reward->is_active)>
                                        <label class="form-check-label" for="active{{ $reward->id }}">Active</label>
                                    </div>
                                </div>
                                <div class="modal-footer py-2">
                                    <button class="btn btn-primary btn-sm">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-5 text-center text-muted">
                    <div style="font-size:3rem">🎁</div>
                    <h6 class="mt-2">Aucune récompense créée</h6>
                    <p class="small">Créez des récompenses pour motiver les enfants !</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Modal Nouvelle récompense --}}
<div class="modal fade" id="addRewardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-gift me-2"></i>Nouvelle récompense</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('rewards.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @include('rewards._form', ['reward' => null])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
