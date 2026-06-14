@extends('layouts.marketing')
@section('title', 'Contactez-nous — MAINTFLOW')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center mb-5">
                <h1 class="fw-bold display-5 mb-3">Nous contacter</h1>
                <p class="text-muted fs-5">Une question, un besoin spécifique ? Notre équipe répond en moins de 24h.</p>
            </div>

            <div class="col-lg-6">
                @if(session('success'))
                    <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
                @endif

                <div class="mf-card">
                    <div class="mf-card-body">
                        <form action="{{ route('contact.send') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" placeholder="Jean Dupont" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Entreprise</label>
                                    <input type="text" name="company" class="form-control" value="{{ old('company') }}" placeholder="SARL Dupont">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" placeholder="jean@dupont.fr" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                              rows="5" placeholder="Décrivez votre besoin..." required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mt-4">
                                <i class="bi bi-send me-2"></i>Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 ms-lg-4">
                <div class="py-4">
                    <h5 class="fw-bold mb-4">Autres façons de nous contacter</h5>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex gap-3">
                            <div class="mf-stat-icon purple" style="width:40px;height:40px;font-size:1rem;border-radius:8px;flex-shrink:0;"><i class="bi bi-envelope"></i></div>
                            <div>
                                <div class="fw-semibold small">Email</div>
                                <div class="text-muted small">support@maintflow.app</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="mf-stat-icon blue" style="width:40px;height:40px;font-size:1rem;border-radius:8px;flex-shrink:0;"><i class="bi bi-clock"></i></div>
                            <div>
                                <div class="fw-semibold small">Horaires support</div>
                                <div class="text-muted small">Lun–Ven, 9h–18h</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="mf-stat-icon green" style="width:40px;height:40px;font-size:1rem;border-radius:8px;flex-shrink:0;"><i class="bi bi-chat-dots"></i></div>
                            <div>
                                <div class="fw-semibold small">Réponse garantie</div>
                                <div class="text-muted small">Sous 24h ouvrées</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
