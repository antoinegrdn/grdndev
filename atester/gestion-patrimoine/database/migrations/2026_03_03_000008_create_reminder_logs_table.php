<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('reminder_logs', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->cascadeOnDelete();
      $table->foreignId('rent_due_id')->constrained('rent_dues')->cascadeOnDelete();

      $table->string('channel')->default('email'); // email|sms (v2)
      $table->string('template')->default('late_1'); // late_1|late_2|late_3
      $table->dateTime('sent_at')->nullable();
      $table->string('status')->default('sent'); // sent|failed
      $table->text('error')->nullable();

      $table->timestamps();

      $table->unique(['rent_due_id', 'template']);
    });
  }
  public function down(): void { Schema::dropIfExists('reminder_logs'); }
};