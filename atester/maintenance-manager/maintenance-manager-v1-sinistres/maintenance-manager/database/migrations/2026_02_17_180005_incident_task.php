<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incident_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->string('text', 255);
            $table->timestamps();

            $table->index(['incident_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident_tasks');
    }
};
