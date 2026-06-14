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
            $table->enum('type', ['wood', 'stone', 'food']);
            $table->enum('biome', ['forest', 'mountain', 'plain']);
            $table->decimal('pos_x', 10, 2);
            $table->decimal('pos_y', 10, 2);
            $table->unsignedSmallInteger('quantity')->default(100);
            $table->unsignedSmallInteger('max_quantity')->default(100);
            $table->timestamp('respawn_at')->nullable();
            $table->timestamps();

            $table->index(['pos_x', 'pos_y']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_nodes');
    }
};
