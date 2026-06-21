<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('military_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('army_id')->nullable()->constrained('armies')->nullOnDelete();
            $table->foreignId('leader_character_id')->constrained('game_characters')->cascadeOnDelete();
            $table->string('name');
            $table->string('posture')->default('balanced'); // aggressive, balanced, defensive
            $table->timestamps();
        });

        Schema::create('military_group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('military_groups')->cascadeOnDelete();
            $table->foreignId('character_id')->constrained('game_characters')->cascadeOnDelete();
            $table->boolean('follow_leader')->default(false);
            $table->timestamps();
            $table->unique(['group_id', 'character_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('military_group_members');
        Schema::dropIfExists('military_groups');
    }
};
