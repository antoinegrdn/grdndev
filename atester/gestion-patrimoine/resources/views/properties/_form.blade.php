@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Bien</label>
        <select class="form-select" name="property_id" required>
            <option value="">Choisir...</option>
            @foreach($properties as $property)
                <option value="{{ $property->id }}" @selected((string) old('property_id', $lease->property_id ?? '') === (string) $property->id)>
                    {{ $property->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Locataire</label>
        <select class="form-select" name="tenant_id" required>
            <option value="">Choisir...</option>
            @foreach($tenants as $tenant)
                <option value="{{ $tenant->id }}" @selected((string) old('tenant_id', $lease->tenant_id ?? '') === (string) $tenant->id)>
                    {{ $tenant->full_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Statut</label>
        @php $status = old('status', $lease->status ?? 'draft'); @endphp
        <select class="form-select" name="status" required>
            <option value="draft" @selected($status === 'draft')>Brouillon</option>
            <option value="active" @selected($status === 'active')>Actif</option>
            <option value="ended" @selected($status === 'ended')>Terminé</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Type de bail</label>
        @php $leaseType = old('lease_type', $lease->lease_type ?? 'vide'); @endphp
        <select class="form-select" name="lease_type" required>
            <option value="vide" @selected($leaseType === 'vide')>Vide</option>
            <option value="meuble" @selected($leaseType === 'meuble')>Meublé</option>
            <option value="saisonniere" @selected($leaseType === 'saisonniere')>Saisonnière</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Jour de paiement</label>
        <input class="form-control" type="number" min="1" max="28" name="payment_day" value="{{ old('payment_day', $lease->payment_day ?? 5) }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Date de début</label>
        <input class="form-control" type="date" name="start_date" value="{{ old('start_date', isset($lease) && $lease->start_date ? $lease->start_date->format('Y-m-d') : '') }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Date de fin</label>
        <input class="form-control" type="date" name="end_date" value="{{ old('end_date', isset($lease) && $lease->end_date ? $lease->end_date->format('Y-m-d') : '') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Loyer HC</label>
        <input class="form-control" type="number" step="0.01" name="rent_amount" value="{{ old('rent_amount', $lease->rent_amount ?? '') }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Charges</label>
        <input class="form-control" type="number" step="0.01" name="charges_amount" value="{{ old('charges_amount', $lease->charges_amount ?? 0) }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Dépôt de garantie</label>
        <input class="form-control" type="number" step="0.01" name="deposit_amount" value="{{ old('deposit_amount', $lease->deposit_amount ?? 0) }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Mode de paiement</label>
        <input class="form-control" name="payment_method" value="{{ old('payment_method', $lease->payment_method ?? '') }}" placeholder="Virement, espèces...">
    </div>

    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea class="form-control" name="notes" rows="4">{{ old('notes', $lease->notes ?? '') }}</textarea>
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
        <a href="{{ route('leases.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>
</div>