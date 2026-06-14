<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Races non sélectionnables
        Schema::table('races', function (Blueprint $table) {
            $table->boolean('is_selectable')->default(true)->after('racial_traits');
        });

        // Perte permanente de stat (sacrifice, dégradation)
        Schema::table('character_stats', function (Blueprint $table) {
            $table->integer('permanent_loss')->default(0)->after('xp');
        });

        // Mort de personnage (pour Obscurs-né)
        Schema::table('characters', function (Blueprint $table) {
            $table->timestamp('died_at')->nullable()->after('meta');
        });

        // Flags clé-valeur cachés sur les personnages (gène Lykhan, perte PV Saigné, etc.)
        Schema::create('special_race_flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained('characters')->onDelete('cascade');
            $table->string('flag_key');
            $table->text('value')->nullable();
            $table->timestamps();
            $table->unique(['character_id', 'flag_key']);
        });

        // Rituel Saigné (une seule progression par personnage)
        Schema::create('saigne_rituals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained('characters')->onDelete('cascade')->unique();
            $table->integer('phase')->default(0); // 0=grimoire, 1=pacte, 2=offrande, 3=epreuve, 4=done
            $table->foreignId('witness_id')->nullable()->constrained('characters')->onDelete('set null');
            $table->timestamp('phase3_started_at')->nullable();
            $table->integer('phase3_zone_seconds')->default(0); // temps accumulé dans la crypte
            $table->string('result')->nullable(); // success | failed_corruption
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // Rituel Obscurs-né
        Schema::create('obscur_rituals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('target_character_id')->constrained('characters')->onDelete('cascade');
            $table->foreignId('initiated_by_character_id')->constrained('characters')->onDelete('cascade');
            $table->json('participants')->nullable(); // [{character_id, gold_paid, last_seen_at}]
            $table->timestamp('started_at');
            $table->integer('zone_seconds')->default(0); // temps accumulé avec tous les participants
            $table->string('status')->default('pending'); // pending | in_progress | success | failed
            $table->string('result_notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // Log serveur des événements légendaires (public ou secret)
        Schema::create('special_race_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type'); // lykhan_awakened | saigne_born | obscur_born | obscur_ritual_failed | etc.
            $table->foreignId('character_id')->nullable()->constrained('characters')->onDelete('set null');
            $table->string('character_name')->nullable(); // gardé même si le perso est supprimé
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamp('occurred_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('special_race_events');
        Schema::dropIfExists('obscur_rituals');
        Schema::dropIfExists('saigne_rituals');
        Schema::dropIfExists('special_race_flags');

        Schema::table('characters', function (Blueprint $table) {
            $table->dropColumn('died_at');
        });
        Schema::table('character_stats', function (Blueprint $table) {
            $table->dropColumn('permanent_loss');
        });
        Schema::table('races', function (Blueprint $table) {
            $table->dropColumn('is_selectable');
        });
    }
};
