@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="mf-auth-card">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Bon retour !</h2>
        <p class="text-muted small">Connectez-vous à votre espace MAINTFLOW.</p>
    </div>

    @if(session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form action="{{ route('login') }}" method="POST" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="vous@entreprise.fr" autofocus required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label d-flex justify-content-between">
                Mot de passe
                <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none">Oublié ?</a>
            </label>
            <div class="input-group">
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password',this)">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small" for="remember">Se souvenir de moi</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
        </button>
    </form>

    <hr class="my-4">
    <p class="text-center small text-muted mb-0">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Essai gratuit 14 jours</a>
    </p>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.innerHTML = `<i class="bi bi-eye${isText ? '' : '-slash'}"></i>`;
}
</script>
@endpush
