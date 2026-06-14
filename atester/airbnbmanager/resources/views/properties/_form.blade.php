@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nom</label><input class="form-control" name="name" value="{{ old('name', $property->name) }}" required></div>
    <div class="col-md-6"><label class="form-label">Adresse</label><input class="form-control" name="address" value="{{ old('address', $property->address) }}" required></div>
    <div class="col-md-4"><label class="form-label">Ville</label><input class="form-control" name="city" value="{{ old('city', $property->city) }}" required></div>
    <div class="col-md-4"><label class="form-label">Code postal</label><input class="form-control" name="postal_code" value="{{ old('postal_code', $property->postal_code) }}" required></div>
    <div class="col-md-4"><label class="form-label">Pays</label><input class="form-control" name="country" value="{{ old('country', $property->country ?? 'France') }}" required></div>
    <div class="col-md-3"><label class="form-label">Pieces</label><input class="form-control" name="rooms" type="number" min="1" value="{{ old('rooms', $property->rooms ?? 1) }}" required></div>
    <div class="col-md-3"><label class="form-label">Capacite</label><input class="form-control" name="capacity" type="number" min="1" value="{{ old('capacity', $property->capacity ?? 1) }}" required></div>
    <div class="col-md-3"><label class="form-label">Check-in</label><input class="form-control" name="checkin_time" type="time" value="{{ old('checkin_time', substr($property->checkin_time ?? '15:00', 0, 5)) }}" required></div>
    <div class="col-md-3"><label class="form-label">Check-out</label><input class="form-control" name="checkout_time" type="time" value="{{ old('checkout_time', substr($property->checkout_time ?? '11:00', 0, 5)) }}" required></div>
    <div class="col-md-3"><label class="form-label">Prix nuit</label><input class="form-control" name="nightly_price" type="text" inputmode="decimal" value="{{ old('nightly_price', $property->nightly_price ?? 0) }}"></div>
    <div class="col-md-3"><label class="form-label">Frais Airbnb %</label><input class="form-control" name="platform_fee_percent" type="text" inputmode="decimal" value="{{ old('platform_fee_percent', $property->platform_fee_percent ?? 0) }}"></div>
    <div class="col-md-3"><label class="form-label">Cout menage</label><input class="form-control" name="cleaning_cost" type="text" inputmode="decimal" value="{{ old('cleaning_cost', $property->cleaning_cost ?? 0) }}"></div>
    <div class="col-md-3"><label class="form-label">Cout produits</label><input class="form-control" name="supplies_cost" type="text" inputmode="decimal" value="{{ old('supplies_cost', $property->supplies_cost ?? 0) }}"></div>
    <div class="col-md-6"><label class="form-label">Wifi</label><textarea class="form-control" name="wifi_info" rows="4">{{ old('wifi_info', $property->wifi_info) }}</textarea></div>
    <div class="col-md-6"><label class="form-label">Instructions acces</label><textarea class="form-control" name="access_instructions" rows="4">{{ old('access_instructions', $property->access_instructions) }}</textarea></div>
</div>
<div class="mt-4"><button class="btn btn-primary">Enregistrer</button><a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">Retour</a></div>
