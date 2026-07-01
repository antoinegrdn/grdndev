@extends('layouts.app')
@section('title', 'Changer le mot de passe')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
    <div>
        <h4 class="fw-bold mb-0">Changer le mot de passe</h4>
        <p class="text-muted mb-0 small">Modifiez votre mot de passe de connexion</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('password.change.update') }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mot de passe actuel <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nouveau mot de passe <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               required minlength="8" placeholder="8 caractères minimum">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirmer le nouveau mot de passe <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-lock me-2"></i>Modifier le mot de passe
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3"><i class="bi bi-person me-2"></i>Mon compte</h6>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                         style="width:48px;height:48px;font-size:1.1rem">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="text-muted small">{{ auth()->user()->email }}</div>
                        @if(auth()->user()->hasVerifiedEmail())
                            <span class="badge bg-success bg-opacity-10 text-success mt-1" style="font-size:.7rem">
                                <i class="bi bi-check-circle me-1"></i>Email vérifié
                            </span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning mt-1" style="font-size:.7rem">
                                <i class="bi bi-exclamation-circle me-1"></i>Email non vérifié
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
