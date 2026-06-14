<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();

            $table->string('ref', 32); // ex: SIN-2026-0001
            $table->string('zone', 140);
            $table->text('remarks')->nullable();

            $table->string('status', 30)->default('en_attente'); // en_attente|en_cours|fait|fait_par_entreprise
            $table->string('company_name', 140)->nullable(); // requis si fait_par_entreprise

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->unique(['organization_id', 'ref']);
            $table->index(['organization_id', 'location_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
