@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="h3 mb-1">Documents</h1>
        <div class="subtitle">Classement des documents locatifs</div>
    </div>
    <a class="btn btn-primary" href="{{ route('documents.create') }}">+ Nouveau document</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
            <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Bien</th>
                <th>Locataire</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($documents as $document)
                <tr>
                    <td><a href="{{ route('documents.show', $document) }}">{{ $document->name }}</a></td>
                    <td>{{ $document->type }}</td>
                    <td>{{ $document->property->name ?? '-' }}</td>
                    <td>{{ $document->tenant->full_name ?? '-' }}</td>
                    <td>{{ $document->created_at->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                        <form method="POST" action="{{ route('documents.destroy', $document) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer ce document ?">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-row">Aucun document.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $documents->links() }}</div>
@endsection