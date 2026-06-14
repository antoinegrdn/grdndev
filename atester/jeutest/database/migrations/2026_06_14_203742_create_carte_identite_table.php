<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('carte_identite', function (Blueprint $table) {
            $table->id();
            // Le personnage mort dont c'est la carte (unique : une seule carte par mort)
            $table->foreignId('dead_character_id')->unique()->constrained('characters')->onDelete('cascade');
            $table->string('dead_character_name');
            $table->string('dead_character_race')->nullable();
            // Qui tient la carte en ce moment (null = toujours dans un loot au sol)
            $table->foreignId('holder_character_id')->nullable()->constrained('characters')->onDelete('set null');
            $table->timestamp('held_since')->nullable();
            // Consommée par le rituel
            $table->foreignId('consumed_in_ritual_id')->nullable()->constrained('obscur_rituals')->onDelete('set null');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });

        // Lier le ground_loot à une carte_identite éventuelle
        Schema::table('ground_loot', function (Blueprint $table) {
            $table->foreignId('carte_identite_id')->nullable()->constrained('carte_identite')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('ground_loot', function (Blueprint $table) {
            $table->dropConstrainedForeignId('carte_identite_id');
        });
        Schema::dropIfExists('carte_identite');
    }
};
