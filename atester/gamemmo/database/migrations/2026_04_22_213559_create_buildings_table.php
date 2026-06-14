<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('type', ['camp', 'house', 'warehouse', 'wall', 'workshop']);
            $table->decimal('pos_x', 10, 2);
            $table->decimal('pos_y', 10, 2);
            $table->foreignId('built_by')->constrained('characters')->cascadeOnDelete();
            $table->unsignedBigInteger('settlement_id')->nullable();
            $table->unsignedSmallInteger('health')->default(100);
            $table->unsignedSmallInteger('max_health')->default(100);
            $table->boolean('is_complete')->default(false);
            $table->timestamp('build_started_at')->nullable();
            $table->timestamp('build_completes_at')->nullable();
            $table->timestamps();

            $table->index(['pos_x', 'pos_y']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
