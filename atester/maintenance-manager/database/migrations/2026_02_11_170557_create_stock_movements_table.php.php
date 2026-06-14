<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('stock_movements', function (Blueprint $table) {
      $table->id();
      $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
      $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
      $table->foreignId('item_id')->constrained()->cascadeOnDelete();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->enum('type', ['IN', 'OUT', 'ADJUST']);
      $table->decimal('quantity', 12, 3); // always positive
      $table->decimal('quantity_before', 12, 3)->nullable();
      $table->decimal('quantity_after', 12, 3)->nullable();
      $table->string('note')->nullable();

      $table->timestamps();

      $table->index(['organization_id', 'warehouse_id', 'created_at']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('stock_movements');
  }
};
