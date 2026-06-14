<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->cascadeOnDelete();
            $table->enum('resource_type', ['wood', 'stone', 'food']);
            $table->unsignedSmallInteger('quantity')->default(0);
            $table->timestamps();

            $table->unique(['character_id', 'resource_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
