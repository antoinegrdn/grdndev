@csrf

<div class="row g-3">
    <div class="col-md-3">
        <label class="form-label">Bien</label>
        <select class="form-select" name="property_id">
            <option value="">Aucun</option>
            @foreach($properties as $property)
                <option value="{{ $property->id }}" @selected((string) old('property_id', $document->property_id ?? '') === (string) $property->id)>
                    {{ $property->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Locataire</label>
        <select class="form-select" name="tenant_id">
            <option value="">Aucun</option>
            @foreach($tenants as $tenant)
                <option value="{{ $tenant->id }}" @selected((string) old('tenant_id', $document->tenant_id ?? '') === (string) $tenant->id)>
                    {{ $tenant->full_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Bail</label>
        <select class="form-select" name="lease_id">
            <option value="">Aucun</option>
            @foreach($leases as $lease)
                <option value="{{ $lease->id }}" @selected((string) old('lease_id', $document->lease_id ?? '') === (string) $lease->id)>
                    #{{ $lease->id }} — {{ $lease->property->name }} — {{ $lease->tenant->full_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Échéance</label>
        <select class="form-select" name="rent_due_id">
            <option value="">Aucune</option>
            @foreach($rentDues as $due)
                <option value="{{ $due->id }}" @selected((string) old('rent_due_id', $document->rent_due_id ?? '') === (string) $due->id)>
                    {{ $due->label }} — {{ $due->lease->property->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Type</label>
        @php $type = old('type', $document->type ?? 'autre'); @endphp
        <select class="form-select" name="type" required>
            @foreach(['bail','etat_des_lieux','assurance','dpe','quittance','facture_travaux','autre'] as $t)
                <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-8">
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="{{ old('name', $document->name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Fichier</label>
        <input class="form-control" type="file" name="document_file">
        @if(!empty($document?->file_path))
            <div class="form-text">Fichier actuel : {{ $document->file_path }}</div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label">Chemin manuel</label>
        <input class="form-control" name="file_path" value="{{ old('file_path', $document->file_path ?? '') }}">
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
        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>
</div>