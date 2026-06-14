<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Service;
use App\Models\Site;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSiteSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo Artisan', 'password' => Hash::make('password')]
        );

        $site = Site::updateOrCreate(
            ['user_id' => $user->id],
            [
                'business_name' => 'Azur Plomberie',
                'slug' => 'azur-plomberie',
                'template_key' => 'artisan-default',
                'primary_color' => '#0d6efd',
                'secondary_color' => '#0f172a',
                'text_color' => '#212529',
                'background_color' => '#ffffff',
                'is_published' => true,
            ]
        );

        SiteSetting::updateOrCreate(
            ['site_id' => $site->id],
            [
                'phone' => '06 00 00 00 00',
                'email' => 'contact@azur-plomberie.fr',
                'contact_form_recipient_email' => 'contact@azur-plomberie.fr',
                'address' => '10 avenue de la République',
                'city' => 'Cagnes-sur-Mer',
                'postal_code' => '06800',
                'opening_hours' => "Lundi au vendredi : 8h00 - 18h00\nSamedi : 9h00 - 12h00",
                'whatsapp_number' => '33600000000',
                'whatsapp_message' => 'Bonjour, je souhaite un devis.',
                'hero_badge' => 'Plombier local • Dépannage rapide',
                'hero_title' => 'Plombier local réactif et sérieux',
                'hero_subtitle' => 'Dépannage, rénovation et installation avec devis clair et intervention rapide.',
                'hero_button_text' => 'Demander un devis',
                'hero_button_url' => '#contact',
                'phone_button_text' => 'Appeler',
                'whatsapp_button_text' => 'WhatsApp',
                'about_title' => 'Une entreprise de proximité',
                'about_text' => 'Nous accompagnons particuliers et professionnels pour les dépannages et travaux de plomberie.',
                'about_card_title' => 'Pourquoi nous choisir ?',
                'about_card_items' => "Interlocuteur unique\nIntervention rapide\nDevis clair\nTravail soigné",
                'services_title' => 'Nos services',
                'zone_title' => 'Zone d’intervention',
                'zone_text' => 'Cagnes-sur-Mer, Saint-Laurent-du-Var, Nice, Antibes et alentours.',
                'gallery_title' => 'Réalisations',
                'testimonials_title' => 'Avis clients',
                'faq_title' => 'Questions fréquentes',
                'contact_title' => 'Besoin d’un devis ou d’un dépannage ?',
                'contact_text' => 'Appelez-nous ou laissez un message pour être recontacté rapidement.',
                'contact_form_title' => 'Demande de devis',
                'contact_success_message' => 'Merci, votre message a bien été envoyé.',
                'footer_text' => 'Azur Plomberie - Tous droits réservés',
                'seo_title' => 'Plombier à Cagnes-sur-Mer | Azur Plomberie',
                'seo_description' => 'Entreprise de plomberie à Cagnes-sur-Mer : dépannage, rénovation et installation.',
                'show_gallery' => true,
                'show_testimonials' => true,
                'show_faq' => true,
            ]
        );

        $site->services()->delete();
        $site->testimonials()->delete();
        $site->faqs()->delete();

        Service::insert([
            ['site_id'=>$site->id,'title'=>'Dépannage rapide','description'=>'Fuite, canalisation, robinetterie, chauffe-eau.','icon'=>'bi bi-tools','is_highlighted'=>true,'sort_order'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['site_id'=>$site->id,'title'=>'Installation','description'=>'Pose de sanitaires, chauffe-eau et équipements.','icon'=>'bi bi-droplet','is_highlighted'=>false,'sort_order'=>2,'created_at'=>now(),'updated_at'=>now()],
            ['site_id'=>$site->id,'title'=>'Rénovation salle de bain','description'=>'Travaux complets avec accompagnement et conseils.','icon'=>'bi bi-house-gear','is_highlighted'=>false,'sort_order'=>3,'created_at'=>now(),'updated_at'=>now()],
        ]);

        Testimonial::insert([
            ['site_id'=>$site->id,'author_name'=>'Julie M.','author_job'=>'Particulier','content'=>'Intervention rapide et très bon contact. Travail propre.','rating'=>5,'created_at'=>now(),'updated_at'=>now()],
            ['site_id'=>$site->id,'author_name'=>'Restaurant du Port','author_job'=>'Professionnel','content'=>'Très réactif sur une urgence. Je recommande.','rating'=>5,'created_at'=>now(),'updated_at'=>now()],
        ]);

        Faq::insert([
            ['site_id'=>$site->id,'question'=>'Faites-vous des devis ?','answer'=>'Oui, nous réalisons des devis selon la nature de l’intervention.','sort_order'=>1,'created_at'=>now(),'updated_at'=>now()],
            ['site_id'=>$site->id,'question'=>'Intervenez-vous en urgence ?','answer'=>'Oui, selon disponibilité et zone d’intervention.','sort_order'=>2,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
