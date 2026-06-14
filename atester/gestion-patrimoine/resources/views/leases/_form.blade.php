@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="{{ old('name', $property->name ?? '') }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Type</label>
        @php $type = old('type', $property->type ?? 'apartment'); @endphp
        <select class="form-select" name="type" required>
            <option value="apartment" @selected($type === 'apartment')>Appartement</option>
            <option value="house" @selected($type === 'house')>Maison</option>
            <option value="garage" @selected($type === 'garage')>Garage</option>
            <option value="parking" @selected($type === 'parking')>Parking</option>
            <option value="other" @selected($type === 'other')>Autre</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Actif</label>
        @php $active = old('is_active', $property->is_active ?? true); @endphp
        <select class="form-select" name="is_active">
            <option value="1" @selected((string)$active === '1' || $active === true)>Oui</option>
            <option value="0" @selected((string)$active === '0' || $active === false)>Non</option>
        </select>
    </div>

    <div class="col-md-8">
        <label class="form-label">Adresse</label>
        <input class="form-control" name="address_line1" value="{{ old('address_line1', $property->address_line1 ?? '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Complément d'adresse</label>
        <input class="form-control" name="address_line2" value="{{ old('address_line2', $property->address_line2 ?? '') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Code postal</label>
        <input class="form-control" name="postal_code" value="{{ old('postal_code', $property->postal_code ?? '') }}">
    </div>

    <div class="col-md-5">
        <label class="form-label">Ville</label>
        <input class="form-control" name="city" value="{{ old('city', $property->city ?? '') }}">
    </div>

    <div class="col-md-2">
        <label class="form-label">Pays</label>
        <input class="form-control" name="country" value="{{ old('country', $property->country ?? 'FR') }}">
    </div>

    <div class="col-md-2">
        <label class="form-label">Surface m²</label>
        <input class="form-control" type="number" step="0.01" name="surface_m2" value="{{ old('surface_m2', $property->surface_m2 ?? '') }}">
    </div>

    <div class="col-md-2">
        <label class="form-label">Pièces</label>
        <input class="form-control" type="number" name="rooms" value="{{ old('rooms', $property->rooms ?? '') }}">
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="furnished" value="1" @checked(old('furnished', $property->furnished ?? false))>
            <label class="form-check-label">Meublé</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea class="form-control" name="notes" rows="4">{{ old('notes', $property->notes ?? '') }}</textarea>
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
        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>
</div>