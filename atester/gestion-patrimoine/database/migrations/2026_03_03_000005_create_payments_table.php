<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('payments', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->foreignId('lease_id')->constrained()->cascadeOnDelete();
      $table->foreignId('rent_due_id')->nullable()->constrained('rent_dues')->nullOnDelete();

      $table->decimal('amount', 10, 2);
      $table->dateTime('paid_at');
      $table->string('method')->nullable();
      $table->string('reference')->nullable();
      $table->text('notes')->nullable();

      $table->timestamps();

      $table->index(['user_id', 'paid_at']);
      $table->index(['rent_due_id']);
    });
  }
  public function down(): void { Schema::dropIfExists('payments'); }
};