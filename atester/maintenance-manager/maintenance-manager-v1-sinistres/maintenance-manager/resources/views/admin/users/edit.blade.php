@extends('layouts.app')

@section('content')
<div class="mb-3">
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.users.index') }}">&larr; Retour</a>
</div>

<h1 class="h4 mb-4">Modifier — {{ $user->name }}</h1>

<div class="card p-4" style="max-width:560px">
  <form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Nom <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
             value="{{ old('name', $user->name) }}" required>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Email <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
             value="{{ old('email', $user->email) }}" required>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Téléphone</label>
      <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
             value="{{ old('phone', $user->phone) }}">
      @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Rôle <span class="text-danger">*</span></label>
      <select name="role" class="form-select @error('role') is-invalid @enderror" required>
        @foreach($roles as $val => $label)
          <option value="{{ $val }}" @selected(old('role', $user->role) === $val)>{{ $label }}</option>
        @endforeach
      </select>
      @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Nouveau mot de passe <span class="text-muted">(laisser vide pour ne pas changer)</span></label>
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
      <label class="form-label">Confirmer le mot de passe</label>
      <input type="password" name="password_confirmation" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
  </form>
</div>
@endsection
