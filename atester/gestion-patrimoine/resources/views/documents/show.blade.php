@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Document #{{ $document->id }}</h1>
        <div class="subtitle">{{ $document->name }}</div>
    </div>

    <div class="actions-inline">
        <a href="{{ route('documents.edit', $document) }}" class="btn btn-outline-secondary">Modifier</a>
        <a href="{{ route('documents.download', $document) }}" class="btn btn-primary">Télécharger</a>
    </div>
</div>

<div class="card p-3">
    <div class="row g-3">
        <div class="col-md-6"><strong>Nom :</strong> {{ $document->name }}</div>
        <div class="col-md-6"><strong>Type :</strong> {{ $document->type }}</div>
        <div class="col-md-6"><strong>Bien :</strong> {{ $document->property->name ?? '-' }}</div>
        <div class="col-md-6"><strong>Locataire :</strong> {{ $document->tenant->full_name ?? '-' }}</div>
        <div class="col-md-6"><strong>Bail :</strong> {{ $document->lease ? '#'.$document->lease->id : '-' }}</div>
        <div class="col-md-6"><strong>Échéance :</strong> {{ $document->rentDue?->label ?? '-' }}</div>
        <div class="col-md-6"><strong>Chemin :</strong> {{ $document->file_path }}</div>
        <div class="col-md-6"><strong>Ajouté le :</strong> {{ $document->created_at->format('d/m/Y H:i') }}</div>
    </div>
</div>
@endsection