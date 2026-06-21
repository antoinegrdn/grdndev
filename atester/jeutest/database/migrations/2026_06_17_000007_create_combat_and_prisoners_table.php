<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('combat_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attacker_group_id')->constrained('military_groups')->cascadeOnDelete();
            $table->foreignId('defender_group_id')->constrained('military_groups')->cascadeOnDelete();
            $table->string('winner'); // attacker, defender, draw
            $table->string('action_type')->default('engage'); // engage, ambush, intercept
            $table->json('details')->nullable();
            $table->timestamps();
        });

        Schema::create('prisoners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained('game_characters')->cascadeOnDelete();
            $table->foreignId('captor_character_id')->constrained('game_characters')->cascadeOnDelete();
            $table->foreignId('combat_log_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('release_at');
            $table->boolean('is_released')->default(false);
            $table->boolean('equipment_looted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prisoners');
        Schema::dropIfExists('combat_logs');
    }
};
