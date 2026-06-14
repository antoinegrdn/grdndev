<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSiteRequest;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\Site;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    private function currentSite(): Site
    {
        $site = Site::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'business_name' => 'Mon entreprise artisanale',
                'slug' => 'mon-entreprise-artisanale',
                'template_key' => 'artisan-default',
                'primary_color' => '#0d6efd',
                'secondary_color' => '#0f172a',
                'text_color' => '#212529',
                'background_color' => '#ffffff',
                'is_published' => true,
            ]
        );

        $site->setting()->firstOrCreate(
            ['site_id' => $site->id],
            [
                'hero_badge' => 'Artisan local • Intervention rapide',
                'hero_title' => 'Artisan local sérieux et réactif',
                'hero_subtitle' => 'Interventions rapides, travail propre et devis clair.',
                'hero_button_text' => 'Demander un devis',
                'hero_button_url' => '#contact',
                'phone_button_text' => 'Appeler',
                'whatsapp_button_text' => 'WhatsApp',
                'about_title' => 'À propos',
                'about_text' => 'Présente ici ton entreprise, ton expérience et ce qui rassure tes clients.',
                'about_card_title' => 'Pourquoi nous choisir ?',
                'about_card_items' => "Interlocuteur unique\nInterventions locales\nCommunication simple et rapide\nTravail soigné",
                'services_title' => 'Nos services',
                'zone_title' => 'Zone d’intervention',
                'zone_text' => 'Décris les villes et secteurs où tu interviens.',
                'gallery_title' => 'Réalisations',
                'testimonials_title' => 'Avis clients',
                'faq_title' => 'Questions fréquentes',
                'contact_title' => 'Contact',
                'contact_text' => 'Explique comment le client peut te joindre rapidement.',
                'contact_form_title' => 'Demande de devis',
                'contact_success_message' => 'Votre message a bien été envoyé.',
                'footer_text' => 'Site réalisé avec GRDN Dev',
                'seo_title' => 'Site artisan local',
                'seo_description' => 'Site vitrine artisan local, modifiable depuis un espace admin.',
                'show_gallery' => true,
                'show_testimonials' => true,
                'show_faq' => true,
            ]
        );

        return $site->fresh('setting');
    }

    public function edit()
    {
        $site = $this->currentSite();

        return view('admin.site.edit', compact('site'));
    }

    public function update(UpdateSiteRequest $request)
    {
        $site = $this->currentSite();
        $data = $request->validated();

        $data['slug'] = !empty($data['slug'])
            ? Str::slug($data['slug'])
            : Str::slug($data['business_name']);

        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('logo')) {
            if ($site->logo_path) {
                Storage::disk('public')->delete($site->logo_path);
            }

            $data['logo_path'] = $request->file('logo')->store('sites/logos', 'public');
        }

        if ($request->hasFile('hero_image')) {
            if ($site->hero_image_path) {
                Storage::disk('public')->delete($site->hero_image_path);
            }

            $data['hero_image_path'] = $request->file('hero_image')->store('sites/heroes', 'public');
        }

        unset($data['logo'], $data['hero_image']);

        $site->update($data);

        return back()->with('success', 'Réglages du site mis à jour.');
    }

    public function updateContent(UpdateSiteSettingRequest $request)
    {
        $site = $this->currentSite();

        $site->setting()->updateOrCreate(
            ['site_id' => $site->id],
            [
                ...$request->validated(),
                'show_gallery' => $request->boolean('show_gallery'),
                'show_testimonials' => $request->boolean('show_testimonials'),
                'show_faq' => $request->boolean('show_faq'),
            ]
        );

        return back()->with('success', 'Contenu du site mis à jour.');
    }
}