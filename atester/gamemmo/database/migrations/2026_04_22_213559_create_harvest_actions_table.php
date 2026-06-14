<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harvest_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resource_node_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('quantity_to_harvest')->default(5);
            $table->timestamp('started_at');
            $table->timestamp('completes_at');
            $table->boolean('completed')->default(false);
            $table->timestamps();

            $table->index('character_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvest_actions');
    }
};
