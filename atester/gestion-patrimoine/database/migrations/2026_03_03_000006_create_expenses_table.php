<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('expenses', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
      $table->foreignId('lease_id')->nullable()->constrained()->nullOnDelete();

      $table->string('category')->default('autre'); // assurance|taxe|copro|travaux|entretien|credit|gestion|autre
      $table->string('label');
      $table->decimal('amount', 10, 2);
      $table->date('expense_date');

      $table->boolean('is_recurring')->default(false);
      $table->string('recurrence_rule')->nullable(); // monthly|yearly...

      $table->string('vendor')->nullable();
      $table->string('document_path')->nullable();

      $table->timestamps();

      $table->index(['user_id', 'expense_date']);
      $table->index(['property_id', 'expense_date']);
    });
  }
  public function down(): void { Schema::dropIfExists('expenses'); }
};