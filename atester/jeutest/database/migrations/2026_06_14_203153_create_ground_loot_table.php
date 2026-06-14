<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ground_loot', function (Blueprint $table) {
            $table->id();
            $table->decimal('x', 10, 4);
            $table->decimal('y', 10, 4);
            $table->json('items'); // [{item_key, item_name, quantity}]
            $table->foreignId('dropped_by_character_id')->nullable()->constrained('characters')->onDelete('set null');
            $table->string('dropped_by_name')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['x', 'y']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ground_loot');
    }
};
