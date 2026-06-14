@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Prénom</label>
        <input class="form-control" name="first_name" value="{{ old('first_name', $tenant->first_name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input class="form-control" name="last_name" value="{{ old('last_name', $tenant->last_name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="{{ old('email', $tenant->email ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Téléphone</label>
        <input class="form-control" name="phone" value="{{ old('phone', $tenant->phone ?? '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Date de naissance</label>
        <input type="date" class="form-control" name="birthdate" value="{{ old('birthdate', isset($tenant) && $tenant->birthdate ? $tenant->birthdate->format('Y-m-d') : '') }}">
    </div>

    <div class="col-12">
        <label class="form-label">Adresse actuelle</label>
        <textarea class="form-control" name="current_address" rows="3">{{ old('current_address', $tenant->current_address ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea class="form-control" name="notes" rows="4">{{ old('notes', $tenant->notes ?? '') }}</textarea>
    </div>

    @if($errors->any())
        <div class="col-12">
            <div class="alert alert-danger mb-0">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>
</div>