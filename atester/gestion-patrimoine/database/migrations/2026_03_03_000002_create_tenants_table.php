<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('tenants', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->string('first_name');
      $table->string('last_name');
      $table->string('email')->nullable();
      $table->string('phone')->nullable();
      $table->date('birthdate')->nullable();

      $table->text('current_address')->nullable();
      $table->text('notes')->nullable();

      $table->timestamps();
      $table->index(['user_id', 'last_name']);
    });
  }
  public function down(): void { Schema::dropIfExists('tenants'); }
};