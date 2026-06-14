<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('races', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('lore')->nullable();
            $table->integer('base_force')->default(4);
            $table->integer('base_agilite')->default(4);
            $table->integer('base_endurance')->default(4);
            $table->integer('base_intelligence')->default(4);
            $table->integer('base_charisme')->default(4);
            $table->json('racial_traits')->nullable();
            $table->timestamps();
        });

        Schema::create('character_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained('characters')->onDelete('cascade');
            $table->string('stat_key'); // force | agilite | endurance | intelligence | charisme
            $table->integer('value')->default(2);
            $table->integer('xp')->default(0);
            $table->string('direction')->default('hold'); // up | hold | down
            $table->timestamps();
            $table->unique(['character_id', 'stat_key']);
        });

        Schema::create('stat_xp_sources', function (Blueprint $table) {
            $table->id();
            $table->string('stat_key');
            $table->string('action_key')->unique();
            $table->integer('xp_per_action')->default(10);
            $table->integer('cooldown_seconds')->default(0);
            $table->integer('daily_cap')->default(0); // 0 = pas de cap
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('character_combat_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained('characters')->onDelete('cascade');
            $table->unique('character_id');
            $table->string('position')->default('centre'); // avant_garde | centre | arriere_garde | eclaireur | convoi
            $table->string('posture')->default('equilibree'); // offensive | equilibree | defensive
            $table->string('skill_primary')->nullable();
            $table->string('skill_secondary')->nullable();
            $table->integer('auto_potion_threshold')->default(30);
            $table->integer('auto_retreat_threshold')->default(10);
            $table->timestamps();
        });

        Schema::table('characters', function (Blueprint $table) {
            $table->foreignId('race_id')->nullable()->constrained('races')->onDelete('set null');
            $table->dropColumn('charisma');
        });
    }

    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropForeign(['race_id']);
            $table->dropColumn('race_id');
            $table->integer('charisma')->default(5);
        });

        Schema::dropIfExists('character_combat_configs');
        Schema::dropIfExists('stat_xp_sources');
        Schema::dropIfExists('character_stats');
        Schema::dropIfExists('races');
    }
};
