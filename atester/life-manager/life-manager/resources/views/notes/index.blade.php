@extends('layouts.app')
@section('title', 'Notes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-sticky me-2 text-warning"></i>Notes</h4>
        <p class="text-muted mb-0">{{ $notes->count() }} note(s) · {{ $notes->where('is_pinned', true)->count() }} épinglée(s)</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNoteModal">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle note
    </button>
</div>

@php
    $pinned   = $notes->where('is_pinned', true);
    $unpinned = $notes->where('is_pinned', false);
    $colors   = ['#fef9c3','#dcfce7','#dbeafe','#fce7f3','#ede9fe','#ffedd5'];
@endphp

{{-- Épinglées --}}
@if($pinned->count() > 0)
<h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size:.72rem;letter-spacing:1px">
    <i class="bi bi-pin-angle-fill text-warning me-2"></i>Épinglées
</h6>
<div class="row g-3 mb-4">
    @foreach($pinned as $note)
    @include('notes._card', ['note' => $note])
    @endforeach
</div>
@endif

{{-- Autres --}}
@if($unpinned->count() > 0)
@if($pinned->count() > 0)
<h6 class="fw-semibold text-muted text-uppercase mb-3" style="font-size:.72rem;letter-spacing:1px">
    <i class="bi bi-sticky me-2"></i>Autres
</h6>
@endif
<div class="row g-3">
    @foreach($unpinned as $note)
    @include('notes._card', ['note' => $note])
    @endforeach
</div>
@endif

@if($notes->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-sticky display-4 d-block mb-3"></i>
        <p class="mb-2">Aucune note pour le moment</p>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addNoteModal">
            Créer ma première note
        </button>
    </div>
</div>
@endif

{{-- Modals édition --}}
@foreach($notes as $note)
<div class="modal fade" id="editNote{{ $note->id }}Modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier la note</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('notes.update', $note) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ $note->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contenu</label>
                        <textarea name="content" class="form-control" rows="5">{{ $note->content }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Couleur</label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($colors as $c)
                            <label class="d-flex align-items-center justify-content-center rounded cursor-pointer"
                                   style="width:32px;height:32px;background:{{ $c }};border:2px solid {{ $note->color === $c ? '#4f46e5' : 'transparent' }};cursor:pointer">
                                <input type="radio" name="color" value="{{ $c }}" class="d-none" {{ $note->color === $c ? 'checked' : '' }}>
                                @if($note->color === $c) <i class="bi bi-check2 text-indigo-600" style="color:#4f46e5"></i> @endif
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="editPin{{ $note->id }}" {{ $note->is_pinned ? 'checked' : '' }}>
                        <label class="form-check-label" for="editPin{{ $note->id }}">Épingler</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="me-auto" onsubmit="return confirm('Supprimer cette note ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Supprimer</button>
                    </form>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- Modal créer --}}
<div class="modal fade" id="addNoteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-sticky-fill me-2 text-warning"></i>Nouvelle note</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('notes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Titre de la note…" autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contenu</label>
                        <textarea name="content" class="form-control" rows="5" placeholder="Écrivez ici…"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Couleur</label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($colors as $i => $c)
                            <label class="d-flex align-items-center justify-content-center rounded"
                                   style="width:32px;height:32px;background:{{ $c }};border:2px solid transparent;cursor:pointer">
                                <input type="radio" name="color" value="{{ $c }}" class="d-none" {{ $i === 0 ? 'checked' : '' }}>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="newNotePin">
                        <label class="form-check-label" for="newNotePin">Épingler cette note</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
