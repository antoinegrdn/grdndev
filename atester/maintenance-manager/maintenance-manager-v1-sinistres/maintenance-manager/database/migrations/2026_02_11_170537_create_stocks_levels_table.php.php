<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('stock_levels', function (Blueprint $table) {
      $table->id();
      $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
      $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
      $table->foreignId('item_id')->constrained()->cascadeOnDelete();
      $table->decimal('quantity', 12, 3)->default(0);
      $table->decimal('low_stock_threshold', 12, 3)->nullable();
      $table->timestamps();

      $table->unique(['warehouse_id', 'item_id']);
      $table->index(['organization_id', 'warehouse_id']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('stock_levels');
  }
};
