@extends('layouts.app')
@section('title', 'Documents')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-folder2-open me-2"></i>Documents</h4>
        <p class="text-muted mb-0">Tous vos documents familiaux</p>
    </div>
    <a href="{{ route('documents.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Ajouter
    </a>
</div>

{{-- Filtres --}}
<form class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <select name="category" class="form-select">
                <option value="">Toutes catégories</option>
                @foreach(['administratif','sante','logement','travail','enfants','autre'] as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-sm-3 col-md-2">
            <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filtrer</button>
        </div>
        @if(request('search') || request('category'))
        <div class="col-6 col-sm-3 col-md-2">
            <a href="{{ route('documents.index') }}" class="btn btn-light w-100">Réinitialiser</a>
        </div>
        @endif
    </div>
</form>

{{-- Grille documents --}}
@if($documents->count() > 0)
<div class="row g-3 mb-4">
    @foreach($documents as $doc)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 hover-shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    @php
                        $icon = str_contains($doc->file_type ?? '', 'pdf') ? 'bi-file-earmark-pdf text-danger' :
                                (str_contains($doc->file_type ?? '', 'image') ? 'bi-file-earmark-image text-info' :
                                'bi-file-earmark text-secondary');
                    @endphp
                    <i class="bi {{ $icon }} fs-2"></i>
                    <span class="badge badge-{{ $doc->category }}">{{ ucfirst($doc->category) }}</span>
                </div>
                <h6 class="fw-semibold mb-1 text-truncate" title="{{ $doc->title }}">{{ $doc->title }}</h6>
                <div class="text-muted small mb-2">
                    <i class="bi bi-person me-1"></i>{{ $doc->user->name }}<br>
                    <i class="bi bi-clock me-1"></i>{{ $doc->created_at->diffForHumans() }}
                </div>

                @if($doc->expiry_date)
                    @if($doc->isExpired())
                        <span class="badge bg-danger bg-opacity-10 text-danger small"><i class="bi bi-exclamation-circle me-1"></i>Expiré le {{ $doc->expiry_date->format('d/m/Y') }}</span>
                    @elseif($doc->isExpiringSoon())
                        <span class="badge bg-warning bg-opacity-10 text-warning small"><i class="bi bi-clock-history me-1"></i>Expire le {{ $doc->expiry_date->format('d/m/Y') }}</span>
                    @else
                        <span class="badge bg-success bg-opacity-10 text-success small"><i class="bi bi-calendar-check me-1"></i>{{ $doc->expiry_date->format('d/m/Y') }}</span>
                    @endif
                @endif

                @if($doc->tags)
                <div class="mt-2">
                    @foreach($doc->tags_array as $tag)
                        <span class="badge bg-secondary bg-opacity-10 text-secondary me-1">#{{ $tag }}</span>
                    @endforeach
                </div>
                @endif
            </div>
            <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3">
                <div class="d-flex gap-2">
                    <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                        <i class="bi bi-eye me-1"></i>Voir
                    </a>
                    <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
{{ $documents->links() }}
@else
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-folder-x display-3 text-muted mb-3 d-block"></i>
        <h5 class="text-muted">Aucun document trouvé</h5>
        <p class="text-muted">Commencez par ajouter vos premiers documents</p>
        <a href="{{ route('documents.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Ajouter un document</a>
    </div>
</div>
@endif
@endsection
