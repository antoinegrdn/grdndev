@extends('layouts.app')
@section('title', 'Messages')
@section('content')
<div class="d-flex justify-content-between mb-3"><h1 class="h3">Modeles de messages</h1><a class="btn btn-primary" href="{{ route('message-templates.create') }}">Ajouter</a></div>
<div class="card p-3"><table class="table"><thead><tr><th>Titre</th><th>Apercu</th><th></th></tr></thead><tbody>@forelse($messageTemplates as $messageTemplate)<tr><td>{{ $messageTemplate->title }}</td><td>{{ \Illuminate\Support\Str::limit($messageTemplate->content, 90) }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('message-templates.show', $messageTemplate) }}">Voir</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('message-templates.edit', $messageTemplate) }}">Modifier</a></td></tr>@empty<tr><td colspan="3" class="text-muted">Aucun modele.</td></tr>@endforelse</tbody></table>{{ $messageTemplates->links() }}</div>
@endsection
