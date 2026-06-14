@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Stocks</h1>
  @can('create', App\Models\Warehouse::class)
    <a class="btn btn-primary" href="{{ route('warehouses.create') }}">+ Ajouter un stock</a>
  @endcan
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Note</th>
          <th>Actif</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($warehouses as $w)
        <tr>
          <td class="fw-semibold">
            <a href="{{ route('warehouses.show',$w) }}" class="text-decoration-none">{{ $w->name }}</a>
          </td>
          <td class="text-muted">{{ $w->location_note }}</td>
          <td>{!! $w->is_active ? '<span class="badge bg-success">Oui</span>' : '<span class="badge bg-secondary">Non</span>' !!}</td>
          <td class="text-end">
            @can('update',$w)
              <a class="btn btn-sm btn-outline-secondary" href="{{ route('warehouses.edit',$w) }}">Modifier</a>
            @endcan
            @can('delete',$w)
              <form class="d-inline" method="POST" action="{{ route('warehouses.destroy',$w) }}" onsubmit="return confirm('Supprimer ?')">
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

<div class="mt-3">{{ $warehouses->links() }}</div>
@endsection
