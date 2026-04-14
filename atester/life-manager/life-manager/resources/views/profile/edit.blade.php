@extends('layouts.app')
@section('title', 'Mon profil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-person-circle me-2"></i>Mon profil</h4>
        <p class="text-muted mb-0">Gérez vos informations personnelles</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row g-4 justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                {{-- Avatar preview --}}
                <div class="text-center mb-4">
                    <div id="avatarPreview"
                         class="rounded-circle text-white d-inline-flex align-items-center justify-content-center fw-bold fs-2 mb-2"
                         style="width:80px;height:80px;background:{{ $user->avatar_color ?? '#4f46e5' }}">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="text-muted small">Aperçu de votre avatar</div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">

                        {{-- Nom --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Email --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Couleur avatar --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Couleur de l'avatar</label>
                            <input type="color" name="avatar_color" class="form-control form-control-color w-100"
                                   value="{{ old('avatar_color', $user->avatar_color ?? '#4f46e5') }}"
                                   id="colorPicker">
                        </div>

                        {{-- Fuseau horaire --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fuseau horaire</label>
                            <select name="timezone" class="form-select">
                                @foreach(['Europe/Paris' => 'Paris (UTC+1/+2)', 'Europe/London' => 'Londres (UTC/+1)', 'America/New_York' => 'New York (UTC-5/-4)', 'America/Montreal' => 'Montréal (UTC-5/-4)', 'America/Los_Angeles' => 'Los Angeles (UTC-8/-7)', 'Africa/Casablanca' => 'Casablanca (UTC+1)', 'Indian/Reunion' => 'La Réunion (UTC+4)', 'America/Guadeloupe' => 'Guadeloupe (UTC-4)', 'Pacific/Tahiti' => 'Tahiti (UTC-10)'] as $tz => $label)
                                <option value="{{ $tz }}" @selected(old('timezone', $user->timezone ?? 'Europe/Paris') === $tz)>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nouveau mot de passe --}}
                        <div class="col-12">
                            <div class="border rounded-3 p-3 bg-light">
                                <div class="fw-semibold small text-muted text-uppercase mb-3" style="letter-spacing:.5px">
                                    <i class="bi bi-lock me-1"></i>Changer le mot de passe
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small">Nouveau mot de passe</label>
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                               placeholder="Laisser vide pour ne pas changer" autocomplete="new-password">
                                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small">Confirmer le mot de passe</label>
                                        <input type="password" name="password_confirmation" class="form-control"
                                               placeholder="Confirmer le nouveau mot de passe" autocomplete="new-password">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-2 justify-content-end">
                            <a href="{{ route('dashboard') }}" class="btn btn-light">Annuler</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Enregistrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info foyer --}}
        @php $household = auth()->user()->currentHousehold(); @endphp
        @if($household)
        <div class="card mt-4">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-house me-2"></i>Mon foyer : {{ $household->name }}</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="text-muted small">Code d'invitation :</span>
                    <code class="bg-light px-2 py-1 rounded fw-bold">{{ $household->invite_code }}</code>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach($household->members as $member)
                    <div class="d-flex align-items-center gap-2 bg-light rounded-pill px-3 py-1">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                             style="width:28px;height:28px;flex-shrink:0;background:{{ $member->pivot->color }};font-size:.8rem">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <span class="small">{{ $member->name }}</span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:.7rem">
                            {{ ['parent'=>'Parent','child'=>'Enfant','guest'=>'Invité'][$member->pivot->role] ?? ucfirst($member->pivot->role) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('colorPicker')?.addEventListener('input', function() {
    const preview = document.getElementById('avatarPreview');
    preview.style.background = this.value;
});
</script>
@endpush
