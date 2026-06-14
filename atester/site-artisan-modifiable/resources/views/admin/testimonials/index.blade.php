@extends('layouts.admin')
@section('content')
<h1 class="h3 mb-4">Avis clients</h1>
<div class="card shadow-sm border-0 mb-4"><div class="card-body">
<h2 class="h5 mb-3">Ajouter un avis</h2>
<form action="{{ route('admin.testimonials.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Nom</label><input type="text" name="author_name" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Métier / contexte</label><input type="text" name="author_job" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Note</label><input type="number" name="rating" class="form-control" value="5" min="1" max="5"></div>
        <div class="col-12"><label class="form-label">Avis</label><textarea name="content" class="form-control" rows="3"></textarea></div>
    </div>
    <button class="btn btn-dark mt-3">Ajouter</button>
</form>
</div></div>

<div class="card shadow-sm border-0"><div class="card-body">
<h2 class="h5 mb-3">Liste des avis</h2>
<div class="vstack gap-3">
@forelse($site->testimonials as $testimonial)
<form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" class="border rounded-3 p-3">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-4"><input type="text" name="author_name" class="form-control" value="{{ $testimonial->author_name }}"></div>
        <div class="col-md-4"><input type="text" name="author_job" class="form-control" value="{{ $testimonial->author_job }}"></div>
        <div class="col-md-4"><input type="number" name="rating" class="form-control" value="{{ $testimonial->rating }}" min="1" max="5"></div>
        <div class="col-12"><textarea name="content" class="form-control" rows="3">{{ $testimonial->content }}</textarea></div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary btn-sm">Enregistrer</button>
            <button formaction="{{ route('admin.testimonials.destroy', $testimonial) }}" formmethod="POST" name="_method" value="DELETE" class="btn btn-outline-danger btn-sm">Supprimer</button>
        </div>
    </div>
</form>
@empty <div class="alert alert-secondary mb-0">Aucun avis.</div> @endforelse
</div>
</div></div>
@endsection
