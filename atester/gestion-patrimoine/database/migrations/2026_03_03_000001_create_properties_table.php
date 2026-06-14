<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('properties', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->string('name');
      $table->string('type')->default('apartment'); // apartment|house|garage|parking|other

      $table->string('address_line1')->nullable();
      $table->string('address_line2')->nullable();
      $table->string('postal_code', 20)->nullable();
      $table->string('city')->nullable();
      $table->string('country', 2)->default('FR');

      $table->decimal('surface_m2', 8, 2)->nullable();
      $table->unsignedTinyInteger('rooms')->nullable();
      $table->boolean('furnished')->default(false);
      $table->text('notes')->nullable();

      $table->boolean('is_active')->default(true);

      $table->timestamps();
      $table->index(['user_id', 'is_active']);
    });
  }
  public function down(): void { Schema::dropIfExists('properties'); }
};