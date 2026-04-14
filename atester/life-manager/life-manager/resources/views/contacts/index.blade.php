@extends('layouts.app')
@section('title', "Contacts d'urgence")

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-person-lines-fill me-2 text-danger"></i>Contacts d'urgence</h4>
        <p class="text-muted mb-0">{{ $contacts->count() }} contact(s) enregistré(s)</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addContactModal">
        <i class="bi bi-person-plus me-1"></i>Ajouter
    </button>
</div>

@php
    $emergency = $contacts->where('is_emergency', true);
    $regular   = $contacts->where('is_emergency', false);
@endphp

{{-- Contacts d'urgence --}}
@if($emergency->count() > 0)
<h6 class="fw-semibold text-uppercase mb-3 text-danger" style="font-size:.72rem;letter-spacing:1px">
    <i class="bi bi-exclamation-circle-fill me-2"></i>Urgence
</h6>
<div class="row g-3 mb-4">
    @foreach($emergency as $contact)
    @include('contacts._card', ['contact' => $contact])
    @endforeach
</div>
@endif

{{-- Autres contacts --}}
@if($regular->count() > 0)
<h6 class="fw-semibold text-uppercase mb-3 text-muted" style="font-size:.72rem;letter-spacing:1px">
    <i class="bi bi-person me-2"></i>Autres contacts
</h6>
<div class="row g-3">
    @foreach($regular as $contact)
    @include('contacts._card', ['contact' => $contact])
    @endforeach
</div>
@endif

@if($contacts->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-person-slash display-4 d-block mb-3"></i>
        <p class="mb-2">Aucun contact enregistré</p>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addContactModal">
            Ajouter un contact
        </button>
    </div>
</div>
@endif

{{-- Modals édition --}}
@foreach($contacts as $contact)
<div class="modal fade" id="editContact{{ $contact->id }}Modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier – {{ $contact->name }}</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('contacts.update', $contact) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ $contact->name }}" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ $contact->phone }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Relation</label>
                            <input type="text" name="relationship" class="form-control" value="{{ $contact->relationship }}" placeholder="Médecin, Voisin…">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $contact->email }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="address" class="form-control" value="{{ $contact->address }}">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_emergency" value="1"
                               id="editEmg{{ $contact->id }}" {{ $contact->is_emergency ? 'checked' : '' }}>
                        <label class="form-check-label" for="editEmg{{ $contact->id }}">Contact d'urgence prioritaire</label>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ $contact->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="me-auto" onsubmit="return confirm('Supprimer ce contact ?')">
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

{{-- Modal ajouter --}}
<div class="modal fade" id="addContactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Nouveau contact</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('contacts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Ex: Dr. Martin, Voisine Mme Dupont…">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required placeholder="06 12 34 56 78">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Relation</label>
                            <input type="text" name="relationship" class="form-control" placeholder="Médecin, Parent, Voisin…">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_emergency" value="1" id="newEmg">
                        <label class="form-check-label" for="newEmg">Contact d'urgence prioritaire</label>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
