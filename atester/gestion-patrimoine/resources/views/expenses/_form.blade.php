@csrf

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Bien</label>
        <select class="form-select" name="property_id">
            <option value="">Aucun</option>
            @foreach($properties as $property)
                <option value="{{ $property->id }}" @selected((string) old('property_id', $expense->property_id ?? '') === (string) $property->id)>
                    {{ $property->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Bail</label>
        <select class="form-select" name="lease_id">
            <option value="">Aucun</option>
            @foreach($leases as $lease)
                <option value="{{ $lease->id }}" @selected((string) old('lease_id', $expense->lease_id ?? '') === (string) $lease->id)>
                    #{{ $lease->id }} — {{ $lease->property->name }} — {{ $lease->tenant->full_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Catégorie</label>
        @php $cat = old('category', $expense->category ?? 'autre'); @endphp
        <select class="form-select" name="category" required>
            @foreach(['assurance','taxe','copro','travaux','entretien','credit','gestion','autre'] as $c)
                <option value="{{ $c }}" @selected($cat === $c)>{{ $c }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-5">
        <label class="form-label">Libellé</label>
        <input class="form-control" name="label" value="{{ old('label', $expense->label ?? '') }}" required>
    </div>

    <div class="col-md-3">
        <label class="form-label">Montant</label>
        <input class="form-control" type="number" step="0.01" name="amount" value="{{ old('amount', $expense->amount ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Date</label>
        <input class="form-control" type="date" name="expense_date" value="{{ old('expense_date', isset($expense) && $expense->expense_date ? $expense->expense_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_recurring" value="1" @checked(old('is_recurring', $expense->is_recurring ?? false))>
            <label class="form-check-label">Récurrent</label>
        </div>
    </div>

    <div class="col-md-3">
        <label class="form-label">Règle</label>
        <input class="form-control" name="recurrence_rule" value="{{ old('recurrence_rule', $expense->recurrence_rule ?? '') }}" placeholder="monthly, yearly...">
    </div>

    <div class="col-md-6">
        <label class="form-label">Fournisseur</label>
        <input class="form-control" name="vendor" value="{{ old('vendor', $expense->vendor ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Pièce jointe</label>
        <input class="form-control" type="file" name="document_file">
        @if(!empty($expense?->document_path))
            <div class="form-text">Fichier actuel : {{ $expense->document_path }}</div>
        @endif
    </div>

    <div class="col-12">
        <label class="form-label">Chemin manuel (optionnel)</label>
        <input class="form-control" name="document_path" value="{{ old('document_path', $expense->document_path ?? '') }}">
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
        <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">Retour</a>
    </div>
</div>