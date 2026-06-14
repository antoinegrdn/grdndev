@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Clients</h1>
  <a class="btn btn-primary" href="{{ route('clients.create') }}">Créer</a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped mb-0 align-middle">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      @forelse($clients as $c)
        <tr>
          <td class="fw-semibold">{{ $c->company_name ?: $c->full_name }}</td>
          <td>{{ $c->email ?: '—' }}</td>
          <td>{{ $c->phone ?: '—' }}</td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('clients.edit', $c) }}">Modifier</a>
            <form class="d-inline" method="POST" action="{{ route('clients.destroy', $c) }}" onsubmit="return confirm('Supprimer ce client ?');">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center text-muted py-4">Aucun client</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $clients->links() }}
</div>
@endsection
