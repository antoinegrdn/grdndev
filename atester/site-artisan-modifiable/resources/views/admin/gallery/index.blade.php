@extends('layouts.admin')
@section('content')
<h1 class="h3 mb-4">Galerie</h1>
<div class="card shadow-sm border-0 mb-4"><div class="card-body">
<h2 class="h5 mb-3">Ajouter une image</h2>
<form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-md-5"><label class="form-label">Titre</label><input type="text" name="title" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Ordre</label><input type="number" name="sort_order" class="form-control" value="0"></div>
        <div class="col-md-4"><label class="form-label">Image</label><input type="file" name="image" class="form-control" required></div>
    </div>
    <button class="btn btn-dark mt-3">Ajouter</button>
</form>
</div></div>

<div class="row g-4">
@forelse($site->galleryItems as $item)
    <div class="col-lg-6">
        <form action="{{ route('admin.gallery.update', $item) }}" method="POST" enctype="multipart/form-data" class="border rounded-3 p-3 bg-white">
            @csrf
            <div class="mb-3"><img src="{{ asset('storage/' . $item->image_path) }}" class="img-fluid rounded-3" alt="{{ $item->title }}"></div>
            <div class="mb-3"><input type="text" name="title" class="form-control" value="{{ $item->title }}" placeholder="Titre"></div>
            <div class="mb-3"><input type="number" name="sort_order" class="form-control" value="{{ $item->sort_order }}"></div>
            <div class="mb-3"><input type="file" name="image" class="form-control"></div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm">Enregistrer</button>
                <button formaction="{{ route('admin.gallery.destroy', $item) }}" formmethod="POST" name="_method" value="DELETE" class="btn btn-outline-danger btn-sm">Supprimer</button>
            </div>
        </form>
    </div>
@empty <div class="col-12"><div class="alert alert-secondary mb-0">Aucune image.</div></div> @endforelse
</div>
@endsection
