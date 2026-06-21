<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('armies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('army_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('army_id')->constrained()->cascadeOnDelete();
            $table->foreignId('character_id')->constrained('game_characters')->cascadeOnDelete();
            $table->string('rank')->default('soldier'); // general, officer, soldier
            $table->timestamps();
            $table->unique(['army_id', 'character_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('army_members');
        Schema::dropIfExists('armies');
    }
};
