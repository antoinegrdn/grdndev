<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('level')->default(1);
            $table->decimal('x', 10, 2)->index();
            $table->decimal('y', 10, 2)->index();
            $table->unsignedInteger('width_tiles')->default(5);
            $table->unsignedInteger('height_tiles')->default(5);
            $table->timestamps();
        });

        Schema::create('claim_buildings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('claim_id')->constrained()->cascadeOnDelete();
            $table->string('building_type')->index();
            $table->string('name');
            $table->unsignedInteger('level')->default(1);
            $table->unsignedInteger('width_tiles')->default(1);
            $table->unsignedInteger('height_tiles')->default(1);
            $table->unsignedInteger('durability')->default(1);
            $table->unsignedInteger('max_durability')->default(1);
            $table->unsignedInteger('storage_slots')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claim_buildings');
        Schema::dropIfExists('claims');
    }
};
