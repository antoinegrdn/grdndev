<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 50)->unique();
            $table->decimal('pos_x', 10, 2)->default(1000.00);
            $table->decimal('pos_y', 10, 2)->default(1000.00);
            $table->unsignedSmallInteger('speed')->default(80); // units/minute
            $table->unsignedSmallInteger('carry_capacity')->default(50);
            $table->unsignedBigInteger('settlement_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
