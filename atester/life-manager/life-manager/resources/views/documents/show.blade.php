@extends('layouts.app')
@section('title', $document->title)

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('documents.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="flex-grow-1">
        <h4 class="fw-bold mb-0">{{ $document->title }}</h4>
        <p class="text-muted mb-0 small">Ajouté par {{ $document->user->name }} · {{ $document->created_at->diffForHumans() }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('documents.download', $document) }}" class="btn btn-outline-primary">
            <i class="bi bi-download me-1"></i>Télécharger
        </a>
        <a href="{{ route('documents.edit', $document) }}" class="btn btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <form action="{{ route('documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Supprimer ce document ?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Supprimer</button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Catégorie</div>
                        <span class="badge badge-{{ $document->category }} px-3 py-2">{{ ucfirst($document->category) }}</span>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Fichier</div>
                        <div>{{ $document->file_name }}</div>
                        @if($document->file_size)
                            <div class="text-muted small">{{ number_format($document->file_size / 1024, 1) }} Ko</div>
                        @endif
                    </div>
                    @if($document->expiry_date)
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Expiration</div>
                        @if($document->isExpired())
                            <span class="badge bg-danger">Expiré le {{ $document->expiry_date->format('d/m/Y') }}</span>
                        @elseif($document->isExpiringSoon())
                            <span class="badge bg-warning text-dark">Expire le {{ $document->expiry_date->format('d/m/Y') }}</span>
                        @else
                            <span class="badge bg-success">{{ $document->expiry_date->format('d/m/Y') }}</span>
                        @endif
                    </div>
                    @endif
                    @if($document->tags)
                    <div class="col-12">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Tags</div>
                        @foreach($document->tags_array as $tag)
                            <span class="badge bg-secondary bg-opacity-10 text-secondary me-1">#{{ $tag }}</span>
                        @endforeach
                    </div>
                    @endif
                    @if($document->notes)
                    <div class="col-12">
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Notes</div>
                        <p class="mb-0">{{ $document->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if($document->ocr_text)
        <div class="card mt-4">
            <div class="card-header py-3"><h6 class="fw-semibold mb-0"><i class="bi bi-file-text me-2"></i>Contenu OCR extrait</h6></div>
            <div class="card-body">
                <pre class="text-muted small mb-0" style="white-space:pre-wrap">{{ $document->ocr_text }}</pre>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        {{-- Aperçu --}}
        @if(str_contains($document->file_type ?? '', 'image'))
        <div class="card mb-3">
            <div class="card-header py-3"><h6 class="fw-semibold mb-0">Aperçu</h6></div>
            <div class="card-body text-center p-2">
                <img src="{{ route('documents.download', $document) }}" class="img-fluid rounded" style="max-height:300px">
            </div>
        </div>
        @elseif(str_contains($document->file_type ?? '', 'pdf'))
        <div class="card mb-3">
            <div class="card-header py-3"><h6 class="fw-semibold mb-0">PDF</h6></div>
            <div class="card-body text-center p-3">
                <i class="bi bi-file-earmark-pdf text-danger display-4 d-block mb-2"></i>
                <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-danger">
                    <i class="bi bi-download me-1"></i>Ouvrir le PDF
                </a>
            </div>
        </div>
        @endif

        {{-- Rappels --}}
        <div class="card">
            <div class="card-header py-3"><h6 class="fw-semibold mb-0"><i class="bi bi-bell me-2"></i>Rappels</h6></div>
            <div class="card-body">
                <form action="{{ route('reminders.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="document">
                    <div class="mb-2">
                        <input type="text" name="title" class="form-control form-control-sm"
                               placeholder="Ex: Renouveler assurance" value="Rappel: {{ $document->title }}">
                    </div>
                    <div class="mb-2">
                        <input type="datetime-local" name="remind_at" class="form-control form-control-sm">
                    </div>
                    <button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-bell-plus me-1"></i>Ajouter rappel</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
