<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('about_text')->nullable();
            $table->string('service_area')->nullable();

            $table->string('theme_primary')->nullable();   // ex: #0d6efd
            $table->string('theme_secondary')->nullable(); // ex: #0b5ed7
            $table->string('theme_bg_soft')->nullable();   // ex: #f6f9ff

            $table->json('services_list')->nullable();
            $table->json('services_detailed')->nullable();
            $table->json('projects_list')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'hero_title','hero_subtitle','about_text','service_area',
                'theme_primary','theme_secondary','theme_bg_soft',
                'services_list','services_detailed','projects_list',
            ]);
        });
    }
};
