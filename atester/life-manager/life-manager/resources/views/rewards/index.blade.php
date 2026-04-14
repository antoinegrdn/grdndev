@extends('layouts.app')
@section('title', 'Mes récompenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-trophy me-2 text-warning"></i>Mes récompenses</h4>
        <p class="text-muted mb-0">Dépense tes points gagnés !</p>
    </div>
    @php
        $role = auth()->user()->currentHousehold()->members()->where('user_id', auth()->id())->first()?->pivot->role;
    @endphp
    @if($role === 'parent')
    <a href="{{ route('rewards.manage') }}" class="btn btn-outline-primary">
        <i class="bi bi-gear me-1"></i>Gérer les récompenses
    </a>
    @endif
</div>

{{-- Mes points --}}
<div class="card mb-4" style="background:linear-gradient(135deg,#4f46e5,#7c3aed);border:none;color:#fff">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-3">
            <div class="text-center flex-shrink-0">
                <div style="font-size:3.5rem;font-weight:800;line-height:1">{{ $myPoints }}</div>
                <div class="opacity-75">points disponibles</div>
            </div>
            <div class="d-none d-sm-block vr opacity-25 align-self-stretch"></div>
            <div class="text-center text-sm-start">
                <div class="opacity-75 small mb-1">Comment gagner des points ?</div>
                <div class="small">⭐ Complète des tâches pour gagner des points</div>
                <div class="small">🔄 Les tâches quotidiennes rapportent chaque jour</div>
                <div class="small">🏆 Échange tes points contre des récompenses !</div>
            </div>
        </div>
    </div>
</div>

{{-- Catalogue des récompenses --}}
@if($rewards->count() > 0)
<h5 class="fw-semibold mb-3">Catalogue des récompenses</h5>
<div class="row g-3 mb-5">
    @foreach($rewards as $reward)
    @php $canClaim = $myPoints >= $reward->points_required; @endphp
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 @if(!$canClaim) opacity-75 @endif" style="border:2px solid {{ $canClaim ? '#10b981' : '#e5e7eb' }}">
            <div class="card-body text-center p-3">
                <div style="font-size:2.5rem;line-height:1;margin-bottom:.5rem">{{ $reward->icon }}</div>
                <h6 class="fw-bold mb-1">{{ $reward->title }}</h6>
                @if($reward->description)
                <p class="text-muted small mb-2">{{ $reward->description }}</p>
                @endif
                <div class="fw-bold mb-3" style="color:#f59e0b">⭐ {{ $reward->points_required }} points</div>
                @if($canClaim)
                <form action="{{ route('rewards.claim', $reward) }}" method="POST">
                    @csrf
                    <button class="btn btn-success btn-sm w-100">
                        <i class="bi bi-gift me-1"></i>Demander !
                    </button>
                </form>
                @else
                <div class="text-muted small">
                    Encore {{ $reward->points_required - $myPoints }} points nécessaires
                </div>
                <div class="progress mt-2" style="height:6px">
                    <div class="progress-bar bg-warning"
                         style="width:{{ min(100, round($myPoints / $reward->points_required * 100)) }}%"></div>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card mb-5">
    <div class="card-body text-center py-5">
        <div style="font-size:3rem">🎁</div>
        <h5 class="text-muted mt-2">Aucune récompense disponible</h5>
        <p class="text-muted">Les parents n'ont pas encore créé de récompenses.</p>
    </div>
</div>
@endif

{{-- Historique mes demandes --}}
@if($myClaims->count() > 0)
<h5 class="fw-semibold mb-3">Mes demandes</h5>
<div class="card">
    <div class="card-body p-0">
        @foreach($myClaims as $claim)
        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
            <div style="font-size:1.8rem">{{ $claim->reward->icon }}</div>
            <div class="flex-grow-1">
                <div class="fw-semibold">{{ $claim->reward->title }}</div>
                <div class="text-muted small">{{ $claim->created_at->isoFormat('D MMM YYYY') }}
                    · ⭐ {{ $claim->reward->points_required }} pts</div>
                @if($claim->note)
                <div class="text-muted small fst-italic mt-1">"{{ $claim->note }}"</div>
                @endif
            </div>
            @php
                $statusConfig = [
                    'pending'  => ['badge'=>'bg-warning text-dark', 'label'=>'⏳ En attente'],
                    'approved' => ['badge'=>'bg-success',           'label'=>'✅ Accordée'],
                    'rejected' => ['badge'=>'bg-danger',            'label'=>'❌ Refusée'],
                ];
            @endphp
            <span class="badge {{ $statusConfig[$claim->status]['badge'] }}">
                {{ $statusConfig[$claim->status]['label'] }}
            </span>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
