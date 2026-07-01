<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('blood_type')->nullable();
            $table->text('allergies')->nullable();
            $table->text('chronic_conditions')->nullable();   // maladies chroniques
            $table->text('current_medications')->nullable();  // médicaments en cours
            $table->text('notes')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('social_security')->nullable();
            $table->string('mutual_insurance')->nullable();   // mutuelle
            $table->timestamps();
            $table->unique(['household_id', 'user_id']);
        });

        Schema::create('health_vaccinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('health_record_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->date('date');
            $table->date('next_date')->nullable();
            $table->string('lot')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('health_doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('specialty');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_family_doctor')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_doctors');
        Schema::dropIfExists('health_vaccinations');
        Schema::dropIfExists('health_records');
    }
};
