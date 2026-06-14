<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('meters', function (Blueprint $table) {
      $table->id();
      $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
      $table->string('name');
      $table->enum('type', ['water', 'electricity', 'gas']);
      $table->string('unit')->nullable(); // m3, kWh
      $table->string('location_note')->nullable();
      $table->decimal('alert_delta_threshold', 12, 3)->nullable(); // anomaly
      $table->boolean('is_active')->default(true);
      $table->timestamps();

      $table->index(['organization_id', 'type', 'is_active']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('meters');
  }
};
