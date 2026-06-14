@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Nouvel encaissement</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Bail</label>
                <select class="form-select" name="lease_id" required>
                    <option value="">Choisir...</option>
                    @foreach($leases as $lease)
                        <option value="{{ $lease->id }}" @selected((string) old('lease_id') === (string) $lease->id)>
                            #{{ $lease->id }} — {{ $lease->property->name }} — {{ $lease->tenant->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Échéance (optionnel)</label>
                <select class="form-select" name="rent_due_id">
                    <option value="">Aucune</option>
                    @foreach($dues as $due)
                        <option value="{{ $due->id }}" @selected((string) old('rent_due_id') === (string) $due->id)>
                            {{ $due->label }} — {{ $due->lease->property->name }} — reste {{ number_format($due->balance, 2, ',', ' ') }} €
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Montant</label>
                <input class="form-control" type="number" step="0.01" name="amount" value="{{ old('amount') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Date / heure</label>
                <input class="form-control" type="datetime-local" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Méthode</label>
                <input class="form-control" name="method" value="{{ old('method') }}" placeholder="Virement, espèces...">
            </div>

            <div class="col-md-6">
                <label class="form-label">Référence</label>
                <input class="form-control" name="reference" value="{{ old('reference') }}">
            </div>

            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="4">{{ old('notes') }}</textarea>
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
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Retour</a>
            </div>
        </div>
    </form>
</div>
@endsection