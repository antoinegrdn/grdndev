<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claim_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('claim_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity')->default(0);
            $table->integer('quality')->default(1);
            $table->timestamps();

            $table->unique(['claim_id', 'item_id', 'quality']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claim_inventories');
    }
};
