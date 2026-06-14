<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->text('opening_hours')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('whatsapp_message')->nullable();
            $table->string('hero_badge')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_button_text')->nullable();
            $table->string('hero_button_url')->nullable();
            $table->string('phone_button_text')->nullable();
            $table->string('whatsapp_button_text')->nullable();
            $table->string('about_title')->nullable();
            $table->text('about_text')->nullable();
            $table->string('about_card_title')->nullable();
            $table->text('about_card_items')->nullable();
            $table->string('services_title')->nullable();
            $table->string('zone_title')->nullable();
            $table->text('zone_text')->nullable();
            $table->string('gallery_title')->nullable();
            $table->string('testimonials_title')->nullable();
            $table->string('faq_title')->nullable();
            $table->string('contact_title')->nullable();
            $table->text('contact_text')->nullable();
            $table->string('contact_form_title')->nullable();
            $table->string('contact_form_recipient_email')->nullable();
            $table->string('contact_success_message')->nullable();
            $table->text('map_embed')->nullable();
            $table->string('footer_text')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->boolean('show_gallery')->default(true);
            $table->boolean('show_testimonials')->default(true);
            $table->boolean('show_faq')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
