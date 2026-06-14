<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('documents', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();

      $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
      $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
      $table->foreignId('lease_id')->nullable()->constrained()->nullOnDelete();
      $table->foreignId('rent_due_id')->nullable()->constrained('rent_dues')->nullOnDelete();

      $table->string('type')->default('autre'); // bail|etat_des_lieux|assurance|dpe|quittance|facture_travaux|autre
      $table->string('name');
      $table->string('file_path');

      $table->timestamps();
      $table->index(['user_id', 'type']);
    });
  }
  public function down(): void { Schema::dropIfExists('documents'); }
};