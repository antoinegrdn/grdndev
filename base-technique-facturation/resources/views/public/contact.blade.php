@extends('layouts.public')
@section('title', $tenant->name.' - Contact')

@section('content')
<section class="bg-soft">
  <div class="container py-5">
    <h1 class="h3 fw-bold mb-1">Contact</h1>
    <p class="text-muted mb-0">Décris ton besoin, réponse rapide.</p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="p-4 border rounded-4">
          <div class="fw-semibold mb-2">Coordonnées</div>
          <div class="text-muted small">
            {{ $tenant->name }}<br>
            {{ $tenant->address_line1 ?? '' }}<br>
            {{ ($tenant->postal_code ?? '').' '.($tenant->city ?? '') }}<br><br>
            @if($tenant->phone) Tél : <strong>{{ $tenant->phone }}</strong><br>@endif
            @if($tenant->email) Email : <strong>{{ $tenant->email }}</strong><br>@endif
            <div class="mt-3">Zone : {{ $tenant->service_area ?? '—' }}</div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="p-4 border rounded-4">
          <div class="fw-semibold mb-2">Demande de devis</div>

          <form method="POST" action="{{ route('public.contact.send') }}">
            @csrf
            <div class="mb-2">
              <label class="form-label">Nom</label>
              <input class="form-control" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Email</label>
              <input class="form-control" name="email" type="email" value="{{ old('email') }}" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Téléphone (optionnel)</label>
              <input class="form-control" name="phone" value="{{ old('phone') }}">
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea class="form-control" name="message" rows="5" required>{{ old('message') }}</textarea>
            </div>
            <button class="btn btn-brand text-white" type="submit">Envoyer</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>
@endsection
