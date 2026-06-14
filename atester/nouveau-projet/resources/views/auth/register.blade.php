@extends('layouts.guest')

@section('title', 'Créer votre espace')

@section('content')
<div class="mf-auth-card">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Créer votre espace</h2>
        <p class="text-muted small">14 jours gratuits — Aucune carte bancaire requise.</p>
    </div>

    <form action="{{ route('register') }}" method="POST" novalidate>
        @csrf
        <div class="mb-3">
            <label for="company_name" class="form-label">Nom de votre entreprise <span class="text-danger">*</span></label>
            <input type="text" id="company_name" name="company_name"
                   class="form-control @error('company_name') is-invalid @enderror"
                   value="{{ old('company_name') }}" placeholder="ex : Tech Services SARL" autofocus required>
            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Votre nom <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="Jean Dupont" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email professionnel <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="vous@entreprise.fr" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
            <div class="input-group">
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="8 caractères minimum" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password',this)">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" placeholder="Répétez le mot de passe" required>
        </div>

        <div class="mb-4">
            <div class="form-check">
                <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror"
                       id="terms" name="terms" value="1" required>
                <label class="form-check-label small" for="terms">
                    J'accepte les <a href="#" class="text-primary">conditions d'utilisation</a>
                    et la <a href="#" class="text-primary">politique de confidentialité</a>
                </label>
                @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-rocket-takeoff me-1"></i> Créer mon espace gratuitement
        </button>
    </form>

    <p class="text-center small text-muted mt-3 mb-0">
        Déjà un compte ?
        <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Se connecter</a>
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
