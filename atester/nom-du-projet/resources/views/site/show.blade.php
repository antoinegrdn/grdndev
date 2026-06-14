@extends('layouts.site')

@section('content')
<section class="hero-section" id="top">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                @if($site->setting?->hero_badge)
                    <span class="badge rounded-pill text-bg-light mb-3">{{ $site->setting->hero_badge }}</span>
                @endif
                <h1 class="display-4 fw-bold mb-3">{{ $site->setting?->hero_title }}</h1>
                <p class="lead mb-4">{{ $site->setting?->hero_subtitle }}</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $site->setting?->hero_button_url ?: '#contact' }}" class="btn btn-primary-custom btn-lg">
                        {{ $site->setting?->hero_button_text ?: 'Demander un devis' }}
                    </a>
                    @if($site->setting?->phone)
                        <a href="tel:{{ $site->setting->phone }}" class="btn btn-outline-dark btn-lg">
                            <i class="bi bi-telephone"></i> {{ $site->setting?->phone_button_text ?: 'Appeler' }}
                        </a>
                    @endif
                    @if($site->setting?->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $site->setting->whatsapp_number) }}?text={{ urlencode($site->setting?->whatsapp_message ?: 'Bonjour, je vous contacte via votre site internet.') }}" target="_blank" class="btn btn-success btn-lg">
                            <i class="bi bi-whatsapp"></i> {{ $site->setting?->whatsapp_button_text ?: 'WhatsApp' }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                @if($site->hero_image_path)
                    <img class="img-fluid rounded-4 shadow-lg hero-image" src="{{ asset('storage/' . $site->hero_image_path) }}" alt="{{ $site->business_name }}">
                @else
                    <div class="hero-placeholder rounded-4 shadow-lg d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <i class="bi bi-house-gear display-2"></i>
                            <p class="mt-3 mb-0">Ajoute une image hero dans l’admin</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="about">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">{{ $site->setting?->about_title }}</h2>
                <p class="section-text">{!! nl2br(e($site->setting?->about_text)) !!}</p>
            </div>
            <div class="col-lg-6">
                <div class="info-card h-100">
                    <h3 class="h5">{{ $site->setting?->about_card_title ?: 'Pourquoi nous choisir ?' }}</h3>
                    <ul class="mb-0">
                        @foreach(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $site->setting?->about_card_items))) as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light" id="services">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ $site->setting?->services_title ?: 'Nos services' }}</h2>
        </div>
        <div class="row g-4">
            @forelse($site->services as $service)
                <div class="col-md-6 col-xl-4">
                    <div class="service-card h-100 {{ $service->is_highlighted ? 'service-card-highlighted' : '' }}">
                        <i class="{{ $service->icon ?: 'bi bi-check-circle' }} service-icon"></i>
                        <h3 class="h5 mt-3">{{ $service->title }}</h3>
                        <p class="mb-0">{{ $service->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">Aucun service n'a encore été ajouté.</div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5" id="zone">
    <div class="container">
        <div class="zone-box">
            <h2 class="section-title">{{ $site->setting?->zone_title }}</h2>
            <p class="mb-0">{!! nl2br(e($site->setting?->zone_text)) !!}</p>
        </div>
    </div>
</section>

@if($site->setting?->show_gallery)
<section class="py-5" id="gallery">
    <div class="container">
        <div class="text-center mb-5"><h2 class="section-title">{{ $site->setting?->gallery_title ?: 'Réalisations' }}</h2></div>
        <div class="row g-4">
            @forelse($site->galleryItems as $item)
                <div class="col-sm-6 col-lg-4">
                    <div class="gallery-card">
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="img-fluid rounded-4">
                        @if($item->title)<div class="mt-2 fw-semibold">{{ $item->title }}</div>@endif
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-secondary">Ajoute des images dans la galerie.</div></div>
            @endforelse
        </div>
    </div>
</section>
@endif

@if($site->setting?->show_testimonials)
<section class="py-5 bg-light" id="testimonials">
    <div class="container">
        <div class="text-center mb-5"><h2 class="section-title">{{ $site->setting?->testimonials_title ?: 'Avis clients' }}</h2></div>
        <div class="row g-4">
            @forelse($site->testimonials as $testimonial)
                <div class="col-lg-6">
                    <div class="testimonial-card h-100">
                        <div class="mb-2">
                            @for($i = 1; $i <= (int) $testimonial->rating; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                        </div>
                        <p class="mb-3">“{{ $testimonial->content }}”</p>
                        <strong>{{ $testimonial->author_name }}</strong>
                        @if($testimonial->author_job)<div class="text-muted small">{{ $testimonial->author_job }}</div>@endif
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-secondary">Ajoute des témoignages dans l'admin.</div></div>
            @endforelse
        </div>
    </div>
</section>
@endif

@if($site->setting?->show_faq)
<section class="py-5" id="faq">
    <div class="container">
        <div class="text-center mb-5"><h2 class="section-title">{{ $site->setting?->faq_title ?: 'Questions fréquentes' }}</h2></div>
        <div class="accordion" id="faqAccordion">
            @forelse($site->faqs as $faq)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq-heading-{{ $faq->id }}">
                        <button class="accordion-button {{ !$loop->first ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-{{ $faq->id }}">
                            {{ $faq->question }}
                        </button>
                    </h2>
                    <div id="faq-collapse-{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">{{ $faq->answer }}</div>
                    </div>
                </div>
            @empty
                <div class="alert alert-secondary">Ajoute des questions fréquentes dans l'admin.</div>
            @endforelse
        </div>
    </div>
</section>
@endif

<section class="py-5 bg-light" id="contact">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="section-title">{{ $site->setting?->contact_title }}</h2>
                <p>{!! nl2br(e($site->setting?->contact_text)) !!}</p>
                <div class="contact-list mb-4">
                    @if($site->setting?->phone)<div><i class="bi bi-telephone"></i> {{ $site->setting->phone }}</div>@endif
                    @if($site->setting?->email)<div><i class="bi bi-envelope"></i> {{ $site->setting->email }}</div>@endif
                    @if($site->setting?->address)<div><i class="bi bi-geo-alt"></i> {{ $site->setting->address }}, {{ $site->setting->postal_code }} {{ $site->setting->city }}</div>@endif
                    @if($site->setting?->opening_hours)<div><i class="bi bi-clock"></i> {!! nl2br(e($site->setting->opening_hours)) !!}</div>@endif
                </div>
                @if($site->setting?->map_embed)
                    <div class="map-embed rounded-4 overflow-hidden shadow-sm">{!! $site->setting->map_embed !!}</div>
                @endif
            </div>

            <div class="col-lg-6">
                <div class="contact-form-card">
                    <h3 class="h4 mb-3">{{ $site->setting?->contact_form_title ?: 'Demande de devis' }}</h3>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">Merci de corriger les champs du formulaire.</div>
                    @endif

                    <form action="{{ route('site.contact.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3"><label class="form-label">Nom</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
                        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}"></div>
                        <div class="mb-3"><label class="form-label">Téléphone</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}"></div>
                        <div class="mb-3"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea></div>
                        <button class="btn btn-primary-custom w-100" type="submit">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
