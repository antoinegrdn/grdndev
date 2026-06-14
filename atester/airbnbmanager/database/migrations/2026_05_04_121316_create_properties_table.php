<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('address');
            $table->string('city');
            $table->string('postal_code', 20);
            $table->string('country')->default('France');
            $table->unsignedSmallInteger('rooms')->default(1);
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->time('checkin_time')->default('15:00:00');
            $table->time('checkout_time')->default('11:00:00');
            $table->text('wifi_info')->nullable();
            $table->text('access_instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
