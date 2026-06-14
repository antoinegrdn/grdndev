<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();

            $table->string('original_name', 255);  // nom d'origine du fichier uploadé
            $table->string('filename', 255);         // chemin en storage (local disk)
            $table->decimal('amount', 10, 2)->nullable();
            $table->date('invoice_date')->nullable();
            $table->string('description', 300)->nullable();

            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['organization_id', 'company_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_invoices');
    }
};
