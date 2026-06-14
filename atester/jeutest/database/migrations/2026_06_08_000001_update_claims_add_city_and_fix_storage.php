<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('city_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('nom');
            $table->unsignedInteger('largeur_km');
            $table->unsignedInteger('hauteur_km');
            $table->unsignedInteger('batiments_max');
            $table->unsignedInteger('ordre')->default(1);
            $table->timestamps();
        });

        Schema::table('claims', function (Blueprint $table) {
            $table->foreignId('city_id')->nullable()->after('owner_id')->constrained()->nullOnDelete();
            $table->string('type')->default('camp')->after('name')->index();
        });

        Schema::table('claim_buildings', function (Blueprint $table) {
            $table->renameColumn('storage_slots', 'storage_kg');
        });
    }

    public function down(): void
    {
        Schema::table('claim_buildings', function (Blueprint $table) {
            $table->renameColumn('storage_kg', 'storage_slots');
        });

        Schema::table('claims', function (Blueprint $table) {
            $table->dropForeign(['city_id']);
            $table->dropColumn(['city_id', 'type']);
        });

        Schema::dropIfExists('city_levels');
    }
};
