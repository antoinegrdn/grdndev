@extends('layouts.app')
@section('title', 'Paramètres')

@section('page-title')
    <i class="bi bi-gear me-2 text-primary"></i>Paramètres
@endsection

@section('content')
<div class="row g-3">
    {{-- Profile --}}
    <div class="col-lg-6">
        <div class="mf-card mb-3">
            <div class="mf-card-header"><h6 class="fw-bold mb-0"><i class="bi bi-person me-2"></i>Mon profil</h6></div>
            <div class="mf-card-body">
                <form action="{{ route('settings.profile') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="mf-user-avatar" style="width:60px;height:60px;font-size:1.2rem;background:{{ $user->color }};">
                            @if($user->avatar)
                                <img src="{{ asset('storage/'.$user->avatar) }}" alt="">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <label class="btn btn-sm btn-outline-secondary mb-0">
                                <i class="bi bi-camera me-1"></i>Photo
                                <input type="file" name="avatar" accept="image/*" class="d-none">
                            </label>
                            <div class="x-small text-muted mt-1">JPG, PNG — max 2 Mo</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Couleur calendrier</label>
                            <input type="color" name="color" class="form-control form-control-color w-100" value="{{ old('color', $user->color) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3">
                        <i class="bi bi-check-lg me-1"></i>Enregistrer
                    </button>
                </form>
            </div>
        </div>

        <div class="mf-card">
            <div class="mf-card-header"><h6 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2"></i>Mot de passe</h6></div>
            <div class="mf-card-body">
                <form action="{{ route('settings.password') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm">Changer le mot de passe</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        {{-- Organization --}}
        @can('owner-or-admin')
        <div class="mf-card mb-3">
            <div class="mf-card-header"><h6 class="fw-bold mb-0"><i class="bi bi-building me-2"></i>Organisation</h6></div>
            <div class="mf-card-body">
                <form action="{{ route('settings.organization') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nom de l'entreprise <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $org->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $org->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone', $org->phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $org->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ville</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $org->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SIRET</label>
                            <input type="text" name="siret" class="form-control" value="{{ old('siret', $org->siret) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Logo</label>
                            <input type="file" name="logo" accept="image/*" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm mt-3"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                </form>
            </div>
        </div>
        @endcan

        {{-- Plan / Abonnement --}}
        <div class="mf-card mb-3">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-credit-card me-2"></i>Abonnement</h6>
                <span class="badge bg-primary">{{ ucfirst($org->plan) }}</span>
            </div>
            <div class="mf-card-body">
                <div class="row g-2">
                    @foreach($plans as $key => $plan)
                        <div class="col-12">
                            <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between {{ $org->plan === $key ? 'border-primary bg-primary-subtle' : '' }}">
                                <div>
                                    <div class="fw-bold">{{ $plan['name'] }}</div>
                                    <div class="small text-muted">
                                        {{ $plan['features']['clients'] === -1 ? 'Clients illimités' : $plan['features']['clients'].' clients' }}
                                        · {{ $plan['features']['technicians'] === -1 ? 'Techniciens illimités' : $plan['features']['technicians'].' tech.' }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">{{ $plan['price_monthly'] }}€/mois</div>
                                    @if($org->plan === $key)
                                        <span class="badge bg-primary x-small">Actif</span>
                                    @else
                                        <a href="{{ route('pricing') }}" class="btn btn-sm btn-outline-primary mt-1">Passer à {{ $plan['name'] }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($org->isOnTrial())
                    <div class="alert alert-warning mt-3 small mb-0">
                        <i class="bi bi-clock me-1"></i>
                        Votre essai gratuit se termine le <strong>{{ $org->trial_ends_at->format('d/m/Y') }}</strong>.
                    </div>
                @endif
            </div>
        </div>

        {{-- Team --}}
        @can('owner-or-admin')
        <div class="mf-card">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Équipe ({{ $technicians->count() }})</h6>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#addMember">
                    <i class="bi bi-plus me-1"></i>Ajouter
                </button>
            </div>
            <div class="collapse" id="addMember">
                <div class="p-3 border-bottom bg-light">
                    <form action="{{ route('settings.technicians.store') }}" method="POST">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-6"><input type="text" name="name" class="form-control form-control-sm" placeholder="Nom" required></div>
                            <div class="col-md-6"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required></div>
                            <div class="col-md-4">
                                <select name="role" class="form-select form-select-sm">
                                    <option value="technician">Technicien</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="col-md-8"><input type="password" name="password" class="form-control form-control-sm" placeholder="Mot de passe" required></div>
                            <div class="col-12"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check-lg me-1"></i>Ajouter</button></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="mf-card-body p-0">
                @foreach($technicians as $member)
                    <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width:36px;height:36px;background:{{ $member->color }};font-size:.85rem;flex-shrink:0;">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $member->name }}</div>
                            <div class="x-small text-muted">{{ $member->email }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary-subtle text-secondary x-small">{{ ucfirst($member->role) }}</span>
                            @if(!$member->is_active)
                                <span class="badge bg-danger-subtle text-danger x-small">Désactivé</span>
                            @endif
                            @if(auth()->user()->isOwner())
                                <form action="{{ route('settings.technicians.destroy', $member) }}" method="POST" onsubmit="return confirm('Désactiver ce membre ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-ghost-secondary text-muted"><i class="bi bi-person-dash"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection
