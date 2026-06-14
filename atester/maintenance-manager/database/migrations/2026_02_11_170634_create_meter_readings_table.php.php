<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('meter_readings', function (Blueprint $table) {
      $table->id();
      $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
      $table->foreignId('meter_id')->constrained()->cascadeOnDelete();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->date('read_at');
      $table->decimal('value', 12, 3);
      $table->decimal('delta_from_prev', 12, 3)->nullable();
      $table->string('photo_path')->nullable();
      $table->timestamps();

      $table->unique(['meter_id', 'read_at']);
      $table->index(['organization_id', 'meter_id', 'read_at']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('meter_readings');
  }
};
