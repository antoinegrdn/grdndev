@extends('layouts.admin')
@section('content')
<h1 class="h3 mb-4">Services</h1>
<div class="card shadow-sm border-0 mb-4"><div class="card-body">
<h2 class="h5 mb-3">Ajouter un service</h2>
<form action="{{ route('admin.services.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Titre</label><input type="text" name="title" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Icône</label><input type="text" name="icon" class="form-control" placeholder="bi bi-tools"></div>
        <div class="col-md-3"><label class="form-label">Ordre</label><input type="number" name="sort_order" class="form-control" value="0"></div>
        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_highlighted" value="1"><label class="form-check-label">Mettre en avant</label></div></div>
    </div>
    <button class="btn btn-dark mt-3">Ajouter</button>
</form>
</div></div>

<div class="card shadow-sm border-0"><div class="card-body">
<h2 class="h5 mb-3">Liste des services</h2>
<div class="vstack gap-3">
@forelse($site->services as $service)
<form action="{{ route('admin.services.update', $service) }}" method="POST" class="border rounded-3 p-3">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-5"><input type="text" name="title" class="form-control" value="{{ $service->title }}"></div>
        <div class="col-md-2"><input type="text" name="icon" class="form-control" value="{{ $service->icon }}"></div>
        <div class="col-md-2"><input type="number" name="sort_order" class="form-control" value="{{ $service->sort_order }}"></div>
        <div class="col-md-3 d-flex align-items-center"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_highlighted" value="1" {{ $service->is_highlighted ? 'checked' : '' }}><label class="form-check-label">Mettre en avant</label></div></div>
        <div class="col-12"><textarea name="description" class="form-control" rows="3">{{ $service->description }}</textarea></div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary btn-sm">Enregistrer</button>
            <button formaction="{{ route('admin.services.destroy', $service) }}" formmethod="POST" name="_method" value="DELETE" class="btn btn-outline-danger btn-sm">Supprimer</button>
        </div>
    </div>
</form>
@empty <div class="alert alert-secondary mb-0">Aucun service.</div> @endforelse
</div>
</div></div>
@endsection
