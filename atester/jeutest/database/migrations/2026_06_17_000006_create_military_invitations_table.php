<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('military_invitations', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // army, group
            $table->unsignedBigInteger('target_id'); // army_id or group_id
            $table->foreignId('character_id')->constrained('game_characters')->cascadeOnDelete();
            $table->foreignId('invited_by_character_id')->constrained('game_characters')->cascadeOnDelete();
            $table->string('status')->default('pending'); // pending, accepted, declined
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('military_invitations');
    }
};
