<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intervention_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intervention_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('path');
            $table->string('thumbnail_path')->nullable();
            $table->string('type')->default('general'); // before, after, general
            $table->string('caption')->nullable();
            $table->integer('size')->nullable(); // bytes
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index('intervention_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intervention_photos');
    }
};
