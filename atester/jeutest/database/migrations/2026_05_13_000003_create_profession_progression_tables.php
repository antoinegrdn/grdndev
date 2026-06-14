<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profession_unlocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profession_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('level');
            $table->string('label');
            $table->string('type')->default('progression');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['profession_id', 'level']);
        });

        Schema::create('profession_specializations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profession_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('required_level')->default(20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profession_specializations');
        Schema::dropIfExists('profession_unlocks');
    }
};
