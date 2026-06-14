<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('leases', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->foreignId('property_id')->constrained()->cascadeOnDelete();
      $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();

      $table->string('status')->default('draft'); // draft|active|ended
      $table->date('start_date');
      $table->date('end_date')->nullable();

      $table->decimal('rent_amount', 10, 2); // loyer HC
      $table->decimal('charges_amount', 10, 2)->default(0);
      $table->decimal('deposit_amount', 10, 2)->default(0);

      $table->unsignedTinyInteger('payment_day')->default(5); // 1..28
      $table->string('payment_method')->nullable(); // virement...
      $table->string('lease_type')->default('vide'); // vide|meuble|saisonniere

      $table->text('notes')->nullable();

      $table->timestamps();
      $table->index(['user_id', 'status']);
      $table->index(['property_id', 'status']);
      $table->index(['tenant_id', 'status']);
    });
  }
  public function down(): void { Schema::dropIfExists('leases'); }
};