@extends('layouts.admin')

@section('content')
<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Services</div><div class="display-6 fw-bold">{{ $site?->services_count ?? 0 }}</div></div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Galerie</div><div class="display-6 fw-bold">{{ $site?->gallery_items_count ?? 0 }}</div></div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Avis</div><div class="display-6 fw-bold">{{ $site?->testimonials_count ?? 0 }}</div></div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Messages</div><div class="display-6 fw-bold">{{ $site?->contact_messages_count ?? 0 }}</div></div></div>
    </div>
</div>
@endsection
