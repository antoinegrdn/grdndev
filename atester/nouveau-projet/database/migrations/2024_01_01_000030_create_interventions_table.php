<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('contract_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('en_attente'); // en_attente, en_cours, termine, annule, urgent
            $table->string('priority')->default('normale'); // basse, normale, haute, critique
            $table->string('location')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->text('report')->nullable(); // compte rendu
            $table->json('materials_used')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('client_name_signed')->nullable();
            $table->boolean('client_satisfied')->nullable();
            $table->decimal('labor_cost', 10, 2)->nullable();
            $table->decimal('materials_cost', 10, 2)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_id', 'status']);
            $table->index(['organization_id', 'scheduled_at']);
            $table->index(['technician_id', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
