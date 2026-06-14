<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('intervention_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('filename');
            $table->string('type')->default('intervention'); // intervention, monthly, custom
            $table->timestamp('generated_at');
            $table->timestamps();

            $table->index('intervention_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
