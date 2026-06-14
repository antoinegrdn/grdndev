@extends('layouts.app')

@section('title', 'Modifier client')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Modifier client</h1>
  <a class="btn btn-outline-secondary" href="{{ route('clients.index') }}">Retour</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('clients.update', $client) }}">
      @csrf
      @method('PUT')

      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Type</label>
          <select name="type" class="form-select" required>
            <option value="company" {{ old('type',$client->type)==='company' ? 'selected' : '' }}>Entreprise</option>
            <option value="person"  {{ old('type',$client->type)==='person' ? 'selected' : '' }}>Particulier</option>
          </select>
        </div>

        <div class="col-md-9">
          <label class="form-label">Nom</label>
          <div class="row g-2">
            <div class="col-md-6">
              <input class="form-control" name="company_name" value="{{ old('company_name',$client->company_name) }}">
            </div>
            <div class="col-md-6">
              <input class="form-control" name="full_name" value="{{ old('full_name',$client->full_name) }}">
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" value="{{ old('email',$client->email) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">Téléphone</label>
          <input class="form-control" name="phone" value="{{ old('phone',$client->phone) }}">
        </div>

        <div class="col-12">
          <label class="form-label">Adresse</label>
          <input class="form-control" name="address_line1" value="{{ old('address_line1',$client->address_line1) }}">
        </div>
        <div class="col-12">
          <input class="form-control" name="address_line2" value="{{ old('address_line2',$client->address_line2) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Code postal</label>
          <input class="form-control" name="postal_code" value="{{ old('postal_code',$client->postal_code) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">Ville</label>
          <input class="form-control" name="city" value="{{ old('city',$client->city) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Pays</label>
          <input class="form-control" name="country" value="{{ old('country',$client->country ?? 'FR') }}">
        </div>

        <div class="col-12">
          <label class="form-label">Notes</label>
          <textarea class="form-control" name="notes" rows="3">{{ old('notes',$client->notes) }}</textarea>
        </div>
      </div>

      <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-primary" type="submit">Mettre à jour</button>
      </div>
    </form>
  </div>
</div>
@endsection
