<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gathering_zones', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('type', 40);
            $table->decimal('center_x_km', 10, 4)->nullable();
            $table->decimal('center_y_km', 10, 4)->nullable();
            $table->decimal('radius_km', 8, 4)->default(1.0);
            $table->unsignedSmallInteger('qualite')->default(50);
            $table->timestamps();
        });

        Schema::create('zone_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->constrained('gathering_zones')->cascadeOnDelete();
            $table->string('item_key', 20);
            $table->string('item_nom', 80);
            $table->string('profession_key', 30)->nullable();
            $table->unsignedSmallInteger('niveau_min')->default(0);
            $table->unsignedSmallInteger('duree_secondes')->default(60);
            $table->unsignedSmallInteger('rendement_unite')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zone_resources');
        Schema::dropIfExists('gathering_zones');
    }
};
