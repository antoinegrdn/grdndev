@extends('layouts.guest')
@section('title', 'Configurer votre espace')
@section('content')
<div style="max-width:540px;width:100%;">
    <div class="text-center mb-4">
        <div class="mf-logo-icon mx-auto mb-3" style="width:52px;height:52px;font-size:1.4rem;">
            <i class="bi bi-tools"></i>
        </div>
        <h2 class="fw-bold mb-1">Bienvenue sur MAINTFLOW !</h2>
        <p class="text-muted">Prenons 2 minutes pour configurer votre espace.</p>
    </div>

    <div class="mf-auth-card">
        <form action="{{ route('onboarding.complete') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="form-label fw-semibold">Quel est votre secteur d'activité ? <span class="text-danger">*</span></label>
                <div class="row g-2">
                    @foreach([
                        ['pisciniste', 'bi-water', 'Pisciniste'],
                        ['maintenance', 'bi-tools', 'Maintenance'],
                        ['climatisation', 'bi-wind', 'Climatisation / CVC'],
                        ['nettoyage', 'bi-stars', 'Nettoyage'],
                        ['electricite', 'bi-lightning', 'Électricité'],
                        ['plomberie', 'bi-droplet', 'Plomberie'],
                        ['syndic', 'bi-building', 'Syndic / Copropriété'],
                        ['autre', 'bi-gear', 'Autre'],
                    ] as [$val, $icon, $label])
                    <div class="col-6">
                        <label class="mf-activity-option w-100">
                            <input type="radio" name="activity_type" value="{{ $val }}" class="d-none" required
                                   {{ old('activity_type') === $val ? 'checked' : '' }}>
                            <div class="border rounded-3 p-3 text-center cursor-pointer activity-card">
                                <i class="bi {{ $icon }} fs-4 d-block mb-1"></i>
                                <span class="small fw-medium">{{ $label }}</span>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
                @error('activity_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Téléphone de l'entreprise</label>
                <input type="tel" name="company_phone" class="form-control" placeholder="06 xx xx xx xx" value="{{ old('company_phone') }}">
            </div>

            <div class="row g-3 mb-4">
                <div class="col-8">
                    <label class="form-label">Ville</label>
                    <input type="text" name="company_city" class="form-control" placeholder="Paris" value="{{ old('company_city') }}">
                </div>
                <div class="col-4">
                    <label class="form-label">Code postal</label>
                    <input type="text" name="company_address" class="form-control" placeholder="75000" value="{{ old('company_address') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-rocket-takeoff me-2"></i>Accéder à mon tableau de bord
            </button>
        </form>
    </div>
</div>

<style>
.activity-card { transition: all .15s; border-color: #e5e7eb !important; }
.activity-card:hover { border-color: #4f46e5 !important; background: #f5f4ff; }
input[type=radio]:checked + .activity-card { border-color: #4f46e5 !important; background: #ede9fe; color: #4f46e5; }
</style>
@endsection
