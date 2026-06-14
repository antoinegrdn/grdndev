<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenant_counters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->string('type'); // quote|invoice
            $table->unsignedInteger('next_sequence')->default(1);
            $table->timestamps();

            $table->unique(['tenant_id', 'year', 'type']);
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();

            $table->string('type'); // quote|invoice
            $table->string('number')->unique(); // DEV-2026-0001
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('sequence');

            $table->string('status')->default('draft'); // draft|sent|paid|cancelled
            $table->date('issue_date');
            $table->date('due_date')->nullable();

            $table->string('currency')->default('EUR');

            $table->unsignedInteger('subtotal')->default(0);  // cents
            $table->unsignedInteger('tax_total')->default(0); // cents
            $table->unsignedInteger('total')->default(0);     // cents

            $table->text('notes')->nullable();
            $table->string('pdf_path')->nullable();

            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'type', 'year', 'sequence']);
        });

        Schema::create('document_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();

            $table->string('label');
            $table->decimal('qty', 10, 2)->default(1);
            $table->unsignedInteger('unit_price')->default(0); // cents
            $table->decimal('tax_rate', 5, 2)->default(0); // 0, 10, 20
            $table->unsignedInteger('line_total')->default(0); // cents

            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('document_id')->nullable()->constrained('documents')->nullOnDelete();

            $table->string('to_email');
            $table->string('subject');
            $table->string('status')->default('queued'); // queued|sent|failed
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();

            $table->timestamps();
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('document_lines');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('tenant_counters');
    }
};
