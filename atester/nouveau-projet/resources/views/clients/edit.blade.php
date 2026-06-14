@extends('layouts.app')
@section('title', 'Modifier ' . $client->company_name)

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" class="text-decoration-none">Clients</a></li>
            <li class="breadcrumb-item"><a href="{{ route('clients.show', $client) }}" class="text-decoration-none">{{ $client->company_name }}</a></li>
            <li class="breadcrumb-item active">Modifier</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mf-card">
            <div class="mf-card-header">
                <h5 class="fw-bold mb-0">Modifier le client</h5>
                <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Archiver ce client ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-archive me-1"></i>Archiver</button>
                </form>
            </div>
            <div class="mf-card-body">
                <form action="{{ route('clients.update', $client) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nom de l'entreprise <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                                   value="{{ old('company_name', $client->company_name) }}" required>
                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Secteur</label>
                            <input type="text" name="activity_type" class="form-control" value="{{ old('activity_type', $client->activity_type) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom du contact</label>
                            <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name', $client->contact_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone', $client->phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $client->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ville</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $client->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Code postal</label>
                            <input type="text" name="zip" class="form-control" value="{{ old('zip', $client->zip) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $client->notes) }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                                       {{ old('is_active', $client->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Client actif</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i>Enregistrer
                        </button>
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
