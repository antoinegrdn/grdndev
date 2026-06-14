@extends('layouts.app')

@section('content')
<div class="mb-3">
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('companies.show', $company) }}">&larr; Retour</a>
</div>

<h1 class="h4 mb-4">Modifier — {{ $company->name }}</h1>

<div class="card p-4" style="max-width:640px">
  <form method="POST" action="{{ route('companies.update', $company) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Nom <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
             value="{{ old('name', $company->name) }}" required>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Nom du contact</label>
      <input type="text" name="contact_name" class="form-control @error('contact_name') is-invalid @enderror"
             value="{{ old('contact_name', $company->contact_name) }}">
      @error('contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label">Téléphone</label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $company->phone) }}">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $company->email) }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Adresse</label>
      <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
             value="{{ old('address', $company->address) }}">
      @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">SIRET</label>
      <input type="text" name="siret" class="form-control @error('siret') is-invalid @enderror"
             value="{{ old('siret', $company->siret) }}" maxlength="20">
      @error('siret')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
      <label class="form-label">Notes</label>
      <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $company->notes) }}</textarea>
      @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
  </form>
</div>
@endsection
