<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('rent_dues', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();
      $table->foreignId('lease_id')->constrained()->cascadeOnDelete();

      $table->unsignedSmallInteger('period_year');
      $table->unsignedTinyInteger('period_month'); // 1..12
      $table->date('due_date');

      $table->decimal('rent_amount', 10, 2);
      $table->decimal('charges_amount', 10, 2)->default(0);
      $table->decimal('total_amount', 10, 2);

      $table->string('status')->default('due'); // due|paid|late|partial|canceled
      $table->dateTime('paid_at')->nullable();

      // Quittance optionnelle (PDF) => pas une facture
      $table->string('receipt_path')->nullable();

      $table->timestamps();

      $table->unique(['lease_id', 'period_year', 'period_month']);
      $table->index(['user_id', 'status', 'due_date']);
    });
  }
  public function down(): void { Schema::dropIfExists('rent_dues'); }
};