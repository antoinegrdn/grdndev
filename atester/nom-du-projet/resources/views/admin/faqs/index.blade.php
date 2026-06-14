@extends('layouts.admin')
@section('content')
<h1 class="h3 mb-4">FAQ</h1>
<div class="card shadow-sm border-0 mb-4"><div class="card-body">
<h2 class="h5 mb-3">Ajouter une question</h2>
<form action="{{ route('admin.faqs.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-9"><label class="form-label">Question</label><input type="text" name="question" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Ordre</label><input type="number" name="sort_order" class="form-control" value="0"></div>
        <div class="col-12"><label class="form-label">Réponse</label><textarea name="answer" class="form-control" rows="4"></textarea></div>
    </div>
    <button class="btn btn-dark mt-3">Ajouter</button>
</form>
</div></div>

<div class="card shadow-sm border-0"><div class="card-body">
<h2 class="h5 mb-3">Liste des questions</h2>
<div class="vstack gap-3">
@forelse($site->faqs as $faq)
<form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="border rounded-3 p-3">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-9"><input type="text" name="question" class="form-control" value="{{ $faq->question }}"></div>
        <div class="col-md-3"><input type="number" name="sort_order" class="form-control" value="{{ $faq->sort_order }}"></div>
        <div class="col-12"><textarea name="answer" class="form-control" rows="4">{{ $faq->answer }}</textarea></div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary btn-sm">Enregistrer</button>
            <button formaction="{{ route('admin.faqs.destroy', $faq) }}" formmethod="POST" name="_method" value="DELETE" class="btn btn-outline-danger btn-sm">Supprimer</button>
        </div>
    </div>
</form>
@empty <div class="alert alert-secondary mb-0">Aucune FAQ.</div> @endforelse
</div>
</div></div>
@endsection
