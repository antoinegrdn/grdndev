@extends('layouts.app')
@section('title', 'Equipe')
@section('content')
<h1 class="h3 mb-3">Equipe</h1>
<div class="row g-4">
    <div class="col-lg-5"><div class="card p-4"><h2 class="h5">Ajouter un staff</h2><form method="POST" action="{{ route('team.store') }}">@csrf<div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="name" required></div><div class="mb-3"><label class="form-label">Email</label><input class="form-control" name="email" type="email" required></div><div class="mb-3"><label class="form-label">Mot de passe</label><input class="form-control" name="password" type="password" required></div><button class="btn btn-primary">Ajouter</button></form></div></div>
    <div class="col-lg-7"><div class="card p-3"><h2 class="h5">Membres staff</h2><table class="table"><thead><tr><th>Nom</th><th>Email</th><th></th></tr></thead><tbody>@forelse($staff as $member)<tr><td>{{ $member->name }}</td><td>{{ $member->email }}</td><td class="text-end"><form method="POST" action="{{ route('team.destroy', $member) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Supprimer</button></form></td></tr>@empty<tr><td colspan="3" class="text-muted">Aucun membre staff.</td></tr>@endforelse</tbody></table>{{ $staff->links() }}</div></div>
</div>
@endsection
