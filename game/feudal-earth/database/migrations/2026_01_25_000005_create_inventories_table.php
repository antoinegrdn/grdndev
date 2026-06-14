<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resource_id')->constrained('resources')->cascadeOnDelete();

            $table->unsignedBigInteger('quantity')->default(0);

            $table->timestamps();

            $table->unique(['user_id','resource_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
