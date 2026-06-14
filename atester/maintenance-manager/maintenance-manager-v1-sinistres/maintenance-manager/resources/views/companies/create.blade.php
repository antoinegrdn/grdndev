@extends('layouts.app')

@section('content')
<div class="mb-3">
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('companies.index') }}">&larr; Retour</a>
</div>

<h1 class="h4 mb-4">Nouvelle entreprise</h1>

<div class="card p-4" style="max-width:640px">
  <form method="POST" action="{{ route('companies.store') }}">
    @csrf

    <div class="mb-3">
      <label class="form-label">Nom <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
             value="{{ old('name') }}" required>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Nom du contact</label>
      <input type="text" name="contact_name" class="form-control @error('contact_name') is-invalid @enderror"
             value="{{ old('contact_name') }}">
      @error('contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label">Téléphone</label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone') }}">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Adresse</label>
      <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
             value="{{ old('address') }}">
      @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">SIRET</label>
      <input type="text" name="siret" class="form-control @error('siret') is-invalid @enderror"
             value="{{ old('siret') }}" maxlength="20">
      @error('siret')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
      <label class="form-label">Notes</label>
      <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes') }}</textarea>
      @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary">Créer l'entreprise</button>
  </form>
</div>
@endsection
