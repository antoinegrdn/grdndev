@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Articles</h1>
  @can('create', App\Models\Item::class)
    <a class="btn btn-primary" href="{{ route('items.create') }}">+ Ajouter article</a>
  @endcan
</div>

<form class="d-flex gap-2 mb-3">
  <input class="form-control" name="q" value="{{ $q }}" placeholder="Nom ou SKU">
  <button class="btn btn-outline-secondary">Rechercher</button>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Nom</th><th>Stock</th><th>Unité</th><th>Catégorie</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @foreach($items as $it)
        <tr>
          <td class="fw-semibold">{{ $it->name }}</td>
          <td>
            @forelse($it->warehouses as $w)
              <span class="badge bg-secondary me-1">{{ $w->name }}</span>
            @empty
              <span class="text-muted">—</span>
            @endforelse
          </td>
          <td>{{ $it->unit }}</td>
          <td class="text-muted">{{ $it->category }}</td>
          <td class="text-end">
            @can('update',$it)
              <a class="btn btn-sm btn-outline-secondary" href="{{ route('items.edit',$it) }}">Modifier</a>
            @endcan
            @can('delete',$it)
              <form class="d-inline" method="POST" action="{{ route('items.destroy',$it) }}" onsubmit="return confirm('Supprimer ?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </form>
            @endcan
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection
