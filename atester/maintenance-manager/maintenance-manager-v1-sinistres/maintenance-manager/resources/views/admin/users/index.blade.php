@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Gestion des utilisateurs</h1>
    <div class="text-muted">{{ auth()->user()->organization->name }}</div>
  </div>
  <a class="btn btn-primary" href="{{ route('admin.users.create') }}">+ Nouvel utilisateur</a>
</div>

<div class="card">
  @if($users->isEmpty())
    <div class="p-4 text-muted">Aucun utilisateur.</div>
  @else
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Rôle</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $u)
            <tr>
              <td class="fw-semibold">
                {{ $u->name }}
                @if($u->id === auth()->id())
                  <span class="badge bg-info ms-1">Vous</span>
                @endif
              </td>
              <td>{{ $u->email }}</td>
              <td>{{ $u->phone ?? '—' }}</td>
              <td>
                <span class="badge bg-secondary">{{ $roles[$u->role] ?? $u->role }}</span>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.users.edit', $u) }}">Modifier</a>
                @if($u->id !== auth()->id())
                  <form method="POST" class="d-inline"
                        action="{{ route('admin.users.destroy', $u) }}"
                        onsubmit="return confirm('Supprimer cet utilisateur ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
