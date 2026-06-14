@extends('layouts.app')
@section('title', 'Nouveau client')

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" class="text-decoration-none">Clients</a></li>
            <li class="breadcrumb-item active">Nouveau</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mf-card">
            <div class="mf-card-header">
                <h5 class="fw-bold mb-0">Nouveau client</h5>
            </div>
            <div class="mf-card-body">
                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nom de l'entreprise <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                                   value="{{ old('company_name') }}" placeholder="SARL Dupont" required>
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Secteur d'activité</label>
                            <input type="text" name="activity_type" class="form-control" value="{{ old('activity_type') }}" placeholder="ex : Hôtel, Restaurant...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom du contact</label>
                            <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name') }}" placeholder="Jean Dupont">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="06 xx xx xx xx">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="contact@client.fr">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="15 rue de la Paix">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ville</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Paris">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Code postal</label>
                            <input type="text" name="zip" class="form-control" value="{{ old('zip') }}" placeholder="75000">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Informations complémentaires...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Créer le client
                        </button>
                        <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
