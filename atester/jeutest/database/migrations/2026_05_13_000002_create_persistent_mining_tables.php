<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resource_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tile_id')->constrained('map_tiles')->cascadeOnDelete();
            $table->string('biome')->index();
            $table->string('profile')->index();
            $table->string('resource_type')->index();
            $table->unsignedInteger('quality');
            $table->unsignedInteger('reserve_total');
            $table->unsignedInteger('reserve_remaining');
            $table->float('regen_rate')->default(0);
            $table->unsignedInteger('rarity')->default(1);
            $table->timestamp('last_regenerated_at')->nullable();
            $table->timestamps();
            $table->index(['tile_id', 'resource_type']);
        });

        Schema::create('mining_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('character_id')->constrained('characters')->cascadeOnDelete();
            $table->foreignId('node_id')->constrained('resource_nodes')->cascadeOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('ends_at');
            $table->boolean('completed')->default(false);
            $table->json('result')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'completed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mining_actions');
        Schema::dropIfExists('resource_nodes');
    }
};
