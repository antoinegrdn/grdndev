@extends('layouts.admin')

@section('content')
<h2 class="h4 mb-4">Contenu global du site</h2>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="h5 mb-3">Réglages du site</h3>
                <form action="{{ route('admin.site.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3"><label class="form-label">Nom de l'entreprise</label><input type="text" name="business_name" class="form-control" value="{{ old('business_name', $site->business_name) }}"></div>
                    <div class="mb-3"><label class="form-label">Slug</label><input type="text" name="slug" class="form-control" value="{{ old('slug', $site->slug) }}"></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Couleur primaire</label><input type="color" name="primary_color" class="form-control form-control-color" value="{{ old('primary_color', $site->primary_color) }}"></div>
                        <div class="col-md-6"><label class="form-label">Couleur secondaire</label><input type="color" name="secondary_color" class="form-control form-control-color" value="{{ old('secondary_color', $site->secondary_color) }}"></div>
                        <div class="col-md-6"><label class="form-label">Couleur texte</label><input type="color" name="text_color" class="form-control form-control-color" value="{{ old('text_color', $site->text_color) }}"></div>
                        <div class="col-md-6"><label class="form-label">Couleur fond</label><input type="color" name="background_color" class="form-control form-control-color" value="{{ old('background_color', $site->background_color) }}"></div>
                    </div>
                    <div class="mt-3"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control"></div>
                    <div class="mt-3"><label class="form-label">Image hero</label><input type="file" name="hero_image" class="form-control"></div>
                    <div class="form-check form-switch mt-3"><input class="form-check-input" type="checkbox" name="is_published" value="1" {{ $site->is_published ? 'checked' : '' }}><label class="form-check-label">Site publié</label></div>
                    <button class="btn btn-dark mt-4">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3 class="h5 mb-3">Contenu éditable</h3>
                <form action="{{ route('admin.site.content.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Badge hero</label><input type="text" name="hero_badge" class="form-control" value="{{ old('hero_badge', $site->setting?->hero_badge) }}"></div>
                        <div class="col-12"><label class="form-label">Titre hero</label><input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $site->setting?->hero_title) }}"></div>
                        <div class="col-12"><label class="form-label">Sous-titre hero</label><textarea name="hero_subtitle" rows="3" class="form-control">{{ old('hero_subtitle', $site->setting?->hero_subtitle) }}</textarea></div>
                        <div class="col-md-6"><label class="form-label">Texte bouton principal</label><input type="text" name="hero_button_text" class="form-control" value="{{ old('hero_button_text', $site->setting?->hero_button_text) }}"></div>
                        <div class="col-md-6"><label class="form-label">Lien bouton principal</label><input type="text" name="hero_button_url" class="form-control" value="{{ old('hero_button_url', $site->setting?->hero_button_url) }}"></div>
                        <div class="col-md-6"><label class="form-label">Texte bouton téléphone</label><input type="text" name="phone_button_text" class="form-control" value="{{ old('phone_button_text', $site->setting?->phone_button_text) }}"></div>
                        <div class="col-md-6"><label class="form-label">Texte bouton WhatsApp</label><input type="text" name="whatsapp_button_text" class="form-control" value="{{ old('whatsapp_button_text', $site->setting?->whatsapp_button_text) }}"></div>

                        <div class="col-md-6"><label class="form-label">Téléphone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $site->setting?->phone) }}"></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $site->setting?->email) }}"></div>
                        <div class="col-md-6"><label class="form-label">WhatsApp</label><input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $site->setting?->whatsapp_number) }}"></div>
                        <div class="col-md-6"><label class="form-label">Message WhatsApp prérempli</label><input type="text" name="whatsapp_message" class="form-control" value="{{ old('whatsapp_message', $site->setting?->whatsapp_message) }}"></div>
                        <div class="col-12"><label class="form-label">Adresse</label><input type="text" name="address" class="form-control" value="{{ old('address', $site->setting?->address) }}"></div>
                        <div class="col-md-6"><label class="form-label">Code postal</label><input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $site->setting?->postal_code) }}"></div>
                        <div class="col-md-6"><label class="form-label">Ville</label><input type="text" name="city" class="form-control" value="{{ old('city', $site->setting?->city) }}"></div>
                        <div class="col-12"><label class="form-label">Horaires</label><textarea name="opening_hours" rows="3" class="form-control">{{ old('opening_hours', $site->setting?->opening_hours) }}</textarea></div>

                        <div class="col-md-6"><label class="form-label">Lien Facebook</label><input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $site->setting?->facebook_url) }}"></div>
                        <div class="col-md-6"><label class="form-label">Lien Instagram</label><input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $site->setting?->instagram_url) }}"></div>

                        <div class="col-12"><label class="form-label">Titre À propos</label><input type="text" name="about_title" class="form-control" value="{{ old('about_title', $site->setting?->about_title) }}"></div>
                        <div class="col-12"><label class="form-label">Texte À propos</label><textarea name="about_text" rows="4" class="form-control">{{ old('about_text', $site->setting?->about_text) }}</textarea></div>
                        <div class="col-12"><label class="form-label">Titre encart réassurance</label><input type="text" name="about_card_title" class="form-control" value="{{ old('about_card_title', $site->setting?->about_card_title) }}"></div>
                        <div class="col-12"><label class="form-label">Liste encart réassurance (1 ligne = 1 point)</label><textarea name="about_card_items" rows="4" class="form-control">{{ old('about_card_items', $site->setting?->about_card_items) }}</textarea></div>

                        <div class="col-md-6"><label class="form-label">Titre services</label><input type="text" name="services_title" class="form-control" value="{{ old('services_title', $site->setting?->services_title) }}"></div>
                        <div class="col-md-6"><label class="form-label">Titre zone d’intervention</label><input type="text" name="zone_title" class="form-control" value="{{ old('zone_title', $site->setting?->zone_title) }}"></div>
                        <div class="col-12"><label class="form-label">Texte zone d’intervention</label><textarea name="zone_text" rows="3" class="form-control">{{ old('zone_text', $site->setting?->zone_text) }}</textarea></div>

                        <div class="col-md-4"><label class="form-label">Titre galerie</label><input type="text" name="gallery_title" class="form-control" value="{{ old('gallery_title', $site->setting?->gallery_title) }}"></div>
                        <div class="col-md-4"><label class="form-label">Titre avis</label><input type="text" name="testimonials_title" class="form-control" value="{{ old('testimonials_title', $site->setting?->testimonials_title) }}"></div>
                        <div class="col-md-4"><label class="form-label">Titre FAQ</label><input type="text" name="faq_title" class="form-control" value="{{ old('faq_title', $site->setting?->faq_title) }}"></div>

                        <div class="col-12"><label class="form-label">Titre contact</label><input type="text" name="contact_title" class="form-control" value="{{ old('contact_title', $site->setting?->contact_title) }}"></div>
                        <div class="col-12"><label class="form-label">Texte contact</label><textarea name="contact_text" rows="3" class="form-control">{{ old('contact_text', $site->setting?->contact_text) }}</textarea></div>
                        <div class="col-md-6"><label class="form-label">Titre formulaire</label><input type="text" name="contact_form_title" class="form-control" value="{{ old('contact_form_title', $site->setting?->contact_form_title) }}"></div>
                        <div class="col-md-6"><label class="form-label">Email destinataire formulaire</label><input type="email" name="contact_form_recipient_email" class="form-control" value="{{ old('contact_form_recipient_email', $site->setting?->contact_form_recipient_email) }}"></div>
                        <div class="col-12"><label class="form-label">Message succès formulaire</label><input type="text" name="contact_success_message" class="form-control" value="{{ old('contact_success_message', $site->setting?->contact_success_message) }}"></div>
                        <div class="col-12"><label class="form-label">Carte Google Maps (iframe)</label><textarea name="map_embed" rows="4" class="form-control">{{ old('map_embed', $site->setting?->map_embed) }}</textarea></div>

                        <div class="col-md-6"><label class="form-label">SEO title</label><input type="text" name="seo_title" class="form-control" value="{{ old('seo_title', $site->setting?->seo_title) }}"></div>
                        <div class="col-md-6"><label class="form-label">Texte footer</label><input type="text" name="footer_text" class="form-control" value="{{ old('footer_text', $site->setting?->footer_text) }}"></div>
                        <div class="col-12"><label class="form-label">SEO description</label><textarea name="seo_description" rows="3" class="form-control">{{ old('seo_description', $site->setting?->seo_description) }}</textarea></div>

                        <div class="col-12">
                            <div class="d-flex flex-wrap gap-4">
                                <div class="form-check"><input class="form-check-input" type="checkbox" name="show_gallery" value="1" {{ $site->setting?->show_gallery ? 'checked' : '' }}><label class="form-check-label">Afficher galerie</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" name="show_testimonials" value="1" {{ $site->setting?->show_testimonials ? 'checked' : '' }}><label class="form-check-label">Afficher avis</label></div>
                                <div class="form-check"><input class="form-check-input" type="checkbox" name="show_faq" value="1" {{ $site->setting?->show_faq ? 'checked' : '' }}><label class="form-check-label">Afficher FAQ</label></div>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4">Enregistrer le contenu</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
