<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->cascadeOnDelete();
            $table->decimal('from_x', 10, 2);
            $table->decimal('from_y', 10, 2);
            $table->decimal('to_x', 10, 2);
            $table->decimal('to_y', 10, 2);
            $table->timestamp('started_at');
            $table->timestamp('arrives_at');
            $table->timestamps();

            $table->index('character_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movements');
    }
};
