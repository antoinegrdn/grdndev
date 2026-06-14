<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('intervention_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('equipment_id')->nullable()->constrained('equipments')->nullOnDelete();
            $table->string('title');
            $table->text('message')->nullable();
            $table->timestamp('remind_at');
            $table->string('type')->default('manual'); // manual, maintenance, contract, intervention
            $table->boolean('is_sent')->default(false);
            $table->boolean('is_dismissed')->default(false);
            $table->boolean('send_email')->default(false);
            $table->timestamps();

            $table->index(['organization_id', 'remind_at', 'is_sent']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
