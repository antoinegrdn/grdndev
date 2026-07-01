<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');                         // "Ma Clio", "Moto de Pierre"
            $table->enum('type', ['voiture','moto','autre'])->default('voiture');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('plate')->nullable();
            $table->string('color')->nullable();
            $table->string('vin')->nullable();              // numéro de série
            $table->unsignedInteger('mileage')->nullable(); // kilométrage actuel
            $table->date('insurance_expiry')->nullable();
            $table->date('ct_date')->nullable();            // dernier CT
            $table->date('next_ct_date')->nullable();       // prochain CT
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('vehicle_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('type');                         // révision, vidange, pneus...
            $table->date('date');
            $table->unsignedInteger('mileage')->nullable();
            $table->decimal('cost', 8, 2)->nullable();
            $table->string('garage')->nullable();
            $table->text('notes')->nullable();
            $table->date('next_date')->nullable();
            $table->unsignedInteger('next_mileage')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenances');
        Schema::dropIfExists('vehicles');
    }
};
